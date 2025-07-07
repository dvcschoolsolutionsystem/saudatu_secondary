<?php
include "class2.php";
$limit = 100;
if (isset($_GET['limit'])) {
    $limit = $_GET['limit'];
}
$done = 0;
$sql = mysqli_query($conn, "SELECT sn,admission_no FROM students WHERE pd = 0 LIMIT $limit");
$total = mysqli_num_rows($sql);
if ($total > 0) {
    while ($row = mysqli_fetch_array($sql)) {
        $sn = $row['sn'];
        $admission_no = trim(strtolower($row['admission_no']));
        $admission_no = str_replace(" ", "", $admission_no);
        $add = str_replace("fmc/", "", $admission_no);
        $picture = str_replace("/", ".", $add) . ".jpg";
        $fdir = "passport/$picture";
        mysqli_query($conn, "UPDATE students SET picture = '$fdir', pd = 1 WHERE sn = '$sn'");
        $done++;
    }
}
echo $done;