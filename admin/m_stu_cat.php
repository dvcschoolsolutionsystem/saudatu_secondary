<?php
$title = "Manage Students";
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
                                <?php
                                include "includes/mstudent.php";
                                ?>
                            </div>
                            <div class="panel-body row">
                                <?php
                                $mlink = "mstudent.php";

                                if ($has_arm == 1) {
                                    $mlink = "m_stu_arm.php";
                                }
                                $sel_class = mysqli_query($con, "SELECT * FROM class");
                                while ($sel_show = mysqli_fetch_array($sel_class)) {
                                    $class = $sel_show['class'];
                                    $sn = $sel_show['sn'];
                                ?>
                                    <a class="col-lg-3" href="<?= $mlink ?>?class=<?php echo $sn ?>" style="color: #04391B">
                                        <div>
                                            <div class="thumbnail">
                                                <p class="text-center">
                                                    <span class="glyphicon glyphicon-user"></span><br>
                                                    <?php echo $class ?>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                <?php
                                }
                                ?>
                                <a class="col-lg-3" href="mstudent.php" style="color: #04391B">
                                    <div>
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