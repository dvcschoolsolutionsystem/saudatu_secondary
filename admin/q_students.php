	<?php
	include("../class.php");
	?>
	<div class='table-responsive' style='padding:6px; font-size: 11px;'>
		<?php
		if (isset($_POST['clas'])) {
			$clas = $_POST['clas'];
			$session = $auth->Calender('session');
			$term = $auth->Calender('current_term');
			$school_name = $auth->Calender('school_name');
			if ($term == 1) {
				$tpre = "st";
			} elseif ($term == 2) {
				$tpre = "nd";
			} else {
				$tpre = "rd";
			}
			$class = $auth->select14('class', 'class', 'sn', $clas);
			echo "
			<h4 class='text-center'>$school_name</h4>
	        <h4 style='text-align: center;'>List of cleared students in $class $session session</h4>
	        <table class='res_table datatable_tag table table-bordered table-striped'>
	        <tr>
	        <th>SN</th>
	        <th>Name</th> 
	        <th>Admission number</th>
	        <th>Total Fees</th>
	        <th>Total Paid</th>
	        <th>Balance</th>
	        <th>Status</th>
	        </tr>";
			$n = 0;
			$sl1 = mysqli_query($con, "SELECT * FROM  students where class = '$class'");
			while ($sh1 = mysqli_fetch_array($sl1)) {
				$name = $sh1['fname'] . " " . $sh1['lname'];
				$department = $sh1['department'];
				$class = $sh1['class'];
				$arm = $sh1['arm'];
				$admission = $sh1['admission_no'];

				$n++;



				$tsum = $tpay = 0;
				$sl2 = mysqli_query($con, "SELECT * FROM fees where participant = '$admission' OR participant = 'all' OR type = 'class' AND  session = '$session'");
				while ($sh2 = mysqli_fetch_array($sl2)) {
					$sn1 = $sh2['sn'];
					$type = $sh2['type'];
					if ($type == "class") {
						$participant = $sh2['participant'];
						$arr = explode(",", $participant);
						if (!in_array($class, $arr)) {
							continue;
						}
					}
					$title = $sh2['title'];
					$amount = $sh2['amount'];
					$tsum += $amount;
				}

				$mis3 = mysqli_query($con, "SELECT * FROM paid_fees where  student = '$admission' and session = '$session' ");
				$num1 = mysqli_num_rows($mis3);
				if ($num1 > 0) {
					$check = mysqli_query($con, "SELECT SUM(amount) AS ttotal  FROM paid_fees where student = '$admission' and session = '$session' ");
					$res = mysqli_fetch_array($check);
					$tpay = $res['ttotal'];
				}
				$balance = $tsum - $tpay
		?>
				<tr>
					<td><?php echo $n ?></td>
					<td><?php echo $name ?></td>
					<td><?php echo $admission ?></td>
					<td><?php echo number_format($tsum) ?></td>
					<td><?php echo number_format($tpay) ?></td>
					<td><?php echo number_format($balance) ?></td>
					<td><?php if ($balance > 0) {
							echo "Not Cleared";
						} else {
							echo "Cleared";
						}

						?></td>
				</tr>


			<?php
			}
			?>
			</table>
	</div>
	<p class="text-center"><button class="btn" onclick="generatePDF()"><span class="glyphicon glyphicon-print"></span> Print</button></p>
	<?php
		}
	?>