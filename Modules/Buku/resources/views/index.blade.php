<x-buku::layouts.master>
    @section('content')

    <div class="d-flex" id="wrapper">
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Header -->
            <div class="main-header">
                <h1>Book Management</h1>
                <p>
                    <b>Welcome back, Admin Nama. Here's what's happening in your library
                        today.</b>
                </p>
                <p class="text-muted">Perpustakaan Nama Sekolah</p>
            </div>
            <!-- Controls Section -->
            <div class="control-section">
                <div class="row align-items-center">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <a href="{{ route('buku.create')}}" class="btn-add-book">
                            <i class="bi bi-plus"></i>
                            Add Books
                        </a>
                    </div>
                    <div class="col-md-6 mb-3 mb-md-0">
                        <input
                            type="text"
                            class="search-input"
                            placeholder="Search for books....."
                            id="searchInput" />
                    </div>
                    <div class="col-md-3">
                        <div class="dropdown-custom">
                            <a
                                href="#"
                                class="dropdown-toggle-custom"
                                id="categoryDropdown">
                                <span id="categoryText">All Categories</span>
                                <i class="bi bi-chevron-down"></i>
                            </a>
                            <div class="dropdown-menu-custom" id="categoryMenu">
                                <a href="#" class="dropdown-item-custom" data-value="all">All Categories</a>
                                <a href="#" class="dropdown-item-custom" data-value="fiction">Fiction</a>
                                <a
                                    href="#"
                                    class="dropdown-item-custom"
                                    data-value="non-fiction">Non-Fiction</a>
                                <a href="#" class="dropdown-item-custom" data-value="subjects">Subjects</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Table Section -->
            <div class="table-section">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Bookshelf</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="bookTableBody">
                            <!-- Data akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Pagination Section -->
            <div class="pagination-section">
                <div class="d-flex align-items-center">
                    <span class="me-3">Rows per page :</span>
                    <div class="dropdown-custom">
                        <a
                            href="#"
                            class="dropdown-toggle-custom"
                            id="rowsDropdown"
                            style="min-width: 80px">
                            <span id="rowsText">10</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu-custom" id="rowsMenu">
                            <a href="#" class="dropdown-item-custom" data-value="10">10</a>
                            <a href="#" class="dropdown-item-custom" data-value="25">25</a>
                            <a href="#" class="dropdown-item-custom" data-value="50">50</a>
                            <a href="#" class="dropdown-item-custom" data-value="100">100</a>
                        </div>
                    </div>
                </div>
                <div class="pagination-controls" id="paginationControls">
                    <!-- Pagination akan diisi oleh JavaScript -->
                </div>
                <div class="pagination-info" id="paginationInfo">
                    <!-- Info pagination akan diisi oleh JavaScript -->
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div class="delete-modal" id="deleteModal">
                <div class="delete-modal-content">
                    <div class="delete-icon">
                        <i class="bi bi-trash3"></i>
                    </div>
                    <h3>Hapus Buku?</h3>
                    <p>
                        Apakah Anda yakin untuk menghapus buku ini? Data akan hilang secara
                        permanen.
                    </p>
                    <div class="book-details">
                        <h5>Book Detail :</h5>
                        <div class="book-detail-row">
                            <span class="book-detail-label">Book Title</span>
                            <span class="book-detail-value" id="modalBookTitle">-</span>
                        </div>
                        <div class="book-detail-row">
                            <span class="book-detail-label">Book Code</span>
                            <span class="book-detail-value" id="modalBookCode">-</span>
                        </div>
                        <div class="book-detail-row">
                            <span class="book-detail-label">Author</span>
                            <span class="book-detail-value" id="modalBookAuthor">-</span>
                        </div>
                    </div>
                    <div class="modal-buttons">
                        <button
                            class="modal-btn btn-confirm-delete"
                            onclick="confirmDeleteBook()">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                    <div class="book-list">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Cover</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Penerbit</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($buku as $buku)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($buku->cover)
                                        <img src="{{ asset('storage/cover/' . $buku->cover) }}"
                                            alt="Cover Buku"
                                            style="width: 80px; height: 100px; object-fit: cover;">
                                        @else
                                        <span class="text-muted">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>{{ $buku->judul }}</td>
                                    <td>{{ $buku->penulis }}</td>
                                    <td>{{ $buku->penerbit }}</td>
                                    <td>
                                        <a href="{{ route('buku.edit', $buku->id_buku) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('buku.destroy', $buku->id_buku) }}"
                                            method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data buku</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @endsection
</x-buku::layouts.master>
