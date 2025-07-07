<?php
$user = $_SESSION['users'];
$sl190 = mysqli_query($con, "SELECT * FROM notification  where admission = '$user' order by sn desc limit 4");
while ($sh90 = mysqli_fetch_array($sl190)) {
    $snx = $sh90['sn'];
    $title = $sh90['title'];
    $body = $sh90['content'];
    $sender = $sh90['sender'];
    $date = $sh90['dates'];
?>
    <div class="modal fade noti_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content" style="padding: 10px;">
                <div class="modal-header">
                    <?php echo $title ?>
                </div>
                <?php echo $body ?>
                <div class="modal-footer">
                    <p>From:<?php echo $sender ?></p><small><i><?php echo $date ?></i></small>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>
<script type="text/javascript">
    $(document).ready(function() {
        $('#bell').click(function() {
            var bell = "bell";
            $.ajax({
                url: "upate.php",
                method: "POST",
                data: {
                    bell: bell
                },
                success: function(data) {
                    $(".badge").html(data)
                }
            })
        })
    })
</script>

<!-- Scripts -->
<!-- <script type="text/javascript" src='jquery.js'></script>
<script src="bootstrap/js/bootstrap.js"></script> -->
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
    });

    function ShowNotifications() {
        // alert(2)
        $('.noti_modal').modal('show');
        $('.search_select').select2();
    }
</script>