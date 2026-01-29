<?php
include('includes/checklogin.php');
check_login();
include('includes/access_control.php');
check_permission('Admin');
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

          <div class="row">
            <div class="col-12 grid-margin">
              <div class="card bg-gradient-info text-white shadow-sm border-0">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h2 class="mb-1">Analytical Reports</h2>
                      <p class="mb-0 opacity-7">Generate detailed booking summaries within a specific date range.</p>
                    </div>
                    <i class="mdi mdi-file-chart mdi-36px opacity-5"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body p-4">
                  <h5 class="card-title font-weight-bold mb-4 text-dark">Selection Criteria</h5>
                  <form class="forms-sample" method="post">
                    <div class="row">
                      <div class="form-group col-md-5 mb-0">
                        <div class="p-3 border rounded shadow-xs bg-white">
                          <label class="font-weight-bold text-dark small mb-1 uppercase">Starting Period</label>
                          <input type="date" id="fromdate" name="fromdate" class="form-control border-0 p-0" required value="<?php echo isset($_POST['fromdate']) ? $_POST['fromdate'] : ''; ?>">
                        </div>
                      </div>
                      <div class="col-md-1 d-flex align-items-center justify-content-center">
                        <i class="mdi mdi-arrow-right mdi-24px text-muted"></i>
                      </div>
                      <div class="form-group col-md-5 mb-0">
                        <div class="p-3 border rounded shadow-xs bg-white">
                          <label class="font-weight-bold text-dark small mb-1 uppercase">Ending Period</label>
                          <input type="date" id="todate" name="todate" class="form-control border-0 p-0" required value="<?php echo isset($_POST['todate']) ? $_POST['todate'] : ''; ?>">
                        </div>
                      </div>
                      <div class="col-md-1 d-flex align-items-center">
                        <button type="submit" name="search" class="btn btn-primary btn-rounded btn-icon shadow">
                          <i class="mdi mdi-magnify"></i>
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <?php
            if(isset($_POST['search']) && !empty($_POST['fromdate']) && !empty($_POST['todate'])) {
              $fdate = $_POST['fromdate'];
              $tdate = $_POST['todate'];
              ?>
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                       <h5 class="font-weight-bold text-dark mb-0">
                         Results: <span class="text-primary"><?php echo date('M d, Y', strtotime($fdate)); ?></span> 
                         <i class="mdi mdi-dots-horizontal mx-2"></i> 
                         <span class="text-primary"><?php echo date('M d, Y', strtotime($tdate)); ?></span>
                       </h5>
                       <button class="btn btn-outline-secondary btn-sm rounded-pill" onclick="window.print()">
                         <i class="mdi mdi-printer mr-1"></i> Print Summary
                       </button>
                    </div>
                    <div class="table-responsive">
                      <table class="table table-hover align-items-center" id="dataTableHover">
                        <thead class="bg-light">
                          <tr>
                            <th class="font-weight-bold">Booking ID</th>
                            <th class="font-weight-bold">Client</th>
                            <th class="font-weight-bold">Event Type</th>
                            <th class="font-weight-bold">Registered On</th>
                            <th class="font-weight-bold">Status</th>
                            <th class="font-weight-bold text-center">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $sql = "SELECT * FROM tblbooking WHERE DATE(BookingDate) BETWEEN :fdate AND :tdate ORDER BY ID DESC";
                          $query = $dbh->prepare($sql);
                          $query->bindParam(':fdate', $fdate);
                          $query->bindParam(':tdate', $tdate);
                          $query->execute();
                          $results = $query->fetchAll(PDO::FETCH_OBJ);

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
                                <td> <span class="font-weight-bold">#<?php echo htmlentities(($row->BookingID ?? $row->ID) ?? '');?></span> </td>
                                <td>
                                  <div class="font-weight-medium"><?php echo htmlentities($name ?? 'Unknown');?></div>
                                  <small class="text-muted"><?php echo htmlentities($mobile ?? 'N/A');?></small>
                                </td>
                                <td> <span class="badge badge-outline-primary"><?php echo htmlentities($row->EventType ?? 'N/A');?></span> </td>
                                <td> <span class="small text-muted"><i class="mdi mdi-calendar-clock mr-1"></i><?php echo $row->BookingDate ? date('M d, Y', strtotime($row->BookingDate)) : 'N/A';?></span> </td>
                                <td>
                                  <?php 
                                  $status = $row->Status;
                                  $badge_class = "badge-gradient-warning";
                                  if($status == "Approved") $badge_class = "badge-gradient-success";
                                  if($status == "Cancelled") $badge_class = "badge-gradient-danger";
                                  ?>
                                  <label class="badge <?php echo $badge_class; ?> shadow-sm">
                                    <?php echo $status ? htmlentities($status) : "Pending"; ?>
                                  </label>
                                </td>
                                <td class="text-center">
                                  <button type="button" class="btn btn-inverse-info btn-icon edit_data4" id="<?php echo ($row->ID); ?>">
                                    <i class="mdi mdi-eye"></i>
                                  </button>
                                  <a href="invoice_generating.php?invid=<?php echo htmlentities($row->ID);?>" class="btn btn-inverse-primary btn-icon ml-1">
                                    <i class="mdi mdi-printer"></i>
                                  </a>
                                </td>
                              </tr>
                            <?php }
                          } else { ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">No records found for this period.</td></tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>

        <!-- View Details Modal -->
        <div id="editData4" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-info text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye mr-2"></i> Detailed Booking Analysis</h5>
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
    });
  </script>
</body>
</html>
