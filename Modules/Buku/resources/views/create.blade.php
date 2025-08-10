<x-buku::layouts.master>
    @section('content')
    {{-- Div pembungkus utama (#wrapper dan #page-content-wrapper) sebaiknya ada di file layout master --}}
    <div class="main-content-header">
        <a href="{{ route('buku.index')}}" class="back-link">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke daftar buku
        </a>
        <h1>Tambah Buku</h1>
    </div>

    <div class="add-book-form-container">
        <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data">
            @csrf
            
            {{-- MENGGUNAKAN STRUKTUR BOOTSTRAP UNTUK RESPONSIVE --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Buku</label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" placeholder="Masukan Judul Buku" value="{{ old('judul') }}" required>
                @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="pengarang" class="form-label">Penulis</label>
                <input type="text" class="form-control @error('pengarang') is-invalid @enderror" id="pengarang" name="pengarang" placeholder="Masukan Nama Penulis" value="{{ old('pengarang') }}" required>
                @error('pengarang')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="thn_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" class="form-control @error('thn_terbit') is-invalid @enderror" id="thn_terbit" name="thn_terbit" placeholder="Masukan Tahun Terbit" value="{{ old('thn_terbit') }}" required>
                    @error('thn_terbit')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="stok" class="form-label">Jumlah Stok</label>
                    <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" placeholder="Masukan Jumlah Stok" value="{{ old('stok') }}" required>
                    @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                    <select class="form-select @error('lokasi_rak') is-invalid @enderror" id="lokasi_rak" name="lokasi_rak" required>
                        <option value="">Pilih Lokasi</option>
                        <option value="A1" {{ old('lokasi_rak') == 'A1' ? 'selected' : '' }}>A1</option>
                        <option value="B1" {{ old('lokasi_rak') == 'B1' ? 'selected' : '' }}>B1</option>
                        <option value="C1" {{ old('lokasi_rak') == 'C1' ? 'selected' : '' }}>C1</option>
                    </select>
                    @error('lokasi_rak')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Fiksi" {{ old('kategori') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                        <option value="Non-Fiksi" {{ old('kategori') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                        <option value="Subjek" {{ old('kategori') == 'Subjek' ? 'selected' : '' }}>Subjek</option>
                    </select>
                    @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
                        
                        {{-- SUDAH BENAR --}}
                        <div class="form-group image-upload-group">
                            <label>Cover Buku</label>
                            <div id="upload-area" class="upload-area">
                                <div id="upload-content">
                                    <i class="bi bi-cloud-upload"></i>
                                    <p>Klik untuk upload atau drag & drop gambar disini</p>
                                </div>
                                <img id="image-preview" src="#" alt="Preview Cover" style="display:none; width:100%; height:100%; object-fit:cover;">
                            </div>
                            <input type="file" id="file-input" name="cover_buku" style="display: none;" accept="image/*">
                            @error('cover_buku')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('buku.index') }}" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
    @endsection

    @push('scripts')
<script>
    // Menunggu hingga seluruh dokumen HTML selesai dimuat oleh browser
    document.addEventListener('DOMContentLoaded', function () {

        // Ambil semua elemen yang kita butuhkan dari halaman
        const uploadArea = document.getElementById('upload-area');
        const fileInput = document.getElementById('file-input');
        const imagePreview = document.getElementById('image-preview');
        const uploadContent = document.getElementById('upload-content');

        // Pastikan semua elemen tersebut benar-benar ditemukan
        if (uploadArea && fileInput && imagePreview && uploadContent) {
            
            // Saat area abu-abu diklik, kita "klik" input file yang tersembunyi
            uploadArea.addEventListener('click', () => {
                fileInput.click(); 
            });

            // Saat file dipilih (setelah dialog muncul)
            fileInput.addEventListener('change', () => {
                const file = fileInput.files[0];
                if (file) {
                    handleFile(file);
                }
            });
            
            // --- Logika untuk Drag & Drop ---

            // Saat file diseret ke atas area
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault(); // Ini wajib agar event 'drop' bisa berjalan
                uploadArea.classList.add('dragging'); 
            });

            // Saat file meninggalkan area
            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragging');
            });
            
            // Saat file dilepaskan di area
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault(); 
                uploadArea.classList.remove('dragging');
                
                const file = e.dataTransfer.files[0];
                if(file) {
                    // Masukkan file yang di-drop ke input agar ikut terkirim saat form disubmit
                    fileInput.files = e.dataTransfer.files; 
                    handleFile(file);
                }
            });
        }

        // Fungsi untuk menangani file dan menampilkan preview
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