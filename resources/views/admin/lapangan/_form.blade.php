{{--
    Form bersama untuk tambah & edit.
    Variabel: $lapangan, $daftarJenis, $daftarKondisi, $tombol
--}}
@if ($errors->any())
    <div class="alert-flash is-error mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Data belum bisa disimpan.</strong> Periksa kembali isian berikut:
            <ul class="mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="row g-4">
    {{-- ================= Kolom kiri: isian ================= --}}
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head">
                <h2>Informasi lapangan</h2>
            </div>

            <div class="panel-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nama_lapangan" class="form-label required">Nama lapangan</label>
                        <input type="text" id="nama_lapangan" name="nama_lapangan"
                               class="form-control @error('nama_lapangan') is-invalid @enderror"
                               value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}"
                               placeholder="Contoh: Futsal Court A">
                        @error('nama_lapangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jenis" class="form-label required">Jenis</label>
                        <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                            <option value="">-- Pilih jenis --</option>
                            @foreach ($daftarJenis as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis', $lapangan->jenis) === $jenis)>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kondisi" class="form-label required">Kondisi</label>
                        <select id="kondisi" name="kondisi" class="form-select @error('kondisi') is-invalid @enderror">
                            <option value="">-- Pilih kondisi --</option>
                            @foreach ($daftarKondisi as $kondisi)
                                <option value="{{ $kondisi }}" @selected(old('kondisi', $lapangan->kondisi) === $kondisi)>
                                    {{ $kondisi }}
                                </option>
                            @endforeach
                        </select>
                        @error('kondisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="lokasi" class="form-label required">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi"
                               class="form-control @error('lokasi') is-invalid @enderror"
                               value="{{ old('lokasi', $lapangan->lokasi) }}"
                               placeholder="Alamat lengkap lapangan">
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="harga_sewa" class="form-label required">Harga sewa per jam</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="harga_sewa" name="harga_sewa" min="0" step="1000"
                                   class="form-control @error('harga_sewa') is-invalid @enderror"
                                   value="{{ old('harga_sewa', $lapangan->harga_sewa ?? 0) }}">
                            @error('harga_sewa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="jam_operasional" class="form-label required">Jam operasional</label>
                        <input type="text" id="jam_operasional" name="jam_operasional"
                               class="form-control @error('jam_operasional') is-invalid @enderror"
                               value="{{ old('jam_operasional', $lapangan->jam_operasional ?? '06.00 - 22.00') }}"
                               placeholder="06.00 - 22.00">
                        @error('jam_operasional')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="fasilitas" class="form-label">Fasilitas</label>
                        <input type="text" id="fasilitas" name="fasilitas"
                               class="form-control @error('fasilitas') is-invalid @enderror"
                               value="{{ old('fasilitas', $lapangan->fasilitas) }}"
                               placeholder="Pisahkan dengan koma, contoh: Toilet, Ruang ganti, Parkir">
                        @error('fasilitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Ceritakan singkat tentang lapangan ini...">{{ old('deskripsi', $lapangan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= Kolom kanan: gambar ================= --}}
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-head">
                <h2>Gambar</h2>
            </div>

            <div class="panel-body">
                <div class="upload-box mb-3 @error('gambar') has-error @enderror">
                    <img id="previewGambar" src="{{ $lapangan->exists ? $lapangan->gambar_url : '' }}"
                         alt="Pratinjau gambar" @class(['d-none' => ! $lapangan->exists])>

                    <div class="upload-empty @if ($lapangan->exists) d-none @endif" id="previewKosong">
                        <i class="bi bi-image"></i>
                        <span>Belum ada gambar dipilih</span>
                    </div>
                </div>

                <label for="gambar" class="form-label @if (! $lapangan->exists) required @endif">
                    {{ $lapangan->exists ? 'Ganti gambar (opsional)' : 'Unggah gambar' }}
                </label>
                <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
                       class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>

                <hr class="my-4" style="border-color: var(--line);">

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-maroon btn-lg">
                        <i class="bi bi-check2-circle me-1"></i> {{ $tombol }}
                    </button>
                    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </div>
        </div>
    </div>
</div>
