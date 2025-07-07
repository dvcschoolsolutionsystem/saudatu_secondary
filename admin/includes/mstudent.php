<center>
    <a href="cstudent.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new student</a>
    <a href="student_records.php" class="btn btn-pink"><span class="glyphicon glyphicon-stats"></span> Student population</a>
    <?php
    if ($has_arm == 1) {
    ?>
        <!-- <a href="inactive_students.php" class="btn btn-pink"><span class="glyphicon glyphicon-user"></span> Manage Arms</a> -->
    <?php } ?>
    <!-- <a href="inactive_students.php" class="btn btn-pink"><span class="glyphicon glyphicon-ban-circle"></span> Inactive students</a> -->
    <a class="btn btn-pink" href="imports.php"><span class="glyphicon glyphicon-import"></span> Import students</a>
    <!-- <a class="btn btn-pink" href="student_excos.php"><span class="glyphicon glyphicon-user"></span> Student Excos</a> -->
</center>