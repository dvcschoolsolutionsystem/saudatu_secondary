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
                if (isset($_GET['arm'])) {
                    $arm = $_GET["arm"];
                    $text = "$class_name $arm Students";
                }
            }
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
                                                <?php
                                                if ($has_arm == 1) {
                                                ?>
                                                    <th>Arm</th>
                                                <?php } ?>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $s2  = mysqli_query($conn, "SELECT * FROM students ");
                                            if (isset($_GET['class'])) {
                                                $class = $_GET["class"];
                                                $s2  = mysqli_query($conn, "SELECT * FROM students WHERE class='$class'");
                                                if (isset($_GET['arm'])) {
                                                    $arm = $_GET["arm"];
                                                    $s2  = mysqli_query($conn, "SELECT * FROM students WHERE class='$class' AND arm='$arm'");
                                                }
                                            }
                                            while ($sh2 = mysqli_fetch_array($s2)) {
                                                $sn = $sh2['sn'];
                                                $admission = $sh2['admission_no'];
                                                $lname = $sh2['lname'];
                                                $fname = $sh2['fname'];
                                                $class = $sh2['class'];
                                                $username = $sh2['username'];
                                                $arm = $sh2['arm'];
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
                                                    <?php
                                                    if ($has_arm == 1) {
                                                    ?>
                                                        <td><?php echo $arm ?></td>
                                                    <?php } ?>
                                                    <td>
                                                        <a href="view_student.php?is=<?php echo $username ?>" title="View student profile" class=" btn btn-default"><span class="glyphicon glyphicon-eye-open"></span></a>

                                                        <a href="#" data-toggle="modal" data-target=".bs-example-modal-sms" class=" btn btn-default proceed1" style="display: <?php echo $dis; ?>" title='render student inactive' onclick="Process('<?= $admission ?>')" data="<?php echo $admission ?>"><span class="glyphicon glyphicon-ban-circle"></span></a>

                                                        <a href="del_students.php?sid=<?php echo $admission ?>" title="Delete student account" class="btn btn-default" onclick="return confirm('are you sure you want to delete ? Action is irreversable')"><span class="glyphicon glyphicon-trash"></span></a>
                                                        <a target="_blank" href='../staff/bulk_result.php?student=<?php echo $admission ?>' class='btn btn-info'>End of Term Result</a>
                                                        <a target="_blank" href='rs.php?is=<?php echo $admission ?>' class='btn btn-danger'>Result & Performance</a>
                                                        <!-- <a target="_blank" href='../staff/mid_term_report.php?student=<?php echo $admission ?>' class='btn btn-warning'>Mid-Term Report</a> -->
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