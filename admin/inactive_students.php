<?php
$title = "Inactive Students";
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
                    <div class="panel-body">
                        <center>
                            <a href="cstudent.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new student</a>
                            <a href="student_records.php" class="btn btn-pink"><span class="glyphicon glyphicon-stats"></span> Student population</a>
                            <!-- <a href="inactive_students.php" class="btn btn-pink"><span class="glyphicon glyphicon-ban-circle"></span> Inactive students</a> -->
                            <!-- <a class="btn btn-pink" href="imports.php"><span class="glyphicon glyphicon-import"></span> Import students</a> -->
                            <!-- <a class="btn btn-pink" href="student_excos.php"><span class="glyphicon glyphicon-user"></span> Student Excos</a> -->
                        </center>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive" id="record">
                            <table id="in_student_data" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Admission no</th>
                                        <th>First name</th>
                                        <th>last name</th>
                                        <th>Class</th>
                                        <th>Set date</th>
                                        <th>Expire date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $s2  = mysqli_query($con, "SELECT * FROM students where active = '0' ");
                                    while ($sh2 = mysqli_fetch_array($s2)) {
                                        $sn = $sh2['sn'];
                                        $admission = $sh2['admission_no'];
                                        $fname = $sh2['fname'];
                                        $lname = $sh2['lname'];
                                        $cn = $sh2['class'];
                                        $class = $auth->select14('class', 'class', 'sn', $cn);
                                        $username = $sh2['username'];
                                        $s3 = mysqli_query($con, "SELECT * FROM inactive where admission_no ='$admission' ");
                                        $sh4 = mysqli_fetch_array($s3);
                                        $date = $sh4['dates'];
                                        $date_expired = date('d-m-Y', strtotime('+30days', strtotime($date))) . PHP_EOL;
                                    ?>

                                        <tr>
                                            <td><?php echo $admission ?></td>
                                            <td><?php echo $fname ?></td>
                                            <td><?php echo $lname ?></td>
                                            <td><?php echo $class ?></td>
                                            <td><?php echo $date ?> </td>
                                            <td><?php echo $date_expired ?></td>
                                            <td>
                                                <a href="#" data-toggle="modal" data-target=".bs-example-modal-smc" class=" btn btn-default proceed" title="reactivate" data="<?php echo $admission ?>"><span class="glyphicon glyphicon-ok-circle"></span></a>
                                                <a href="#" data-toggle="modal" data-target=".bs-example-modal-sms" class=" btn btn-default left" data="<?php echo $admission ?>" title="mark student as left"><span class="glyphicon glyphicon-remove-circle"></span></a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- reactivate modal -->
            <div class="modal fade bs-example-modal-smc" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content" style="padding: 10px; color: #666;">
                        <div class="modal-header">Reactivate Stdent</div>
                        <p>Are you sure you want to Reactivate this Student ?<br>
                            <small>
                                The student must have met all requirement for reactivation before proceeding
                            </small>
                        </p>
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-danger" data-dismiss="modal">cancle</button>
                            <button class="btn btn-sm btn-success proceed1" data="">proceed</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade bs-example-modal-sms" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content" style="padding: 10px; color: #666;">
                        <div class="modal-header">Mark This student as left</div>
                        <p>Are you sure you want to mark this student as left ?<br>
                            <small>
                                The student must have been inactive for at least 30 days before he can be mark as left to ensure
                                all
                                necessary verification is carried out
                            </small>
                        </p>
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-danger" data-dismiss="modal">cancle</button>
                            <button class="btn btn-sm btn-success left1" data="">proceed</button>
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
            $('.proceed').click(function() {
                var admission1 = $(this).attr("data");
                $('.proceed1').attr("data", admission1);
                $('.proceed1').click(function() {
                    var admission = $(this).attr("data");
                    $.ajax({
                        url: "reactivate.php",
                        method: "POST",
                        data: {
                            admission: admission,
                        },
                        success: function(data) {
                            $('.modal-content').html(data);
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        }
                    });
                });
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.left').click(function() {
                var admission1 = $(this).attr("data");
                $('.left1').attr("data", admission1);
                $('.left1').click(function() {
                    var admission = $(this).attr("data");
                    $.ajax({
                        url: "left.php",
                        method: "POST",
                        data: {
                            admission: admission,
                        },
                        success: function(data) {
                            $('.modal-content').html(data);
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>