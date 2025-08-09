<x-buku::layouts.master>
    @section('content')
    <div class="d-flex" id="wrapper">
        <div id="page-content-wrapper">
            <div class="main-content-header">
                <a href="managebook.html" class="back-link">
                    <i class="bi bi-arrow-left me-2"></i> Back to book list
                </a>
                <h1>Add Book</h1>
            </div>

            <div class="add-book-form-container">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="codeBook">Code Book</label>
                        <input type="text" id="codeBook" placeholder="Enter Book Code">
                    </div>
                    <div class="form-group">
                        <label for="bookCategories">Book Categories</label>
                        <select id="bookCategories">
                            <option value="">Select Category</option>
                            <option value="">Fiction</option>
                            <option value="">Non-Fiction</option>
                            <option value="">Subjects</option>
                        </select>
                        <i class="bi bi-caret-down-fill select-arrow"></i>
                    </div>
                    <div class="form-group">
                        <label for="bookTitle">Book Title</label>
                        <input type="text" id="bookTitle" placeholder="Enter Book Title">
                    </div>
                    <div class="form-group">
                        <label for="author">Author</label>
                        <input type="text" id="author" placeholder="Enter Author Name">
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input type="number" id="stock" placeholder="Enter Book Stock">
                    </div>
                    <div class="form-group">
                        <label for="bookshelf">Bookshelf</label>
                        <input type="text" id="bookshelf" placeholder="Enter Bookshelf">
                    </div>
                </div>

                <div class="form-group image-upload-group">
                    <label>Gambar Buku</label>
                    <div class="upload-area">
                        <i class="bi bi-cloud-upload"></i>
                        <p>Klik untuk upload atau drag & drop gambar disini</p>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-cancel">
                        <i class="bi bi-x-lg"></i> Cancel
                    </button>
                    <button class="btn btn-save">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-buku::layouts.master>