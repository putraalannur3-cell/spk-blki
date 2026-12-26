@extends('layouts.app')

@section('title', 'Penilaian SAW - Panel Admin')

@section('styles')
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-slate-50 flex flex-col font-sans text-slate-800 relative">

        <!-- Bilah Navigasi Atas (Top Navbar) -->
        <nav class="bg-[#0f6448] text-white px-6 py-4 flex justify-between items-center shadow-md sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <div
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#0f6448] font-bold shadow-inner overflow-hidden">
                    <img src="{{ asset('logo-blki.png') }}"
                        onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='{{ asset('logo-blki_2.png') }}';}else{this.onerror=null;}"
                        class="w-7 h-7 object-contain" alt="Logo Kaltim">
                </div>
                <div>
                    <h2 class="font-bold text-lg leading-tight tracking-wide flex items-center gap-2">
                        PANEL ADMIN <span
                            class="bg-white/20 text-[10px] px-2 py-0.5 rounded text-emerald-100 font-medium">Metode
                            SAW</span>
                    </h2>
                    <p class="text-xs text-emerald-200/80 font-medium">UPTD BLKI Bontang</p>
                </div>
            </div>

            <a href="{{ url('/logout') }}"
                class="flex items-center justify-center gap-2 border border-emerald-400/50 hover:bg-emerald-700 hover:border-emerald-400 text-emerald-50 px-5 py-2 rounded-xl transition-all text-sm font-medium shadow-sm">
                Keluar Sistem <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </a>
        </nav>

        <!-- Konten Utama -->
        <main class="flex-grow flex flex-col overflow-y-auto">
            <div class="p-6 md:p-8 max-w-[96%] mx-auto w-full">

                <!-- Judul Halaman & Tombol Tambah Lembar Perhitungan -->
                <header class="mb-6 flex flex-wrap justify-between items-start gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Kalkulasi Metode SAW</h1>
                        <p class="text-slate-500 text-sm mt-1 font-medium">Sistem Pendukung Keputusan Penilaian Peserta Pelatihan (Normalisasi Sub-Kriteria C<sub>1</sub>–C<sub>6</sub> | Bobot: 30% Sikap &amp; 70% Akademik).</p>
                    </div>

                    <button type="button" onclick="bukaModalTambahLembar()" class="px-5 py-2.5 bg-[#0f6448] hover:bg-emerald-800 text-white rounded-xl font-semibold text-sm flex items-center gap-2 shadow-md shadow-emerald-900/15 transition-all cursor-pointer">
                        <i class="fa-solid fa-folder-plus"></i> Tambah Lembar Perhitungan
                    </button>
                </header>

                <!-- Bar Pilih Lembar Perhitungan (Multi-Jurusan / Kelas) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-layer-group text-[#039869]"></i>
                            <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Lembar Perhitungan / Kejuruan Pelatihan</span>
                        </div>
                        @if(isset($lembarAktif))
                            <div class="flex items-center gap-2 text-xs">
                                <button type="button"
                                    onclick="bukaModalEditLembar({{ $lembarAktif->id }}, '{{ addslashes($lembarAktif->nama_lembar) }}', '{{ addslashes($lembarAktif->periode ?? '') }}')"
                                    class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 font-semibold transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-pen-to-square"></i> Ubah Nama Lembar
                                </button>
                                @if($lembars->count() > 1)
                                    <button type="button"
                                        onclick="bukaModalHapusLembar({{ $lembarAktif->id }}, '{{ addslashes($lembarAktif->nama_lembar) }}')"
                                        class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-semibold transition-colors flex items-center gap-1.5">
                                        <i class="fa-solid fa-trash-can"></i> Hapus Lembar
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                        @foreach($lembars as $lembar)
                            @php $isAktif = $lembarAktif && $lembarAktif->id === $lembar->id; @endphp
                            <a href="{{ url('/admin/penilaian?lembar=' . $lembar->id) }}"
                               class="shrink-0 px-4 py-2.5 rounded-xl border text-sm font-semibold transition-all flex items-center gap-2.5 {{ $isAktif ? 'bg-[#039869] text-white border-[#039869] shadow-sm' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-800' }}">
                                <i class="fa-solid {{ $isAktif ? 'fa-folder-open' : 'fa-folder' }} text-xs"></i>
                                <div class="leading-tight">
                                    <span class="block">{{ $lembar->nama_lembar }}</span>
                                    @if($lembar->periode)
                                        <span class="text-[10px] font-normal {{ $isAktif ? 'text-emerald-100' : 'text-slate-400' }}">{{ $lembar->periode }}</span>
                                    @endif
                                </div>
                                <span class="text-[11px] px-2 py-0.5 rounded-full font-bold {{ $isAktif ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $lembar->pesertas_count }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Notifikasi Sukses -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl relative flex items-center gap-3 mb-6 shadow-sm">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i> 
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Notifikasi Error Validasi -->
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl relative mb-6 shadow-sm text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Panel Ringkasan Statistik (Widget) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex items-center gap-5 relative overflow-hidden transition-shadow hover:shadow-md">
                        <div class="w-1.5 h-12 bg-blue-500 absolute left-0 rounded-r-md"></div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-xl shadow-inner">
                            <i class="fa-solid fa-users-viewfinder"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Total Peserta ({{ $lembarAktif->nama_lembar }})</p>
                            <p class="text-2xl font-black text-slate-800">
                                {{ isset($pesertas) ? $pesertas->count() : 0 }}
                                <span class="text-sm font-medium text-slate-400">Orang</span>
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex items-center gap-5 relative overflow-hidden transition-shadow hover:shadow-md">
                        <div class="w-1.5 h-12 bg-amber-400 absolute left-0 rounded-r-md"></div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl shadow-inner">
                            <i class="fa-solid fa-crown"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Peringkat Tertinggi</p>
                            @if(isset($peringkatSatu) && $peringkatSatu->skor_akhir > 0)
                                <p class="text-lg font-black text-slate-800 leading-tight line-clamp-1">{{ $peringkatSatu->nama }}</p>
                                <p class="text-[11px] font-semibold text-amber-600 mt-0.5 bg-amber-50 inline-block px-2 py-0.5 rounded">
                                    Nilai Preferensi (V<sub>i</sub>): {{ number_format($peringkatSatu->skor_akhir, 4) }}
                                </p>
                            @else
                                <p class="text-lg font-black text-slate-800 leading-tight">Belum Ada Data</p>
                                <p class="text-[11px] font-semibold text-amber-600 mt-0.5 bg-amber-50 inline-block px-2 py-0.5 rounded">
                                    Nilai Preferensi (V<sub>i</sub>): 0.0000
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Kartu Tabel 1: Lembar Penilaian (Matriks Keputusan X) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col mb-8">

                    <!-- Toolbar Aksi -->
                    <div class="p-5 border-b border-slate-100 flex flex-wrap justify-between items-center gap-4 bg-slate-50/50">
                        <div>
                            <h3 class="font-bold text-slate-800">
                                1. Lembar Penilaian — {{ $lembarAktif->nama_lembar }}
                                @if($lembarAktif->periode)
                                    <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md ml-1">{{ $lembarAktif->periode }}</span>
                                @endif
                            </h3>
                            <p class="text-xs text-slate-400 mt-0.5">Matriks Keputusan (X) | Seluruh sub-kriteria bertipe <strong>Benefit</strong>. Total Sikap &amp; Total Akademik dihitung dari normalisasi SAW.</p>
                        </div>

                        <div class="flex gap-2 text-sm items-center flex-wrap">
                            <!-- Tambah Data Manual -->
                            <button type="button" onclick="bukaModal()" class="px-4 py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg font-semibold flex items-center gap-2 border border-blue-200 transition-colors shadow-sm">
                                <i class="fa-solid fa-user-plus"></i> Tambah Data
                            </button>

                            <!-- Simpan & Kalkulasi SAW -->
                            <button type="button" onclick="document.getElementById('form-kalkulasi').submit();" class="px-5 py-2.5 bg-[#039869] text-white rounded-lg hover:bg-[#0f6448] font-semibold flex items-center gap-2 shadow-md shadow-emerald-500/20 transition-colors">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Data &amp; Rengking
                            </button>

                            <!-- Pencarian Live Search -->
                            <div class="relative ml-1">
                                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="text" id="searchInput" onkeyup="cariPeserta()" placeholder="Cari Nama / No. Reg..." class="pl-9 pr-4 py-2.5 border border-slate-200 rounded-lg text-sm w-56 focus:outline-none focus:border-[#039869] focus:ring-2 focus:ring-emerald-500/20 transition-all shadow-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Matriks Penilaian SAW -->
                    <div class="overflow-x-auto no-scrollbar">
                        <form id="form-kalkulasi" action="{{ url('/admin/kalkulasi') }}" method="POST">
                            @csrf
                            <input type="hidden" name="lembar_perhitungan_id" value="{{ $lembarAktif->id }}">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs text-slate-500 bg-slate-100/50 border-b border-slate-200">
                                    <tr>
                                        <th rowspan="2" class="px-4 py-4 text-center w-12 border-r border-slate-200 font-semibold">Rank</th>
                                        <th rowspan="2" class="px-5 py-4 border-r border-slate-200 min-w-[210px] font-semibold">Profil Peserta</th>
                                        <th colspan="5" class="px-4 py-2.5 text-center border-b border-r border-slate-200 font-semibold text-slate-700">Aspek Sikap (Bobot: 30% | Benefit)</th>
                                        <th colspan="3" class="px-4 py-2.5 text-center border-b border-r border-slate-200 font-semibold text-slate-700">Aspek Akademik (Bobot: 70% | Benefit)</th>
                                        <th rowspan="2" class="px-4 py-4 text-center bg-emerald-50/50 text-[#039869] font-bold">
                                            Skor Akhir (V<sub>i</sub>)<br><span class="text-[10px] text-emerald-600/80 font-normal">(30% + 70%)</span>
                                        </th>
                                        <th rowspan="2" class="px-4 py-4 text-center text-slate-500 font-bold border-l border-slate-200">Aksi</th>
                                    </tr>
                                    <tr>
                                        <th class="px-2 py-2 text-center font-medium border-r border-slate-200 bg-slate-50">Presensi<br><span class="text-[10px] text-slate-400 font-normal">C<sub>1</sub> (15%)</span></th>
                                        <th class="px-2 py-2 text-center font-medium border-r border-slate-200 bg-slate-50">Disiplin<br><span class="text-[10px] text-slate-400 font-normal">C<sub>2</sub> (25%)</span></th>
                                        <th class="px-2 py-2 text-center font-medium border-r border-slate-200 bg-slate-50">Prakarsa<br><span class="text-[10px] text-slate-400 font-normal">C<sub>3</sub> (30%)</span></th>
                                        <th class="px-2 py-2 text-center font-medium border-r border-slate-200 bg-slate-50">Kerja Sama<br><span class="text-[10px] text-slate-400 font-normal">C<sub>4</sub> (30%)</span></th>
                                        <th class="px-3 py-2 text-center font-bold border-r border-slate-200 bg-blue-50/70 text-blue-700">Total Sikap<br><span class="text-[10px] text-blue-500 font-normal">(SAW)</span></th>
                                        <th class="px-2 py-2 text-center font-medium border-r border-slate-200 bg-slate-50">Teori<br><span class="text-[10px] text-slate-400 font-normal">C<sub>5</sub> (30%)</span></th>
                                        <th class="px-2 py-2 text-center font-medium border-r border-slate-200 bg-slate-50">Praktek<br><span class="text-[10px] text-slate-400 font-normal">C<sub>6</sub> (70%)</span></th>
                                        <th class="px-3 py-2 text-center font-bold border-r border-slate-200 bg-purple-50/70 text-purple-700">Total Akademik<br><span class="text-[10px] text-purple-500 font-normal">(SAW)</span></th>
                                    </tr>
                                </thead>

                                <tbody id="tableBody" class="divide-y divide-slate-100">
                                    @if(isset($pesertas) && $pesertas->count() > 0)
                                        @foreach($pesertas as $index => $peserta)
                                            <tr class="hover:bg-slate-50/80 transition-colors" data-peserta-id="{{ $peserta->id }}">
                                                <!-- Peringkat -->
                                                <td class="px-4 py-3.5 text-center font-bold {{ $index < 3 && $peserta->skor_akhir > 0 ? 'text-amber-500 text-base' : 'text-slate-400' }} border-r border-slate-100">
                                                    {{ $index + 1 }}
                                                </td>

                                                <!-- Profil Peserta -->
                                                <td class="px-5 py-3.5 border-r border-slate-100">
                                                    <p class="font-bold text-slate-800 text-xs mb-0.5 uppercase">{{ $peserta->nama }}</p>
                                                    <p class="text-[10px] font-medium text-slate-400 bg-slate-100 inline-block px-1.5 py-0.5 rounded">{{ $peserta->no_registrasi }}</p>
                                                </td>

                                                <!-- Input Aspek Sikap -->
                                                <td class="px-2 py-3 border-r border-slate-100">
                                                    <input type="number" step="any" min="0" max="100" id="c1-{{ $peserta->id }}" oninput="hitungSemuaSAW()" name="presensi[{{ $peserta->id }}]" value="{{ $peserta->c1_presensi ?? 0 }}" class="w-16 text-center border border-slate-200 rounded-md py-1.5 px-1 bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none mx-auto block text-xs font-medium text-slate-700 shadow-sm transition-all">
                                                </td>
                                                <td class="px-2 py-3 border-r border-slate-100">
                                                    <input type="number" step="any" min="0" max="100" id="c2-{{ $peserta->id }}" oninput="hitungSemuaSAW()" name="disiplin[{{ $peserta->id }}]" value="{{ $peserta->c2_disiplin ?? 0 }}" class="w-16 text-center border border-slate-200 rounded-md py-1.5 px-1 bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none mx-auto block text-xs font-medium text-slate-700 shadow-sm transition-all">
                                                </td>
                                                <td class="px-2 py-3 border-r border-slate-100">
                                                    <input type="number" step="any" min="0" max="100" id="c3-{{ $peserta->id }}" oninput="hitungSemuaSAW()" name="prakarsa[{{ $peserta->id }}]" value="{{ $peserta->c3_prakarsa ?? 0 }}" class="w-16 text-center border border-slate-200 rounded-md py-1.5 px-1 bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none mx-auto block text-xs font-medium text-slate-700 shadow-sm transition-all">
                                                </td>
                                                <td class="px-2 py-3 border-r border-slate-100">
                                                    <input type="number" step="any" min="0" max="100" id="c4-{{ $peserta->id }}" oninput="hitungSemuaSAW()" name="kerja_sama[{{ $peserta->id }}]" value="{{ $peserta->c4_kerja_sama ?? 0 }}" class="w-16 text-center border border-slate-200 rounded-md py-1.5 px-1 bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none mx-auto block text-xs font-medium text-slate-700 shadow-sm transition-all">
                                                </td>

                                                <!-- Total Perhitungan Aspek Sikap (Metode SAW) -->
                                                <td id="total-sikap-{{ $peserta->id }}" class="px-3 py-3.5 text-center font-bold text-blue-700 bg-blue-50/30 border-r border-slate-100 text-xs">
                                                    {{ number_format($peserta->total_sikap ?? 0, 4) }}
                                                </td>

                                                <!-- Input Aspek Akademik -->
                                                <td class="px-2 py-3 border-r border-slate-100">
                                                    <input type="number" step="any" min="0" max="100" id="c5-{{ $peserta->id }}" oninput="hitungSemuaSAW()" name="teori[{{ $peserta->id }}]" value="{{ $peserta->c5_teori ?? 0 }}" class="w-16 text-center border border-slate-200 rounded-md py-1.5 px-1 bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none mx-auto block text-xs font-medium text-slate-700 shadow-sm transition-all">
                                                </td>
                                                <td class="px-2 py-3 border-r border-slate-100">
                                                    <input type="number" step="any" min="0" max="100" id="c6-{{ $peserta->id }}" oninput="hitungSemuaSAW()" name="praktek[{{ $peserta->id }}]" value="{{ $peserta->c6_praktek ?? 0 }}" class="w-16 text-center border border-slate-200 rounded-md py-1.5 px-1 bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none mx-auto block text-xs font-medium text-slate-700 shadow-sm transition-all">
                                                </td>

                                                <!-- Total Perhitungan Aspek Akademik (Metode SAW) -->
                                                <td id="total-akademik-{{ $peserta->id }}" class="px-3 py-3.5 text-center font-bold text-purple-700 bg-purple-50/30 border-r border-slate-100 text-xs">
                                                    {{ number_format($peserta->total_akademik ?? 0, 4) }}
                                                </td>

                                                <!-- Skor Akhir / Nilai Preferensi SAW (Vi) -->
                                                <td id="skor-akhir-{{ $peserta->id }}" class="px-4 py-3.5 text-center font-black text-slate-800 bg-emerald-50/30 text-base border-r border-slate-100">
                                                    {{ number_format($peserta->skor_akhir ?? 0, 4) }}
                                                </td>

                                                <!-- Tombol Aksi per Baris -->
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center justify-center gap-1.5">
                                                        <button type="button" onclick="bukaModalEdit({{ $peserta->id }}, '{{ addslashes($peserta->no_registrasi) }}', '{{ addslashes($peserta->nama) }}')" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-colors flex items-center justify-center" title="Edit Profil">
                                                            <i class="fa-solid fa-pen text-sm"></i>
                                                        </button>
                                                        <button type="button" onclick="bukaModalHapus({{ $peserta->id }}, '{{ addslashes($peserta->nama) }}')" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center" title="Hapus Data">
                                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="12" class="py-16 text-center text-slate-500 bg-slate-50/50">
                                                <div class="flex flex-col items-center justify-center">
                                                    <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mb-3">
                                                        <i class="fa-solid fa-folder-open"></i>
                                                    </div>
                                                    <p class="font-bold text-slate-700 text-base">Belum Ada Data Peserta di Lembar Ini</p>
                                                    <p class="text-xs text-slate-400 mt-1">Silakan gunakan tombol <strong>Tambah Data</strong> untuk mulai memasukkan peserta pada kejuruan <strong>{{ $lembarAktif->nama_lembar }}</strong>.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>

                <!-- Kartu Tabel 2: Detail Proses Normalisasi Matriks (R) per Sub-Kriteria (C1-C6) & Nilai Preferensi (Vi) -->
                @if(isset($pesertas) && $pesertas->count() > 0)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                        <div class="p-5 border-b border-slate-100 flex flex-col gap-3 bg-slate-50/50">
                            <div class="flex flex-wrap justify-between items-start gap-4">
                                <div>
                                    <h3 class="font-bold text-slate-800">2. Detail Proses Normalisasi Matriks (R) &amp; Nilai Preferensi (V<sub>i</sub>) — {{ $lembarAktif->nama_lembar }}</h3>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        Normalisasi Benefit: <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded text-slate-700">r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>ij</sub>)</span>
                                        &nbsp;|&nbsp;
                                        Total Sikap: <span class="font-mono bg-blue-50 px-1.5 py-0.5 rounded text-blue-700">0.15r<sub>1</sub> + 0.25r<sub>2</sub> + 0.30r<sub>3</sub> + 0.30r<sub>4</sub></span>
                                        &nbsp;|&nbsp;
                                        Total Akademik: <span class="font-mono bg-purple-50 px-1.5 py-0.5 rounded text-purple-700">0.30r<sub>5</sub> + 0.70r<sub>6</sub></span>
                                        &nbsp;|&nbsp;
                                        Skor Akhir: <span class="font-mono bg-emerald-50 px-1.5 py-0.5 rounded text-emerald-700">V<sub>i</sub> = (Total Sikap &times; 30%) + (Total Akademik &times; 70%)</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Badge Nilai Maksimum Tiap Sub-Kriteria -->
                            <div class="flex flex-wrap gap-2 text-[11px]">
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-700 font-semibold">Max C<sub>1</sub>: <strong id="max-c1-label">{{ number_format($maxValues['c1'] ?? 0, 2) }}</strong></span>
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-700 font-semibold">Max C<sub>2</sub>: <strong id="max-c2-label">{{ number_format($maxValues['c2'] ?? 0, 2) }}</strong></span>
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-700 font-semibold">Max C<sub>3</sub>: <strong id="max-c3-label">{{ number_format($maxValues['c3'] ?? 0, 2) }}</strong></span>
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-700 font-semibold">Max C<sub>4</sub>: <strong id="max-c4-label">{{ number_format($maxValues['c4'] ?? 0, 2) }}</strong></span>
                                <span class="px-2.5 py-1 rounded-md bg-purple-50 border border-purple-200 text-purple-700 font-semibold">Max C<sub>5</sub>: <strong id="max-c5-label">{{ number_format($maxValues['c5'] ?? 0, 2) }}</strong></span>
                                <span class="px-2.5 py-1 rounded-md bg-purple-50 border border-purple-200 text-purple-700 font-semibold">Max C<sub>6</sub>: <strong id="max-c6-label">{{ number_format($maxValues['c6'] ?? 0, 2) }}</strong></span>
                            </div>
                        </div>

                        <div class="overflow-x-auto no-scrollbar">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs text-slate-500 bg-slate-100/50 border-b border-slate-200">
                                    <tr>
                                        <th class="px-3 py-3 text-center w-12 border-r border-slate-200 font-semibold">Rank</th>
                                        <th class="px-4 py-3 border-r border-slate-200 min-w-[180px] font-semibold">Alternatif (A<sub>i</sub>)</th>
                                        <th class="px-2 py-3 text-center border-r border-slate-200 font-medium bg-slate-50">r<sub>1</sub><br><span class="text-[10px] text-slate-400">Presensi</span></th>
                                        <th class="px-2 py-3 text-center border-r border-slate-200 font-medium bg-slate-50">r<sub>2</sub><br><span class="text-[10px] text-slate-400">Disiplin</span></th>
                                        <th class="px-2 py-3 text-center border-r border-slate-200 font-medium bg-slate-50">r<sub>3</sub><br><span class="text-[10px] text-slate-400">Prakarsa</span></th>
                                        <th class="px-2 py-3 text-center border-r border-slate-200 font-medium bg-slate-50">r<sub>4</sub><br><span class="text-[10px] text-slate-400">Kerja Sama</span></th>
                                        <th class="px-3 py-3 text-center border-r border-slate-200 font-bold bg-blue-50/70 text-blue-800">Total Sikap<br><span class="text-[10px] font-normal">(SAW)</span></th>
                                        <th class="px-2 py-3 text-center border-r border-slate-200 font-medium bg-slate-50">r<sub>5</sub><br><span class="text-[10px] text-slate-400">Teori</span></th>
                                        <th class="px-2 py-3 text-center border-r border-slate-200 font-medium bg-slate-50">r<sub>6</sub><br><span class="text-[10px] text-slate-400">Praktek</span></th>
                                        <th class="px-3 py-3 text-center border-r border-slate-200 font-bold bg-purple-50/70 text-purple-800">Total Akademik<br><span class="text-[10px] font-normal">(SAW)</span></th>
                                        <th class="px-4 py-3 text-center font-bold bg-emerald-50/70 text-[#039869]">Skor Akhir (V<sub>i</sub>)<br><span class="text-[10px] font-normal">(30% + 70%)</span></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($pesertas as $index => $peserta)
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="px-3 py-3 text-center font-bold {{ $index < 3 && $peserta->skor_akhir > 0 ? 'text-amber-500' : 'text-slate-400' }} border-r border-slate-100">
                                                {{ $index + 1 }}
                                            </td>
                                            <td class="px-4 py-3 border-r border-slate-100">
                                                <span class="font-bold text-slate-800 text-xs uppercase">{{ $peserta->nama }}</span>
                                                <span class="text-[10px] text-slate-400 block">{{ $peserta->no_registrasi }}</span>
                                            </td>
                                            <td id="r1-{{ $peserta->id }}" class="px-2 py-3 text-center text-xs text-slate-600 border-r border-slate-100">{{ number_format($peserta->r1 ?? 0, 4) }}</td>
                                            <td id="r2-{{ $peserta->id }}" class="px-2 py-3 text-center text-xs text-slate-600 border-r border-slate-100">{{ number_format($peserta->r2 ?? 0, 4) }}</td>
                                            <td id="r3-{{ $peserta->id }}" class="px-2 py-3 text-center text-xs text-slate-600 border-r border-slate-100">{{ number_format($peserta->r3 ?? 0, 4) }}</td>
                                            <td id="r4-{{ $peserta->id }}" class="px-2 py-3 text-center text-xs text-slate-600 border-r border-slate-100">{{ number_format($peserta->r4 ?? 0, 4) }}</td>
                                            <td id="norm-sikap-{{ $peserta->id }}" class="px-3 py-3 text-center text-xs font-bold text-blue-800 bg-blue-50/30 border-r border-slate-100">{{ number_format($peserta->total_sikap ?? 0, 4) }}</td>
                                            <td id="r5-{{ $peserta->id }}" class="px-2 py-3 text-center text-xs text-slate-600 border-r border-slate-100">{{ number_format($peserta->r5 ?? 0, 4) }}</td>
                                            <td id="r6-{{ $peserta->id }}" class="px-2 py-3 text-center text-xs text-slate-600 border-r border-slate-100">{{ number_format($peserta->r6 ?? 0, 4) }}</td>
                                            <td id="norm-akademik-{{ $peserta->id }}" class="px-3 py-3 text-center text-xs font-bold text-purple-800 bg-purple-50/30 border-r border-slate-100">{{ number_format($peserta->total_akademik ?? 0, 4) }}</td>
                                            <td id="v-saw-{{ $peserta->id }}" class="px-4 py-3 text-center text-sm font-black text-emerald-700 bg-emerald-50/30">{{ number_format($peserta->v_saw ?? 0, 4) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </main>

        <!-- ========================================================= -->
        <!-- MODAL TAMBAH LEMBAR PERHITUNGAN (JURUSAN / KEJURUAN BARU) -->
        <!-- ========================================================= -->
        <div id="modalTambahLembar" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center transition-all">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden transform scale-95 transition-transform" id="modalTambahLembarContent">
                <div class="bg-[#0f6448] px-6 py-4 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-folder-plus"></i> Tambah Lembar Perhitungan
                    </h3>
                    <button type="button" onclick="tutupModalTambahLembar()" class="text-emerald-100 hover:text-white transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <form action="{{ url('/admin/lembar') }}" method="POST" class="p-6">
                    @csrf
                    <div class="mb-5">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kejuruan / Lembar Perhitungan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lembar" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" placeholder="Contoh: Kejuruan Teknik Las Listrik">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Angkatan / Periode (Opsional)</label>
                        <input type="text" name="periode" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" placeholder="Contoh: Angkatan II - 2026">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="tutupModalTambahLembar()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-[#039869] hover:bg-[#0f6448] shadow-md transition-colors">Buat Lembar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Lembar Perhitungan -->
        <div id="modalEditLembar" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center transition-all">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden transform scale-95 transition-transform" id="modalEditLembarContent">
                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-pen-to-square"></i> Ubah Lembar Perhitungan
                    </h3>
                    <button type="button" onclick="tutupModalEditLembar()" class="text-blue-100 hover:text-white transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <form id="formEditLembar" action="" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    <div class="mb-5">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kejuruan / Lembar Perhitungan <span class="text-red-500">*</span></label>
                        <input type="text" id="edit_nama_lembar" name="nama_lembar" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Angkatan / Periode (Opsional)</label>
                        <input type="text" id="edit_periode_lembar" name="periode" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="tutupModalEditLembar()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition-colors">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Hapus Lembar Perhitungan -->
        <div id="modalHapusLembar" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center transition-all">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden transform scale-95 transition-transform" id="modalHapusLembarContent">
                <div class="bg-red-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> Hapus Lembar Perhitungan
                    </h3>
                    <button type="button" onclick="tutupModalHapusLembar()" class="text-red-100 hover:text-white transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <form id="formHapusLembar" action="" method="POST" class="p-6">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        Apakah Anda yakin ingin menghapus lembar perhitungan <strong id="hapus_nama_lembar" class="text-slate-900"></strong> beserta seluruh data peserta di dalamnya? Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="tutupModalHapusLembar()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-red-600 hover:bg-red-700 shadow-md transition-colors">Ya, Hapus Lembar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Tambah Peserta -->
        <div id="modalTambah" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center transition-all">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden transform scale-95 transition-transform" id="modalContent">
                <div class="bg-[#0f6448] px-6 py-4 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-user-plus"></i> Tambah Peserta
                    </h3>
                    <button type="button" onclick="tutupModal()" class="text-emerald-100 hover:text-white transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <form action="{{ url('/admin/tambah') }}" method="POST" class="p-6">
                    @csrf
                    <input type="hidden" name="lembar_perhitungan_id" value="{{ $lembarAktif->id }}">
                    <div class="mb-4 px-3 py-2 bg-emerald-50 border border-emerald-200 rounded-lg text-xs text-emerald-800">
                        Lembar aktif: <strong>{{ $lembarAktif->nama_lembar }}</strong>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-bold text-slate-700 mb-2">No. Registrasi / ID</label>
                        <input type="text" name="no_registrasi" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" placeholder="Contoh: LAS-2026-001">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap Peserta</label>
                        <input type="text" name="nama" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" placeholder="Masukkan nama lengkap...">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="tutupModal()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-[#039869] hover:bg-[#0f6448] shadow-md transition-colors">Simpan Peserta</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Profil Peserta -->
        <div id="modalEdit" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center transition-all">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden transform scale-95 transition-transform" id="modalEditContent">
                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Profil Peserta
                    </h3>
                    <button type="button" onclick="tutupModalEdit()" class="text-blue-100 hover:text-white transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <form id="formEdit" action="" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    <div class="mb-5">
                        <label class="block text-sm font-bold text-slate-700 mb-2">No. Registrasi / ID</label>
                        <input type="text" id="edit_no_registrasi" name="no_registrasi" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap Peserta</label>
                        <input type="text" id="edit_nama" name="nama" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="tutupModalEdit()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition-colors">Perbarui Profil</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus Peserta -->
        <div id="modalHapus" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center transition-all">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden transform scale-95 transition-transform" id="modalHapusContent">
                <div class="bg-red-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> Konfirmasi Hapus
                    </h3>
                    <button type="button" onclick="tutupModalHapus()" class="text-red-100 hover:text-white transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <form id="formHapus" action="" method="POST" class="p-6">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        Apakah Anda yakin ingin menghapus data peserta <strong id="hapus_nama_peserta" class="text-slate-900"></strong> secara permanen? Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="tutupModalHapus()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-red-600 hover:bg-red-700 shadow-md transition-colors">Ya, Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Hitung Pratinjau Otomatis Metode SAW Murni per Sub-Kriteria (C1-C6) pada Lembar Aktif
        function hitungSemuaSAW() {
            const rows = document.querySelectorAll('#tableBody tr[data-peserta-id]');
            const data = [];
            let maxC1 = 0, maxC2 = 0, maxC3 = 0, maxC4 = 0, maxC5 = 0, maxC6 = 0;

            rows.forEach((row) => {
                const id = row.getAttribute('data-peserta-id');
                const c1 = parseFloat(document.getElementById('c1-' + id)?.value) || 0;
                const c2 = parseFloat(document.getElementById('c2-' + id)?.value) || 0;
                const c3 = parseFloat(document.getElementById('c3-' + id)?.value) || 0;
                const c4 = parseFloat(document.getElementById('c4-' + id)?.value) || 0;
                const c5 = parseFloat(document.getElementById('c5-' + id)?.value) || 0;
                const c6 = parseFloat(document.getElementById('c6-' + id)?.value) || 0;

                if (c1 > maxC1) maxC1 = c1;
                if (c2 > maxC2) maxC2 = c2;
                if (c3 > maxC3) maxC3 = c3;
                if (c4 > maxC4) maxC4 = c4;
                if (c5 > maxC5) maxC5 = c5;
                if (c6 > maxC6) maxC6 = c6;

                data.push({ id, c1, c2, c3, c4, c5, c6 });
            });

            const setMax = (elId, val) => {
                const el = document.getElementById(elId);
                if (el) el.innerText = val.toFixed(2);
            };
            setMax('max-c1-label', maxC1);
            setMax('max-c2-label', maxC2);
            setMax('max-c3-label', maxC3);
            setMax('max-c4-label', maxC4);
            setMax('max-c5-label', maxC5);
            setMax('max-c6-label', maxC6);

            data.forEach(({ id, c1, c2, c3, c4, c5, c6 }) => {
                const r1 = maxC1 > 0 ? (c1 / maxC1) : 0;
                const r2 = maxC2 > 0 ? (c2 / maxC2) : 0;
                const r3 = maxC3 > 0 ? (c3 / maxC3) : 0;
                const r4 = maxC4 > 0 ? (c4 / maxC4) : 0;
                const r5 = maxC5 > 0 ? (c5 / maxC5) : 0;
                const r6 = maxC6 > 0 ? (c6 / maxC6) : 0;

                const totalSikap    = (r1 * 0.15) + (r2 * 0.25) + (r3 * 0.30) + (r4 * 0.30);
                const totalAkademik = (r5 * 0.30) + (r6 * 0.70);
                const skorVi        = (totalSikap * 0.30) + (totalAkademik * 0.70);

                document.getElementById('total-sikap-' + id).innerText    = totalSikap.toFixed(4);
                document.getElementById('total-akademik-' + id).innerText = totalAkademik.toFixed(4);
                document.getElementById('skor-akhir-' + id).innerText     = skorVi.toFixed(4);

                const setText = (elId, val) => {
                    const el = document.getElementById(elId);
                    if (el) el.innerText = val.toFixed(4);
                };
                setText('r1-' + id, r1);
                setText('r2-' + id, r2);
                setText('r3-' + id, r3);
                setText('r4-' + id, r4);
                setText('norm-sikap-' + id, totalSikap);
                setText('r5-' + id, r5);
                setText('r6-' + id, r6);
                setText('norm-akademik-' + id, totalAkademik);
                setText('v-saw-' + id, skorVi);
            });
        }

        // Pencarian Real-time (Live Search)
        function cariPeserta() {
            let input = document.getElementById("searchInput");
            let filter = input.value.toUpperCase();
            let tbody = document.getElementById("tableBody");
            let tr = tbody.getElementsByTagName("tr");

            for (let i = 0; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName("td")[1]; 
                if (td) {
                    let txtValue = td.textContent || td.innerText;
                    tr[i].style.display = txtValue.toUpperCase().indexOf(filter) > -1 ? "" : "none";
                }
            }
        }

        // Helper animasi buka/tutup modal
        function openModalEl(modalId, contentId) {
            document.getElementById(modalId).classList.remove('hidden');
            setTimeout(() => {
                document.getElementById(contentId).classList.remove('scale-95');
                document.getElementById(contentId).classList.add('scale-100');
            }, 10);
        }

        function closeModalEl(modalId, contentId) {
            document.getElementById(contentId).classList.remove('scale-100');
            document.getElementById(contentId).classList.add('scale-95');
            setTimeout(() => {
                document.getElementById(modalId).classList.add('hidden');
            }, 200);
        }

        // Modal Lembar Perhitungan
        function bukaModalTambahLembar() { openModalEl('modalTambahLembar', 'modalTambahLembarContent'); }
        function tutupModalTambahLembar() { closeModalEl('modalTambahLembar', 'modalTambahLembarContent'); }

        function bukaModalEditLembar(id, nama, periode) {
            document.getElementById('edit_nama_lembar').value = nama;
            document.getElementById('edit_periode_lembar').value = periode;
            document.getElementById('formEditLembar').action = '/admin/lembar/' + id;
            openModalEl('modalEditLembar', 'modalEditLembarContent');
        }
        function tutupModalEditLembar() { closeModalEl('modalEditLembar', 'modalEditLembarContent'); }

        function bukaModalHapusLembar(id, nama) {
            document.getElementById('hapus_nama_lembar').innerText = nama;
            document.getElementById('formHapusLembar').action = '/admin/lembar/' + id;
            openModalEl('modalHapusLembar', 'modalHapusLembarContent');
        }
        function tutupModalHapusLembar() { closeModalEl('modalHapusLembar', 'modalHapusLembarContent'); }

        // Modal Peserta
        function bukaModal() { openModalEl('modalTambah', 'modalContent'); }
        function tutupModal() { closeModalEl('modalTambah', 'modalContent'); }

        function bukaModalEdit(id, no_reg, nama) {
            document.getElementById('edit_no_registrasi').value = no_reg;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('formEdit').action = '/admin/edit/' + id;
            openModalEl('modalEdit', 'modalEditContent');
        }
        function tutupModalEdit() { closeModalEl('modalEdit', 'modalEditContent'); }

        function bukaModalHapus(id, nama) {
            document.getElementById('hapus_nama_peserta').innerText = nama;
            document.getElementById('formHapus').action = '/admin/hapus/' + id;
            openModalEl('modalHapus', 'modalHapusContent');
        }
        function tutupModalHapus() { closeModalEl('modalHapus', 'modalHapusContent'); }
    </script>
@endsection