@extends('layouts.admin')

@section('title', 'Detail Lapangan')
@section('subtitle', $lapangan->kode.' - '.$lapangan->nama_lapangan)

@section('actions')
    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-ghost">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <a href="{{ route('admin.lapangan.edit', $lapangan) }}" class="btn btn-maroon">
        <i class="bi bi-pencil-square me-1"></i> Edit
    </a>
    <button type="button" class="btn btn-danger-maroon" data-hapus
            data-url="{{ route('admin.lapangan.destroy', $lapangan) }}"
            data-nama="{{ $lapangan->nama_lapangan }}">
        <i class="bi bi-trash3 me-1"></i> Hapus
    </button>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="detail-image">
                <img src="{{ $lapangan->gambar_url }}" alt="{{ $lapangan->nama_lapangan }}">
            </div>
        </div>

        <div class="col-lg-7">
            <div class="panel">
                <div class="panel-body">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge-jenis">{{ $lapangan->ikon }} {{ $lapangan->jenis }}</span>
                        <span class="kondisi {{ $lapangan->kondisi_class }}">{{ $lapangan->kondisi }}</span>
                    </div>

                    <h2 class="detail-title mt-2">{{ $lapangan->nama_lapangan }}</h2>

                    <dl class="info-list mb-0">
                        <div class="info-row">
                            <dt>ID Lapangan</dt>
                            <dd class="kode">{{ $lapangan->kode }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Jenis</dt>
                            <dd>{{ $lapangan->jenis }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Lokasi</dt>
                            <dd>{{ $lapangan->lokasi }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Kondisi</dt>
                            <dd>{{ $lapangan->kondisi }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Harga sewa</dt>
                            <dd>{{ $lapangan->harga_format }} / jam</dd>
                        </div>
                        <div class="info-row">
                            <dt>Jam operasional</dt>
                            <dd>{{ $lapangan->jam_operasional }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Fasilitas</dt>
                            <dd>{{ $lapangan->fasilitas ?: '-' }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Deskripsi</dt>
                            <dd style="max-width: 70%;">{{ $lapangan->deskripsi ?: '-' }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Terakhir diperbarui</dt>
                            <dd>{{ $lapangan->updated_at?->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    @include('admin.lapangan._modal-hapus')
@endsection
