<?php include("class2.php");
// session_destroy();
ob_start();
// if (isset($_SESSION['etestx'])) {
//   $session_type = $_SESSION['type'];
//   if ($session_type == "admin") {
//     header("location:admin/home.php");
//   } elseif ($session_type == "staff") {
//     header("location:staff/home.php");
//   } elseif ($session_type == "student") {
//     header("location:student/home.php");
//   } else {
//     die();
//   }
// }
$school_name = $auth->Web("name");
?>
<!DOCTYPE html>
<html>

<head>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial- scale=1.0">
  <title><?= $school_name ?> | eTest Login Page</title>
  <link href="<?= $auth->SiteLogo() ?>" rel="icon">
  <link href="<?= $auth->SiteLogo() ?>" rel="apple-touch-icon">
  <style type="text/css">
    body {
      margin: 0px;
      padding: 0px;
      background-image: url("img/background.jpg");
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-size: cover;
      color: #ddafb7;
    }

    .overlay {
      width: 100%;
      height: 100%;
      position: absolute;
      top: 0;
      left: 0;
      background: #d7d7d7;
      opacity: 0.6;
      z-index: -1;
    }

    .panel-body a {
      color: #666;
      font-style: 12px;
      text-align: center;
    }

    #text_1 {
      text-align: center;
      color: #ddafb7;
    }

    #panel_1 {
      margin-top: 40%;
      min-height: 300px;
    }

    #footer {
      color: #FFF;
    }

    #header {
      font-weight: bold;
    }
  </style>
</head>

<body>
  <div class="overlay"></div>
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-lg-offset-4 col-md-6 col-md-offset-3 col-sm-6 col-sm-offset-3 col-xs-12">
        <h3 id="header" style="text-align:center"><?= $school_name ?> CBT Login Page</h3>
        <div class="panel panel-default" id="panel_1">
          <div class="panel-body">
            <p class="text-center"><img src="<?= $auth->SiteLogo() ?>" style="width: 80px; height: 80px; margin-top: -60px;"></p>

            <br>
            <?php
            /*login function */
            function Goin()
            {
              global $con, $auth;
              $passme = mysqli_real_escape_string($con, $_POST['password']);
              $username = mysqli_real_escape_string($con, $_POST['username']);
              $my_pass = $auth->select14('password2', 'users', 'userid', $username);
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
                  if (password_verify($passme, $password)) {
                    setcookie('email', $username, time() + 60 + 60 * 7);
                    $_SESSION['etestx'] = $row['userid2'];
                    $_SESSION['etest2'] = $row['userid'];
                    $_SESSION['type'] = $row['type'];
                    $type = $row['type'];
                    $active = $row['active'];
                    $presence = $row['presence'];
                    $queery2 = mysqli_query($con, "UPDATE users set status ='1' where userid2='" . $_SESSION['users'] . "'");
                    if ($type == "admin") {
                      header("location:staff/home.php");
                      exit();
                    } elseif ($type == "staff") {
                      if ($presence == '0') {
                        // session_destroy();
                        array_push($errors, "You are not a staff of this school hence you can no longer access this portal");
                      } else {
                        header("location:staff/home.php");
                        exit();
                      }
                    }
                    //  elseif ($type == "parent") {
                    //   if ($presence == '0') {
                    //     session_destroy();
                    //     array_push($errors, "Your account can no longer access this portal");
                    //   } else {
                    //     header("location:parent/home.php");
                    //     exit();
                    //   }
                    // }
                    elseif ($type == "student" || $type == "applicant") {
                      if ($active == '0' and $presence == '1') {
                        session_destroy();
                        array_push($errors, "You are not an active student hence you can no longer access this portal");
                      } elseif ($presence == '0') {
                        session_destroy();
                        array_push($errors, "You are no longer a student of this School hence you cannot access this portal");
                      } else {
                        if ($type == "applicant") {
                          $_SESSION['type'] = $row['type'];
                        }
                        header("location:student/home.php");
                        exit();
                      }
                    }
                  } else {
                    array_push($errors, "Wrong username or password");
                  }
                } else {
                  array_push($errors, "Wrong username or password");
                }
              } else {
                array_push($errors, "Internal error occured");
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
            <form method="POST">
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
              <p id="text_1"><br><input type="checkbox" name="remember" class="from-control"> Remember me<br></p>
              <p class="text-center"><button type="submit" name="login" class="btn btn-primary" id="btn">Login</button></p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <p class="text-center text-primary" id="footer">copyright &copy <a href="https://davakconsult.com.ng">Davak Consult</a> all right reserved</p>
  <script type="text/javascript" src='jquery.js'></script>
  <script src="bootstrap/js/bootstrap.js"></script>
</body>

</html>