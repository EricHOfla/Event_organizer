<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit_action']))
{
  $bid = $_POST['bid'];
  $status = $_POST['status'];
  $remark = $_POST['remark'];
  
  $sql = "UPDATE tblbooking SET Status=:status, Remark=:remark WHERE ID=:bid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':status', $status, PDO::PARAM_STR);
  $query->bindParam(':remark', $remark, PDO::PARAM_STR);
  $query->bindParam(':bid', $bid, PDO::PARAM_INT);
  
  if($query->execute()){
    // Fetch UserID for notification
    $u_sql = "SELECT UserID, BookingID FROM tblbooking WHERE ID=:bid";
    $u_query = $dbh->prepare($u_sql);
    $u_query->bindParam(':bid', $bid, PDO::PARAM_INT);
    $u_query->execute();
    $u_row = $u_query->fetch(PDO::FETCH_OBJ);

    if($u_row && !empty($u_row->UserID)) {
        $user_id = $u_row->UserID;
        $booking_ref = $u_row->BookingID;
        $message = "Your booking #{$booking_ref} has been " . strtolower($status) . ".";
        
        $n_sql = "INSERT INTO tblnotifications (UserID, BookingID, Message) VALUES (:uid, :bid, :msg)";
        $n_query = $dbh->prepare($n_sql);
        $n_query->bindParam(':uid', $user_id, PDO::PARAM_INT);
        $n_query->bindParam(':bid', $bid, PDO::PARAM_INT);
        $n_query->bindParam(':msg', $message, PDO::PARAM_STR);
        $n_query->execute();
    }

    echo '<script>alert("Booking status updated successfully!")</script>';
    $redirect = "all_bookings.php";
    if(isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
        $redirect = $_SERVER['HTTP_REFERER'];
    }
    echo "<script>window.location.href ='$redirect'</script>";
  } else {
    echo '<script>alert("Failed to update booking. Please try again.")</script>';
  }
}
?>

<form class="forms-sample" method="post" action="newbooking_action.php">
  <?php
  $eid2 = $_POST['edit_id2'];
  $sql = "SELECT b.*, s.ServiceName FROM tblbooking b LEFT JOIN tblservice s ON b.ServiceID = s.ID WHERE b.ID=:eid2";
  $query = $dbh->prepare($sql);
  $query->bindParam(':eid2', $eid2, PDO::PARAM_INT);
  $query->execute();
  $results = $query->fetchAll(PDO::FETCH_OBJ);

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
      <input type="hidden" name="bid" value="<?php echo $row->ID; ?>">
      <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px; background: rgba(54, 162, 235, 0.1);">
        <div class="d-flex align-items-center mb-1">
          <i class="mdi mdi-information-outline mdi-24px mr-2 text-primary"></i>
          <span class="font-weight-bold text-dark">Quick Summary</span>
        </div>
        <p class="mb-0 small text-muted">
          Reviewing inquiry for <strong><?php echo htmlentities($name ?? 'Unknown'); ?></strong> for a 
          <strong><?php echo htmlentities($row->EventType ?? 'N/A'); ?></strong> event using the 
          <strong><?php echo htmlentities($row->ServiceName ?? 'N/A'); ?></strong> package.
        </p>
      </div>

      <div class="form-group mb-4">
        <label class="font-weight-bold text-dark small mb-2 uppercase">Official Decision</label>
        <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons">
          <label class="btn btn-outline-success flex-fill p-3 active" style="border-radius: 10px 0 0 10px;">
            <input type="radio" name="status" id="status_approved" value="Approved" checked> 
            <i class="mdi mdi-check-circle mr-1"></i> Approve
          </label>
          <label class="btn btn-outline-danger flex-fill p-3" style="border-radius: 0 10px 10px 0;">
            <input type="radio" name="status" id="status_cancelled" value="Cancelled"> 
            <i class="mdi mdi-close-circle mr-1"></i> Reject
          </label>
        </div>
      </div>

      <div class="form-group mb-4">
        <label for="remark" class="font-weight-bold text-dark small mb-1 uppercase">Official Remarks / Invoice Notes</label>
        <textarea name="remark" id="remark" class="form-control" rows="8" placeholder="Enter comments for the internal record or client notification..." required style="line-height: 1.6; border-radius: 10px;"></textarea>
      </div>
      <?php
    }
  } ?>

  <div class="modal-footer px-0 pb-0 border-top-0 pt-2">
    <button type="button" class="btn btn-light shadow-sm" data-dismiss="modal">Close</button>
    <button type="submit" name="submit_action" class="btn btn-primary px-4 shadow">
       <i class="mdi mdi-send mr-1"></i> Submit Decision
    </button>
  </div>
</form>