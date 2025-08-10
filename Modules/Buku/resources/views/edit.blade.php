{{-- resources/views/buku/edit.blade.php --}}
<x-buku::layouts.master>
    @section('content')
    {{-- Header --}}
    <div class="main-content-header">
        <a href="{{ route('buku.index') }}" class="back-link">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke daftar buku
        </a>
        <h1>Edit Buku</h1>
    </div>

    {{-- Form Edit Buku --}}
    <div class="add-book-form-container">
        <form method="POST" action="{{ route('buku.update', $buku->id_buku) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul Buku --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Buku</label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror"
                    id="judul" name="judul"
                    placeholder="Masukan Judul Buku"
                    value="{{ old('judul', $buku->judul) }}" required>
                @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Penulis --}}
            <div class="mb-3">
                <label for="pengarang" class="form-label">Penulis</label>
                <input type="text" class="form-control @error('pengarang') is-invalid @enderror"
                    id="pengarang" name="pengarang"
                    placeholder="Masukan Nama Penulis"
                    value="{{ old('pengarang', $buku->pengarang) }}" required>
                @error('pengarang')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tahun Terbit & Stok --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="thn_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" class="form-control @error('thn_terbit') is-invalid @enderror"
                        id="thn_terbit" name="thn_terbit"
                        placeholder="Masukan Tahun Terbit"
                        value="{{ old('thn_terbit', $buku->thn_terbit) }}" required>
                    @error('thn_terbit')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="stok" class="form-label">Jumlah Stok</label>
                    <input type="number" class="form-control @error('stok') is-invalid @enderror"
                        id="stok" name="stok"
                        placeholder="Masukan Jumlah Stok"
                        value="{{ old('stok', $buku->stok) }}" required>
                    @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Lokasi Rak & Kategori --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                    <select class="form-select @error('lokasi_rak') is-invalid @enderror"
                        id="lokasi_rak" name="lokasi_rak" required>
                        <option value="">Pilih Lokasi</option>
                        <option value="A1" {{ old('lokasi_rak', $buku->lokasi_rak) == 'A1' ? 'selected' : '' }}>A1</option>
                        <option value="B1" {{ old('lokasi_rak', $buku->lokasi_rak) == 'B1' ? 'selected' : '' }}>B1</option>
                        <option value="C1" {{ old('lokasi_rak', $buku->lokasi_rak) == 'C1' ? 'selected' : '' }}>C1</option>
                    </select>
                    @error('lokasi_rak')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select class="form-select @error('kategori') is-invalid @enderror"
                        id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Fiksi" {{ old('kategori', $buku->kategori) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                        <option value="Non-Fiksi" {{ old('kategori', $buku->kategori) == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                        <option value="Subjek" {{ old('kategori', $buku->kategori) == 'Subjek' ? 'selected' : '' }}>Subjek</option>
                    </select>
                    @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Upload Cover Buku --}}
            <div class="form-group image-upload-group">
                <label>Cover Buku</label>
                <div id="upload-area" class="upload-area">
                    <div id="upload-content" style="{{ $buku->cover_buku ? 'display:none;' : '' }}">
                        <i class="bi bi-cloud-upload"></i>
                        <p>Klik untuk upload atau drag & drop gambar disini</p>
                    </div>

                    @if($buku->cover_buku)
                    <img id="image-preview"
                        src="{{ asset('storage/' . $buku->cover_buku) }}"
                        alt="Preview Cover"
                        style="display:block; width:100%; height:100%; object-fit:cover;">
                    @else
                    <img id="image-preview"
                        src="#"
                        alt="Preview Cover"
                        style="display:none; width:100%; height:100%; object-fit:cover;">
                    @endif
                </div>

                <input type="file" id="file-input" name="cover_buku" style="display: none;" accept="image/*">
                @error('cover_buku')
                <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>


            {{-- Tombol Aksi --}}
            <div class="form-actions">
                <a href="{{ route('buku.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-save">Update</button>
            </div>
        </form>
    </div>

    @endsection

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('upload-area');
            const fileInput = document.getElementById('file-input');
            const imagePreview = document.getElementById('image-preview');
            const uploadContent = document.getElementById('upload-content');

            if (uploadArea && fileInput && imagePreview && uploadContent) {
                uploadArea.addEventListener('click', () => fileInput.click());

                fileInput.addEventListener('change', () => {
                    const file = fileInput.files[0];
                    if (file) handleFile(file);
                });

                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.classList.add('dragging');
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('dragging');
                });

                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragging');
                    const file = e.dataTransfer.files[0];
                    if (file) {
                        fileInput.files = e.dataTransfer.files;
                        handleFile(file);
                    }
                });
            }

            function handleFile(file) {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block';
                        uploadContent.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                } else {
                    alert('File yang dipilih harus berupa gambar!');
                }
            }
        });
    </script>
    @endpush
</x-buku::layouts.master>