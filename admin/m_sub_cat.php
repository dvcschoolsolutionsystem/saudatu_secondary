<?php
$title = "Manage Subjects";
include 'includes/head.php';
?>

<body>
    <main id="super-box">

        <!-- Main content -->
        <section class="viewbox">
            <?php
            include 'includes/nav.php';
            ?>
            <div class="content">
                <div class="col-sm-12 mb-5">
                    <div class="content">
                        <div class="report">
                            <div class="panel-body">
                                <a href="csubject.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new subject</a>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM elective_window");
                                $dop = mysqli_fetch_array($sql);
                                $status_q = $dop['status'];
                                if ($status_q == 0) {
                                ?>
                                    <!-- <a href="lock_elective.php?data=1" class="btn btn-pink"><span class="glyphicon glyphicon-lock"></span> Lock Elective subject</a> -->
                                <?php
                                } else {
                                ?>
                                    <!-- <a href="lock_elective.php?data2=0" class="btn btn-pink">open Elective subject</a> -->
                                <?php
                                }
                                ?>
                                <a class="btn btn-pink" href="isubject.php"><span class="glyphicon glyphicon-import"></span> Import subjects</a>
                            </div>
                            <div class="panel-body">
                                <?php
                                $sel_class = mysqli_query($con, "SELECT type FROM class GROUP BY type");
                                while ($sel_show = mysqli_fetch_array($sel_class)) {
                                    $type = $sel_show['type'];
                                    $type_text=ucwords($type)." School";
                                    if($type=="special"){
                                        $type_text =$auth->select14('class','class','type',$type). " class";
                                    }
                                ?>
                                    <a href="m_sub_per.php?class=<?= $type ?>" style="color: #04391B">
                                        <div class="col-lg-3">
                                            <div class="thumbnail">
                                                <p class="text-center">
                                                    <span class="glyphicon glyphicon-user"></span><br>
                                                    <?=$type_text?> 
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                <?php
                                }
                                ?>
                                <a href="m_sub_per.php?class=all" style="color: #04391B">
                                    <div class="col-lg-3">
                                        <div class="thumbnail">
                                            <p class="text-center">
                                                <span class="glyphicon glyphicon-user"></span><br>
                                                ALL
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>


    <?php
    include 'includes/footer.php';
    ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".college").change(function() {
                var college = $(".college").val();
                $.ajax({
                    method: "POST",
                    url: "ajaxData.php",
                    data: {
                        college: college
                    },
                    success: function(data) {
                        $('.department').html(data);
                    }
                })
            })
        })
    </script>
</body>

</html>