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
              <div class="card bg-gradient-success text-white">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h2 class="mb-1">Confirmed Bookings</h2>
                      <p class="mb-0 opacity-7">Manage your upcoming events and generate professional invoices.</p>
                    </div>
                    <div class="d-flex align-items-center">
                      <div class="text-right mr-3 d-none d-md-block">
                        <small class="d-block opacity-7">Total Confirmed</small>
                        <h4 class="mb-0 font-weight-bold"><?php 
                          $sql_c = "SELECT COUNT(*) as total FROM tblbooking WHERE Status='Approved'";
                          $q_c = $dbh->query($sql_c);
                          echo $q_c->fetchColumn();
                        ?></h4>
                      </div>
                      <i class="mdi mdi-check-decagram mdi-36px"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card shadow-sm border-0">
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover align-items-center" id="dataTableHover">
                      <thead class="bg-light">
                        <tr>
                         <th class="font-weight-bold">Booking ID</th>
                         <th class="font-weight-bold">Customer Name</th>
                         <th class="font-weight-bold">Event Details</th>
                         <th class="font-weight-bold">Booking Date</th>
                         <th class="font-weight-bold">Status</th>
                         <th class="font-weight-bold text-center">Action</th>
                       </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT * from tblbooking where Status='Approved' ORDER BY ID DESC";
                        $query = $dbh -> prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);

                        if($query->rowCount() > 0) {
                          foreach($results as $row) { 
                            // Fallback to User data if booking fields are NULL
                            $name = $row->Name;
                            $mobile = $row->MobileNumber;
                            $email = $row->Email;

                            if (empty($name) && !empty($row->UserID)) {
                                $u_sql = "SELECT FirstName, LastName, MobileNumber, Email FROM tbladmin WHERE ID = :uid";
                                $u_query = $dbh->prepare($u_sql);
                                $u_query->bindParam(':uid', $row->UserID, PDO::PARAM_INT);
                                $u_query->execute();
                                $u_row = $u_query->fetch(PDO::FETCH_OBJ);
                                if ($u_row) {
                                    $name = ($u_row->FirstName ?? '') . " " . ($u_row->LastName ?? '');
                                    $mobile = $u_row->MobileNumber;
                                    $email = $u_row->Email;
                                }
                            }
                            ?>
                            <tr>
                              <td><span class="font-weight-bold text-dark">#<?php echo htmlentities(($row->BookingID ?? $row->ID) ?? '');?></span></td>
                              <td>
                                <div class="d-flex align-items-center">
                                  <div class="avatar-sm bg-success-light text-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(40, 167, 69, 0.1);">
                                    <i class="mdi mdi-account"></i>
                                  </div>
                                  <div>
                                    <span class="d-block font-weight-medium mb-0"><?php echo htmlentities($name ?? 'Unknown');?></span>
                                    <small class="text-muted"><?php echo htmlentities($mobile ?? 'N/A');?></small>
                                  </div>
                                </div>
                              </td>
                              <td>
                                <div class="small">
                                  <span class="badge badge-outline-info mr-1"><?php echo htmlentities($row->EventType ?? 'N/A');?></span>
                                  <span class="text-muted"><i class="mdi mdi-map-marker-outline"></i> Venue Attached</span>
                                </div>
                              </td>
                              <td>
                                <span class="text-muted small">
                                  <i class="mdi mdi-calendar-check mr-1 text-primary"></i>
                                  <?php echo date('M d, Y', strtotime($row->BookingDate));?>
                                </span>
                              </td>
                              <td>
                                <div class="badge badge-gradient-success shadow-sm">
                                  <i class="mdi mdi-certificate mr-1"></i> Approved
                                </div>
                              </td>
                              <td class="text-center">
                                <button type="button" class="btn btn-inverse-info btn-icon edit_data4 mr-1" id="<?php echo ($row->ID); ?>" title="View Booking Details">
                                  <i class="mdi mdi-eye"></i>
                                </button>
                                <a href="invoice_generating.php?invid=<?php echo htmlentities($row->ID);?>" class="btn btn-inverse-primary btn-icon" title="Print Invoice">
                                  <i class="mdi mdi-printer"></i>
                                </a>
                              </td>
                            </tr>
                          <?php }
                        } else { ?>
                          <tr>
                            <td colspan="6" class="text-center py-5">
                              <i class="mdi mdi-check-all mdi-48px text-muted"></i>
                              <p class="mt-2 text-muted">No approved bookings found in the records.</p>
                            </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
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
                <!-- Loaded via AJAX: view_newbookings.php -->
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
