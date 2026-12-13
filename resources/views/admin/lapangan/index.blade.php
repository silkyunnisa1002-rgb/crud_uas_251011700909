@extends('layouts.admin')

@section('title', 'Data Lapangan')
@section('subtitle', 'Kelola seluruh data lapangan olahraga')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
@endpush

@section('actions')
    <a href="{{ route('admin.lapangan.pdf') }}" class="btn btn-ghost">
        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
    </a>
    <a href="{{ route('admin.lapangan.create') }}" class="btn btn-maroon">
        <i class="bi bi-plus-lg me-1"></i> Tambah Data
    </a>
@endsection

@section('content')
    <div class="panel">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100" id="tabelLapangan">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Harga Sewa</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lapangan as $item)
                        <tr>
                            <td data-order="{{ $item->id_lapangan }}" class="kode">{{ $item->kode }}</td>
                            <td>
                                <img class="thumb-sm" src="{{ $item->gambar_url }}" alt="{{ $item->nama_lapangan }}">
                            </td>
                            <td>
                                <span class="cell-title">{{ $item->nama_lapangan }}</span>
                                <span class="cell-sub">{{ $item->jam_operasional }}</span>
                            </td>
                            <td>{{ $item->jenis }}</td>
                            <td style="min-width: 200px;">{{ $item->lokasi }}</td>
                            <td data-order="{{ $item->kondisi }}">
                                <span class="kondisi {{ $item->kondisi_class }}">{{ $item->kondisi }}</span>
                            </td>
                            <td data-order="{{ $item->harga_sewa }}" class="text-nowrap">{{ $item->harga_format }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.lapangan.show', $item) }}" class="btn-icon is-view"
                                   title="Lihat detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.lapangan.edit', $item) }}" class="btn-icon is-edit"
                                   title="Edit"><i class="bi bi-pencil-square"></i></a>
                                <button type="button" class="btn-icon is-delete" title="Hapus"
                                        data-hapus
                                        data-url="{{ route('admin.lapangan.destroy', $item) }}"
                                        data-nama="{{ $item->nama_lapangan }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.lapangan._modal-hapus')
@endsection
