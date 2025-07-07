<?php
header('content-Type: application/vnd.ms-excel');
header('content-disposition:attachment; filename='.rand().'.xls');
echo $_GET['data'];

?>