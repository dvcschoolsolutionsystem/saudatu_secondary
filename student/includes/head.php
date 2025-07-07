<?php
include("../class.php");
if (!isset($_SESSION['users'])) {
    header("location:../index.php");
}

$user_type = $_SESSION['type'];
if ($user_type != "student") {
    header("location:../$user_type");
}

$users = $_SESSION['users'];
// $matric_no = $auth->select14('userid', 'users', 'userid2', $users);
$s1 = mysqli_query($con, "SELECT * FROM students where username = '$users'");
$sh1 = mysqli_fetch_array($s1);
$name1 = $my_name = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];
$name_nav = $my_name = $sh1['lname'];
$img = $sh1['picture'];
if ($img == '') {
    $img2 = 'passport/default.png';
} else {
    $img2 = $img;
}
$my_class = $class = $sh1['class'];
$student = $admission_no = $admission = $sh1['admission_no'];
$arm = $sh1['arm'];
// $department = $sh1['department'];
// $dept_id = $auth->select14('sn', 'department', 'dept_code', $department);

$level = "$class $arm";

// Get amount of notification
$sl18 = mysqli_query($con, "SELECT * FROM notification  where admission = '$users' and status = '0' ");
$num1 = mysqli_num_rows($sl18);

// List of lists for the sidebar nav items
$notification_btn_link = "";
$nav_items = [
    [
        "icon" => "home",
        "name" => "Home",
        "link" => "home.php"
    ],
    [
        "icon" => "credit-card",
        "name" => "Finance",
        "link" => "finance.php",
    ],
    [
        "icon" => "book-open",
        "name" => "Subjects",
        "link" => "subject.php",
    ],
    [
        "icon" => "grid",
        "name" => "Time table",
        "link" => "time_table.php",
    ],
    [
        "icon" => "user",
        "name" => "Profile",
        "link" => "profile.php",
    ],
    [
        "icon" => "award",
        "name" => "Result",
        "link" => "result.php",
    ],
    [
        "icon" => "monitor",
        "name" => "CBT",
        "link" => "../cbt",
    ],
    // [
    //     "icon" => "bell",
    //     "name" => "<c onclick='ShowNotifications()' data-toggle='modal' data-target='.noti_modal'> Notification <span class='badge badge-danger'>$num1</span></c>",
    //     "link" => "javascript:;",
    // ]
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
        "link" => "../logout.php",
    ],
];


$role = "admin";


$name = $auth->select12('school_name', 'calender');
$graduated = $auth->countall3('graduated', 'username', $users);
$cal  = mysqli_query($con, "SELECT * FROM  calender ");
$sh2 = mysqli_fetch_array($cal);
$return2 = $session = $current_session = $sh2['session'];
$return1 = $term = $sh2['current_term'];
$school_name = $sh2['school_name'];
$currency = "₦";
$school_name = $auth->select12('name', 'det');
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="../img/logo.png" rel="icon">
    <link href="../img/logo.png" rel="apple-touch-icon">
    <!-- New css -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/css/feather-icon.css">
    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <title><?= $school_name ?> | Student portal</title>





</head>