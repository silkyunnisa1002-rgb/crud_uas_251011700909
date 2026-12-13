<article class="l-card">
    <a href="{{ route('lapangan.show', $item) }}" class="l-thumb">
        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_lapangan }}" loading="lazy">
        <span class="badge-jenis">{{ $item->ikon }} {{ $item->jenis }}</span>
        <span class="kondisi {{ $item->kondisi_class }}">{{ $item->kondisi }}</span>
    </a>

    <div class="l-body">
        <h3 class="l-title">
            <a href="{{ route('lapangan.show', $item) }}">{{ $item->nama_lapangan }}</a>
        </h3>

        <div class="l-meta">
            <i class="bi bi-geo-alt-fill"></i>
            <span>{{ $item->lokasi }}</span>
        </div>
        <div class="l-meta">
            <i class="bi bi-clock-fill"></i>
            <span>{{ $item->jam_operasional }}</span>
        </div>

        <div class="l-foot">
            <div class="l-price">{{ $item->harga_format }} <small>/ jam</small></div>
            <a class="l-link" href="{{ route('lapangan.show', $item) }}">
                Lihat detail <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</article>
