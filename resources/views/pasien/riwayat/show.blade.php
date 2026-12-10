<x-layouts.app title="Detail Pemeriksaan Poli">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Detail Hasil Pemeriksaan
        </h2>
    </div>

    @php
        $jadwal = $daftarPoli->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $subtotalObat = $periksa->detailPeriksas->sum(fn($detail) => $detail->obat?->harga ?? 0);
        $biayaJasa = max(0, $periksa->biaya_periksa - $subtotalObat);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Informasi Pendaftaran & Catatan Dokter --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
                <div class="card-body p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-notes-medical text-blue-600"></i>
                        Informasi Pendaftaran & Pemeriksaan
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-slate-400 block">Poli</span>
                            <span class="font-semibold text-slate-800">{{ $dokter?->poli?->nama_poli ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Dokter</span>
                            <span class="font-semibold text-slate-800">{{ $dokter?->nama ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Jadwal</span>
                            <span class="font-semibold text-slate-800">
                                {{ $jadwal?->hari ?? '-' }},
                                {{ $jadwal?->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '-' }} -
                                {{ $jadwal?->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '-' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Nomor Antrian</span>
                            <span class="font-semibold text-slate-800">{{ $daftarPoli->no_antrian }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Tanggal Daftar</span>
                            <span class="font-semibold text-slate-800">
                                {{ $daftarPoli->created_at?->format('d/m/Y') ?? '-' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Tanggal Periksa</span>
                            <span class="font-semibold text-slate-800">
                                {{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}
                            </span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-slate-400 block">Keluhan</span>
                            <span class="text-slate-700">{{ $daftarPoli->keluhan ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Catatan Dokter --}}
            <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
                <div class="card-body p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-3 flex items-center gap-2">
                        <i class="fas fa-stethoscope text-indigo-600"></i>
                        Catatan Dokter
                    </h3>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-sm whitespace-pre-line">
                        {{ $periksa->catatan ?: 'Tidak ada catatan dokter.' }}
                    </div>
                </div>
            </div>

            {{-- Daftar Obat --}}
            <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
                <div class="card-body p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-pills text-emerald-600"></i>
                        Daftar Obat
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Nama Obat</th>
                                    <th class="px-4 py-3">Kemasan</th>
                                    <th class="px-4 py-3 text-right">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($periksa->detailPeriksas as $detail)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-500">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-800">
                                            {{ $detail->obat?->nama_obat ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-slate-600">
                                            {{ $detail->obat?->kemasan ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-slate-700 font-medium">
                                            Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-8 text-slate-400 text-sm">
                                            Tidak ada obat yang diresepkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Total Biaya --}}
        <div>
            <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 sticky top-24">
                <div class="card-body p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-receipt text-amber-600"></i>
                        Rincian Biaya
                    </h3>

                    <div class="space-y-3 text-sm border-b border-slate-200 pb-4 mb-4">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Biaya Jasa Periksa</span>
                            <span class="font-medium text-slate-800">
                                Rp {{ number_format($biayaJasa, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Total Harga Obat</span>
                            <span class="font-medium text-slate-800">
                                Rp {{ number_format($subtotalObat, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-base font-bold text-slate-800">Total Biaya</span>
                        <span class="text-xl font-bold text-blue-600">
                            Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('pasien.riwayat.index') }}"
                            class="btn w-full bg-slate-100 hover:bg-slate-200 text-slate-700 border-none rounded-lg">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-layouts.app>
