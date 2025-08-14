<x-buku::layouts.master>
    @section('content')
    <div class="d-flex" id="wrapper">
        <div id="page-content-wrapper">

            <div class="main-content-header">
                <a href="{{ route('buku.index') }}" class="back-link">
                    <i class="bi bi-arrow-left me-2"></i> Back to book list
                </a>
                <h1>Add Book</h1>
            </div>

            <!-- FORM -->
            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="add-book-form-container">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="judul">Judul Buku</label>
                        <input type="text" name="judul" id="judul" placeholder="Masukkan Judul Buku" value="{{ old('judul') }}" class="form-control">
                        @error('judul')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="pengarang">Penulis</label>
                        <input type="text" name="pengarang" id="pengarang" placeholder="Masukkan Nama Penulis" value="{{ old('pengarang') }}" class="form-control">
                        @error('pengarang')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="thn_terbit">Tahun Terbit</label>
                        <input type="number" name="thn_terbit" id="thn_terbit" placeholder="Masukkan Tahun Terbit" value="{{ old('thn_terbit') }}" class="form-control" min="1900" max="{{ date('Y') }}">
                        @error('thn_terbit')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" id="stok" placeholder="Masukkan Jumlah Stok" value="{{ old('stok') }}" class="form-control" min="0">
                        @error('stok')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lokasi_rak">Lokasi Rak</label>
                        <select name="lokasi_rak" id="lokasi_rak" class="form-select">
                            <option value="">Pilih Lokasi Rak</option>
                            <option value="A1" {{ old('lokasi_rak') == 'A1' ? 'selected' : '' }}>A1</option>
                            <option value="B1" {{ old('lokasi_rak') == 'B1' ? 'selected' : '' }}>B1</option>
                            <option value="C1" {{ old('lokasi_rak') == 'C1' ? 'selected' : '' }}>C1</option>
                        </select>
                        @error('lokasi_rak')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori Buku</label>
                        <select name="kategori" id="kategori" class="form-select">
                            <option value="">Pilih Kategori Buku</option>
                            <option value="Fiksi" {{ old('kategori') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                            <option value="Non-Fiksi" {{ old('kategori') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                            <option value="Subjek" {{ old('kategori') == 'Subjek' ? 'selected' : '' }}>Subjek</option>
                        </select>
                        @error('kategori')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Upload Cover Buku -->
                <div class="form-group image-upload-group">
                    <label>Cover Buku</label>
                    <input type="file" id="cover_buku" name="cover_buku" accept="image/*" hidden>
                    
                    <div class="upload-area" id="uploadArea">
                        <i class="bi bi-cloud-upload"></i>
                        <p>Klik untuk upload atau drag & drop cover disini</p>
                    </div>
                    @error('cover_buku')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Tombol -->
                <div class="form-actions mt-3">
                    <a href="{{ route('buku.index') }}" class="btn btn-cancel">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-save">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endsection

    @push('styles')
    <style>
        .upload-area {
            border: 2px dashed #ccc;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s, background-color 0.3s;
        }
        .upload-area.dragover {
            border-color: #007bff;
            background-color: #f0f8ff;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('cover_buku');

            uploadArea.addEventListener('click', () => fileInput.click());

            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                fileInput.files = e.dataTransfer.files;
                updateFileName();
            });

            fileInput.addEventListener('change', updateFileName);

            function updateFileName() {
                if (fileInput.files.length > 0) {
                    uploadArea.querySelector('p').textContent = fileInput.files[0].name;
                }
            }
        });
    </script>
    @endpush
</x-buku::layouts.master>
