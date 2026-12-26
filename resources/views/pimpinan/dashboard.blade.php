@extends('layouts.app')

@section('title', 'Dasbor Eksekutif - Pimpinan BLKI')

@section('styles')
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }

            .print-shadow-none {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-slate-50 flex flex-col font-sans text-slate-800">

        <!-- Bilah Navigasi Atas (Top Navbar) -->
        <nav
            class="bg-[#182235] text-white px-6 py-4 flex justify-between items-center shadow-md sticky top-0 z-20 no-print">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-inner overflow-hidden">
                    <img src="{{ asset('logo-blki.png') }}"
                        onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='{{ asset('logo-blki_2.png') }}';}else{this.onerror=null;}"
                        class="w-7 h-7 object-contain" alt="Logo Kaltim">
                </div>
                <div>
                    <h2 class="font-bold text-lg leading-tight tracking-wide flex items-center gap-2">
                        PIMPINAN <span
                            class="bg-blue-500/25 border border-blue-400/30 text-[10px] px-2 py-0.5 rounded text-blue-200 font-medium">Laporan
                            Eksekutif</span>
                    </h2>
                    <p class="text-xs text-slate-300/80 font-medium">UPTD BLKI Bontang</p>
                </div>
            </div>

            <a href="{{ url('/logout') }}"
                class="flex items-center justify-center gap-2 border border-slate-600 hover:bg-slate-700 text-slate-100 px-5 py-2 rounded-xl transition-all text-sm font-medium shadow-sm">
                Keluar Sistem <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </a>
        </nav>

        <!-- Konten Utama -->
        <main class="flex-grow p-6 md:p-8 max-w-6xl mx-auto w-full">

            <!-- Kop Laporan Khusus Saat Dicetak -->
            <div class="hidden print:block text-center border-b-2 border-slate-800 pb-4 mb-6">
                <h1 class="text-xl font-bold uppercase tracking-wide">Pemerintah Provinsi Kalimantan Timur</h1>
                <h2 class="text-lg font-extrabold uppercase">UPTD Balai Latihan Kerja Industri (BLKI) Bontang</h2>
                <p class="text-xs text-slate-600 mt-1">
                    Laporan Keputusan Perangkingan Lulusan Terbaik (Metode SAW)
                    @if(isset($lembarAktif))
                        — <strong>{{ $lembarAktif->nama_lembar }}</strong>
                        @if($lembarAktif->periode) ({{ $lembarAktif->periode }}) @endif
                    @endif
                </p>
            </div>

            <!-- Tajuk Halaman & Tombol Cetak -->
            <header class="flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Laporan Perangkingan Lulusan</h1>
                    <p class="text-slate-500 text-sm mt-1 font-medium">
                        Hasil kalkulasi akhir SPK Metode SAW (Bobot: 30% Aspek Sikap &amp; 70% Aspek Akademik).
                    </p>
                </div>

                <button type="button" onclick="window.print()"
                    class="no-print px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold text-sm flex items-center gap-2 shadow-md shadow-indigo-500/20 transition-all cursor-pointer">
                    <i class="fa-solid fa-print"></i> Cetak Dokumen Rekap
                </button>
            </header>

            <!-- Pilihan Lembar Perhitungan / Kejuruan (Disembunyikan saat Print) -->
            @if(isset($lembars) && $lembars->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-6 no-print">
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fa-solid fa-layer-group text-indigo-600"></i>
                        <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Pilih Kejuruan / Lembar
                            Perhitungan</span>
                    </div>
                    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                        @foreach($lembars as $lembar)
                            @php $isAktif = $lembarAktif && $lembarAktif->id === $lembar->id; @endphp
                            <a href="{{ url('/pimpinan/dashboard?lembar=' . $lembar->id) }}"
                                class="shrink-0 px-4 py-2.5 rounded-xl border text-sm font-semibold transition-all flex items-center gap-2 {{ $isAktif ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-800' }}">
                                <i class="fa-solid {{ $isAktif ? 'fa-folder-open' : 'fa-folder' }} text-xs"></i>
                                <div class="leading-tight">
                                    <span class="block">{{ $lembar->nama_lembar }}</span>
                                    @if($lembar->periode)
                                        <span
                                            class="text-[10px] font-normal {{ $isAktif ? 'text-indigo-100' : 'text-slate-400' }}">{{ $lembar->periode }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Panel Ringkasan Statistik (Widget) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex items-center gap-5 relative overflow-hidden print-shadow-none">
                    <div class="w-1.5 h-12 bg-indigo-500 absolute left-0 rounded-r-md"></div>
                    <div
                        class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">
                            Total Lulusan Dinilai {{ isset($lembarAktif) ? '(' . $lembarAktif->nama_lembar . ')' : '' }}
                        </p>
                        <p class="text-2xl font-black text-slate-800">
                            {{ isset($pesertas) ? $pesertas->count() : 0 }}
                            <span class="text-sm font-medium text-slate-400">Orang</span>
                        </p>
                    </div>
                </div>

                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex items-center gap-5 relative overflow-hidden print-shadow-none">
                    <div class="w-1.5 h-12 bg-amber-400 absolute left-0 rounded-r-md"></div>
                    <div
                        class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Lulusan Terbaik
                            (Rank 1)</p>
                        @if(isset($peringkatSatu) && $peringkatSatu->skor_akhir > 0)
                            <p class="text-lg font-black text-slate-800 leading-tight uppercase">{{ $peringkatSatu->nama }}</p>
                            <p
                                class="text-[11px] font-semibold text-amber-600 mt-0.5 bg-amber-50 inline-block px-2 py-0.5 rounded">
                                Skor Akhir (V<sub>i</sub>): {{ number_format($peringkatSatu->skor_akhir, 4) }}
                            </p>
                        @else
                            <p class="text-lg font-black text-slate-800 leading-tight">Belum Ada Data</p>
                            <p
                                class="text-[11px] font-semibold text-amber-600 mt-0.5 bg-amber-50 inline-block px-2 py-0.5 rounded">
                                Skor Akhir (V<sub>i</sub>): 0.0000
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabel Daftar Peringkat Peserta Pelatihan -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden print-shadow-none">
                <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-wrap justify-between items-center gap-2">
                    <h3 class="font-bold text-slate-800">
                        Daftar Peringkat Peserta Pelatihan
                        @if(isset($lembarAktif))
                            — <span class="text-indigo-600">{{ $lembarAktif->nama_lembar }}</span>
                        @endif
                    </h3>
                    @if(isset($lembarAktif) && $lembarAktif->periode)
                        <span
                            class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">{{ $lembarAktif->periode }}</span>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-slate-500 bg-slate-100/50 border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-4 text-center w-20 font-semibold">Rank</th>
                                <th class="px-5 py-4 font-semibold">Profil Lulusan</th>
                                <th class="px-5 py-4 text-center font-semibold text-blue-700">Total Sikap (SAW)<br><span
                                        class="text-[10px] font-normal text-slate-400">Bobot 30%</span></th>
                                <th class="px-5 py-4 text-center font-semibold text-purple-700">Total Akademik
                                    (SAW)<br><span class="text-[10px] font-normal text-slate-400">Bobot 70%</span></th>
                                <th class="px-5 py-4 text-center font-bold text-indigo-600 bg-indigo-50/40">Skor Akhir
                                    (V<sub>i</sub>)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @if(isset($pesertas) && $pesertas->count() > 0)
                                @foreach($pesertas as $index => $peserta)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <!-- Rank dengan Medali untuk 3 Besar -->
                                        <td class="px-5 py-4 text-center">
                                            @if($index === 0)
                                                <span
                                                    class="w-8 h-8 rounded-full bg-amber-100 text-amber-500 inline-flex items-center justify-center shadow-sm"
                                                    title="Peringkat 1">
                                                    <i class="fa-solid fa-trophy text-sm"></i>
                                                </span>
                                            @elseif($index === 1)
                                                <span
                                                    class="w-8 h-8 rounded-full bg-slate-200 text-slate-600 inline-flex items-center justify-center shadow-sm"
                                                    title="Peringkat 2">
                                                    <i class="fa-solid fa-medal text-sm"></i>
                                                </span>
                                            @elseif($index === 2)
                                                <span
                                                    class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 inline-flex items-center justify-center shadow-sm"
                                                    title="Peringkat 3">
                                                    <i class="fa-solid fa-medal text-sm"></i>
                                                </span>
                                            @else
                                                <span class="font-bold text-slate-400">{{ $index + 1 }}</span>
                                            @endif
                                        </td>

                                        <!-- Profil Lulusan -->
                                        <td class="px-5 py-4">
                                            <p class="font-bold text-slate-800 text-xs uppercase">{{ $peserta->nama }}</p>
                                            <p class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1">
                                                <i class="fa-regular fa-id-card text-[10px]"></i> {{ $peserta->no_registrasi }}
                                            </p>
                                        </td>

                                        <!-- Total Sikap (SAW) -->
                                        <td class="px-5 py-4 text-center font-bold text-blue-700 text-xs">
                                            {{ number_format($peserta->total_sikap ?? 0, 4) }}
                                        </td>

                                        <!-- Total Akademik (SAW) -->
                                        <td class="px-5 py-4 text-center font-bold text-purple-700 text-xs">
                                            {{ number_format($peserta->total_akademik ?? 0, 4) }}
                                        </td>

                                        <!-- Skor Akhir SAW (Vi) -->
                                        <td class="px-5 py-4 text-center font-black text-indigo-600 bg-indigo-50/20 text-base">
                                            {{ number_format($peserta->skor_akhir ?? 0, 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="py-16 text-center text-slate-500 bg-slate-50/50">
                                        <div class="flex flex-col items-center justify-center">
                                            <div
                                                class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mb-3">
                                                <i class="fa-solid fa-clipboard-list"></i>
                                            </div>
                                            <p class="font-bold text-slate-700 text-base">Belum Ada Laporan Penilaian</p>
                                            <p class="text-xs text-slate-400 mt-1">Data peringkat untuk kejuruan ini akan tampil
                                                otomatis setelah Admin menyimpan hasil kalkulasi SAW.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Area Tanda Tangan Khusus Saat Dicetak -->
            <div class="hidden print:flex justify-end mt-12">
                <div class="text-center w-64">
                    <p class="text-xs text-slate-700">Bontang, {{ date('d F Y') }}</p>
                    <p class="text-xs font-bold text-slate-800 mt-1">Kepala UPTD BLKI Bontang</p>
                    <div class="h-20"></div>
                    <p class="text-xs font-bold text-slate-800 border-t border-slate-800 pt-1">
                        PLT Suryani S.Sos</p>
                </div>
            </div>
        </main>
    </div>
@endsection