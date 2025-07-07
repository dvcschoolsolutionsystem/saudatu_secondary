<!DOCTYPE html>
<html>
<head>
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<meta charset="utf-8">
	<meta name="language" content="EN">
	<meta name="viewport" content="width=device-width, initial- scale=1.0">
	<title>test page</title>
	<link rel="stylesheet" type="text/css" href="css.css">
</head>
<body>
<div class="container-fluid">
<div class="row">
<?php include("header.php") ?>
	<div class="col-lg-12">
	<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8">
	<div class="panel panel-info">
	<div class="panel-body">
		<img src="questions_picture/1253apxa3.gif" class="img-responsive" style="width:500px; height: 300px; margin-right: auto; margin-left: auto;">
	</div>
		<div class="panel panel-body">
			this is me
		</div>


		<div class="panel-footer">
			
		</div>
	</div>
	</div>
	<div class="col-lg-1 col-md-1 col-sm-1">
	<script type="text/javascript" src='jquery.js'></script>
		<script language="JavaScript">
<!--
var hoursleft = 0;
var minutesleft = 0;			// you can change these values to any value greater than 0
var secondsleft = <?php echo $time1 ?>;
var millisecondsleft = 0;
var finishedtext = "Countdown finished!" // text that appears when the countdown reaches 0
end = new Date();
end.setHours(end.getHours()+hoursleft);
end.setMinutes(end.getMinutes()+minutesleft);
end.setSeconds(end.getSeconds()+secondsleft);
end.setMilliseconds(end.getMilliseconds()+millisecondsleft);
function cd(){
	now = new Date();
	diff = end - now;
	diff = new Date(diff);
	var msec = diff.getMilliseconds();
	var sec = diff.getSeconds();
	var min = diff.getMinutes();
	var hr = diff.getHours()-1;
	my_cal = hr*60 + min;
	if (min < 10){
		min = "0" + min;
	}
	if (sec < 10){
		sec = "0" + sec;
	}
	if(msec < 10){
		msec = "00" +msec;
	}
	else if(msec < 100){
		msec = "0" +msec;
	}
	my_cal = hr*60 + min;
	if(now >= end){
		clearTimeout(timerID);
		//document.getElementById("cdtime").innerHTML = finishedtext;
		//alert("time allocated over")

	}
	else{
	document.getElementById("cdtime").innerHTML = hr+ ":"+ min + ":" + sec;


	}		// you can leave out the + ":" + msec if you want...
			// If you do so, you should also change setTimeout to setTimeout("cd()",1000)
	timerID = setTimeout("cd()", 10); 

}

window.onload = cd;
//-->
</script>
<h5 style="font-family:calabri;">Time left</h5>
<span id="cdtime" style="font-size: 20px; font-family: digifacewilde;">loading countdown...</span>

	</div>
				</div>
				</div>
	</div>
</div>	
</div>
<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
          <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content" style="padding: 10px;">
              <div class="modal-header"><span class="glyphicon glyphicon-alert"></span> Warning</div>
              <p style="font-weight: bold;" > You are about to make the final submitio for this exam<br>
                <small>
               click on cancle to return back to your exam and click on submit to make final submition note that once you make the final submition you cannot access this page again
                 </small>
              </p>
              <div class="modal-footer">
                <button class="btn btn-sm btn-danger" data-dismiss="modal">cancle</button>
                <a href="final.php?abcd1234abcd=<?php echo $is ?>" class="btn btn-sm btn-success">Submit</a>
              </div>
            </div>
          </div>
        </div>
<script src="bootstrap/js/bootstrap.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
	$('.opt').click(function(){
		var val = $(this).val();
		var no = "<?php echo $no ?>";
		var adno = "<?php echo $adno ?>";
		var exam_code = "<?php echo $is ?>";
		//alert(exam_code);
		$.ajax({
				url:"save.php",
				method:"POST",
				data:{no:no, val:val, adno:adno, exam_code,exam_code},
				success:function(data){ 
               	//alert(data)
               }
           });
	})
	})
</script>
<script type="text/javascript">
	var time = 1;
	var adno = "<?php echo $adno ?>";
	var exam_code = "<?php echo $is ?>";
	setInterval(function(){
	$.ajax({
				url:"save.php",
				method:"POST",
				data:{time:time, adno:adno, exam_code,exam_code},
				success:function(data){ 
               	$('#data').html(data)
               	if(data == "time up"){
               	window.location.replace("final.php?abcd1234abcd=<?php echo $is ?>");
               	}
               }
           });
	},1000);

</script>
</body>
</html>