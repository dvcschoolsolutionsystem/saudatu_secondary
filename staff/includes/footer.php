<!-- Scripts -->
<!-- <script type="text/javascript" src='jquery.js'></script>
<script src="bootstrap/js/bootstrap.js"></script> -->
<?php
unset($_SESSION['error_msg']);
unset($_SESSION['success_msg']);
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="../assets/js/feather-icon/feather.min.js"></script>
<script src="../assets/js/feather-icon/feather-icon.js"></script>
<script src="../assets/js/main.js"></script>
<script src="../datatable/js/jquery.dataTables.min.js"></script>
<script src="../datatable/js/dataTables.bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    function error(msg, div) {

        $("." + div).html("<div class='alert alert-danger'><a href='#' class='close' data-dismiss = 'alert'>&times; </a><center><b>" + msg + "</b></center></div>")
    }



    function success(msg, div) {
        $("." + div).html("<div class='alert alert-success'><a href='#' class='close' data-dismiss = 'alert'>&times; </a><center><b>" + msg + "</b></center></div>")
    }
    $(document).ready(function() {
        $('.datatable_tag').DataTable({
            "processing": true,
        });
        $('.search_select').select2();
    });
</script>