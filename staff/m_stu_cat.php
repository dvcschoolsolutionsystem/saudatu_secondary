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
                                <center>
                                    <!-- <a href="cstudent.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new student</a>
                                    <a href="student_records.php" class="btn btn-pink"><span class="glyphicon glyphicon-stats"></span> Student population</a> -->
                                    <!-- <a href="inactive_students.php" class="btn btn-pink"><span class="glyphicon glyphicon-ban-circle"></span> Inactive students</a> -->
                                    <!-- <a class="btn btn-pink" href="imports.php"><span class="glyphicon glyphicon-import"></span> Import students</a> -->
                                    <!-- <a class="btn btn-pink" href="student_excos.php"><span class="glyphicon glyphicon-user"></span> Student Excos</a> -->
                                </center>
                            </div>
                            <div class="panel-body">
                                <?php
                                $sel_class = mysqli_query($con, "SELECT * FROM class");
                                while ($sel_show = mysqli_fetch_array($sel_class)) {
                                    $class = $sel_show['class'];
                                    $sn = $sel_show['sn'];
                                ?>
                                    <a href="mstudent.php?class=<?php echo $sn ?>" style="color: #04391B">
                                        <div class="col-lg-3">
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
                                <a href="mstudent.php" style="color: #04391B">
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