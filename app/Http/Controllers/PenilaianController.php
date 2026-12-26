<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Models\Peserta;
use App\Models\LembarPerhitungan;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan tabel lembar_perhitungans & kolom relasinya sudah tersedia di database
        $this->pastikanTabelLembarSiap();

        // Pastikan minimal selalu ada 1 Lembar Perhitungan
        $lembars = LembarPerhitungan::withCount('pesertas')->orderBy('id', 'asc')->get();
        if ($lembars->isEmpty()) {
            $default = LembarPerhitungan::create([
                'nama_lembar' => 'Kejuruan Bisnis & Manajemen',
                'periode' => 'Angkatan I - 2026',
            ]);
            Peserta::whereNull('lembar_perhitungan_id')->update(['lembar_perhitungan_id' => $default->id]);
            $lembars = LembarPerhitungan::withCount('pesertas')->orderBy('id', 'asc')->get();
        }

        // Tentukan lembar aktif berdasarkan parameter ?lembar=ID (default: lembar pertama)
        $lembarId = $request->query('lembar');
        $lembarAktif = $lembarId ? $lembars->firstWhere('id', (int) $lembarId) : null;
        if (!$lembarAktif) {
            $lembarAktif = $lembars->first();
        }

        // Tarik peserta khusus untuk lembar/kejuruan yang sedang aktif
        $pesertas = Peserta::where('lembar_perhitungan_id', $lembarAktif->id)
            ->orderBy('skor_akhir', 'desc')
            ->get();

        // Langkah 1: Cari nilai maksimum (Max Xij) untuk setiap sub-kriteria C1-C6 pada lembar ini
        $maxValues = [
            'c1' => (float) ($pesertas->max('c1_presensi') ?? 0),
            'c2' => (float) ($pesertas->max('c2_disiplin') ?? 0),
            'c3' => (float) ($pesertas->max('c3_prakarsa') ?? 0),
            'c4' => (float) ($pesertas->max('c4_kerja_sama') ?? 0),
            'c5' => (float) ($pesertas->max('c5_teori') ?? 0),
            'c6' => (float) ($pesertas->max('c6_praktek') ?? 0),
        ];

        // Langkah 2: Hitung Normalisasi (R) per sub-kriteria, Total Sikap (SAW), Total Akademik (SAW), dan Vi
        foreach ($pesertas as $p) {
            $p->r1 = $maxValues['c1'] > 0 ? (($p->c1_presensi ?? 0) / $maxValues['c1']) : 0;
            $p->r2 = $maxValues['c2'] > 0 ? (($p->c2_disiplin ?? 0) / $maxValues['c2']) : 0;
            $p->r3 = $maxValues['c3'] > 0 ? (($p->c3_prakarsa ?? 0) / $maxValues['c3']) : 0;
            $p->r4 = $maxValues['c4'] > 0 ? (($p->c4_kerja_sama ?? 0) / $maxValues['c4']) : 0;
            $p->r5 = $maxValues['c5'] > 0 ? (($p->c5_teori ?? 0) / $maxValues['c5']) : 0;
            $p->r6 = $maxValues['c6'] > 0 ? (($p->c6_praktek ?? 0) / $maxValues['c6']) : 0;

            $p->total_sikap = ($p->r1 * 0.15) + ($p->r2 * 0.25) + ($p->r3 * 0.30) + ($p->r4 * 0.30);
            $p->total_akademik = ($p->r5 * 0.30) + ($p->r6 * 0.70);
            $p->v_saw = ($p->total_sikap * 0.30) + ($p->total_akademik * 0.70);
        }

        $pesertaDinilai = $pesertas->where('skor_akhir', '>', 0);
        $rataRata = $pesertaDinilai->avg('skor_akhir') ?? 0;
        $peringkatSatu = $pesertaDinilai->first();

        return view('admin.penilaian', compact(
            'lembars',
            'lembarAktif',
            'pesertas',
            'rataRata',
            'peringkatSatu',
            'maxValues'
        ));
    }

    /**
     * Tambah Lembar Perhitungan (Kejuruan / Kelas) Baru
     */
    public function tambahLembar(Request $request)
    {
        $request->validate([
            'nama_lembar' => 'required|string|max:255',
            'periode' => 'nullable|string|max:255',
        ]);

        $lembar = LembarPerhitungan::create([
            'nama_lembar' => trim($request->nama_lembar),
            'periode' => $request->periode ? trim($request->periode) : null,
        ]);

        return redirect('/admin/penilaian?lembar=' . $lembar->id)
            ->with('success', 'Lembar perhitungan "' . $lembar->nama_lembar . '" berhasil ditambahkan!');
    }

    /**
     * Edit Nama / Periode Lembar Perhitungan
     */
    public function updateLembar(Request $request, $id)
    {
        $request->validate([
            'nama_lembar' => 'required|string|max:255',
            'periode' => 'nullable|string|max:255',
        ]);

        $lembar = LembarPerhitungan::findOrFail($id);
        $lembar->update([
            'nama_lembar' => trim($request->nama_lembar),
            'periode' => $request->periode ? trim($request->periode) : null,
        ]);

        return redirect('/admin/penilaian?lembar=' . $lembar->id)
            ->with('success', 'Informasi lembar perhitungan berhasil diperbarui!');
    }

    /**
     * Hapus Lembar Perhitungan beserta seluruh peserta di dalamnya
     */
    public function hapusLembar($id)
    {
        $lembar = LembarPerhitungan::findOrFail($id);
        $nama = $lembar->nama_lembar;

        Peserta::where('lembar_perhitungan_id', $lembar->id)->delete();
        $lembar->delete();

        return redirect('/admin/penilaian')
            ->with('success', 'Lembar perhitungan "' . $nama . '" beserta datanya berhasil dihapus!');
    }

    /**
     * Menampilkan Dasbor Eksekutif Pimpinan per Lembar Perhitungan (100% sinkron dengan Panel Admin).
     */
    public function dashboardPimpinan(Request $request)
    {
        // Pastikan tabel lembar_perhitungans & kolom relasinya sudah tersedia di database
        $this->pastikanTabelLembarSiap();

        $lembars = LembarPerhitungan::orderBy('id', 'asc')->get();
        $lembarId = $request->query('lembar');
        $lembarAktif = $lembarId ? $lembars->firstWhere('id', (int) $lembarId) : $lembars->first();

        if (!$lembarAktif) {
            return view('pimpinan.dashboard', [
                'lembars' => collect(),
                'lembarAktif' => null,
                'pesertas' => collect(),
                'rataRata' => 0,
                'peringkatSatu' => null,
            ]);
        }

        // Cari nilai Max C1-C6 khusus di lembar aktif
        $semuaPeserta = Peserta::where('lembar_perhitungan_id', $lembarAktif->id)->get();
        $maxValues = [
            'c1' => (float) ($semuaPeserta->max('c1_presensi') ?? 0),
            'c2' => (float) ($semuaPeserta->max('c2_disiplin') ?? 0),
            'c3' => (float) ($semuaPeserta->max('c3_prakarsa') ?? 0),
            'c4' => (float) ($semuaPeserta->max('c4_kerja_sama') ?? 0),
            'c5' => (float) ($semuaPeserta->max('c5_teori') ?? 0),
            'c6' => (float) ($semuaPeserta->max('c6_praktek') ?? 0),
        ];

        $pesertas = Peserta::where('lembar_perhitungan_id', $lembarAktif->id)
            ->where('skor_akhir', '>', 0)
            ->orderBy('skor_akhir', 'desc')
            ->get();

        foreach ($pesertas as $p) {
            $r1 = $maxValues['c1'] > 0 ? (($p->c1_presensi ?? 0) / $maxValues['c1']) : 0;
            $r2 = $maxValues['c2'] > 0 ? (($p->c2_disiplin ?? 0) / $maxValues['c2']) : 0;
            $r3 = $maxValues['c3'] > 0 ? (($p->c3_prakarsa ?? 0) / $maxValues['c3']) : 0;
            $r4 = $maxValues['c4'] > 0 ? (($p->c4_kerja_sama ?? 0) / $maxValues['c4']) : 0;
            $r5 = $maxValues['c5'] > 0 ? (($p->c5_teori ?? 0) / $maxValues['c5']) : 0;
            $r6 = $maxValues['c6'] > 0 ? (($p->c6_praktek ?? 0) / $maxValues['c6']) : 0;

            $p->total_sikap = ($r1 * 0.15) + ($r2 * 0.25) + ($r3 * 0.30) + ($r4 * 0.30);
            $p->total_akademik = ($r5 * 0.30) + ($r6 * 0.70);
        }

        $rataRata = $pesertas->avg('skor_akhir') ?? 0;
        $peringkatSatu = $pesertas->first();

        return view('pimpinan.dashboard', compact(
            'lembars',
            'lembarAktif',
            'pesertas',
            'rataRata',
            'peringkatSatu'
        ));
    }

    public function kalkulasi(Request $request)
    {
        $lembarId = (int) $request->input('lembar_perhitungan_id');
        $pesertas = Peserta::where('lembar_perhitungan_id', $lembarId)->get();

        // Tahap 1: Simpan seluruh input nilai sub-kriteria C1 s/d C6 pada lembar aktif
        foreach ($pesertas as $p) {
            $id = $p->id;

            $p->c1_presensi = (float) ($request->presensi[$id] ?? 0);
            $p->c2_disiplin = (float) ($request->disiplin[$id] ?? 0);
            $p->c3_prakarsa = (float) ($request->prakarsa[$id] ?? 0);
            $p->c4_kerja_sama = (float) ($request->kerja_sama[$id] ?? 0);
            $p->c5_teori = (float) ($request->teori[$id] ?? 0);
            $p->c6_praktek = (float) ($request->praktek[$id] ?? 0);
            $p->save();
        }

        // Tahap 2: Jalankan Normalisasi SAW khusus untuk lembar aktif
        $this->sinkronkanUlangSAW($lembarId);

        return redirect('/admin/penilaian?lembar=' . $lembarId)
            ->with('success', 'Normalisasi Matriks (R), Total Sikap, Total Akademik, dan Skor Akhir SAW (Vi) berhasil dikalkulasi & diurutkan!');
    }

    public function tambahPeserta(Request $request)
    {
        $request->validate([
            'lembar_perhitungan_id' => 'required|exists:lembar_perhitungans,id',
            'nama' => 'required|string|max:255',
            'no_registrasi' => 'required|string|max:255',
        ]);

        // Menggunakan instance baru agar aman dari kendala $fillable pada model Peserta
        $peserta = new Peserta();
        $peserta->lembar_perhitungan_id = (int) $request->lembar_perhitungan_id;
        $peserta->nama = strtoupper(trim($request->nama));
        $peserta->no_registrasi = strtoupper(trim($request->no_registrasi));
        $peserta->c1_presensi = 0;
        $peserta->c2_disiplin = 0;
        $peserta->c3_prakarsa = 0;
        $peserta->c4_kerja_sama = 0;
        $peserta->c5_teori = 0;
        $peserta->c6_praktek = 0;
        $peserta->skor_akhir = 0;
        $peserta->save();

        return redirect('/admin/penilaian?lembar=' . $request->lembar_perhitungan_id)
            ->with('success', 'Data peserta baru berhasil ditambahkan!');
    }

    public function updatePeserta(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_registrasi' => 'required|string|max:255',
        ]);

        $peserta = Peserta::findOrFail($id);
        $peserta->nama = strtoupper(trim($request->nama));
        $peserta->no_registrasi = strtoupper(trim($request->no_registrasi));
        $peserta->save();

        return redirect('/admin/penilaian?lembar=' . $peserta->lembar_perhitungan_id)
            ->with('success', 'Profil identitas peserta berhasil diperbarui!');
    }

    public function hapusPeserta($id)
    {
        $peserta = Peserta::findOrFail($id);
        $lembarId = $peserta->lembar_perhitungan_id;
        $peserta->delete();

        if ($lembarId) {
            $this->sinkronkanUlangSAW($lembarId);
        }

        return redirect('/admin/penilaian?lembar=' . $lembarId)
            ->with('success', 'Satu data peserta berhasil dihapus dan peringkat SAW telah diperbarui!');
    }

    /**
     * Helper internal untuk menghitung Normalisasi (R) per sub-kriteria (C1-C6),
     * Total Sikap (SAW), Total Akademik (SAW), dan Nilai Preferensi Akhir (Vi) khusus per lembar.
     */
    private function sinkronkanUlangSAW(int $lembarId): void
    {
        $pesertas = Peserta::where('lembar_perhitungan_id', $lembarId)->get();
        if ($pesertas->isEmpty()) {
            return;
        }

        $maxC1 = (float) ($pesertas->max('c1_presensi') ?? 0);
        $maxC2 = (float) ($pesertas->max('c2_disiplin') ?? 0);
        $maxC3 = (float) ($pesertas->max('c3_prakarsa') ?? 0);
        $maxC4 = (float) ($pesertas->max('c4_kerja_sama') ?? 0);
        $maxC5 = (float) ($pesertas->max('c5_teori') ?? 0);
        $maxC6 = (float) ($pesertas->max('c6_praktek') ?? 0);

        foreach ($pesertas as $p) {
            $r1 = $maxC1 > 0 ? ($p->c1_presensi / $maxC1) : 0;
            $r2 = $maxC2 > 0 ? ($p->c2_disiplin / $maxC2) : 0;
            $r3 = $maxC3 > 0 ? ($p->c3_prakarsa / $maxC3) : 0;
            $r4 = $maxC4 > 0 ? ($p->c4_kerja_sama / $maxC4) : 0;
            $r5 = $maxC5 > 0 ? ($p->c5_teori / $maxC5) : 0;
            $r6 = $maxC6 > 0 ? ($p->c6_praktek / $maxC6) : 0;

            $totalSikap = ($r1 * 0.15) + ($r2 * 0.25) + ($r3 * 0.30) + ($r4 * 0.30);
            $totalAkademik = ($r5 * 0.30) + ($r6 * 0.70);
            $skorAkhir = ($totalSikap * 0.30) + ($totalAkademik * 0.70);

            $p->skor_akhir = round($skorAkhir, 4);
            $p->save();
        }
    }

    /**
     * Membuat tabel lembar_perhitungans dan kolom lembar_perhitungan_id secara otomatis
     * apabila migrasi belum sempat dijalankan di database.
     */
    private function pastikanTabelLembarSiap(): void
    {
        if (!Schema::hasTable('lembar_perhitungans')) {
            Schema::create('lembar_perhitungans', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->id();
                $table->string('nama_lembar');
                $table->string('periode')->nullable();
                $table->timestamps();
            });
        }

        $tabelPeserta = (new Peserta())->getTable();
        if (Schema::hasTable($tabelPeserta) && !Schema::hasColumn($tabelPeserta, 'lembar_perhitungan_id')) {
            Schema::table($tabelPeserta, function (Blueprint $table) {
                $table->unsignedBigInteger('lembar_perhitungan_id')->nullable()->index()->after('id');
            });
        }

        $lembarDefault = LembarPerhitungan::orderBy('id', 'asc')->first();
        if (!$lembarDefault) {
            $lembarDefault = LembarPerhitungan::create([
                'nama_lembar' => 'Kejuruan Bisnis & Manajemen',
                'periode' => 'Angkatan I - 2026',
            ]);
        }

        Peserta::whereNull('lembar_perhitungan_id')
            ->update(['lembar_perhitungan_id' => $lembarDefault->id]);
    }
}