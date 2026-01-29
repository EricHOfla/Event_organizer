<?php
include('includes/checklogin.php');
check_login();
include('includes/access_control.php');
check_permission('Admin'); // Admin and Superuser can manage bookings

// Handle new booking submission from Admin side
if(isset($_POST['submit_booking']))
{
  $service_id = $_POST['service_id'];
  $name = $_POST['name'];
  $mobnum = $_POST['contact'];
  $email = $_POST['email'];
  $edate = $_POST['eventdate'];
  $est = $_POST['est'];
  $eetime = $_POST['eetime'];
  $vaddress = $_POST['address'];
  $eventtype = $_POST['eventtype'];
  $addinfo = $_POST['info'];
  $bookingid = mt_rand(100000000, 999999999);
  $userid = $_SESSION['odmsaid']; // Assigned to the admin for now or we could leave it 0
  
  $sql = "INSERT INTO tblbooking(BookingID, ServiceID, Name, MobileNumber, Email, EventDate, EventStartingtime, EventEndingtime, VenueAddress, EventType, AdditionalInformation, UserID) 
          VALUES(:bookingid, :service_id, :name, :mobnum, :email, :edate, :est, :eetime, :vaddress, :eventtype, :addinfo, :userid)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':bookingid', $bookingid, PDO::PARAM_STR);
  $query->bindParam(':service_id', $service_id, PDO::PARAM_INT);
  $query->bindParam(':name', $name, PDO::PARAM_STR);
  $query->bindParam(':mobnum', $mobnum, PDO::PARAM_STR);
  $query->bindParam(':email', $email, PDO::PARAM_STR);
  $query->bindParam(':edate', $edate, PDO::PARAM_STR);
  $query->bindParam(':est', $est, PDO::PARAM_STR);
  $query->bindParam(':eetime', $eetime, PDO::PARAM_STR);
  $query->bindParam(':vaddress', $vaddress, PDO::PARAM_STR);
  $query->bindParam(':eventtype', $eventtype, PDO::PARAM_STR);
  $query->bindParam(':addinfo', $addinfo, PDO::PARAM_STR);
  $query->bindParam(':userid', $userid, PDO::PARAM_INT);

  $query->execute();
  $LastInsertId = $dbh->lastInsertId();
  if ($LastInsertId > 0) {
    echo '<script>alert("New booking request has been created successfully.")</script>';
    echo "<script>window.location.href ='new_bookings.php'</script>";
  } else {
    echo '<script>alert("Something went wrong. Please check the details and try again.")</script>';
  }
}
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
              <div class="card bg-gradient-warning text-white">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h2 class="mb-1">New Booking Requests</h2>
                      <p class="mb-0 opacity-7">Manage incoming event inquiries and provide quick responses.</p>
                    </div>
                    <button type="button" class="btn btn-light btn-rounded shadow-sm font-weight-bold" data-toggle="modal" data-target="#AddData4">
                      <i class="mdi mdi-calendar-plus mr-1"></i> Manual Booking
                    </button>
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
                      <thead class="bg-light text-dark">
                        <tr>
                          <th class="font-weight-bold">ID</th>
                          <th class="font-weight-bold">Customer</th>
                          <th class="font-weight-bold">Contact</th>
                          <th class="font-weight-bold">Event Type</th>
                          <th class="font-weight-bold">Apply Date</th>
                          <th class="font-weight-bold">Status</th>
                          <th class="font-weight-bold text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql = "SELECT * FROM tblbooking WHERE Status IS NULL OR Status = 'Pending' ORDER BY ID DESC";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);

                        if($query->rowCount() > 0) {
                          foreach($results as $row) { 
                            // Fallback to User data if booking fields are NULL (for enhanced user bookings)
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
                                    $name = $u_row->FirstName . " " . $u_row->LastName;
                                    $mobile = $u_row->MobileNumber;
                                    $email = $u_row->Email;
                                }
                            }
                            ?>
                            <tr>
                              <td><span class="font-weight-bold">#<?php echo htmlentities($row->BookingID ?? $row->ID);?></span></td>
                              <td>
                                <div class="d-flex align-items-center">
                                  <div class="avatar-sm bg-light rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="mdi mdi-account text-warning"></i>
                                  </div>
                                  <span class="text-dark font-weight-medium"><?php echo htmlentities($name ?? 'Unknown');?></span>
                                </div>
                              </td>
                              <td class="small">
                                <div><i class="mdi mdi-phone-classic mr-1"></i><?php echo htmlentities($mobile ?? 'N/A');?></div>
                                <div class="text-muted"><i class="mdi mdi-email-outline mr-1"></i><?php echo htmlentities($email ?? 'N/A');?></div>
                              </td>
                              <td>
                                <span class="badge badge-outline-primary"><?php echo htmlentities($row->EventType ?? 'N/A');?></span>
                              </td>
                              <td>
                                <span class="text-muted small"><?php echo $row->BookingDate ? date('M d, Y', strtotime($row->BookingDate)) : 'N/A';?></span>
                              </td>
                              <td>
                                <label class="badge badge-gradient-warning shadow-sm">Waiting Review</label>
                              </td>
                              <td class="text-center">
                                <button type="button" class="btn btn-inverse-primary btn-icon edit_data2 mr-1" id="<?php echo ($row->ID); ?>" title="Review & Take Action">
                                  <i class="mdi mdi-gavel"></i>
                                </button>
                                <button type="button" class="btn btn-inverse-info btn-icon view_details" id="<?php echo ($row->ID); ?>" title="View Details">
                                  <i class="mdi mdi-eye"></i>
                                </button>
                              </td>
                            </tr>
                          <?php }
                        } else { ?>
                          <tr>
                            <td colspan="7" class="text-center py-5">
                              <i class="mdi mdi-calendar-blank mdi-48px text-muted"></i>
                              <p class="mt-2 text-muted">No new booking requests at the moment.</p>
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

        <!-- Manual Booking Modal -->
        <div id="AddData4" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-primary text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil-box-outline mr-2"></i> Register Manual Event Booking</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4">
                <form method="POST" class="forms-sample">
                  <div class="row mb-4">
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">CUSTOMER NAME</label>
                        <input type="text" class="form-control border-0 p-0" name="name" placeholder="Full legal name" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">EMAIL ADDRESS</label>
                        <input type="email" class="form-control border-0 p-0" name="email" placeholder="customer@example.com" required>
                      </div>
                    </div>
                  </div>
                  
                  <div class="row mb-4">
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">PHONE NUMBER</label>
                        <input type="text" class="form-control border-0 p-0" name="contact" placeholder="Max 12 digits" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">EVENT DATE</label>
                        <input type="date" class="form-control border-0 p-0" name="eventdate" required>
                      </div>
                    </div>
                  </div>

                  <div class="row mb-4">
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">START TIME</label>
                        <select class="form-control border-0 p-0 h-auto" name="est" required>
                          <?php for($i=1; $i<=12; $i++) echo "<option value='$i AM'>$i AM</option>"; ?>
                          <?php for($i=1; $i<=12; $i++) echo "<option value='$i PM'>$i PM</option>"; ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">END TIME</label>
                        <select class="form-control border-0 p-0 h-auto" name="eetime" required>
                          <?php for($i=1; $i<=12; $i++) echo "<option value='$i AM'>$i AM</option>"; ?>
                          <?php for($i=1; $i<=12; $i++) echo "<option value='$i PM'>$i PM</option>"; ?>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row mb-4">
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">EVENT TYPE</label>
                        <select class="form-control border-0 p-0 h-auto" name="eventtype" required>
                          <option value="">Choose category...</option>
                          <?php 
                          $sql_e = "SELECT * FROM tbleventtype";
                          $q_e = $dbh->prepare($sql_e);
                          $q_e->execute();
                          foreach($q_e->fetchAll(PDO::FETCH_OBJ) as $et) {
                            echo "<option value='$et->EventType'>$et->EventType</option>";
                          } ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group border rounded p-2">
                        <label class="font-weight-bold text-dark small mb-1">SERVICE PACKAGE</label>
                        <select class="form-control border-0 p-0 h-auto" name="service_id" required>
                          <option value="">Select service...</option>
                          <?php 
                          $sql_s = "SELECT * FROM tblservice";
                          $q_s = $dbh->prepare($sql_s);
                          $q_s->execute();
                          foreach($q_s->fetchAll(PDO::FETCH_OBJ) as $sv) {
                            echo "<option value='$sv->ID'>$sv->ServiceName (RWF".number_format($sv->ServicePrice).")</option>";
                          } ?>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="form-group border rounded p-2 mb-4">
                    <label class="font-weight-bold text-dark small mb-1">VENUE ADDRESS</label>
                    <textarea name="address" class="form-control border-0 p-0" rows="2" placeholder="Street, City, State..." required></textarea>
                  </div>

                  <div class="form-group border rounded p-2 mb-4">
                    <label class="font-weight-bold text-dark small mb-1">REMARKS / ADDITIONAL INFO</label>
                    <textarea name="info" class="form-control border-0 p-0" rows="2" placeholder="Any specific requirements..."></textarea>
                  </div>

                  <div class="modal-footer px-0 pb-0 border-top-0 pt-3">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit_booking" class="btn btn-primary px-4 shadow-sm">Confirm Booking Request</button>
                  </div>
                </form>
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
                <!-- Loaded via AJAX: newbooking_action.php -->
              </div>
            </div>
          </div>
        </div>

        <!-- View Details Modal -->
        <div id="viewDetailsModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-info text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye mr-2"></i> Booking Full Details</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-0" id="info_update4">
                <!-- Loaded via AJAX: view_newbookings.php -->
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
      // Action modal triggered by gaven icon
      $(document).on('click','.edit_data2',function(){
        var edit_id2 = $(this).attr('id');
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

      // Details modal triggered by eye icon
      $(document).on('click','.view_details',function(){
        var edit_id4 = $(this).attr('id');
        $.ajax({
          url:"view_newbookings.php",
          type:"post",
          data:{edit_id4:edit_id4},
          success:function(data){
            $("#info_update4").html(data);
            $("#viewDetailsModal").modal('show');
          }
        });
      });
    });
  </script>
</body>
</html>
