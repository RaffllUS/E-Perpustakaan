<x-buku::layouts.master>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Form Edit Buku</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('buku.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="judul_buku" class="form-label">Judul Buku</label>
                            <input type="text" class="form-control @error('judul_buku') is-invalid @enderror" id="judul_buku" name="judul_buku" value="{{ old('judul_buku', $book->judul_buku) }}" required>
                            @error('judul_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="penulis" class="form-label">Penulis</label>
                            <input type="text" class="form-control @error('penulis') is-invalid @enderror" id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}" required>
                            @error('penulis')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                                <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" required>
                                @error('tahun_terbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jumlah_stok" class="form-label">Jumlah Stok</label>
                                <input type="number" class="form-control @error('jumlah_stok') is-invalid @enderror" id="jumlah_stok" name="jumlah_stok" value="{{ old('jumlah_stok', $book->jumlah_stok) }}" required>
                                @error('jumlah_stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                                {{-- UBAHAN DIMULAI DI SINI --}}
                                <select class="form-select @error('lokasi_rak') is-invalid @enderror" id="lokasi_rak" name="lokasi_rak" required>
                                    <option value="A1" {{ old('lokasi_rak', $book->lokasi_rak) == 'A1' ? 'selected' : '' }}>A1</option>
                                    <option value="B1" {{ old('lokasi_rak', $book->lokasi_rak) == 'B1' ? 'selected' : '' }}>B1</option>
                                    <option value="C1" {{ old('lokasi_rak', $book->lokasi_rak) == 'C1' ? 'selected' : '' }}>C1</option>
                                </select>
                                @error('lokasi_rak')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                {{-- UBAHAN DIMULAI DI SINI --}}
                                <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                    <option value="Fiksi" {{ old('kategori', $book->kategori) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                                    <option value="Non-Fiksi" {{ old('kategori', $book->kategori) == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                                    <option value="Subject" {{ old('kategori', $book->kategori) == 'Subject' ? 'selected' : '' }}>Subject</option>
                                </select>
                                @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="cover_buku" class="form-label">Cover Buku (Opsional: Ganti Cover)</label>
                            <input class="form-control @error('cover_buku') is-invalid @enderror" type="file" id="cover_buku" name="cover_buku">
                            @error('cover_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($book->cover_buku)
                            <div class="mt-2">
                                <small>Cover saat ini:</small><br>
                                <img src="{{ asset('storage/covers/' . $book->cover_buku) }}" alt="Cover Buku" width="100">
                            </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Update Buku</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-buku::layouts.master>