<?php
session_start();
include('includes/dbconnection.php');
include('includes/access_control.php');

// Redirect if not logged in
if (strlen($_SESSION['odmsaid'])==0) {
    header('location:index.php');
    exit;
}

$user_id = $_SESSION['odmsaid'];
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($booking_id == 0) {
    header('location:user_my_bookings.php');
    exit;
}

// Mark notifications as read
$update_notif = "UPDATE tblnotifications SET Status = 1 WHERE UserID = :uid AND BookingID = :bid";
$un_query = $dbh->prepare($update_notif);
$un_query->bindParam(':uid', $user_id, PDO::PARAM_INT);
$un_query->bindParam(':bid', $booking_id, PDO::PARAM_INT);
$un_query->execute();

// Get booking details
$sql = "SELECT b.*, s.ServiceName, s.ServicePrice, s.CategoryName, s.SerDes 
        FROM tblbooking b 
        LEFT JOIN tblservice s ON b.ServiceID = s.ID 
        WHERE b.ID = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $booking_id, PDO::PARAM_INT);
$query->execute();
$booking = $query->fetch(PDO::FETCH_OBJ);

if(!$booking) {
    header('location:user_my_bookings.php');
    exit;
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
                    <style>
                        :root {
                            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            --glass-white: rgba(255, 255, 255, 0.95);
                            --card-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
                        }
                        .content-wrapper { background: #f4f7f6; }
                        .details-wrapper { max-width: 1000px; margin: 30px auto; }
                        
                        .details-header-premium {
                            background: var(--primary-gradient);
                            border-radius: 20px 20px 0 0;
                            padding: 3rem 2.5rem;
                            color: white;
                            position: relative;
                            overflow: hidden;
                        }
                        .details-header-premium::after {
                            content: ""; position: absolute; top: -100px; right: -100px; width: 300px; height: 300px;
                            background: rgba(255,255,255,0.05); border-radius: 50%;
                        }
                        .details-header-premium h1 { font-weight: 800; letter-spacing: -1px; margin-bottom: 0.5rem; }
                        .details-header-premium .booking-number { opacity: 0.8; font-weight: 600; font-size: 1.1rem; }
                        
                        .status-indicator {
                            position: absolute; top: 3rem; right: 2.5rem;
                            padding: 10px 24px; border-radius: 40px; font-weight: 700;
                            text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem;
                            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                        }
                        .indicator-Approved { background: #2ecc71; color: white; }
                        .indicator-Pending { background: #f1c40f; color: #2d3436; }
                        .indicator-Cancelled { background: #e74c3c; color: white; }
                        
                        .details-body {
                            background: var(--glass-white);
                            border-radius: 0 0 20px 20px;
                            padding: 0;
                            box-shadow: var(--card-shadow);
                        }
                        .info-section { padding: 2.5rem; border-bottom: 1px solid #f1f3f9; }
                        .info-section:last-child { border-bottom: none; }
                        
                        .section-tag {
                            font-size: 0.75rem; font-weight: 800; color: #764ba2;
                            text-transform: uppercase; letter-spacing: 2px; margin-bottom: 1.5rem;
                            display: block;
                        }
                        
                        .premium-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; }
                        .detail-item-v2 { display: flex; flex-direction: column; }
                        .detail-label-v2 { font-size: 0.8rem; font-weight: 600; color: #b2bec3; margin-bottom: 6px; }
                        .detail-value-v2 { font-size: 1.1rem; font-weight: 700; color: #2d3436; display: flex; align-items: center; gap: 8px; }
                        .detail-value-v2 i { color: #764ba2; font-size: 1.2rem; }
                        
                        .service-overview-card {
                            background: #f8f9fc; border-radius: 15px; padding: 2rem;
                            border-left: 6px solid #764ba2; display: flex; justify-content: space-between; align-items: center;
                        }
                        .sv-title { font-weight: 800; color: #2d3436; margin: 0; }
                        .sv-badge { background: #764ba2; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; }
                        .sv-price { font-size: 1.8rem; font-weight: 800; color: #2ecc71; }
                        
                        .notes-area { background: #fff8e1; border-radius: 12px; padding: 1.5rem; color: #5d4037; font-weight: 500; font-style: italic; }
                        
                        .timeline-v2 { padding: 1rem 0; }
                        .timeline-step { display: flex; gap: 20px; margin-bottom: 2rem; position: relative; }
                        .timeline-step::after {
                            content: ""; position: absolute; left: 14px; top: 30px; bottom: -30px; width: 2px;
                            background: #e1e4e8; z-index: 1;
                        }
                        .timeline-step:last-child::after { display: none; }
                        .step-icon {
                            width: 30px; height: 30px; border-radius: 50%; background: #e1e4e8;
                            display: flex; align-items: center; justify-content: center; color: white;
                            z-index: 2; font-size: 0.9rem;
                        }
                        .step-active .step-icon { background: #764ba2; }
                        .step-approved .step-icon { background: #2ecc71; }
                        .step-cancelled .step-icon { background: #e74c3c; }
                        
                        .step-content h5 { font-weight: 700; margin-bottom: 4px; color: #2d3436; }
                        .step-content p { color: #636e72; font-size: 0.9rem; margin: 0; }
                        
                        .btn-back-soft {
                            background: transparent; color: #764ba2; border: 2px solid #764ba2;
                            padding: 10px 25px; border-radius: 10px; font-weight: 700;
                            /* removed transition */ margin-bottom: 20px; display: inline-flex; align-items: center; gap: 8px;
                        }
                        .btn-back-soft:hover { background: #764ba2; color: white; text-decoration: none; }
                    </style>

    <div class="details-wrapper">
        <a href="user_my_bookings.php" class="btn-back-soft shadow-sm mb-4">
            <i class="mdi mdi-arrow-left"></i> Back to My Bookings
        </a>

        <div class="details-header-premium shadow">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div>
                    <h1 class="mb-1">Booking Details</h1>
                    <div class="booking-number">REFERENCE #REQ-<?php echo str_pad($booking->ID, 6, '0', STR_PAD_LEFT); ?></div>
                </div>
                <?php if($booking->Status == 'Approved') { ?>
                    <a href="invoice_generating.php?invid=<?php echo htmlentities($booking->ID);?>" class="btn btn-light btn-lg px-4 rounded-pill font-weight-bold shadow-sm mt-3 mt-sm-0" target="_blank">
                        <i class="mdi mdi-printer mr-2 text-primary"></i> Print Invoice
                    </a>
                <?php } ?>
            </div>
            
            <div class="status-indicator indicator-<?php echo $booking->Status ?? 'Pending'; ?>">
                <i class="mdi <?php 
                    if($booking->Status == 'Approved') echo 'mdi-check-decagram';
                    elseif($booking->Status == 'Cancelled') echo 'mdi-close-circle';
                    else echo 'mdi-timer-sand';
                ?> mr-1"></i> <?php echo htmlspecialchars($booking->Status ?? 'Pending'); ?>
            </div>
        </div>

        <div class="details-body">
            <!-- Summary Info -->
            <div class="info-section">
                <span class="section-tag">Event Overview</span>
                <div class="premium-grid">
                    <div class="detail-item-v2">
                        <span class="detail-label-v2">EVENT TYPE</span>
                        <div class="detail-value-v2"><i class="mdi mdi-star"></i> <?php echo htmlspecialchars($booking->EventType); ?></div>
                    </div>
                    <div class="detail-item-v2">
                        <span class="detail-label-v2">DATE & TIME</span>
                        <div class="detail-value-v2"><i class="mdi mdi-calendar-clock"></i> <?php echo date('M d, Y', strtotime($booking->EventDate)); ?></div>
                    </div>
                    <div class="detail-item-v2">
                        <span class="detail-label-v2">GUEST COUNT</span>
                        <div class="detail-value-v2"><i class="mdi mdi-account-group"></i> <?php echo htmlspecialchars($booking->NumberOfGuests); ?> Guests</div>
                    </div>
                    <div class="detail-item-v2">
                        <span class="detail-label-v2">TOTAL BUDGET</span>
                        <div class="detail-value-v2"><i class="mdi mdi-cash text-success"></i> RWF <?php echo number_format($booking->Budget); ?></div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <span class="section-tag">Venue Details</span>
                <div class="detail-value-v2" style="font-size: 1.3rem;">
                    <i class="mdi mdi-map-marker-radius"></i> <?php echo htmlspecialchars($booking->Venue); ?>
                </div>
            </div>

            <!-- Service Info -->
            <?php if($booking->ServiceName) { ?>
            <div class="info-section">
                <span class="section-tag">Selected Package</span>
                <div class="service-overview-card">
                    <div>
                        <div class="d-flex align-items-center mb-1">
                            <h3 class="sv-title mr-3"><?php echo htmlspecialchars($booking->ServiceName); ?></h3>
                            <span class="sv-badge"><?php echo htmlspecialchars($booking->CategoryName); ?></span>
                        </div>
                        <p class="text-muted small mb-0"><?php echo htmlspecialchars($booking->SerDes); ?></p>
                    </div>
                    <div class="sv-price">RWF <?php echo number_format($booking->ServicePrice); ?></div>
                </div>
            </div>
            <?php } ?>

            <!-- Notes -->
            <?php if($booking->Notes) { ?>
            <div class="info-section">
                <span class="section-tag">Client Special Requests</span>
                <div class="notes-area font-italic">
                    "<?php echo nl2br(htmlspecialchars($booking->Notes)); ?>"
                </div>
            </div>
            <?php } ?>

            <!-- Timeline -->
            <div class="info-section">
                <span class="section-tag">Request Timeline</span>
                <div class="timeline-v2">
                    <div class="timeline-step step-active">
                        <div class="step-icon"><i class="mdi mdi-buffer"></i></div>
                        <div class="step-content">
                            <h5>Booking Request Submitted</h5>
                            <p>Initial event details received on <?php echo date('M d, Y h:i A', strtotime($booking->BookingDate)); ?></p>
                        </div>
                    </div>

                    <?php if($booking->Status == 'Approved') { ?>
                    <div class="timeline-step step-approved">
                        <div class="step-icon"><i class="mdi mdi-check"></i></div>
                        <div class="step-content">
                            <h5 class="text-success">Request Approved & Confirmed</h5>
                            <p>Our team has finalized your booking. See you on the event date!</p>
                            <div class="mt-2">
                                <a href="invoice_generating.php?invid=<?php echo htmlentities($booking->ID);?>" class="text-primary font-weight-bold small" target="_blank">
                                    <i class="mdi mdi-download mr-1"></i> Download Digital Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php } elseif($booking->Status == 'Cancelled') { ?>
                    <div class="timeline-step step-cancelled">
                        <div class="step-icon"><i class="mdi mdi-close"></i></div>
                        <div class="step-content">
                            <h5 class="text-danger">Booking Cancelled</h5>
                            <p>This request has been withdrawn or cancelled.</p>
                        </div>
                    </div>
                    <?php } else { ?>
                    <div class="timeline-step">
                        <div class="step-icon"><i class="mdi mdi-clock-outline"></i></div>
                        <div class="step-content">
                            <h5>Pending Expert Review</h5>
                            <p>Our event managers are currently reviewing your specific requirements.</p>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="text-center py-5">
            <p class="text-muted small">If you have any questions regarding this booking, please contact support.</p>
        </div>
    </div>

                </div>
                <?php @include("includes/footer.php");?>
            </div>
        </div>
    </div>
    <?php @include("includes/foot.php");?>
</body>
</html>
