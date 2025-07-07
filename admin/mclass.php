<?php
$title = "Manage Class";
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
            <br>
            <div class="panel-body">

              <div class="table-responsive table-box">
                <br>
                <table id="class_data" class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>Class</th>
                      <th>Coordinator</th>
                      <th>Action</th>
                      <th>
                        <?php

                        if ($has_arm == 1) {
                        ?>
                          Arm
                        <?php } ?>
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $ci = array();
                    $query1 = mysqli_query($con, "SELECT * FROM class_arm ORDER BY class_id ASC,arm ASC");
                    while ($fetch1 = mysqli_fetch_array($query1)) {
                      $class_id = $fetch1['class_id'];
                      $class  = $auth->select14('class', 'class', 'sn', $class_id);
                      if (in_array($class_id, $ci)) {
                        $ma = "";
                      } else {
                        if ($has_arm == 1) {
                          $ma = "<a href='m_arm.php?class_id=$class_id'  =  ' class='btn btn-pink'>Manage arm for $class</a>";
                        }
                        array_push($ci, $class_id);
                      }
                      $arm = $fetch1['arm'];
                      $sn = $fetch1['arm_id'];
                      $coordinator = $fetch1['teacher'];
                      $name = "N/A";
                      if ($auth->countall3('staff', 'employee', $coordinator) > 0) {
                        $query2 = mysqli_query($con, "SELECT * FROM staff where employee = '$coordinator'");
                        $fetch2 = mysqli_fetch_array($query2);
                        $name = $fetch2['lname'] . " " . $fetch2['fname'];
                      }
                      echo "<tr>
                      <td style='width:90px'>$class $arm</td>
                      <td>$name</td>
                      <td>"
                    ?>
                      <select class="form-control search_select change" data="<?php echo $sn ?>">
                        <option value="">Select Coordinator</option>
                      <?php
                      $query3 = mysqli_query($conn, "SELECT employee,lname,fname FROM staff");
                      while ($fetch3 = mysqli_fetch_array($query3)) {
                        $employee = $fetch3['employee'];
                        $name2 = $fetch3['lname'] . " " . $fetch3['fname'];
                        echo "<option value='$employee' >$name2</option>";
                      }
                      echo " </select> </td>
                      <td> $ma</td>
                      </tr>";
                    }
                      ?>


                      </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>


  <?php
  include 'includes/footer.php';
  ?>
  <script type="text/javascript">
    $(document).ready(function() {
      $('.change').change(function() {
        var clas = $(this).attr("data");
        var coordinator = $(this).val();
        $.ajax({
          url: "coordinator.php",
          method: "POST",
          data: {
            coordinator: coordinator,
            clas: clas
          },
          success: function(data) {
            if (data == "error") {
              alert("This staff is already a class coordinator");
              $('.change').val();
            } else {
              $('.dada').html(data);

              window.location.reload();
            }
          }
        });
      });
    })
  </script>
  <script>
    $(document).ready(function() {
      $('#class_data').DataTable();
    });
  </script>
</body>

</html>