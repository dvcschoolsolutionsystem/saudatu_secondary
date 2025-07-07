<?php include("../conn.php") ?>
<?php session_start();
if (!isset($_SESSION['users'])) {
    header("location:../index.php");
}

$users = $_SESSION['users'];
$s1 = mysqli_query($con, "SELECT * FROM students where matric_no = '$matric_no'");
$sh1 = mysqli_fetch_array($s1);
$name1 = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];
$img = $sh1['picture'];
if ($img == '') {
    $img1 = 'passport/default.png';
} else {
    $img1 = $img;
}
$level = $sh1['level'];
$student = $sh1['matric_no'];

// Get amount of notification
$user = $_SESSION['users'];
$sl18 = mysqli_query($con, "SELECT * FROM notification  where matric_no = '$user' and status = '0' ");
$num1 = mysqli_num_rows($sl18);

// List of lists for the sidebar nav items
$nav_items = [
    [
        "icon" => "user",
        "name" => "Home",
        "link" => "home.php"
    ],
    [
        "icon" => "user",
        "name" => "Finance",
        "link" => "finance.php",
    ],
    [
        "icon" => "user",
        "name" => "Course Registration",
        "link" => "course_reg.php",
    ],
    [
        "icon" => "user",
        "name" => "Courses",
        "link" => "subject.php",
    ],
    [
        "icon" => "user",
        "name" => "Time table",
        "link" => "time_table.php",
    ],
    [
        "icon" => "user",
        "name" => "Profile",
        "link" => "profile.php",
    ],
    [
        "icon" => "user",
        "name" => "Result",
        "link" => "result.php",
    ],
    [
        "icon" => "user",
        "name" => "CBT",
        "link" => "https://hapacollege.org.ng/etest",
    ],
    [
        "icon" => "user",
        "name" => "Notification <span class='badge badge-danger'>$num1</span>",
        "link" => "#",
    ],
];

// List of lists for the mini sidebar nav items
$mini_nave_items = [
    [
        "icon" => "user",
        "name" => "Change password",
        "link" => "cpassword.php"
    ],
    [
        "icon" => "user",
        "name" => "Logout",
        "link" => "logout.php",
    ],
];

$role = "admin";

include("../class.php");
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="logo.png" rel="icon">
    <link href="logo.png" rel="apple-touch-icon">

    <!-- Icons -->
    <link rel="stylesheet" href="/assets/css/feather-icon.css">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="datepicker.css">

    <!-- New css -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hapa College | Student portal</title>
</head>

<body>
    <main id="super-box">
        <?php include("../extras/navbar.php") ?>

        <!-- Main content -->
        <section class="viewbox">

            <div class="viewbox-nav">
                <h1><?= $title ?></h1>

                <div id="droppy" class="dropdown">
                    <div class="profile-bar dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="image">
                            <img src="<?= $img2 ?>" alt="">
                        </div>
                        <div class="content">
                            <p>
                                <?= $name1 ?>
                            </p>
                            <span class="badge bg-secondary"><?= $role ?></span>
                        </div>
                    </div>

                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="top: 20px;">

                        <?php foreach ($mini_nave_items as $item) { ?>
                            <li>
                                <a href="<?= $item['link'] ?>" class="dropdown-item">
                                    <span class="icon"><i data-feather="<?= $item['icon'] ?>"></i></span>
                                    <span>
                                        <?= $item['name'] ?>
                                    </span>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>

                <button id="sidebarBtn">
                    <i data-feather="menu"></i>
                </button>
            </div>

            <?php
            $user = $_SESSION['users'];
            $sl190 = mysqli_query($con, "SELECT * FROM notification  where matric_no = '$user' order by sn desc limit 4");
            while ($sh90 = mysqli_fetch_array($sl190)) {
                $snx = $sh90['sn'];
                $title = $sh90['title'];
                $body = $sh90['content'];
                $sender = $sh90['sender'];
                $date = $sh90['dates'];
            ?>
                <div class="modal fade bs-example-modal-sm<?php echo $snx ?>" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content" style="padding: 10px;">
                            <div class="modal-header">
                                <?php echo $title ?>
                            </div>
                            <?php echo $body ?>
                            <div class="modal-footer">
                                <p>From:<?php echo $sender ?></p><small><i>
                                        <?php echo $date ?>
                                    </i></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
            <script type="text/javascript">
                $(document).ready(function() {
                    $('#bell').click(function() {
                        var bell = "bell";
                        $.ajax({
                            url: "upate.php",
                            method: "POST",
                            data: {
                                bell: bell
                            },
                            success: function(data) {
                                $(".badge").html(data)
                            }
                        })
                    })
                })
            </script>