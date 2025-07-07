<?php
include("../class.php");
if (!isset($_SESSION['users'])) {
    header("location:../index.php");
}
$user_type = $_SESSION['type'];
if ($user_type != "admin") {
    header("location:../$user_type");
}

$users = $_SESSION['users'];
$s1 = mysqli_query($con, "SELECT * FROM admin where username = '$users'");
$sh1 = mysqli_fetch_array($s1);
$name1 = $sh1['fname'] . " " . $sh1['lname'];
$name_nav = $sh1['lname'];
$img = $sh1['picture'];
$position = $sh1['position'];
if ($img == "") {
    $img2 = "passport/default.png";
} else {
    $img2 = $img;
}

$my_role_array = $sh1['role'];
if ($my_role_array == "") {
    $my_role_array = array();
} else {
    $my_role_array = json_decode($my_role_array, true);
}
// print_r($my_role_array);
// exit();

// List of lists for the sidebar nav items
// feather icons: https://feathericons.com/

$has_arm = $auth->Web('has_arm');
$nav_items = [
    [
        "icon" => "home",
        "name" => "Dashboard",
        "link" => "./home.php"
    ],

];
$extra_nav1 = [
    "icon" => "users",
    "name" => "Manage Admin",
    "link" => "./madmin.php",
];
$extra_nav2 = [
    "icon" => "users",
    "name" => "Manage Staff",
    "link" => "./mstaff.php",
];
$extra_nav3 = [
    "icon" => "users",
    "name" => "Manage Students",
    "link" => "./m_stu_cat.php",
];
$extra_nav4 = [
    "icon" => "credit-card",
    "name" => "Manage Fees",
    "link" => "./mfees.php"
];
$extra_nav5 = [
    "icon" => "lock",
    "name" => "Lock Result",
    "link" => "./lock_result.php"
];
$extra_nav6 = [
    "icon" => "book-open",
    "name" => "Manage Subjects",
    "link" => "./m_sub_cat.php"
];
$extra_nav7 = [
    "icon" => "bell",
    "name" => "Announcement",
    "link" => "./canoucement.php"
];
$extra_nav8 = [
    "icon" => "calendar",
    "name" => "Calendar",
    "link" => "./calendar.php"
];
$extra_nav9 = [
    "icon" => "bar-chart",
    "name" => "Student Performance",
    "link" => "./students_performance.php"
];
$extra_nav10 = [
    "icon" => "users",
    "name" => "Manage Class",
    "link" => "./mclass.php"
];
$extra_nav_promotion = [
    "icon" => "bell",
    "name" => "Promotion Exercise",
    "link" => "./promotion.php"
];
$extra_nav12 = [
    "icon" => "message-square",
    "name" => "Bulk Message",
    "link" => "./bulk_message.php"
];
$extra_nav13 = [
    "icon" => "calendar",
    "name" => "Timetable",
    "link" => "./time_table.php"
];
$extra_nav14 = [
    "icon" => "file",
    "name" => "Vet Result",
    "link" => "./pro_arm.php"
];
$extra_nav15 = [
    "icon" => "grid",
    "name" => "Manage Departments",
    "link" => "./mdepartment.php"
];

$extra_nav16 = [
    "icon" => "lock",
    "name" => "Lock Student Result",
    "link" => "./lock_student_result.php"
];
// $extra_nav11 = [
//     "icon" => "book-open",
//     "name" => "Manage Faculty",
//     "link" => "./mcollege.php"
// ];
// $extra_nav13 = [
//     "icon" => "activity",
//     "name" => "Activity Log",
//     "link" => "./logs.php"
// ];
$new_arr = array();
foreach ($my_role_array as $role_id) {
    $id = intval($role_id);
    $new = "extra_nav$id";
    $add = $$new;
    if (!empty($add)) {
        array_push($nav_items, $add);
        // array_push($new_arr, $new);
    }
}

array_push($nav_items, $extra_nav_promotion);
// print_r($nav_items);
// exit();

// List of lists for the mini sidebar nav items
$mini_nave_items = [
    [
        "icon" => "lock",
        "name" => "Change password",
        "link" => "cpassword.php"
    ],
    [
        "icon" => "user",
        "name" => "Admin Profile",
        "link" => "profile.php",
    ],
    [
        "icon" => "log-out",
        "name" => "Logout",
        "link" => "../logout.php",
    ],
];

$role = "admin";
$school_name = $auth->select12('name', 'det');

?>


<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="../<?= $auth->Web('logo') ?>" rel="icon">
    <link href="../<?= $auth->Web('logo') ?>" rel="apple-touch-icon">
    <!-- New css -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/css/feather-icon.css">
    <link rel="stylesheet" href="../assets/alert.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <input type="hidden" id="redr_add">

    <title><?= $school_name ?> | Admin portal</title>
    <style>
        .loading {
            display: none;
        }

        input[type='text'],
        input[type='number'],
        input[type='tel'],
        input[type='email'],
        input[type='password'],
        textarea {
            font-size: 16px;
        }
    </style>
</head>