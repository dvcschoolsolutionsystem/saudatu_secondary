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
            $text = "All Students";
            if (isset($_GET['class'])) {
                $class = $_GET["class"];
                $class_name = $auth->select14('class', 'class', 'sn', $class);
                $text = "$class_name Students";
            }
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
                            <center>
                                <h5><?= $text ?></h5>
                            </center>
                            <div class="panel-body">
                                <div class="table-responsive" id="record">
                                    <table id="student_data" class="datatable_tag table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Admission no</th>
                                                <th>last name</th>
                                                <th>First name</th>
                                                <th>Class</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $s2  = mysqli_query($con, "SELECT * FROM students ");
                                            if (isset($_GET['class'])) {
                                                $class = $_GET["class"];
                                                $s2  = mysqli_query($con, "SELECT * FROM students WHERE class='$class'");
                                            }
                                            while ($sh2 = mysqli_fetch_array($s2)) {
                                                $sn = $sh2['sn'];
                                                $admission = $sh2['admission_no'];
                                                $lname = $sh2['lname'];
                                                $fname = $sh2['fname'];
                                                $class = $sh2['class'];
                                                $username = $sh2['username'];
                                                $active = $sh2['active'];
                                                if ($active == '0') {
                                                    $dis = "none";
                                                } else {
                                                    $dis = "";
                                                }
                                                $class_name = $auth->select14('class', 'class', 'sn', $class);
                                            ?>

                                                <tr>
                                                    <td><?php echo $admission ?></td>
                                                    <td><?php echo $lname ?></td>
                                                    <td><?php echo $fname ?></td>
                                                    <td><?php echo $class_name ?></td>
                                                    <td></a>
                                                        <a href="view_student.php?is=<?php echo $username ?>" title="View student profile" class=" btn btn-default"><span class="glyphicon glyphicon-eye-open"></span></a>

                                                        <a href="#" data-toggle="modal" data-target=".bs-example-modal-sms" class=" btn btn-default proceed1" style="display: <?php echo $dis; ?>" title='render student inactive' onclick="Process('<?= $admission ?>')" data="<?php echo $admission ?>"><span class="glyphicon glyphicon-ban-circle"></span></a>

                                                        <a href="del_students.php?sid=<?php echo $admission ?>" title="Delete student account" class="btn btn-default" onclick="return confirm('are you sure you want to delete ? Action is irreversable')"><span class="glyphicon glyphicon-trash"></span></a>
                                                    </td>
                                                </tr>

                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!-- pagenation -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- inactive modal -->
            <div class="modal fade bs-example-modal-sms" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content" style="padding: 10px; color: #666;">
                        <div class="modal-header">Render The student inactive</div>
                        <p style="font-weight: bold;"> Render <c class="student_adm_no"></c> inactive ?<br>
                            <small>
                                Please note that this action would prevent the student from accessing the portal you can activate the student again from the list of inactive students
                            </small>
                        </p>
                        <input type="hidden" id="ad_no_val">
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-danger" data-dismiss="modal">cancel</button>
                            <button class="btn btn-sm btn-success proceed" data="">proceed</button>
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
        function Process(ad_no) {
            $(".student_adm_no").html(ad_no);
            $("#ad_no_val").val(ad_no);
        }



        $(document).ready(function() {
            $('.proceed').click(function() {
                var admission = $("#ad_no_val").val();
                $.ajax({
                    url: "inactive.php",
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
        })
    </script>
</body>

</html>