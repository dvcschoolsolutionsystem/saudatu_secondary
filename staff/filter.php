<?php include("../class.php");
$is = $_POST['is'];
?>
<div style="height: 5px;"></div>
<?php
$type = $auth->select14('type', 'result_record', 'sn', $is);

$error_msg = "";
$ca1_status = $auth->select14('status', 'result_query', 'result', 'CA1');
$ca2_status = $auth->select14('status', 'result_query', 'result', 'CA2');
$exam_status = $auth->select14('status', 'result_query', 'result', 'ett');
if ($type == "total") {
  if ($ca1_status == 0 || $ca2_status == 0 || $exam_status == 0) {
    $proceed = 0;
    $error_msg = "uploading or editing of result has been restrained by the administrator";
  } else {
    $proceed = 1;
  }
} else {
  $c_status = $auth->select14('status', 'result_query', 'result', $type);
  if ($c_status == 0) {
    $proceed = 0;
    $error_msg = "uploading or editing of $type result has been restrained by the administrator";
  } else {
    $proceed = 1;
  }
}
if ($proceed == 0) {
?>
  <div class="alert alert-danger ">
    <a href="#" class="close" data-dismiss="alert">
      &times;
    </a>
    Editing of this result is no longer possible
  </div>

<?php
} else {
?>
  <a href="uploadresult.php?resultid=<?php echo $is ?>" class="btn btn-info">Edit this result</a>

<?php
}
?>
<div style="height: 10px;"></div>
<table class="table table-bordered">
  <tr>
    <th>Admission Number</th>
    <th>Student Name</th>
    <?php
    $ca_array = array();
    $ca_query = mysqli_query($conn, "SELECT ca,max,code FROM ca WHERE status = 1 ORDER BY sn");
    while ($ca_row = mysqli_fetch_array($ca_query)) {
      $ca = $ca_row['ca'];
      $max = $ca_row['max'];
      $code = $ca_row['code'];
      $ca_array[$code] = $ca;
    ?>
      <th><?= $ca ?> (Over <?= $max ?>)</th>
    <?php
    }
    ?>
  </tr>

  <?php if (isset($_POST['is'])) {
    $is = $_POST['is'];
    $run = mysqli_query($con, "SELECT student FROM result where resultid = '$is' GROUP BY student order by student asc ");
    while ($result = mysqli_fetch_array($run)) {
      $student = $result['student'];
      if($student==""){
        continue;
      }
      $fname = $auth->select14('fname', 'students', 'admission_no', $student);
      $lname = $auth->select14('lname', 'students', 'admission_no', $student);
      $name = "$lname $fname";
  ?>
      <tr>
        <td><?php echo $student ?> </td>
        <td><?php echo $name ?> </td>


        <?php
        foreach ($ca_array as $exam_type => $ca) {
          $show_score = mysqli_query($con, "SELECT score FROM result where student  = '$student' and resultid = '$is' and exam_type = '$exam_type'");
          $added = mysqli_num_rows($show_score);
          if ($added > 0) {
            $show_score2 = mysqli_fetch_array($show_score);
            $score = $show_score2['score'];
          } else {
            $score = '';
          }
        ?>
          <td><?= $score ?></td>
        <?php
        }
        ?>
      </tr>
  <?php

    }
  }
  ?>
</table>