<?php
$title = "Broadsheet";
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
                            <div class="table-responsive">
                                <br>
                                <?php
                                $class = $_GET['class'];
                                $arm = $_GET['arm'];
                                ?>
                                <h4 class="text-center">Broad Sheet for <?php echo $class . $arm ?></h4>
                                <table id="attendance_data" class="table datatable_tag table-bordered table-body">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Percentage Score </th>
                                            <th>Position</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $show_students = mysqli_query($con, "SELECT * FROM students where arm =  '$arm' and class =  '$class'");
                                        while ($show_it = mysqli_fetch_array($show_students)) {
                                            $fname = $show_it['fname'];
                                            $lname = $show_it['lname'];
                                            $admin = $show_it['admission_no'];

                                            $get_per = mysqli_query($con, "SELECT * From per where admission_no = '$admin' and session = '$return2' and term = '$return1' ");
                                            $show_per = mysqli_fetch_array($get_per);
                                            $percentage =  $show_per['per'];
                                            $position = $show_per['position']

                                        ?>
                                            <tr>
                                                <td><?php echo $fname . " " . $lname ?></td>
                                                <td><?php echo $percentage ?>%</td>
                                                <td><?php echo $position ?></td>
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
            </div>
            </div>
            <div class="dada"></div>
            </div>
        </section>

    </main>


    <?php
    include 'includes/footer.php';
    ?>
</body>

</html>