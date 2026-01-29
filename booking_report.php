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
              <div class="card bg-gradient-primary text-white shadow-sm border-0">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h2 class="mb-1">Master Booking Ledger</h2>
                      <p class="mb-0 opacity-7">Complete historical overview of every event request and fulfillment.</p>
                    </div>
                    <div class="d-flex align-items-center">
                      <div class="text-right mr-3 d-none d-md-block">
                        <small class="d-block opacity-7">Total Records</small>
                        <h4 class="mb-0 font-weight-bold"><?php 
                          $sql_t = "SELECT COUNT(*) as total FROM tblbooking";
                          $q_t = $dbh->query($sql_t);
                          echo $q_t->fetchColumn();
                        ?></h4>
                      </div>
                      <i class="mdi mdi-database mdi-36px opacity-5"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover align-items-center" id="dataTableHover">
                      <thead class="bg-light">
                        <tr>
                         <th class="font-weight-bold">Booking ID</th>
                         <th class="font-weight-bold">Customer</th>
                         <th class="font-weight-bold">Event Type</th>
                         <th class="font-weight-bold">Booking Date</th>
                         <th class="font-weight-bold">Status</th>
                         <th class="font-weight-bold text-center">Action</th>
                       </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT * from tblbooking ORDER BY ID DESC";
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
                                  <div class="avatar-sm bg-light rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="mdi mdi-account text-primary"></i>
                                  </div>
                                  <div>
                                    <span class="d-block font-weight-medium mb-0"><?php echo htmlentities($name ?? 'Unknown');?></span>
                                    <small class="text-muted"><?php echo htmlentities($mobile ?? 'N/A');?></small>
                                  </div>
                                </div>
                              </td>
                              <td>
                                <span class="badge badge-outline-secondary"><?php echo htmlentities($row->EventType ?? 'N/A');?></span>
                              </td>
                              <td>
                                <span class="text-muted small">
                                  <i class="mdi mdi-calendar-text mr-1"></i>
                                  <?php echo date('M d, Y', strtotime($row->BookingDate));?>
                                </span>
                              </td>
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
                                <button type="button" class="btn btn-inverse-info btn-icon edit_data4 mr-1" id="<?php echo ($row->ID); ?>" title="View Archive Details">
                                  <i class="mdi mdi-eye"></i>
                                </button>
                                <a href="invoice_generating.php?invid=<?php echo htmlentities($row->ID);?>" class="btn btn-inverse-primary btn-icon ml-1">
                                  <i class="mdi mdi-printer"></i>
                                </a>
                              </td>
                            </tr>
                          <?php }
                        } else { ?>
                          <tr>
                            <td colspan="6" class="text-center py-5">
                              <i class="mdi mdi-folder-search mdi-48px text-muted"></i>
                              <p class="mt-2 text-muted">No booking records found in the database.</p>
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
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye mr-2"></i> Comprehensive Data Snapshot</h5>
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
