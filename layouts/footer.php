</div> <!-- end dashboard-content -->
<script>
    console.log("FOOTER LOADED");
    console.log("API:", typeof api);
    document.getElementById("toggleSidebarTop").addEventListener("click", toggleSidebar); // Hanya gunakan tombol Topbar

    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("collapsed");
        document.getElementById("main").classList.toggle("collapsed");
    }
</script>
</body>

</html>