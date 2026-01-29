<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>
<div class="card-body p-0">
    <?php
    $eid=$_POST['edit_id4'];
    $sql="SELECT b.*, s.ServiceName, s.SerDes, s.ServicePrice 
          FROM tblbooking b 
          LEFT JOIN tblservice s ON b.ServiceID = s.ID 
          WHERE b.ID = :eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if($query->rowCount() > 0) {
        foreach($results as $row) {
            $status = $row->Status ?: 'Pending';
            $status_color = 'warning';
            $status_msg = "Awaiting review";
            
            if($status == 'Approved') { $status_color = 'success'; $status_msg = "Booking confirmed"; }
            elseif($status == 'Cancelled') { $status_color = 'danger'; $status_msg = "Booking cancelled"; }

            // Fallback to User data if booking fields are NULL
            $cust_name = $row->Name;
            $cust_mobile = $row->MobileNumber;
            $cust_email = $row->Email;

            if (empty($cust_name) && !empty($row->UserID)) {
                $u_sql = "SELECT FirstName, LastName, MobileNumber, Email FROM tbladmin WHERE ID = :uid";
                $u_query = $dbh->prepare($u_sql);
                $u_query->bindParam(':uid', $row->UserID, PDO::PARAM_INT);
                $u_query->execute();
                $u_row = $u_query->fetch(PDO::FETCH_OBJ);
                if ($u_row) {
                    $cust_name = $u_row->FirstName . " " . $u_row->LastName;
                    $cust_mobile = $u_row->MobileNumber;
                    $cust_email = $u_row->Email;
                }
            }
            ?>
            
            <div class="row no-gutters mb-4 shadow-sm border rounded overflow-hidden">
                <div class="col-md-4 bg-light p-4 border-right">
                    <div class="text-center">
                        <div class="badge badge-<?php echo $status_color; ?> mb-3 px-4 py-2" style="font-size: 0.9rem;">
                            <?php echo $status; ?>
                        </div>
                        <h4 class="font-weight-bold text-dark">#<?php echo htmlspecialchars(($row->BookingID ?? $row->ID) ?? ''); ?></h4>
                        <p class="text-muted small"><?php echo $status_msg; ?></p>
                    </div>
                    <hr>
                    <div class="small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Applied On:</span>
                            <span class="font-weight-bold"><?php echo $row->BookingDate ? date('M d, Y', strtotime($row->BookingDate)) : 'N/A'; ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Event Type:</span>
                            <span class="font-weight-bold text-primary"><?php echo htmlspecialchars($row->EventType ?? 'N/A'); ?></span>
                        </div>
                    </div>
                    <hr>
                    <div class="mt-3">
                        <label class="text-muted small font-weight-bold mb-1">CUSTOMER CONTACT</label>
                        <div class="text-dark font-weight-bold mb-1"><i class="mdi mdi-account mr-1 text-primary"></i> <?php echo htmlspecialchars($cust_name ?? 'Unknown'); ?></div>
                        <div class="text-muted small mb-1"><i class="mdi mdi-phone mr-1 text-primary"></i> <?php echo htmlspecialchars($cust_mobile ?? 'N/A'); ?></div>
                        <div class="text-muted small"><i class="mdi mdi-email mr-1 text-primary"></i> <?php echo htmlspecialchars($cust_email ?? 'N/A'); ?></div>
                    </div>
                </div>
                
                <div class="col-md-8 p-4 bg-white">
                    <h5 class="section-title mb-3 border-bottom pb-2">Event Details</h5>
                    <div class="row mb-4">
                        <div class="col-6 mb-3">
                            <label class="text-muted small font-weight-bold mb-0">EVENT DATE</label>
                            <div class="text-dark font-weight-bold"><?php echo date('M d, Y', strtotime($row->EventDate)); ?></div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="text-muted small font-weight-bold mb-0">VENUE</label>
                            <div class="text-dark font-weight-bold text-truncate" title="<?php echo htmlspecialchars($row->Venue); ?>"><?php echo htmlspecialchars($row->Venue ?: 'Not Specified'); ?></div>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small font-weight-bold mb-0">GUESTS</label>
                            <div class="text-dark font-weight-bold"><?php echo htmlspecialchars($row->NumberOfGuests ?: '0'); ?> People</div>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small font-weight-bold mb-0">EST. BUDGET</label>
                            <div class="text-success font-weight-bold">RWF <?php echo number_format($row->Budget ?: 0); ?></div>
                        </div>
                    </div>

                    <?php if($row->ServiceName) { ?>
                        <h5 class="section-title mb-3 border-bottom pb-2">Selected Service</h5>
                        <div class="bg-light p-3 rounded">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-weight-bold text-dark"><?php echo htmlspecialchars($row->ServiceName); ?></span>
                                <span class="text-primary font-weight-bold">RWF <?php echo number_format($row->ServicePrice); ?></span>
                            </div>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($row->SerDes); ?></p>
                        </div>
                    <?php } ?>

                    <?php if($row->Notes) { ?>
                        <div class="mt-4">
                            <label class="text-muted small font-weight-bold">CLIENT NOTES:</label>
                            <div class="alert alert-warning py-2 px-3 small mb-0">
                                <em>"<?php echo nl2br(htmlspecialchars($row->Notes)); ?>"</em>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php 
        }
    } ?>
</div>
