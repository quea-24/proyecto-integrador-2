</div><!-- /.content-wrapper -->

<footer class="main-footer">
    <strong>© 2026 Industria de Pastas «Q Díaz» · El Alto, Bolivia</strong>
    <div class="float-right d-none d-sm-inline-block">
        Sistema de Información Integrado <b>v1.0</b>
    </div>
</footer>

</div><!-- ./wrapper -->

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// DataTables default config
$.fn.dataTable.defaults.language = {
    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
};

// Auto-dismiss flash alerts after 4s
setTimeout(function(){
    $('.alert.fade').alert('close');
}, 4000);

// SweetAlert confirm global helper
window.confirmAction = function(message, url, title = '¿Estás seguro?') {
    Swal.fire({
        title: title,
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-check mr-1"></i> Sí, confirmar',
        cancelButtonText: '<i class="fas fa-times mr-1"></i> Cancelar',
        borderRadius: '12px',
        customClass: { popup: 'rounded-xl' }
    }).then((result) => {
        if (result.isConfirmed) window.location.href = url;
    });
    return false;
};
// Dark Mode Logic
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('darkModeToggle');
    if (!toggleBtn) return;
    const icon = toggleBtn.querySelector('i');
    const currentTheme = localStorage.getItem('theme');
    
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (icon) icon.classList.replace('fa-moon', 'fa-sun');
    }
    
    toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        document.body.classList.toggle('dark-mode');
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            if (icon) icon.classList.replace('fa-moon', 'fa-sun');
        } else {
            localStorage.setItem('theme', 'light');
            if (icon) icon.classList.replace('fa-sun', 'fa-moon');
        }
    });
});
</script>
</body>
</html>
