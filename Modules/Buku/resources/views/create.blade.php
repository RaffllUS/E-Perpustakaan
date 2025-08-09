<x-buku::layouts.master>
    @section('content')
    <div class="d-flex" id="wrapper">
        <div id="page-content-wrapper">
            <div class="main-content-header">
                <a href="{{ route('buku.index')}}" class="back-link">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke daftar buku
                </a>
                <h1>Tambah Buku</h1>
            </div>

            <div class="add-book-form-container">
                <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="judul_buku">Judul Buku</label>
                            <input type="text" id="judul_buku" name="judul_buku" placeholder="Masukan Judul Buku" value="{{ old('judul_buku') }}">
                            @error('judul_buku')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="penulis">Penulis</label>
                            <input type="text" id="penulis" name="penulis" placeholder="Masukan Nama Penulis" value="{{ old('penulis') }}">
                             @error('penulis')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="tahun_terbit">Tahun Terbit</label>
                            <input type="number" id="tahun_terbit" name="tahun_terbit" placeholder="Masukan Tahun Terbit" value="{{ old('tahun_terbit') }}">
                            @error('tahun_terbit')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="jumlah_stok">Jumlah Stok</label>
                            <input type="number" id="jumlah_stok" name="jumlah_stok" placeholder="Masukan Jumlah Stok" value="{{ old('jumlah_stok') }}">
                            @error('jumlah_stok')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="lokasi_rak">Lokasi Rak</label>
                            <select id="lokasi_rak" name="lokasi_rak">
                                <option value="">Pilih Lokasi</option>
                                <option value="A1" {{ old('lokasi_rak') == 'A1' ? 'selected' : '' }}>A1</option>
                                <option value="B1" {{ old('lokasi_rak') == 'B1' ? 'selected' : '' }}>B1</option>
                                <option value="C1" {{ old('lokasi_rak') == 'C1' ? 'selected' : '' }}>C1</option>
                            </select>
                             @error('lokasi_rak')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="kategori">Kategori Buku</label>
                            <select id="kategori" name="kategori">
                                <option value="">Pilih Kategori</option>
                                <option value="Fiksi" {{ old('kategori') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                                <option value="Non-Fiksi" {{ old('kategori') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                                <option value="Subjek" {{ old('kategori') == 'Subjek' ? 'selected' : '' }}>Subjek</option>
                            </select>
                             @error('kategori')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group image-upload-group">
                            <label>Cover Buku</label>
                            <div id="upload-area" class="upload-area">
                                <div id="upload-content">
                                    <i class="bi bi-cloud-upload"></i>
                                    <p>Klik untuk upload atau drag & drop gambar disini</p>
                                </div>
                                <img id="image-preview" src="#" alt="Preview Cover" style=" display:none; width:100%; height:100%; object-fit:cover; align-items: center;">
                        </div>
                            <input type="file" id="file-input" name="cover_buku" style="display: none;" accept="image/*">
                            @error('cover_buku')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('buku.index') }}" class="btn btn-cancel">
                                <i class="bi bi-x-lg"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endsection

    @push('scripts')
    <script>
    // Ambil elemen dari HTML berdasarkan ID
    const uploadArea = document.getElementById('upload-area');
    const fileInput = document.getElementById('file-input');
    const imagePreview = document.getElementById('image-preview');
    const uploadContent = document.getElementById('upload-content');

    // Pastikan elemen ditemukan sebelum menambahkan event listener
    if (uploadArea && fileInput) {
        
        // Membuat "jembatan": Saat area abu-abu diklik, picu klik pada input file
        uploadArea.addEventListener('click', () => {
            fileInput.click(); 
        });

        // Event listener lainnya untuk menangani file setelah dipilih
        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];
            if (file) {
                handleFile(file);
            }
        });
        
        // Event listener untuk drag and drop (opsional tapi bagus)
        uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); });
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            const file = e.dataTransfer.files[0];
            if(file) {
                handleFile(file);
            }
        });
    }

    // Fungsi untuk menampilkan preview
    function handleFile(file) {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                uploadContent.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
    @endpush
</x-buku::layouts.master>