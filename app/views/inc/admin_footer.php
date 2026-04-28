        </div><!-- /#admin-content -->
    </div><!-- /#admin-main -->
</div><!-- /#gms-shell -->

<script>
    function toggleSidebar() {
        var sidebar  = document.getElementById('admin-sidebar');
        var overlay  = document.getElementById('sidebar-overlay');
        var isOpen   = sidebar.classList.contains('mobile-open');
        if (isOpen) {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        } else {
            sidebar.classList.add('mobile-open');
            overlay.classList.add('active');
        }
    }
    function closeSidebar() {
        document.getElementById('admin-sidebar').classList.remove('mobile-open');
        document.getElementById('sidebar-overlay').classList.remove('active');
    }
    // Close sidebar on nav click (mobile)
    document.querySelectorAll('.sidebar-nav-item').forEach(function(el){
        el.addEventListener('click', function(){
            if(window.innerWidth <= 900) closeSidebar();
        });
    });
</script>
</body>
</html>
