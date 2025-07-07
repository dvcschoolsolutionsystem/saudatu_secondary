<?php
include("../class.php");
if (!isset($_SESSION['users'])) {
    header("location:../index.php");
} else {
    $uid = $_SESSION['users'];
    $my_id = $auth->select14('employee', 'staff', 'username', $uid);
}

$user_type = $_SESSION['type'];
if ($user_type != "staff") {
    header("location:../$user_type");
}

$users = $_SESSION['users'];
$s1  = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
$sh1 = mysqli_fetch_array($s1);
$name1 = $sh1['fname'] . " " . $sh1['lname'];
$name_nav = $sh1['lname'];
$img = $sh1['picture'];
$my_roles = $sh1['role'];
if ($my_roles != "") {
    $my_role_array = json_decode($my_roles, true);
} else {
    $my_role_array = array();
}
$department = $sh1['department'];
if ($img == "") {
    $img2 = "passport/default.png";
} else {
    $img2 = $img;
}
$has_arm = $auth->Web('has_arm');


// List of lists for the sidebar nav items
// feather icons: https://feathericons.com/


$user = $_SESSION['users'];
$my_employee = $auth->select14('employee', 'staff', 'username', $user);
$disc_result  = mysqli_query($conn, "SELECT sn FROM result where set_by = '$my_employee' AND score =''");
// $disc_result  = mysqli_query($conn, "SELECT sn FROM result where score =''");
$total_disc_result = mysqli_num_rows($disc_result);

$nav_items = [
    [
        "icon" => "home",
        "name" => "Home",
        "link" => "./home.php"
    ],
    [
        "icon" => "user",
        "name" => "Profile",
        "link" => "./profile.php",
    ],
    [
        "icon" => "book-open",
        "name" => $total_disc_result > 0 ? "Manage Subjects <span class='badge badge-danger'>$total_disc_result</span>" : "Manage Subjects",
        "link" => "./subject.php",
    ],
    [
        "icon" => "award",
        "name" => "Student Performance",
        "link" => "./students_performance.php",
    ], [
        "icon" => "grid",
        "name" => "Manage Class",
        "link" => "./manage_class.php",
    ], [
        "icon" => "award",
        "name" => "Attendance",
        "link" => "./attendance.php",
    ],
    [
        "icon" => "monitor",
        "name" => "CBT",
        "link" => "../cbt",
    ],
];

// if ($auth->countall3('college', 'dean', $my_id) > 0) {
//     array_push($nav_items, [
//         "icon" => "grid",
//         "name" => "Manage Faculty",
//         "link" => "./manage_faculty.php",
//     ]);
// }

// if ($auth->countall3('department', 'HOD', $my_id) > 0) {
//     array_push($nav_items, [
//         "icon" => "grid",
//         "name" => "Manage Class",
//         "link" => "./manage_class.php",
//     ]);
// }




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
$extra_nav6 = [
    "icon" => "bell",
    "name" => "Announcement",
    "link" => "./canoucement.php"
];
$extra_nav7 = [
    "icon" => "calendar",
    "name" => "Calendar",
    "link" => "./calendar.php"
];
$extra_nav8 = [
    "icon" => "award",
    "name" => "Student Performance",
    "link" => "./students_performance.php",
];
$extra_nav9 = [
    "icon" => "message-square",
    "name" => "Bulk Message",
    "link" => "./bulk_message.php"
];
$extra_nav12 = [
    "icon" => "grid",
    "name" => "Manage Department",
    "link" => "./manage_class.php"
];
$extra_nav11 = [
    "icon" => "book-open",
    "name" => "Manage Faculty",
    "link" => "./mcollege.php"
];
$new_arr = array();
// array_push($nav_items, $extra_nav11);
// array_push($nav_items, $extra_nav12);
// array_push($nav_items, $extra_nav9);
// array_push($nav_items, $extra_nav8);
// array_push($nav_items, $extra_nav7);
// array_push($nav_items, $extra_nav6);
// array_push($nav_items, $extra_nav4);
// array_push($nav_items, $extra_nav3);
// array_push($nav_items, $extra_nav2);

// foreach ($my_role_array as $role_id) {
//     $id = intval($role_id);
//     $new = "extra_nav$id";
//     $add = $$new;
//     if (in_array($add, $nav_items)) {
//         continue;
//     }
//     if (!empty($add)) {
//         array_push($nav_items, $add);
//     }
// }

// List of lists for the mini sidebar nav items
$mini_nave_items = [
    [
        "icon" => "lock",
        "name" => "Change password",
        "link" => "cpassword.php"
    ],
    [
        "icon" => "log-out",
        "name" => "Logout",
        "link" => "../logout.php",
    ],
];

$role = "admin";


$cal  = mysqli_query($con, "SELECT * FROM  calender ");
$sh2 = mysqli_fetch_array($cal);
$return2 = $current_session = $sh2['session'];
$return1 = $current_semester = $sh2['current_term'];
$school_name = $name = $sh2['school_name'];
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <title><?= $school_name ?>|Staff portal</title>

    <style>
        .loading {
            display: none;
        }
    </style>



</head>