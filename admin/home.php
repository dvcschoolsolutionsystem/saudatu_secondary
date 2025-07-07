<?php
$title = "Dashboard";
include 'includes/head.php';
// $sqlstr = "SELECT * FROM subject WHERE class <1";
// $stmt = $conn->prepare($sqlstr);
// $stmt->execute();
// $result = $stmt->get_result();
// $x = $result->num_rows;
// if ($x > 0) {
//     while ($row = $result->fetch_assoc()) {
//         extract($row);
//         if ($participant == "junior") {
//             $auth->update5('subject', 'class', 1, 'sn', $sn);
//             $cl = $auth->select14('class', 'class', 'sn', 1);
//             $new_code = $code . '-' . str_replace(' ', '', $cl);
//             $auth->update5('subject', 'code', $new_code, 'sn', $sn);
//             for ($i = 2; $i < 4; $i++) {
//                 $cl = $auth->select14('class', 'class', 'sn', $i);
//                 $new_code = $code . '-' . str_replace(' ', '', $cl);
//                 $x = mysqli_query($conn, "INSERT INTO subject (title,code,class,participant,type,dates) VALUE ('$title','$new_code','$i','$participant','$type','$dates')");
//             }
//         } elseif ($participant == "senior") {
//             $auth->update5('subject', 'class', 4, 'sn', $sn);
//             $cl = $auth->select14('class', 'class', 'sn', 4);
//             $new_code = $code . '-' . str_replace(' ', '', $cl);
//             $auth->update5('subject', 'code', $new_code, 'sn', $sn);
//             for ($i = 5; $i < 7; $i++) {
//                 $cl = $auth->select14('class', 'class', 'sn', $i);
//                 $new_code = $code . '-' . str_replace(' ', '', $cl);
//                 $x = mysqli_query($conn, "INSERT INTO subject (title,code,class,participant,type,dates) VALUE ('$title','$new_code','$i','$participant','$type','$dates')");
//             }
//         }
//     }
// }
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
                        <div class="panel-body report">
                            <div class="panel-body">
                                <div class="student-cards">
                                    <?php
                                    $sqlstr = "SELECT * FROM class WHERE status = 1";
                                    $stmt = $conn->prepare($sqlstr);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    while ($row = $result->fetch_assoc()) :
                                        $id = $row["sn"];
                                        $class = $row["class"];
                                    ?>
                                        <div class="card">
                                            <center>
                                                <span class="icon">
                                                    <i data-feather="user"></i>
                                                </span>

                                                <h2><?= $auth->countall3('students', 'class', $id) ?></h2>
                                                <p><?= $class ?> Students</p>
                                            </center>
                                        </div>
                                    <?php endwhile ?>
                                    <!-- <div class="card">
                                        <center>
                                            <span class="icon">
                                                <i data-feather="users"></i>
                                            </span>

                                            <h2><?= $auth->countall1('students') ?></h2>
                                            <p>Total Students</p>
                                        </center>
                                    </div> -->

                                    </d>

                                    <canvas id="myChart" width="400" height="100"></canvas>

                                    <?php
                                    $male_100 = $auth->countall5('students', 'class', 1, 'gender', 'Male');
                                    $female_100 = $auth->countall5('students', 'class', 1, 'gender', 'Female');


                                    $male_200 = $auth->countall5('students', 'class', 2, 'gender', 'Male');
                                    $female_200 = $auth->countall5('students', 'class', 2, 'gender', 'Female');


                                    $male_300 = $auth->countall5('students', 'class', 3, 'gender', 'Male');
                                    $female_300 = $auth->countall5('students', 'class', 3, 'gender', 'Female');


                                    $male_400 = $auth->countall5('students', 'class', 4, 'gender', 'Male');
                                    $female_400 = $auth->countall5('students', 'class', 4, 'gender', 'Female');


                                    $male_500 = $auth->countall5('students', 'class', 5, 'gender', 'Male');
                                    $female_500 = $auth->countall5('students', 'class', 5, 'gender', 'Female');

                                    $male_600 = $auth->countall5('students', 'class', 6, 'gender', 'Male');
                                    $female_600 = $auth->countall5('students', 'class', 6, 'gender', 'Female');

                                    ?>
                                    <script>
                                        var ctx = document.getElementById('myChart').getContext('2d');
                                        var male_100 = parseInt(<?= $male_100 ?>);
                                        var female_100 = parseInt(<?= $female_100 ?>);


                                        var male_200 = parseInt(<?= $male_200 ?>);
                                        var female_200 = parseInt(<?= $female_200 ?>);


                                        var male_300 = parseInt(<?= $male_300 ?>);
                                        var female_300 = parseInt(<?= $female_300 ?>);


                                        var male_400 = parseInt(<?= $male_400 ?>);
                                        var female_400 = parseInt(<?= $female_400 ?>);


                                        var male_500 = parseInt(<?= $male_500 ?>);
                                        var female_500 = parseInt(<?= $female_500 ?>);


                                        var male_600 = parseInt(<?= $male_600 ?>);
                                        var female_600 = parseInt(<?= $female_600 ?>);
                                        var data = {
                                            labels: ['JSS 1', 'JSS 2', 'JSS 3', 'SSS 1', 'SSS 2', 'SSS 3'],
                                            datasets: [{
                                                label: 'Male',
                                                data: [male_100, male_200, male_300, male_400, male_500, male_600], // Male student counts for each level
                                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                            }, {
                                                label: 'Female',
                                                data: [female_100, female_200, female_300, female_400, female_500, female_600], // Female student counts for each level
                                                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                                            }],
                                        };

                                        var options = {
                                            responsive: true,
                                            scales: {
                                                x: {
                                                    stacked: true,
                                                },
                                                y: {
                                                    stacked: true,
                                                    beginAtZero: true,
                                                },
                                            },
                                        };

                                        var myChart = new Chart(ctx, {
                                            type: 'bar',
                                            data: data,
                                            options: options,
                                        });
                                    </script>

                                    <section style="width:100%" class="general-announcements">

                                        <div class="box">

                                            <h2>General Announcements</h2>

                                            <div class="table-box">
                                                <div class="container">
                                                    <table class="table" id="student_data">
                                                        <thead>
                                                            <th>S/N</th>
                                                            <th>Date</th>
                                                            <th>Title</th>
                                                            <th>Announcements</th>
                                                        </thead>

                                                        <tbody>
                                                            <?php
                                                            $x = 0;
                                                            $sqlstr = "SELECT * FROM anoucement WHERE viewers = 'all' OR viewers = 'staff' ORDER BY sn DESC";
                                                            $stmt = $conn->prepare($sqlstr);
                                                            $stmt->execute();
                                                            $result = $stmt->get_result();
                                                            while ($row = $result->fetch_assoc()) :
                                                                $x++;
                                                                extract($row);
                                                            ?>
                                                                <tr>
                                                                    <td><?= $x ?></td>
                                                                    <td>
                                                                        <?= $dates ?>
                                                                    </td>
                                                                    <td><?= $title ?></td>
                                                                    <td>
                                                                        <?= $content ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endwhile; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>

                                    </section>
                                </div>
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