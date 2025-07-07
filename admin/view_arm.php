<?php
$title = "View Students";
include 'includes/head.php';
?>

<body>
  <main id="super-box">

    <!-- Main content -->
    <section class="viewbox">
      <?php
      include 'includes/nav.php';
      ?>
      <div class="content">
        <div class="col-sm-12 mb-5">
          <div class="content">
            <div class="panel-body">
              <?php
              $armid = $_GET['armid'];
              $arm_query = mysqli_query($con, "SELECT * FROM class_arm where arm_id = '$armid'");
              $show = mysqli_fetch_array($arm_query);
              $class = $show['class'];
              $class_id = $show['class_id'];
              $arm = $show['arm'];
              $show_students = mysqli_query($con, "SELECT * FROM students where arm =  '$arm' and class = '$class_id'");
              $num = mysqli_num_rows($show_students);
              echo "<p class='text-center'>STUDENTS in $class $arm $num students in total</p>";
              ?>
              <div class="table-responsive table-box">
                <br>
                <table id="std_arm_data" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Admission no</th>
                      <th>First name</th>
                      <th>Last name</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <?php
                  $armid = $_GET['armid'];

                  while ($show_it = mysqli_fetch_array($show_students)) {
                    $fname = $show_it['fname'];
                    $lname = $show_it['lname'];
                    $admin = $show_it['admission_no'];
                  ?>
                    <tr>
                      <td><?php echo $admin ?></td>
                      <td><?php echo $fname ?></td>
                      <td><?php echo $lname ?></td>
                      <td><a href='bulk_result.php?student=<?php echo $admin ?>' class='btn btn-danger'>Result</a></td>
                    </tr>
                  <?php
                  }
                  ?>
                </table>

              </div>
            </div>

          </div>
        </div>
      </div>
      <div class="dada"></div>
    </section>

  </main>


  <?php
  include 'includes/footer.php';
  ?>
  <script>
    $(document).ready(function() {
      $('#std_arm_data').DataTable();
    });
  </script>
</body>

</html>