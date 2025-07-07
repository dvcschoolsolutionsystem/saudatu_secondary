<?php
include("class2.php");
// $sql = mysqli_query($conn, "SELECT * FROM users WHERE type='student'");
// while ($row = mysqli_fetch_array($sql)) {
//   $userid = $row['userid'];
//   $sn = $row['sn'];
//   $new_id = trim($userid);
//   $auth->update5('students', 'admission_no', $new_id, 'admission_no', $userid);
//   $auth->update5('users', 'userid', $new_id, 'sn', $sn);
// }
// exit;
ob_start();
?>
<?php
if (isset($_SESSION['users'])) {
  $session_type = $_SESSION['type'];
  if ($session_type == "admin") {
    header("location:admin/home.php");
  } elseif ($session_type == "staff") {
    header("location:staff/home.php");
  } elseif ($session_type == "student") {
    header("location:student/home.php");
  } else {
    header($_SERVER['PHP_SELF']);
  }
}

?>
<!DOCTYPE html>
<html>

<head>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial- scale=1.0">
  <link rel="stylesheet" type="text/css" href="css.css">
  <title><?= $auth->Web('name') ?> | School Solution Systems Login Page</title>
  <link href="<?= $auth->Web('logo') ?>" rel="icon">
  <link href="<?= $auth->Web('logo') ?>" rel="apple-touch-icon">
  <style type="text/css">
    body {
      background-image: url("img/bg.jpg");
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-size: cover;
    }

    .panel-body a {
      color: #666;
      font-style: 12px;
      text-align: center;
    }

    #text_1 {
      text-align: center;
      color: #666;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-lg-offset-4 col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3" id="panel_1" style="display: none;">
        <div class="panel panel-info" id="panel_1">
          <div class="panel-heading" id="p_heading">
            <p class="text-center"><img src="<?= $auth->Web('logo') ?>" class="img-responsive logo"></p>
            <h4 class="text-center"><?= $auth->Web('name') ?></h4>
          </div>
          <div class="panel-body">

            <?php
            /*login function */
            function Goin()
            {
              global $con, $auth;
              $passme = mysqli_real_escape_string($con, $_POST['password']);
              $username = mysqli_real_escape_string($con, $_POST['username']);
              $errors = $success = array();

              // $query = mysqli_query($con,)
              $sqlstr = "SELECT * FROM users where userid = '$username'";
              $stmt = $con->prepare($sqlstr);
              if ($stmt) {
                $stmt->execute();
                $result = $stmt->get_result();
                $count = $result->num_rows;
                if ($count == 1) {
                  $row = $result->fetch_assoc();
                  $password = $row['password2'];
                  if (1 == 1) {
                    // if (password_verify($passme, $password)) {
                    setcookie('email', $username, time() + 60 + 60 * 7);
                    $_SESSION['users'] = $row['userid2'];
                    $_SESSION['type'] = $row['type'];
                    $type = $row['type'];
                    if ($type == "parent") {
                      $_SESSION['users2'] = $row['student_adm_no'];
                    } else {
                      $_SESSION['users2'] = $row['userid'];
                    }
                    $active = $row['active'];
                    $presence = $row['presence'];
                    $queery2 = mysqli_query($con, "UPDATE users set status ='1' where userid2='" . $_SESSION['users'] . "'");
                    if ($type == "admin") {
                      header("location:admin/home.php");
                      exit();
                    } elseif ($type == "staff") {
                      if ($presence == '0') {
                        session_destroy();
                        array_push($errors, "You are not a staff of this school hence you can no longer access this portal");
                      } else {
                        header("location:staff/home.php");
                        exit();
                      }
                    } elseif ($type == "parent") {
                      if ($presence == '0') {
                        session_destroy();
                        array_push($errors, "Your account can no longer access this portal");
                      } else {
                        header("location:parent/home.php");
                        exit();
                      }
                    } elseif ($type == "student") {
                      if ($active == '0' and $presence == '1') {
                        session_destroy();
                        array_push($errors, "You are not an active student hence you can no longer access this portal");
                      } elseif ($presence == '0') {
                        session_destroy();
                        array_push($errors, "You are no longer a student of this School hence you cannot access this portal");
                      } else {
                        header("location:student/home.php");
                        exit();
                      }
                    } else {
                      array_push($errors, "Wrong username or password");
                    }
                  } else {
                    array_push($errors, "Wrong username or password");
                  }
                } else {
                  if ($auth->countall3('students', 'lname', $username) == 1) {
                    $pass = $auth->select14('fname', 'students', 'lname', $username);
                    $admission_no = $auth->select14('admission_no', 'students', 'lname', $username);
                    $password2 = password_hash($pass, PASSWORD_DEFAULT);
                    $username2 = md5($username);
                    $type = "parent";
                    $date = date("d-m-y");
                    $sql = mysqli_query($con, "INSERT INTO users(userid,userid2,password2,type,dates,student_adm_no)VALUES('$username','$username2','$password2','$type','$date','$admission_no')");
                    if (!$sql) {
                      array_push($errors, mysqli_error($con));
                    } else {
                      if (password_verify($passme, $password2)) {
                        setcookie('email', $username, time() + 60 + 60 * 7);
                        $_SESSION['users'] = $username2;
                        $_SESSION['users2'] = $admission_no;
                        $_SESSION['type'] = $type;

                        header("location:parent/home.php");
                        exit();
                      } else {
                        array_push($errors, "Wrong username or password.");
                      }
                    }
                  } else {
                    array_push($errors, "Wrong username or password.");
                  }
                }
              } else {
                array_push($errors, "Internal error occured. ERR:" . $con->error);
              }
              if (count($errors) > 0) {
                foreach ($errors as $error) {
            ?>
                  <div class="alert alert-danger ">
                    <a href="#" class="close" data-dismiss="alert">
                      &times;
                    </a>
                    <?= $error ?>
                  </div>
            <?php
                }
              }
            }
            if (isset($_POST['login'])) {
              Goin();
            }
            ?>
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF'] ?>">
              <div class="input-group">
                <span class="input-group-addon " id="addon1"><span class="glyphicon glyphicon-user"></span></span>
                <input type="" name="username" placeholder="Username" class="form-control" aria-describedby="addon1">
              </div>
              <br>
              <div class="input-group">
                <span class="input-group-addon" id="addon2"><span class="glyphicon glyphicon-lock"></span></span>
                <input type="password" name="password" placeholder="password" class="form-control" aria-describedby="addon2">
              </div>
              <br>
              <p id="text_1"><input type="checkbox" name="remember" class="from-control"> Remember me<br>
              </p>
              <p id="text_1"><a href="fpassword.php">click here to reset password</a></p>
          </div>
          <div class="panel-heading" id="p_footer">
            <p class="text-center"><button type="submit" name="login" class="btn btn-lg" id="btn"><span class="glyphicon glyphicon-log-in"></span> Login</button></p>
          </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script type="text/javascript" src='jquery.js'></script>
  <script src="bootstrap/js/bootstrap.js"></script>
  <script type="text/javascript">
    $(window).load(function() {
      $('#panel_1').fadeIn(500)
    })
  </script>
</body>

</html>