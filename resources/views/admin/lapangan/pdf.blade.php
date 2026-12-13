<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Lapangan</title>
    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            width: 100%;
            padding-bottom: 10px;
            border-bottom: 3px solid #8c1d2f;
        }

        .header td {
            vertical-align: middle;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            color: #8c1d2f;
            letter-spacing: 1px;
        }

        .subtitle {
            margin-top: 3px;
            color: #666;
        }

        .meta {
            margin: 12px 0;
            color: #444;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            padding: 7px 6px;
            border: 1px solid #5e1220;
            background: #8c1d2f;
            color: #fff;
            font-size: 9px;
            text-align: left;
            text-transform: uppercase;
        }

        table.data td {
            padding: 6px;
            border: 1px solid #cfcfcf;
            vertical-align: middle;
        }

        table.data tr.zebra td {
            background: #f7f2f3;
        }

        .center {
            text-align: center;
        }

        .thumb {
            width: 70px;
            height: 46px;
        }

        .nama {
            font-weight: bold;
        }

        .footer {
            margin-top: 14px;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="title">LAPORAN DATA LAPANGAN OLAHRAGA</div>
                <div class="subtitle">Arena Maroon &middot; Tangerang Selatan</div>
            </td>
            <td style="text-align: right; color: #666;">
                Dicetak: {{ $tanggalCetak }}<br>
                Oleh: {{ auth()->user()->name }}
            </td>
        </tr>
    </table>

    <div class="meta">
        Total data: <strong>{{ $lapangan->count() }}</strong> lapangan
        &nbsp;|&nbsp; Kondisi baik: <strong>{{ $lapangan->where('kondisi', 'Baik')->count() }}</strong>
        &nbsp;|&nbsp; Perlu perbaikan: <strong>{{ $lapangan->where('kondisi', 'Perlu Perbaikan')->count() }}</strong>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 24px;">No</th>
                <th style="width: 48px;">ID</th>
                <th style="width: 78px;">Gambar</th>
                <th>Nama Lapangan</th>
                <th style="width: 62px;">Jenis</th>
                <th>Lokasi</th>
                <th style="width: 70px;">Kondisi</th>
                <th style="width: 70px;">Harga Sewa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($lapangan as $item)
                <tr @class(['zebra' => $loop->even])>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>
                        @if ($item->gambar && file_exists(public_path('uploads/'.$item->gambar)))
                            <img class="thumb" src="{{ public_path('uploads/'.$item->gambar) }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td class="nama">{{ $item->nama_lapangan }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kondisi }}</td>
                    <td>{{ $item->harga_format }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Belum ada data lapangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh sistem Arena Maroon.
    </div>
</body>
</html>
