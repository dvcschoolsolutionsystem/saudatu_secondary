<?php
$title = "Manage Subjects";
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
            <div class="report">
              <div class="panel-body">
                <a href="csubject.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new subject</a>
                <?php
                $sql = mysqli_query($con, "SELECT * FROM elective_window");
                $dop = mysqli_fetch_array($sql);
                $status_q = $dop['status'];
                if ($status_q == 0) {
                ?>
                  <!-- <a href="lock_elective.php?data=1" class="btn btn-pink"><span class="glyphicon glyphicon-lock"></span> Lock Elective subject</a> -->
                <?php
                } else {
                ?>
                  <!-- <a href="lock_elective.php?data2=0" class="btn btn-pink">open Elective subject</a> -->
                <?php
                }



                $text = "Manage all subjects";
                $this_class = "all";
                $s2  = mysqli_query($con, "SELECT * FROM subject ORDER BY class ASC");
                if (isset($_GET['class'])) {
                  $type = $_GET["class"];
                  if ($auth->countall3('subject', 'participant', $type) > 0) {
                    $s2  = mysqli_query($con, "SELECT * FROM subject where participant = '$type' ORDER BY class ASC");
                    $x = ucwords($type) . ' School';
                    $text = "Manage $x subjects";
                    $this_class = $type;
                  }
                }
                ?>
                <!-- <a class="btn btn-pink" href="isubject.php"><span class="glyphicon glyphicon-import"></span> Import subjects</a> -->
              </div>
              <center>
                <h5>
                  <?= strtoupper($text) ?>
                </h5>
              </center>
              <div class="panel-body">
                <div class="table-responsive" id="record">
                  <table id="subject_data" class="datatable_tag table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>SN</th>
                        <th>Subject code</th>
                        <th>Subject title</th>
                        <th>class</th>
                        <th>Teacher</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $serial = 0;

                      while ($sh2 = mysqli_fetch_array($s2)) {
                        $serial++;
                        $sn = $sh2['sn'];
                        $title = $sh2['title'];
                        $code = $sh2['code'];
                        $sub_class = $sh2['class'];
                        $department = $sh2['department'];
                        $participant = $sh2['participant'];
                        $teacher = $sh2['teacher'];
                        $type = $sh2['type'];
                        $type = ucwords($type);
                        $lect = "N/A";
                        if ($auth->countall3('staff', 'sn', $teacher) == 1) {
                          $lname = $auth->select14('lname', 'staff', 'sn', $teacher);
                          $fname = $auth->select14('fname', 'staff', 'sn', $teacher);
                          $lect = "$fname $lname";
                        }
                      ?>
                        <tr>
                          <td><?php echo $serial ?></td>
                          <td><?php echo $code . "($type)" ?></td>
                          <td><?php echo $title ?></td>
                          <td><?php echo $auth->select14('class', 'class', 'sn', $sub_class) ?></td>
                          <td><?php echo $lect ?></td>
                          <td>
                            <a href="deletes.php?is=<?php echo $sn ?>&class=<?= $this_class ?>" class=" btn btn-default btn-sm remove1" onclick="return confirm('Are you sure you want to delete this subject?')"><span class="glyphicon glyphicon-trash"></span></a>
                            <a href="esubject.php?is=<?php echo $sn ?>&class=<?= $this_class ?>" class=" btn btn-default btn-sm"><span class="glyphicon glyphicon-pencil"></span></a>
                          </td>
                        </tr>
                      <?php
                      }
                      ?>
                    </tbody>
                  </table>
                  <!-- pagenation -->
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
      <!-- inactive modal -->
      <div class="modal fade bs-example-modal-sms" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
        <div class="modal-dialog modal-sm" role="document">
          <div class="modal-content" style="padding: 10px; color: #666;">
            <div class="modal-header">Render The student inactive</div>
            <p style="font-weight: bold;"> Render <c class="student_adm_no"></c> inactive ?<br>
              <small>
                Please note that this action would prevent the student from accessing the portal you can activate the student again from the list of inactive students
              </small>
            </p>
            <input type="hidden" id="ad_no_val">
            <div class="modal-footer">
              <button class="btn btn-sm btn-danger" data-dismiss="modal">cancel</button>
              <button class="btn btn-sm btn-success proceed" data="">proceed</button>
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
    function Process(ad_no) {
      $(".student_adm_no").html(ad_no);
      $("#ad_no_val").val(ad_no);
    }



    $(document).ready(function() {
      $('.proceed').click(function() {
        var admission = $("#ad_no_val").val();
        $.ajax({
          url: "inactive.php",
          method: "POST",
          data: {
            admission: admission,
          },
          success: function(data) {
            $('.modal-content').html(data);
            setTimeout(function() {
              window.location.reload();
            }, 2000);
          }
        });
      });
    })
  </script>
</body>

</html>