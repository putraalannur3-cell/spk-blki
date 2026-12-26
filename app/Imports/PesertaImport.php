<?php

namespace App\Imports;

use App\Models\Peserta;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class PesertaImport implements ToCollection, WithCalculatedFormulas
{
    /**
     * Mengubah nilai dari sel Excel (termasuk format koma desimal Indonesia) menjadi float.
     */
    private function parseAngka($nilai): float
    {
        if (is_null($nilai) || $nilai === '') {
            return 0.0;
        }

        if (is_numeric($nilai)) {
            return round((float) $nilai, 2);
        }

        // Mengganti koma menjadi titik (misal: "87,07" -> "87.07") dan menghapus simbol % jika ada
        $bersih = str_replace(['%', ','], ['', '.'], trim((string) $nilai));

        return is_numeric($bersih) ? round((float) $bersih, 2) : 0.0;
    }

    /**
     * Membaca seluruh baris Excel dengan deteksi posisi kolom header secara otomatis.
     * Aman terhadap kop surat, kolom margin kosong, maupun sel yang digabung (merged cells).
     */
    public function collection(Collection $rows): void
    {
        $colNo = null;
        $colNama = null;
        $colPresensi = null;
        $colDisiplin = null;
        $colPrakarsa = null;
        $colKerjasama = null;
        $colTeori = null;
        $colPraktek = null;

        $headerRowIndex = null;

        // 1. Pindai baris atas untuk mendeteksi indeks kolom setiap kriteria secara otomatis
        foreach ($rows as $rowIndex => $row) {
            foreach ($row as $colIndex => $cell) {
                $teks = strtoupper(trim(preg_replace('/\s+/', ' ', (string) $cell)));

                if ($teks === '') {
                    continue;
                }

                if (in_array($teks, ['NO', 'NO.', 'NO REG', 'NO. REG', 'NO REGISTRASI', 'NO. REGISTRASI'])) {
                    $colNo = $colIndex;
                } elseif (in_array($teks, ['NAMA', 'NAMA PESERTA', 'NAMA LENGKAP', 'NAMA SISWA'])) {
                    $colNama = $colIndex;
                } elseif (in_array($teks, ['PRESENSI', 'KEHADIRAN'])) {
                    $colPresensi = $colIndex;
                } elseif (in_array($teks, ['DISIPLIN', 'KEDISIPLINAN'])) {
                    $colDisiplin = $colIndex;
                } elseif (in_array($teks, ['PRAKARSA', 'INISIATIF'])) {
                    $colPrakarsa = $colIndex;
                } elseif (in_array($teks, ['KERJASAMA', 'KERJA SAMA'])) {
                    $colKerjasama = $colIndex;
                } elseif (in_array($teks, ['TEORI', 'UJIAN TEORI'])) {
                    $colTeori = $colIndex;
                } elseif (in_array($teks, ['PRAKTEK', 'PRAKTIK', 'UJIAN PRAKTEK', 'UJIAN PRAKTIK'])) {
                    $colPraktek = $colIndex;
                }
            }

            // Jika kolom kriteria utama sudah ditemukan, tandai baris header dan hentikan pemindaian
            if (!is_null($colPresensi) && !is_null($colTeori)) {
                $headerRowIndex = $rowIndex;
                break;
            }
        }

        // Jika sheet ini tidak memiliki tabel penilaian (misal sheet lain di file Excel), lewati
        if (is_null($headerRowIndex) || is_null($colNama)) {
            return;
        }

        // Fallback posisi kolom No jika tidak terdeteksi langsung
        if (is_null($colNo) && $colNama > 0) {
            $colNo = $colNama - 1;
        }

        // 2. Proses setiap baris peserta setelah baris header
        foreach ($rows as $rowIndex => $row) {
            if ($rowIndex <= $headerRowIndex) {
                continue;
            }

            $rawNo = !is_null($colNo) ? trim((string) ($row[$colNo] ?? '')) : '';
            $cleanNo = rtrim($rawNo, '.');
            $nama = trim(preg_replace('/\s+/', ' ', (string) ($row[$colNama] ?? '')));

            // Lewati baris bobot persentase (15%, 25%, dst), baris kosong, atau baris tanda tangan
            if ($cleanNo === '' || !is_numeric($cleanNo) || $nama === '' || is_numeric($nama)) {
                continue;
            }

            // Ambil nilai mentah (skala 0 - 100) dari posisi kolom yang sudah dideteksi
            $c1 = !is_null($colPresensi) ? $this->parseAngka($row[$colPresensi] ?? 0) : 0.0;
            $c2 = !is_null($colDisiplin) ? $this->parseAngka($row[$colDisiplin] ?? 0) : 0.0;
            $c3 = !is_null($colPrakarsa) ? $this->parseAngka($row[$colPrakarsa] ?? 0) : 0.0;
            $c4 = !is_null($colKerjasama) ? $this->parseAngka($row[$colKerjasama] ?? 0) : 0.0;
            $c5 = !is_null($colTeori) ? $this->parseAngka($row[$colTeori] ?? 0) : 0.0;
            $c6 = !is_null($colPraktek) ? $this->parseAngka($row[$colPraktek] ?? 0) : 0.0;

            // Hitung Total Sikap (15% + 25% + 30% + 30%) & Total Akademik (30% + 70%)
            $totalSikap = ($c1 * 0.15) + ($c2 * 0.25) + ($c3 * 0.30) + ($c4 * 0.30);
            $totalAkademik = ($c5 * 0.30) + ($c6 * 0.70);

            // Hitung Skor Akhir SAW (30% Sikap + 70% Akademik)
            $skorAkhir = round(($totalSikap * 0.30) + ($totalAkademik * 0.70), 4);

            // Simpan atau perbarui data peserta ke database
            Peserta::updateOrCreate(
                ['no_registrasi' => $cleanNo],
                [
                    'nama' => strtoupper($nama),
                    'c1_presensi' => $c1,
                    'c2_disiplin' => $c2,
                    'c3_prakarsa' => $c3,
                    'c4_kerja_sama' => $c4,
                    'c5_teori' => $c5,
                    'c6_praktek' => $c6,
                    'skor_akhir' => $skorAkhir,
                ]
            );
        }
    }
}