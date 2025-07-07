<?php
$title = "Manage Students";
include 'includes/head.php';
if (isset($_GET['class'])) {
    $class = $_GET["class"];
    $class_name = $auth->select14('class', 'class', 'sn', $class);
    $text = "$class_name Students";
} else {
    header("Location: m_stu_cat.php");
    exit;
}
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
                                $class = $_GET["class"];
                                $class_name = $auth->select14('class', 'class', 'sn', $class);
                                $text = "$class_name Students";


                                $sel_class = mysqli_query($conn, "SELECT arm FROM class_arm WHERE class_id = '$class' ORDER BY arm");
                                while ($sel_show = mysqli_fetch_array($sel_class)) {
                                    $arm = $sel_show['arm'];
                                ?>
                                    <a class="col-lg-3" href="mstudent.php?class=<?= $class ?>&arm=<?= $arm ?>" style="color: #04391B">
                                        <div>
                                            <div class="thumbnail">
                                                <p class="text-center">
                                                    <span class="glyphicon glyphicon-user"></span><br>
                                                    <?= $class_name . ' ' . $arm ?>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                <?php
                                }
                                ?>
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