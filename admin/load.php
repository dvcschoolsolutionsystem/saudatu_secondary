<?php
include "../class.php";

if (isset($_GET['key'])) {
    $key = trim($_GET['key']);
    extract($_GET);

    if ($key == "FetchDept") {
        $table = "department2";
        if ($x == "Teaching Staff") {
            $table = "department";
        }
?>
        <select name="department" class="form-control" required>
            <option value="">Select Department</option>
            <?php
            $sqlstr = "SELECT * FROM $table ORDER BY department";
            $stmt = $conn->prepare($sqlstr);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) :
                extract($row);
            ?>
                <option value="<?= $dept_code ?>"><?= $department ?></option>
            <?php endwhile; ?>
        </select><br>

    <?php }


    if ($key == "ConfirmPayment") {
        if ($auth->countall3('pin', 'pin', $pin) < 1) {
            echo "PIN: $pin not found";
        } elseif ($auth->countall5('pin', 'pin', $pin, 'admission', $student) < 1) {
            echo "Pin not associated with this student";
        } elseif ($auth->countall7('pin', 'pin', $pin, 'admission', $student, 'fees_id', $fee) < 1) {
            echo "Pin not associated with this payment";
        } else {
            $status = $auth->select16('status', 'pin', 'pin', $pin, 'admission', $student);
            if ($status != 0) {
                echo "PIN already used";
            } else {

                $method = "manual";
                $sql3 = mysqli_query($con, "SELECT * FROM fees where code = '$fee' ");
                $sh3 = mysqli_fetch_array($sql3);
                $date = date('d-m-y');
                $receipt = rand(1000000, 1000000000);
                $is = $sh3['sn'];
                //$q2 = $sh3['title'];
                $q4 = $student;
                $q5 = $sh3['amount'];
                $q6 = $sh3['title'];
                $payment_session = $sh3['session'];
                $term = $sh3['term'];
                $sql4 = mysqli_query($con, "INSERT into paid_fees (term,fees_id,student,receiptid,dates,amount,title,session,reference_id,method) 
                VALUES ('$term','$is', '$q4','$receipt','$date','$q5','$q6','$payment_session','$pin','$method')");

                if (!$sql4) {
                    echo "An error occurred. Please try again.";
                } else {
                    $users = $_SESSION['users'];
                    $amt = number_format($q5, 2);
                    $details = "$users confirmed a payment with PIN: $pin for student: $student (#$amt)";
                    $auth->Log($users, 'admin', 'confirmed_payment', $details);
                    $auth->update5('pin', 'status', 1, 'pin', $pin);
                    $auth->update5('pin', 'used_date', $date, 'pin', $pin);
                    echo "Payment confirmed successfully.";
                }
            }
        }
    }



    if ($key == "FetchFee") {
    ?>
        <label>Select Fee</label>
        <select required name="fee" class="form-control search_select change">
            <option value="">Select Fee</option>
            <?php
            $my_fees = $auth->GetFees($student, $session, $term);
            foreach ($my_fees as $code1) {
                $sl2 = mysqli_query($con, "SELECT * FROM fees where code = '$code1'");
                while ($sh2 = mysqli_fetch_array($sl2)) {
                    $sn1 = $sh2['sn'];
                    $title = $sh2['title'];
                    $amount = $sh2['amount'];
                    $mis3 = mysqli_query($con, "SELECT * FROM paid_fees where fees_id = '$sn1' and student = '$student' ");
                    $num1 = mysqli_num_rows($mis3);
                    if ($num1 > 0) {
                        continue;
                    }
            ?>
                    <option value="<?= $code1 ?>"><?= $title ?> (#<?= number_format($amount, 2) ?>)</option>
            <?php
                }
            }
            ?>
        </select><br>
        <label>Payment receipt/Teller number</label>
        <input type="text" required name="teller" class="form-control"><br>
        <div class="form-group">
            <p class="text-center"><button class="btn btn-pink" name="create">Generate PIN for <?= $auth->select14('lname', 'students', 'admission_no', $student) . ' ' . $auth->select14('fname', 'students', 'admission_no', $student) ?></button></p>
        </div>
    <?php }



    if ($key == "FetchClass") {
        $type = $auth->select14('type', 'class', 'sn', $value);
    ?>
        <option value="">Select subject</option>
        <?php
        $get_function = mysqli_query($con, "SELECT * FROM subject WHERE participant='$type'");
        while ($show_function = mysqli_fetch_array($get_function)) {
            $sn = $show_function['sn'];
            $title = $show_function['title'];
            $type = $show_function['type'];
        ?>
            <option value="<?= $sn ?>"><?= $title ?></option>
        <?php } ?>

    <?php }




    if ($key == "FetchClassByType") {
        $ctext=ucwords($type);
        if($type=="special"){
            $ctext="Remedial";
        }
        ?>
            <option value="">Select class</option>
            <option value="all">All <?=$ctext?> classes</option>
            <?php
            $get_function = mysqli_query($conn, "SELECT sn,class FROM class WHERE type='$type' AND status = 1");
            while ($show_function = mysqli_fetch_array($get_function)) {
                $sn = $show_function['sn'];
                $class = $show_function['class'];
                ?>
                    <option value="<?= $sn ?>"><?= $class ?></option>
            <?php } ?>

    <?php }






    if ($key == "LoadLGA") {
    ?>
        <option value="">Select LGA</option>
        <?php
        if ($auth->countall3('states', 'state', $state) == 1) {
            $lga = $auth->select14('lga', 'states', 'state', $state);
            $lga = json_decode($lga, true);
            foreach ($lga as $lg) { ?>
                <option <?= $lg == $my_lga ? 'selected' : '' ?> value="<?= $lg ?>"><?= $lg ?></option>
        <?php }
        } ?>

<?php }
}

