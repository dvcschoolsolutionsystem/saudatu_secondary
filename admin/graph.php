<html>

<head>
  <link rel="stylesheet" href="https://www.cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
  <script src="https://code.jquery.com/jquery-1.8.2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>
  <meta charset="utf-8" />
  <title></title>
  <style>
    .morris-hover {
      position: absolute;
      z-index: 1000;
    }

    .morris-hover.morris-default-style {
      border-radius: 10px;
      padding: 6px;
      color: #666;
      background: rgba(255, 255, 255, 0.8);
      border: solid 2px rgba(230, 230, 230, 0.8);
      font-family: sans-serif;
      font-size: 12px;
      text-align: center;
    }

    .morris-hover.morris-default-style .morris-hover-row-label {
      font-weight: bold;
      margin: 0.25em 0;
    }

    .morris-hover.morris-default-style .morris-hover-point {
      white-space: nowrap;
      margin: 0.1em 0;
    }

    svg {
      width: 100%;
      height: 100%;
    }
  </style>
</head>

<body>

  <section class="container-fluid">
    <div class="row">
      <div class="">
        <div id="bar-chart"></div>
      </div>
    </div>
  </section>
</body>
<?php
include("../class.php");
$male_j1 = $auth->countall5('students', 'class', 'JSS 1', 'gender', 'Male');
$female_j1 = $auth->countall5('students', 'class', 'JSS 1', 'gender', 'Female');


$male_j2 = $auth->countall5('students', 'class', 'JSS 2', 'gender', 'Male');
$female_j2 = $auth->countall5('students', 'class', 'JSS 2', 'gender', 'Female');


$male_j3 = $auth->countall5('students', 'class', 'JSS 3', 'gender', 'Male');
$female_j3 = $auth->countall5('students', 'class', 'JSS 3', 'gender', 'Female');


$male_s1 = $auth->countall5('students', 'class', 'SSS 1', 'gender', 'Male');
$female_s1 = $auth->countall5('students', 'class', 'SSS 1', 'gender', 'Female');



$male_s2 = $auth->countall5('students', 'class', 'SSS 2', 'gender', 'Male');
$female_s2 = $auth->countall5('students', 'class', 'SSS 2', 'gender', 'Female');



$male_s3 = $auth->countall5('students', 'class', 'SSS 3', 'gender', 'Male');
$female_s3 = $auth->countall5('students', 'class', 'SSS 3', 'gender', 'Female');



?>
<script>
  var male_j1 = parseInt(<?= $male_j1 ?>);
  var female_j1 = parseInt(<?= $female_j1 ?>);


  var male_j2 = parseInt(<?= $male_j2 ?>);
  var female_j2 = parseInt(<?= $female_j2 ?>);


  var male_j3 = parseInt(<?= $male_j3 ?>);
  var female_j3 = parseInt(<?= $female_j3 ?>);


  var male_s1 = parseInt(<?= $male_s1 ?>);
  var female_s1 = parseInt(<?= $female_s1 ?>);


  var male_s2 = parseInt(<?= $male_s2 ?>);
  var female_s2 = parseInt(<?= $female_s2 ?>);


  var male_s3 = parseInt(<?= $male_s3 ?>);
  var female_s3 = parseInt(<?= $female_s3 ?>);




  $(document).ready(function() {
    barChart();

    $(window).resize(function() {
      window.barChart.redraw();
    });
  });

  function barChart() {
    window.barChart = Morris.Bar({
      element: "bar-chart",
      data: [{
          y: "JSS 1",
          a: male_j1,
          b: female_j1
        },
        {
          y: "JSS 2",
          a: male_j2,
          b: female_j2
        },
        {
          y: "JSS 3",
          a: male_j3,
          b: female_j3
        },
        {
          y: "SSS 1",
          a: male_s1,
          b: female_s1
        },
        {
          y: "SSS 2",
          a: male_s2,
          b: female_s2
        },
        {
          y: "SSS 3",
          a: male_s3,
          b: female_s3
        },
      ],
      xkey: "y",
      ykeys: ["a", "b"],
      labels: ["Male", "Female"],
      lineColors: ["#1e88e5", "#ff3321"],
      lineWidth: "3px",
      resize: true,
      redraw: true,
    });
  }
</script>

</html>