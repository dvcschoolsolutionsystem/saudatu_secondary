<?php
include("../class.php");
$session = $auth->Calender('session');
$term = $auth->Calender('current_term');
$show = mysqli_query($con, "SELECT * from event WHERE session = '$session'");
while ($op = mysqli_fetch_array($show)) {
	$event_id = $op['sn'];
	$event = $op['event'];
	$date = $op['date'];
	$time = $op['time'];
	$venue = $op['venue'];
	echo "<tr>
			<td>$event</td>
			<td>$date</td>
			<td>$time</td>
			<td>$venue</td>
			<td>
				<a href='delete_event.php?is=$event_id' class='btn btn-danger'><span class='glyphicon glyphicon-trash' title='delete' ></span> Delete</a>
				<a href='bulk_message.php?event_id=$event_id' class='btn btn-info' data='$event_id'><span class='glyphicon glyphicon-envelope' title='delete' ></span> Send Reminder</a></td>
			</tr>";
}
