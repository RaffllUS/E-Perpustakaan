<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/managebook.css') }}">
</head>

<body>
    <x-buku::sidebar />

    <main class="container mt-4">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
        const currentPage = window.location.pathname.split("/").pop();
        const links = document.querySelectorAll(".list-group a");
        links.forEach(link => {
            const href = link.getAttribute("href");
            if (href === currentPage) {
                link.classList.add("sidebar-item-active");
            }
        });
    </script>
</body>

</html>