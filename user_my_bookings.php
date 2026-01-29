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
$sql = "SELECT * FROM tbladmin WHERE ID=:id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $user_id, PDO::PARAM_STR);
$query->execute();
$user = $query->fetch(PDO::FETCH_OBJ);

// Get user's bookings
$sql = "SELECT b.*, s.ServiceName, s.ServicePrice, s.CategoryName 
        FROM tblbooking b 
        LEFT JOIN tblservice s ON b.ServiceID = s.ID 
        WHERE b.UserID = :userid
        ORDER BY b.BookingDate DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':userid', $user_id, PDO::PARAM_INT);
$query->execute();
$bookings = $query->fetchAll(PDO::FETCH_OBJ);

// Get stats for current user
$sql = "SELECT COUNT(*) as total FROM tblbooking WHERE UserID = :userid";
$query = $dbh->prepare($sql);
$query->bindParam(':userid', $user_id, PDO::PARAM_INT);
$query->execute();
$total = $query->fetch(PDO::FETCH_OBJ)->total;

$sql = "SELECT COUNT(*) as approved FROM tblbooking WHERE UserID = :userid AND Status='Approved'";
$query = $dbh->prepare($sql);
$query->bindParam(':userid', $user_id, PDO::PARAM_INT);
$query->execute();
$approved = $query->fetch(PDO::FETCH_OBJ)->approved;

$sql = "SELECT COUNT(*) as pending FROM tblbooking WHERE UserID = :userid AND (Status='Pending' OR Status='' OR Status IS NULL)";
$query = $dbh->prepare($sql);
$query->bindParam(':userid', $user_id, PDO::PARAM_INT);
$query->execute();
$pending = $query->fetch(PDO::FETCH_OBJ)->pending;

