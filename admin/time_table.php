<?php
$title = "Timetable";
include 'includes/head.php';
$x = 0;
if (isset($_GET['m']) && $_GET['m'] == 1) {
  $x = 1;
}
?>
<input type="hidden" id="x_modal" value="<?= $x ?>">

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
                <h4 class="text-center">Time Table Format</h4>
                <p class="text-center">
                  <a href="time_table.php?m=1" class="btn btn-success">Add Period</a>
                </p>
                <div class="table-responsive table-box load_period">

                </div>

                <!-- modal for create -->
                <div id="myModal" class="modal fade bs-example-modal-sms" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                  <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content" style="padding: 10px; color: #666;">
                      <div class="modal-header">
                        <h5 class="text-center">Create New Period</h5>
                      </div>
                      <form method="post" id="add_period">
                        <select name="day" class="form-control" required>
                          <option value="">Select Day</option>
                          <option value="monday">Monday</option>
                          <option value="tuesday">Tuesday</option>
                          <option value="wednesday">Wednesday</option>
                          <option value="thursday">Thursday</option>
                          <option value="friday">Friday</option>
                        </select><br>
                        <input type="" name="period" class="form-control" placeholder="period" required><br>
                        <input type="" name="duration" class="form-control" placeholder="duration (in minutes)" required><br>
                        <label>Start time</label>
                        <input type="time" name="start_time" class="form-control" placeholder="start_time" required><br>
                        <p class="text-center"><button class="btn btn-success add" type="submit"><span class="glyphicon glyphicon-plus"></span> Add Event</button></p>
                        <div class="view_result"></div>
                      </form>

                    </div>
                  </div>
                </div>
                <!-- modal for create ends -->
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
    function load_period() {
      $.ajax({
        url: "period_output.php",
        method: "POST",
        data: {
          data: "us",
        },
        success: function(data) {
          $('.load_period').html(data);
        }
      });
    }
    $(document).ready(function() {
      load_period();
    })
    $(document).ready(function() {
      $('#add_period').on("submit", function(e) {
        e.preventDefault();
        $('.add').attr("disabled", "disabled");
        $.ajax({
          url: "add_period.php",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(data) {

            if (data == 'success') {
              $('.view_result').html("<div class='alert alert-success'>Period added successfully</div>");
            } else {
              $('.view_result').html("<div class='alert alert-danger'>" + data + "</div>");

            }
            $('.add').removeAttr("disabled");
            load_period();

          }
        });


      });
    });

    function CallModal() {
      $("#myModal").modal("show");
    }
    var x_modal = $("#x_modal").val();
    if (x_modal == 1) {
      CallModal();
    }
  </script>

  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
  <script>
    function generatePDF() {
      var element = document.getElementById("contentx");
      var opt = {
        margin: 0.5,

        filename: 'timetable.pdf',
        image: {
          type: 'jpeg',
          quality: 1
        },
        html2canvas: {
          scale: 2
        },
        jsPDF: {
          unit: 'in',
          format: 'letter',
          orientation: 'landscape'
        }
      };
      html2pdf().set(opt).from(element).save();
    }
  </script>
</body>

</html>