<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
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