$sql = "SELECT COUNT(*) as cancelled FROM tblbooking WHERE UserID = :userid AND Status='Cancelled'";
$query = $dbh->prepare($sql);
$query->bindParam(':userid', $user_id, PDO::PARAM_INT);
$query->execute();
$cancelled = $query->fetch(PDO::FETCH_OBJ)->cancelled;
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
                            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                            --info-gradient: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
                            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                        }
                        .page-header {
                            background: var(--primary-gradient);
                            color: white;
                            padding: 3rem 2rem;
                            border-radius: 15px;
                            margin-bottom: 2.5rem;
                            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.15);
                            position: relative;
                            overflow: hidden;
                        }
                        .page-header::after {
                            content: ""; position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;
                        }
                        .stats-grid {
                            display: grid;
                            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                            gap: 1.5rem;
                            margin-bottom: 3rem;
                        }
                        .stat-card-premium {
                            background: white;
                            border-radius: 16px;
                            padding: 2rem;
                            position: relative;
                            overflow: hidden;
                            box-shadow: var(--card-shadow);
                            border: none;
                            /* removed transition */
                        }
                        .stat-card-premium:hover { transform: translateY(-5px); }
                        .stat-icon {
                            width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; margin-bottom: 1rem;
                        }
                        .stat-count { font-size: 2.2rem; font-weight: 800; color: #2d3436; line-height: 1; margin-bottom: 0.5rem; }
                        .stat-name { font-size: 0.9rem; font-weight: 600; color: #636e72; text-transform: uppercase; letter-spacing: 1px; }
                        
                        .booking-card {
                            background: white;
                            border-radius: 18px;
                            padding: 2rem;
                            margin-bottom: 2rem;
                            box-shadow: var(--card-shadow);
                            border: 1px solid rgba(0,0,0,0.03);
                            position: relative;
                        }
                        .status-pill {
                            padding: 6px 16px;
                            border-radius: 30px;
                            font-size: 0.75rem;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                        }
                        .pill-approved { background: rgba(46, 204, 113, 0.15); color: #27ae60; }
                        .pill-pending { background: rgba(241, 196, 15, 0.15); color: #f39c12; }
                        .pill-cancelled { background: rgba(231, 76, 60, 0.15); color: #c0392b; }
                        
                        .booking-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; margin: 1.5rem 0; }
                        .meta-item { display: flex; align-items: center; gap: 10px; }
                        .meta-item i { font-size: 1.2rem; color: #764ba2; opacity: 0.7; }
                        .meta-label { font-size: 0.75rem; color: #b2bec3; font-weight: 600; text-transform: uppercase; margin-bottom: 2px; }
                        .meta-value { font-size: 0.95rem; color: #2d3436; font-weight: 600; }
                        
                        .btn-view-premium {
                            background: #f8f9fa;
                            color: #764ba2;
                            padding: 0.8rem 1.8rem;
                            border-radius: 10px;
                            font-weight: 700;
                            /* removed transition */
                            border: 1px solid #764ba2;
                            display: inline-flex; align-items: center; gap: 8px;
                        }
                        .btn-view-premium:hover { background: var(--primary-gradient); color: white; border-color: transparent; }
                    </style>

    <!-- Page Header -->
    <div class="page-header shadow-sm">
        <h1 class="display-4 font-weight-bold mb-2">My Bookings</h1>
        <p class="lead mb-0">Track and manage your event journey with Royal Event Organizer</p>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-card-premium">
            <div class="stat-icon" style="background: var(--info-gradient)"><i class="mdi mdi-calendar-text"></i></div>
            <div class="stat-count"><?php echo $total; ?></div>
            <div class="stat-name">Total Bookings</div>
        </div>
        <div class="stat-card-premium">
            <div class="stat-icon" style="background: var(--success-gradient)"><i class="mdi mdi-check-decagram"></i></div>
            <div class="stat-count"><?php echo $approved; ?></div>
            <div class="stat-name">Confirmed Events</div>
        </div>
        <div class="stat-card-premium">
            <div class="stat-icon" style="background: var(--warning-gradient)"><i class="mdi mdi-timer-sand"></i></div>
            <div class="stat-count"><?php echo $pending; ?></div>
            <div class="stat-name">Waiting Review</div>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h3 class="font-weight-bold text-dark m-0"><i class="mdi mdi-format-list-bulleted mr-2 text-primary"></i> Recent Requests</h3>
        <?php if(count($bookings) > 0) { ?>
            <span class="text-muted font-weight-medium">Showing <?php echo count($bookings); ?> bookings</span>
        <?php } ?>
    </div>

    <?php if(count($bookings) > 0) { ?>
        <?php foreach($bookings as $booking) {
            $pill_class = 'pill-pending';
            $status_icon = 'mdi-clock-outline';
            if($booking->Status == 'Approved') { $pill_class = 'pill-approved'; $status_icon = 'mdi-calendar-check'; }
            elseif($booking->Status == 'Cancelled') { $pill_class = 'pill-cancelled'; $status_icon = 'mdi-alert-circle-outline'; }
        ?>
            <div class="booking-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="font-weight-bold text-dark mb-1">Booking #<?php echo htmlspecialchars($booking->ID); ?></h4>
                        <span class="text-muted small font-weight-bold">Submitted on <?php echo date('M d, Y', strtotime($booking->BookingDate)); ?></span>
                    </div>
                    <span class="status-pill <?php echo $pill_class; ?>">
                        <i class="mdi <?php echo $status_icon; ?> mr-1"></i> <?php echo htmlspecialchars($booking->Status ?? 'Pending'); ?>
                    </span>
                </div>

                <div class="booking-meta">
                    <div class="meta-item">
                        <i class="mdi mdi-star"></i>
                        <div>
                            <div class="meta-label">Event Type</div>
                            <div class="meta-value"><?php echo htmlspecialchars($booking->EventType); ?></div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="mdi mdi-calendar-range"></i>
                        <div>
                            <div class="meta-label">Date of Event</div>
                            <div class="meta-value font-weight-bold text-primary"><?php echo date('M d, Y', strtotime($booking->EventDate)); ?></div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="mdi mdi-map-marker-radius"></i>
                        <div>
                            <div class="meta-label">Venue</div>
                            <div class="meta-value text-truncate" style="max-width: 150px;"><?php echo htmlspecialchars($booking->Venue); ?></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                    <div class="d-flex align-items-center text-muted small font-weight-bold">
                        <i class="mdi mdi-cash mr-1"></i> Estimated Budget: <span class="ml-1 text-dark font-weight-bold">RWF <?php echo number_format($booking->Budget); ?></span>
                    </div>
                    <div>
                        <?php if($booking->Status == 'Approved') { ?>
                            <a href="invoice_generating.php?invid=<?php echo htmlentities($booking->ID);?>" class="btn btn-outline-success btn-sm rounded-lg mr-2 font-weight-bold px-3">
                                <i class="mdi mdi-printer mr-1"></i> Invoice
                            </a>
                        <?php } ?>
                        <a href="user_booking_details.php?id=<?php echo htmlspecialchars($booking->ID); ?>" class="btn-view-premium">
                            View Details <i class="mdi mdi-chevron-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="empty-state">
            <i class="mdi mdi-calendar-heart"></i>
            <h2 class="font-weight-bold">No Bookings Yet</h2>
            <p class="text-muted mb-4">Ready to host your next amazing event? Browse our services and start planning!</p>
            <a href="user_browse_services.php" class="btn btn-gradient-primary btn-lg px-5 rounded-pill shadow">
                Explore Services <i class="mdi mdi-arrow-right ml-2"></i>
            </a>
        </div>
    <?php } ?>
                </div>
                <?php @include("includes/footer.php");?>
            </div>
        </div>
    </div>
    <?php @include("includes/foot.php");?>
</body>
</html>
