@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data lapangan olahraga')

@section('actions')
    <a href="{{ route('admin.lapangan.create') }}" class="btn btn-maroon">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lapangan
    </a>
@endsection

@section('content')
    @php
        // Warna donut untuk tiap kondisi + gradien conic untuk grafik lingkaran
        $warnaKondisi = [
            'Baik' => '#2f9e6b',
            'Cukup Baik' => '#d69b30',
            'Perlu Perbaikan' => '#dc3545',
        ];

        $mulai = 0;
        $segmen = [];

        foreach ($warnaKondisi as $nama => $hex) {
            $persen = $total > 0 ? (($perKondisi[$nama] ?? 0) / $total) * 100 : 0;
            $segmen[] = $hex.' '.round($mulai, 2).'% '.round($mulai + $persen, 2).'%';
            $mulai += $persen;
        }

        $gradien = $total > 0 ? implode(', ', $segmen) : '#33262a 0% 100%';
        $nilaiMaks = $perJenis->max() ?: 1;
    @endphp

    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon is-maroon"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                <div>
                    <span class="stat-value">{{ $statistik['total'] }}</span>
                    <span class="stat-label">Total lapangan</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon is-blue"><i class="bi bi-trophy-fill"></i></div>
                <div>
                    <span class="stat-value">{{ $statistik['jenis'] }}</span>
                    <span class="stat-label">Jenis olahraga</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon is-green"><i class="bi bi-check-circle-fill"></i></div>
                <div>
                    <span class="stat-value">{{ $statistik['baik'] }}</span>
                    <span class="stat-label">Kondisi baik</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon is-red"><i class="bi bi-tools"></i></div>
                <div>
                    <span class="stat-value">{{ $statistik['perbaikan'] }}</span>
                    <span class="stat-label">Perlu perbaikan</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Distribusi per jenis --}}
        <div class="col-lg-7">
            <div class="panel h-100">
                <div class="panel-head">
                    <h2>Lapangan per jenis</h2>
                </div>
                <div class="panel-body">
                    @forelse ($perJenis as $jenis => $jumlah)
                        <div class="bar-row">
                            <span>{{ \App\Models\Lapangan::ikonUntuk($jenis) }} {{ $jenis }}</span>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ ($jumlah / $nilaiMaks) * 100 }}%"></div>
                            </div>
                            <span class="bar-value">{{ $jumlah }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada data lapangan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kondisi --}}
        <div class="col-lg-5">
            <div class="panel h-100">
                <div class="panel-head">
                    <h2>Kondisi lapangan</h2>
                </div>
                <div class="panel-body d-flex flex-wrap align-items-center justify-content-center gap-4">
                    <div class="donut" style="background: conic-gradient({{ $gradien }});">
                        <div class="donut-center">
                            <strong>{{ $total }}</strong>
                            <span>lapangan</span>
                        </div>
                    </div>

                    <div>
                        @foreach ($warnaKondisi as $nama => $hex)
                            <div class="legend-item">
                                <span class="legend-dot" style="background: {{ $hex }};"></span>
                                <span>{{ $nama }}</span>
                                <strong class="ms-auto ps-3 text-white">{{ $perKondisi[$nama] ?? 0 }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Data terbaru --}}
    <div class="panel">
        <div class="panel-head">
            <h2>Data terbaru</h2>
            <a href="{{ route('admin.lapangan.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama lapangan</th>
                        <th>Jenis</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($terbaru as $item)
                        <tr>
                            <td class="kode">{{ $item->kode }}</td>
                            <td><img class="thumb-sm" src="{{ $item->gambar_url }}" alt="{{ $item->nama_lapangan }}"></td>
                            <td>
                                <span class="cell-title">{{ $item->nama_lapangan }}</span>
                                <span class="cell-sub">{{ \Illuminate\Support\Str::limit($item->lokasi, 48) }}</span>
                            </td>
                            <td>{{ $item->jenis }}</td>
                            <td><span class="kondisi {{ $item->kondisi_class }}">{{ $item->kondisi }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
