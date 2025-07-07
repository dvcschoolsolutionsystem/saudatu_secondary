<?php
$title = "Manage Departments";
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

                        <div class="panel-body">
                            <a href="cdepartment.php?x=1" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new department</a>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive table-box" id="record">
                                <table id="student_data" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Department</th>
                                            <th>HOD</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $serial = 0;
                                        $s2 = mysqli_query($con, "SELECT * FROM department");
                                        while ($sh2 = mysqli_fetch_array($s2)) {
                                            $sn = $sh2['sn'];
                                            $department = $sh2['department'];
                                            $dept_code = $sh2['dept_code'];
                                            $hod = $sh2['HOD'];
                                            if ($hod == "" || $auth->countall3('staff', 'sn', $hod) < 1) {
                                                $hod = "N/A";
                                            } else {
                                                $lname = $auth->select14('lname', 'staff', 'sn', $hod);
                                                $fname = $auth->select14('fname', 'staff', 'sn', $hod);
                                                $hod = "$fname $lname";
                                            }
                                            $serial++;
                                        ?>
                                            <tr>
                                                <td><?php echo $serial ?></td>
                                                <td>
                                                    <?php echo $department ?>
                                                </td>
                                                <td><?php echo $hod ?></td>
                                                <td>
                                                    <a href="editdepartment.php?is=<?php echo $sn ?>" class=" btn btn-default btn-sm">Edit</span></a>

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
        </section>

    </main>


    <?php
    include 'includes/footer.php';
    ?>
</body>

</html>