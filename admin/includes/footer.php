<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="../assets/js/feather-icon/feather.min.js"></script>
<script src="../assets/js/feather-icon/feather-icon.js"></script>
<script src="../assets/js/main.js"></script>
<script src="../assets/alert.js"></script>
<script src="js.js"></script>

<script src="datatable/js/jquery.dataTables.min.js"></script>
<script src="datatable/js/dataTables.bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
<script>
    $(document).ready(function() {
        $('.datatable_tag').DataTable({
            "processing": true,
        });
        $('.search_select').select2();
    });

    function Load(className, val) {
        if (val == "") {
            return;
        }
        var formData = "key=" + className + "&value=" + val
        $.get("load.php", formData, function(data) {
            if (data != "") {
                $("." + className).html(data);
            }
        })
    }
</script>