
<script src="assets/vendor/js/vendor.bundle.base.js"></script>
<script src="assets/vendor/chart.js/Chart.min.js"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<!-- Template JS -->
<script src="assets/js/off-canvas.js"></script>
<script src="assets/js/hoverable-collapse.js"></script>
<script src="assets/js/misc.js"></script>
<script src="assets/js/todolist.js"></script>
<script src="assets/js/file-upload.js"></script>

<!-- DataTables -->
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function () {
      $('#dataTable').DataTable();
      $('#dataTableHover').DataTable();
    });
    
    // Page Loader Logic
    window.addEventListener('load', function() {
        const loader = document.querySelector('.se-pre-con');
        if(loader) {
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }, 500);
        }
    });
</script>