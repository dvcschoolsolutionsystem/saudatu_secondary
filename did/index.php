<!DOCTYPE html>
<html>

<head>
  <title>Homaj ID card</title>
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <link rel="stylesheet" href="./index.css" />
  <!-- <link
      href="https://assets-global.website-files.com/61fd08d92e9386e61427827e/css/raheem-olalekans-beautiful-site.webflow.b75249c13.css"
      rel="stylesheet"
      type="text/css"
    /> -->
  <script type="text/javascript">
    !(function(o, c) {
      var n = c.documentElement,
        t = ' w-mod-';
      (n.className += t + 'js'),
      ('ontouchstart' in o ||
        (o.DocumentTouch && c instanceof DocumentTouch)) &&
      (n.className += t + 'touch');
    })(window, document);
  </script>
</head>

<body class="body" id="contentx" data-new-gr-c-s-check-loaded="14.1134.0" data-gr-ext-installed="">





  <div class="w-layout-vflex flex-block-3 body-main-2" style="margin-top:-6px">
    <div>
      <h2 class="heading-2">TERMS&nbsp;&amp;&nbsp;CONDITION</h2>
    </div>
    <ul role="list" style="padding-right: 20px;">
      <li class="list-item">
        Identification: Carry the ID card at all times during working hours
        for identification purposes.
      </li><br>
      <li class="list-item-2">
        Authorised Use: The ID card is strictly for official use and should
        not be shared or used for unauthorised purposes.
      </li><br>
      <li class="list-item-3">
        Loss or Stolen: Return to Homaj School Ondo if found or call +234811
        113 8444
      </li>
    </ul>
    <p class="paragraph-4">Date Issued: <?= date('d/m/Y') ?></p>
    <p class="paragraph-5">Expiry Date: <?= date('d/m/Y', strtotime("+3 years")) ?></p>
    <img src="./images/down.jpeg" width="352" class="image" />
  </div>
  <?php
  include '../conn.php';
  $phpArray = array();
  $sql = mysqli_query($con, "SELECT fname,lname,class,admission_no,picture,dob FROM students ORDER BY fname");
  while ($row = mysqli_fetch_array($sql)) :
    extract($row);
    $x = "JUNIOR";
    if ($class > 3) {
      $x = "SENIOR";;
    }
    array_push($phpArray, $admission_no);
  ?>
    <div class="w-layout-vflex flex-block-2 body-main">
      <img src="./images/top.png" width="352" class="image" />
      <img src="../student/<?= $picture ?>" alt="" class="image-3" />
      <div class="div-block">
        <h1 class="heading"><?= $lname . ' ' . $fname ?> </h1>
        <p class="paragraph"><?= $x ?>&nbsp;SCHOOL&nbsp;STUDENT</p>
      </div>
      <div style="margin-top:-1px" class="w-layout-hflex flex-block">
        <p class="paragraph-2"><strong class="bold-text">ID NO:</strong></p>
        <p class="paragraph-3"><?= $admission_no ?></p>
      </div>
      <div style="margin-top:-1px" class="w-layout-hflex flex-block">
        <p class="paragraph-2"><strong class="bold-text">DOB:</strong></p>
        <p class="paragraph-3"><?= $dob ?></p>
      </div>
      <div class="thumbnail img-responsive" alt="qrcode" id="<?= $admission_no ?>_qrcode" style="margin-top:-2px"></div>
      <br><br>
      <br>
    </div>
  <?php endwhile;
  $jsonData = json_encode($phpArray);

  ?>

</body>












<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=61fd08d92e9386e61427827e" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://assets-global.website-files.com/61fd08d92e9386e61427827e/js/webflow.eda963208.js" type="text/javascript"></script>
<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
<script>
  function generatePDF() {
    const element = document.getElementById("contentx");
    html2pdf()
      .from(element)
      .save();
  }
  $(document).ready(function() {
    var jsonData = <?php echo $jsonData; ?>;

    $.each(jsonData, function(index, value) {
      // Generate the QR code
      var qrcode = new QRCode(document.getElementById(value + "_qrcode"), {
        text: value,
        width: 128,
        height: 128,
      });
    });
    generatePDF();
  });
</script>

</html>