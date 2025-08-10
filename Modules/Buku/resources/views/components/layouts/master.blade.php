<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/managebook.css') }}">
</head>

<body>
    <div class="d-flex" id="wrapper">
        <x-buku::sidebar />
        <div id="page-content-wrapper">
            {{-- Di sinilah konten dari halaman lain (seperti create.blade.php) akan ditampilkan --}}
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Kode untuk dropdown menu admin di sidebar
        var adminDropdownToggleElement = document.getElementById('adminDropdownMenu');
        var adminCollapseIcon = document.querySelector('.sidebar-footer-admin .collapse-icon');

        if (adminDropdownToggleElement && adminCollapseIcon) {
            adminDropdownToggleElement.addEventListener('show.bs.collapse', function() {
                adminCollapseIcon.classList.remove('bi-chevron-down');
                adminCollapseIcon.classList.add('bi-chevron-up');
            });
            adminDropdownToggleElement.addEventListener('hide.bs.collapse', function() {
                adminCollapseIcon.classList.remove('bi-chevron-up');
                adminCollapseIcon.classList.add('bi-chevron-down');
            });
        }
    </script>
    <script>
        // Kode untuk menandai link sidebar yang aktif
        const currentPage = window.location.pathname.split("/").pop();
        const links = document.querySelectorAll(".list-group a");
        links.forEach(link => {
            const href = link.getAttribute("href");
            if (href === currentPage) {
                link.classList.add("sidebar-item-active");
            }
        });
    </script>

    @stack('scripts')

</body>

</html>