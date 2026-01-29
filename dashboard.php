<?php 
include('includes/checklogin.php');
check_login();
include('includes/access_control.php');

// Redirect User role to user dashboard
if(!is_admin() && !is_superuser()) {
    header('location:user_dashboard_enhanced.php');
    exit;
}

// Fetch dynamic data for the Doughnut chart
$sql_chart = "SELECT s.ServiceName, COUNT(b.ID) as count 
              FROM tblservice s 
              LEFT JOIN tblbooking b ON s.ID = b.ServiceID 
              GROUP BY s.ID 
              ORDER BY count DESC 
              LIMIT 5";
$q_chart = $dbh->query($sql_chart);
$chart_data = $q_chart->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<?php @include("includes/head.php");?>
<body class="bg-light">
  <div class="container-scroller">
    <?php @include("includes/header.php");?>
    <div class="container-fluid page-body-wrapper">
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header flex-column align-items-start border-0 mb-4 pb-0">
            <h2 class="page-title text-dark font-weight-bold mb-1">Command Center</h2>
            <p class="text-muted small">Welcome back! Here's a real-time overview of your event agency.</p>
          </div>

          <div class="row">
            <div class="col-md-3 stretch-card grid-margin">
              <div class="card bg-gradient-warning card-img-holder text-white shadow-sm border-0">
                <div class="card-body">
                  <h4 class="font-weight-normal mb-3">Waitlist <i class="mdi mdi-clock-fast mdi-24px float-right"></i></h4>
                  <?php 
                  $sql ="SELECT ID from tblbooking where Status is null OR Status='Pending'";
                  $query = $dbh -> prepare($sql); $query->execute();
                  $totalnewbooking=$query->rowCount();
                  ?>
                  <h2 class="mb-4"><?php echo htmlentities($totalnewbooking);?></h2>
                  <div class="progress progress-md bg-white-20" style="height: 4px; background: rgba(255,255,255,0.2);">
                    <div class="progress-bar bg-white" style="width: 70%"></div>
                  </div>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <small class="opacity-8">New inquiries today</small>
                    <a href="new_bookings.php" class="text-white small font-weight-bold">Go to Page <i class="mdi mdi-arrow-right-circle"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-3 stretch-card grid-margin">
              <div class="card bg-gradient-success card-img-holder text-white shadow-sm border-0">
                <div class="card-body">
                  <h4 class="font-weight-normal mb-3">Live Events <i class="mdi mdi-calendar-check mdi-24px float-right"></i></h4>
                  <?php 
                  $sql ="SELECT ID from tblbooking where Status='Approved' ";
                  $query = $dbh -> prepare($sql); $query->execute();
                  $totalappbooking=$query->rowCount();
                  ?> 
                  <h2 class="mb-4"><?php echo htmlentities($totalappbooking);?></h2>
                   <div class="progress progress-md bg-white-20" style="height: 4px; background: rgba(255,255,255,0.2);">
                    <div class="progress-bar bg-white" style="width: 85%"></div>
                  </div>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <small class="opacity-8">Successfully confirmed</small>
                    <a href="approved_bookings.php" class="text-white small font-weight-bold">Go to Page <i class="mdi mdi-arrow-right-circle"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-3 stretch-card grid-margin">
              <div class="card bg-gradient-info card-img-holder text-white shadow-sm border-0">
                <div class="card-body">
                  <h4 class="font-weight-normal mb-3">Packages <i class="mdi mdi-layers mdi-24px float-right"></i></h4>
                  <?php 
                  $sql ="SELECT ID from tblservice";
                  $query = $dbh -> prepare($sql); $query->execute();
                  $totalserv=$query->rowCount();
                  ?>
                  <h2 class="mb-4"><?php echo htmlentities($totalserv);?></h2>
                   <div class="progress progress-md bg-white-20" style="height: 4px; background: rgba(255,255,255,0.2);">
                    <div class="progress-bar bg-white" style="width: 40%"></div>
                  </div>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <small class="opacity-8">Active service offerings</small>
                    <a href="manage_service.php" class="text-white small font-weight-bold">Go to Page <i class="mdi mdi-arrow-right-circle"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-3 stretch-card grid-margin">
              <div class="card bg-gradient-danger card-img-holder text-white shadow-sm border-0">
                <div class="card-body">
                  <h4 class="font-weight-normal mb-3">Rejected <i class="mdi mdi-close-octagon mdi-24px float-right"></i></h4>
                   <?php 
                  $sql ="SELECT ID from tblbooking where Status='Cancelled' ";
                  $query = $dbh -> prepare($sql); $query->execute();
                  $totalcanbooking=$query->rowCount();
                  ?>
                  <h2 class="mb-4"><?php echo htmlentities($totalcanbooking);?></h2>
                   <div class="progress progress-md bg-white-20" style="height: 4px; background: rgba(255,255,255,0.2);">
                    <div class="progress-bar bg-white" style="width: 25%"></div>
                  </div>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <small class="opacity-8">Archived inquiries</small>
                    <a href="cancelled_bookings.php" class="text-white small font-weight-bold">Go to Page <i class="mdi mdi-arrow-right-circle"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0 font-weight-bold">Incoming Inquiries Requiring Review</h4>
                    <a href="new_bookings.php" class="btn btn-primary btn-sm btn-rounded px-3 shadow-sm">View All</a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-hover align-items-center" id="dataTableHover">
                      <thead class="bg-light">
                        <tr>
                          <th class="font-weight-bold">Order ID</th>
                          <th class="font-weight-bold">Client Name</th>
                          <th class="font-weight-bold">Event Category</th>
                          <th class="font-weight-bold">Proposed Date</th>
                          <th class="font-weight-bold text-center">Operation</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT * from tblbooking where Status is null OR Status='' ORDER BY ID DESC LIMIT 8";
                        $query = $dbh -> prepare($sql); $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        if($query->rowCount() > 0) {
                          foreach($results as $row) { 
                            // Fallback to User data if booking fields are NULL
                            $name = $row->Name;
                            $mobile = $row->MobileNumber;
                            if (empty($name) && !empty($row->UserID)) {
                                $u_sql = "SELECT FirstName, LastName, MobileNumber FROM tbladmin WHERE ID = :uid";
                                $u_query = $dbh->prepare($u_sql);
                                $u_query->bindParam(':uid', $row->UserID, PDO::PARAM_INT);
                                $u_query->execute();
                                $u_row = $u_query->fetch(PDO::FETCH_OBJ);
                                if ($u_row) {
                                    $name = ($u_row->FirstName ?? '') . " " . ($u_row->LastName ?? '');
                                    $mobile = $u_row->MobileNumber;
                                }
                            }
                            ?>
                            <tr>
                              <td> <span class="badge badge-outline-dark font-weight-bold">#<?php echo htmlentities(($row->BookingID ?? $row->ID) ?? '');?></span> </td>
                              <td> 
                                <span class="font-weight-medium text-dark"><?php echo htmlentities($name ?? 'Unknown');?></span>
                                <small class="text-muted d-block"><?php echo htmlentities($mobile ?? 'N/A');?></small>
                              </td>
                              <td> <span class="badge badge-gradient-warning px-3"><?php echo htmlentities($row->EventType ?? 'N/A');?></span> </td>
                              <td> <span class="text-muted small"><i class="mdi mdi-calendar mr-1"></i><?php echo $row->EventDate ? date('M d, Y', strtotime($row->EventDate)) : 'TBD';?></span> </td>
                              <td class="text-center">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm edit_data2" id="<?php echo ($row->ID); ?>">
                                  <i class="mdi mdi-gavel mr-1"></i> Review
                                </button>
                              </td>
                            </tr>
                        <?php } } else { ?>
                            <tr><td colspan="5" class="text-center py-5">No pending records found.</td></tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-7 grid-margin stretch-card">
              <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0 font-weight-bold">Recent Confirmations</h4>
                    <i class="mdi mdi-shield-check text-success mdi-24px"></i>
                  </div>
                  <div class="table-responsive">
                    <table class="table align-items-center">
                      <tbody>
                        <?php
                        $sql="SELECT * from tblbooking where Status='Approved' ORDER BY ID DESC LIMIT 5";
                        $query = $dbh -> prepare($sql); $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        if($query->rowCount() > 0) {
                          foreach($results as $row) { 
                            // Fallback to User data if booking fields are NULL
                            $name = $row->Name;
                            if (empty($name) && !empty($row->UserID)) {
                                $u_sql = "SELECT FirstName, LastName FROM tbladmin WHERE ID = :uid";
                                $u_query = $dbh->prepare($u_sql);
                                $u_query->bindParam(':uid', $row->UserID, PDO::PARAM_INT);
                                $u_query->execute();
                                $u_row = $u_query->fetch(PDO::FETCH_OBJ);
                                if ($u_row) {
                                    $name = ($u_row->FirstName ?? '') . " " . ($u_row->LastName ?? '');
                                }
                            }
                            ?>
                            <tr>
                              <td class="pl-0"> 
                                <h6 class="mb-1 text-dark">#<?php echo htmlentities(($row->BookingID ?? $row->ID) ?? '');?> - <?php echo htmlentities($name ?? 'Unknown');?></h6>
                                <p class="text-muted small mb-0"><i class="mdi mdi-calendar-text mr-1"></i>Scheduled for <?php echo $row->EventDate ? date('M d, Y', strtotime($row->EventDate)) : 'TBD';?></p>
                              </td>
                              <td class="text-right pr-0">
                                <button type="button" class="btn btn-inverse-info btn-icon btn-sm edit_data4" id="<?php echo ($row->ID); ?>">
                                  <i class="mdi mdi-eye"></i>
                                </button>
                              </td>
                            </tr>
                        <?php } } else { ?>
                          <tr><td class="text-center py-4">No data available</td></tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-5 grid-margin stretch-card">
              <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body">
                  <h4 class="card-title font-weight-bold">Service Distribution</h4>
                  <div id="piechart" style="width:100%; height: 280px;"></div>
                  <div class="mt-3">
                    <?php foreach($chart_data as $index => $item) { 
                      $colors = ['#667eea', '#764ba2', '#d76d77', '#ffaf7b', '#4facfe'];
                      $color = $colors[$index % 5];
                      ?>
                      <div class="d-flex align-items-center mb-2">
                        <span class="mr-2" style="width: 10px; height: 10px; border-radius: 50%; background: <?php echo $color; ?>;"></span>
                        <span class="text-dark small font-weight-bold flex-fill"><?php echo $item['ServiceName']; ?></span>
                        <span class="text-muted small"><?php echo $item['count']; ?> bookings</span>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Take Action Modal -->
        <div id="newbid_action" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-primary text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-clipboard-text mr-2"></i> Review Booking Inquiry</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4" id="info_update2">
                <!-- Loaded via AJAX -->
              </div>
            </div>
          </div>
        </div>

        <!-- View Details Modal -->
        <div id="editData4" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-info text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye mr-2"></i> Comprehensive Booking Overview</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-0" id="info_update4">
                <!-- Loaded via AJAX -->
              </div>
              <div class="modal-footer border-0 p-3">
                <button type="button" class="btn btn-light shadow-sm" data-dismiss="modal">Close Overlay</button>
              </div>
            </div>
          </div>
        </div>

        <?php @include("includes/footer.php");?>
      </div>
    </div>
  </div>

  <?php @include("includes/foot.php");?>

  <script type="text/javascript">
    $(document).ready(function(){
      $(document).on('click','.edit_data4',function(){
        var edit_id4=$(this).attr('id');
        $.ajax({
          url:"view_newbookings.php",
          type:"post",
          data:{edit_id4:edit_id4},
          success:function(data){
            $("#info_update4").html(data);
            $("#editData4").modal('show');
          }
        });
      });

      $(document).on('click','.edit_data2',function(){
        var edit_id2=$(this).attr('id');
        $.ajax({
          url:"newbooking_action.php",
          type:"post",
          data:{edit_id2:edit_id2},
          success:function(data){
            $("#info_update2").html(data);
            $("#newbid_action").modal('show');
          }
        });
      });
    });

    // Google Charts
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
      var data = google.visualization.arrayToDataTable([
        ['Service', 'Bookings'],
        <?php 
        foreach($chart_data as $item) {
          echo "['".addslashes($item['ServiceName'])."', ".$item['count']."],";
        }
        if(empty($chart_data)) echo "['No Data', 1]";
        ?>
      ]);
      var options = {
        pieHole: 0.6,
        colors: ['#667eea', '#764ba2', '#d76d77', '#ffaf7b', '#4facfe'],
        chartArea: {width: '100%', height: '90%'},
        legend: 'none',
        backgroundColor: 'transparent',
        pieSliceBorderColor: 'transparent',
        animation: {
            duration: 1000,
            easing: 'out',
            startup: true
        }
      };
      var chart = new google.visualization.PieChart(document.getElementById('piechart'));
      chart.draw(data, options);
    }
  </script>
</body>
</html>


