<?php
$title = "Fee Payment";
include 'includes/head.php';
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $_SESSION['paying_id'] = $id;
  if ($auth->countall3('fees', 'sn', $id) != 1) {
    header("location:finance.php");
    exit;
  }
  $payment_title = $auth->select14('title', 'fees', 'sn', $id);
  $payment_amount = $auth->select14('amount', 'fees', 'sn', $id);

  $paid = 0;
  if ($auth->countall5('paid_fees', 'fees_id', $id, 'student', $admin_id) > 0) {
    $pay_check = mysqli_query($con, "SELECT SUM(amount) AS paid  FROM paid_fees where student = '$admin_id' and fees_id = '$id'");
    $res = mysqli_fetch_array($pay_check);
    $paid = $res['paid'];

    $payment_amount -= $paid;
  }

  if ($payment_amount < 1) {
    header("location:finance.php");
    exit;
  }
} else {
  header("location:finance.php");
  exit;
}
?>

<body>

  <main id="super-box">
    <section class="viewbox">
      <?php
      include("includes/nav.php");
      ?>

      <div class="container-fluid main-container">
        <div class="row main">
          <div class="col-lg-12 panel-container">
            <div class="panel panel-default">
              <div class="panel-heading" id="P_heading">
                <?php
                $users = $_SESSION['users'];
                $s1  = mysqli_query($con, "SELECT * FROM students where admission_no = '$my_admission_no'");
                $sh1 = mysqli_fetch_array($s1);
                $admission = $sh1['admission_no'];
                $first_name = $sh1['fname'];
                $last_name = $sh1['lname'];
                $email = $sh1['email'];
                $phone = $sh1['phone'];
                $cal  = mysqli_query($con, "SELECT * FROM  calender ");
                $sh2 = mysqli_fetch_array($cal);
                $return2 = $sh2['session'];
                $return1 = $sh2['current_term'];
                ?>
              </div>
              <div class="panel-body">
                <h4 class="text-center">Payment Summary</h4>
                <div class="row">
                  <div class="col-lg-12">
                    <div class=" alert alert-info">
                      Please ensure you have updated your profile before proceeding with this payment
                    </div>
                    <?php
                    $amount2 = $payment_amount * 100;
                    $min = $payment_amount;
                    ?>
                    <br>
                    <div class=" alert alert-warning">You are expected to pay a total amount of <?php echo "$currency " . number_format($payment_amount, 2) ?>
                    </div><br>


                    <div class="error_msg"></div>
                  </div>
                  <div class=" col-lg-6 col-lg-offset-3">
                    <table class="table table-bordered">
                      <tr>
                        <td>First Name</td>
                        <td><?php echo $first_name ?></td>
                      </tr>
                      <tr>
                        <td>Last Name</td>
                        <td><?php echo $last_name ?></td>
                      </tr>
                      <tr>
                        <td>email</td>
                        <td><?php echo $email ?></td>
                      </tr>
                      <tr>
                        <td>Phone No</td>
                        <td><?php echo $phone ?></td>
                      </tr>
                      <tr>
                        <td>Fees description</td>
                        <td><?php echo $payment_title ?></td>
                      </tr>
                      <tr>
                        <td>Amount</td>
                        <td><?php echo $currency . number_format($payment_amount, 2) ?></td>
                        <!-- <td><input type="number" name="" class="form-control amount" min="<?= $min ?>" required placeholder="enter the amount you want to pay here"></td> -->
                      </tr>
                      <tr>
                        <td colspan="2">
                          <form id="paymentForm">

                            <div class="form-submit">
                              <script src="https://js.paystack.co/v1/inline.js"></script>

                              <button type="button" class="btn btn-success btn-block" onclick="payWithPaystack()"> Pay </button>

                            </div>

                          </form>

                        </td>

                      </tr>
                    </table>
                  </div>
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
  <script>
    const paymentForm = document.getElementById('paymentForm');

    paymentForm.addEventListener("submit", payWithPaystack, false);

    function payWithPaystack() {
      var amount = "<?= $payment_amount ?>";
      var amount = parseInt(amount);

      let handler = PaystackPop.setup({
        //pk_live_d17e0fa9f8cdeb18e23ead5afc639418dc7b0cff
        key: 'pk_test_54d45f57a02618dc39534e6a31d26dc8c7a8b4e9',

        email: "<?php echo $email ?>",

        amount: amount * 100,

        firstname: "<?php echo $first_name ?>",

        lastname: "<?php echo $last_name ?>",


        ref: '' + Math.floor((Math.random() * 1000000000) + 1),


        callback: function(response) {
          let message = 'Payment complete! Reference: ' + response.reference + ". Please wait...";
          const referenceid = response.reference;
          success(message, 'error_msg');
          setTimeout(function() {
            window.location.href = "fees_authentication_2.php?reference=" + referenceid + "&amount=" + amount + " ";
          }, 1000)
        },

        onClose: function() {
          error("Payment modal was cancelled", 'error_msg');
        },

      });

      handler.openIframe();

    }
  </script>
</body>

</html>