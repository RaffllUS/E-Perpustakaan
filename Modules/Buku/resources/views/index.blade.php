<x-buku::layouts.master>
    
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Daftar Buku</h4>
        <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Buku Baru</a>
    </div>
    <div class="card-body">
        <!-- Form Pencarian -->
        <form action="{{ route('books.index') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan judul atau penulis..." value="{{ request('search') }}">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
            </div>
        </form>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>
                                @if ($book->cover_buku)
                                    <img src="{{ asset('storage/covers/' . $book->cover_buku) }}" alt="Cover Buku" class="cover-img">
                                @else
                                    <img src="https://placehold.co/80x120/eefcff/313436?text=No+Image" alt="No Image" class="cover-img">
                                @endif
                            </td>
                            <td>{{ $book->judul_buku }}</td>
                            <td>{{ $book->penulis }}</td>
                            <td>{{ $book->tahun_terbit }}</td>
                            <td>{{ $book->jumlah_stok }}</td>
                            <td>{{ $book->lokasi_rak }}</td>
                            <td>{{ $book->kategori }}</td>
                            <td class="text-center">
                                <form onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini?');" action="{{ route('books.destroy', $book->id) }}" method="POST">
                                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">EDIT</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="alert alert-danger">
                                    Data buku belum tersedia.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Paginasi -->
        {{ $books->links() }}
    </div>
</div>
@endsection
</x-buku::layouts.master>
