<?php
include "../../conn.php";
session_start();
if (isset($_GET['is'])) {
    $xx = $_GET['is'];
    $s1  = mysqli_query($con, "SELECT * FROM staff where username = '$xx'");
    $xxx = mysqli_num_rows($s1);
    if ($xxx < 1) {
        header("location:../index.php");
        exit;
    } else {
        $users = $_SESSION['etestx'] = $xx;
        // header("location: home.php");
        // exit;
    }
}
if (!isset($_SESSION['etestx'])) {
    header("location:../index.php");
} else {
    $users = $_SESSION['etestx'];
    $s1  = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
    $sh1 = mysqli_fetch_array($s1);
    $name1 = $sh1['fname'] . " " . $sh1['lname'];
    $department = $sh1['department'];
}
?>

<!DOCTYPE html>
<html>

<head>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="utf-8">
    <meta name="language" content="EN">
    <meta name="viewport" content="width=device-width, initial- scale=1.0">
    <title>E test platform</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="datatable/css/dataTables.bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="../font-awesome/css/font-awesome.min.css">
    <link href="../../img/logo.png" rel="icon">
    <link href="../../img/logo.png" rel="apple-touch-icon">
</head>

<body>

    <div id="throbber" style="display:none; min-height:120px;"></div>
    <div id="noty-holder"></div>
    <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="home.php">
                    <h4><i class="fa fa-graduation-cap "></i> CBT Platform</h4>
                </a>
            </div>
            <!-- Top Menu Items -->
            <ul class="nav navbar-right top-nav">
                <li><a href="#" data-placement="bottom" data-toggle="tooltip" href="#" data-original-title="Stats"><i class="fa fa-bar-chart-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?php echo $name1 ?> <b class="fa fa-angle-down"></b></a>
                    <ul class="dropdown-menu">
                        <li><a href="logout.php"><i class="fa fa-fw fa-power-off"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
            <!-- Sidebar Menu Items - These collapse to the responsive navigation menu on small screens -->
            <div class="collapse navbar-collapse navbar-ex1-collapse">
                <ul class="nav navbar-nav side-nav">
                    <li>
                        <a href="#" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-cog"></i> Settings <i class="fa fa-fw fa-angle-down pull-right"></i></a>
                        <ul id="submenu-1" class="collapse">
                            <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
                            <li><a href="logout.php"><i class="fa fa-fw fa-power-off"></i> Log out</a></li>

                        </ul>
                    </li>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </nav>

        <div id="page-wrapper">
            <div style="height:120px;" class="hidden-lg hidden-md"></div>