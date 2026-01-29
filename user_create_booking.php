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

// Get service details
$service_id = isset($_GET['service_id']) ? $_GET['service_id'] : 0;
$service = null;

if($service_id > 0) {
    $sql = "SELECT * FROM tblservice WHERE ID=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $service_id, PDO::PARAM_INT);
    $query->execute();
    $service = $query->fetch(PDO::FETCH_OBJ);
}

// Get event types
$sql = "SELECT * FROM tbleventtype ORDER BY EventTypeName ASC";
$query = $dbh->prepare($sql);
$query->execute();
$event_types = $query->fetchAll(PDO::FETCH_OBJ);

$message = "";
$error = "";

// Handle booking submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eventtype = htmlspecialchars($_POST['eventtype'] ?? '');
    $eventdate = htmlspecialchars($_POST['eventdate'] ?? '');
    $venue = htmlspecialchars($_POST['venue'] ?? '');
    $guests = htmlspecialchars($_POST['guests'] ?? '');
    $budget = htmlspecialchars($_POST['budget'] ?? '');
    $service_id = htmlspecialchars($_POST['service_id'] ?? '');
    $notes = htmlspecialchars($_POST['notes'] ?? '');
    
    // Validation
    if(empty($eventtype)) {
        $error = "Please select an event type";
    } elseif(empty($eventdate)) {
        $error = "Please select an event date";
    } elseif(empty($venue)) {
        $error = "Please enter the venue";
    } elseif(empty($guests)) {
        $error = "Please enter number of guests";
    } elseif(empty($budget)) {
        $error = "Please enter budget";
    } else {
        // Auto-generate Booking ID
        $bookingid = mt_rand(100000000, 999999999);
        
        // Use session data for contact info to ensure data integrity
        $name = $user->FirstName . " " . $user->LastName;
        $email = $user->Email;
        $mobile = $user->MobileNumber;

        // Create booking
        $sql = "INSERT INTO tblbooking (BookingID, UserID, Name, MobileNumber, Email, EventType, EventDate, Venue, NumberOfGuests, Budget, ServiceID, Notes, BookingDate, Status) 
                VALUES (:bookingid, :userid, :name, :mobile, :email, :eventtype, :eventdate, :venue, :guests, :budget, :serviceid, :notes, NOW(), 'Pending')";
        
        $query = $dbh->prepare($sql);
        $query->bindParam(':bookingid', $bookingid, PDO::PARAM_STR);
        $query->bindParam(':userid', $user_id, PDO::PARAM_INT);
        $query->bindParam(':name', $name, PDO::PARAM_STR);
        $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':eventtype', $eventtype, PDO::PARAM_STR);
        $query->bindParam(':eventdate', $eventdate, PDO::PARAM_STR);
        $query->bindParam(':venue', $venue, PDO::PARAM_STR);
        $query->bindParam(':guests', $guests, PDO::PARAM_INT);
        $query->bindParam(':budget', $budget, PDO::PARAM_STR);
        $query->bindParam(':serviceid', $service_id, PDO::PARAM_INT);
        $query->bindParam(':notes', $notes, PDO::PARAM_STR);
        
        if($query->execute()) {
            $message = "Booking created successfully! You can view it in 'My Bookings' section.";
            $_POST = array(); // Clear form
        } else {
            $error = "Error creating booking. Please try again.";
        }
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
                    <style>
                        :root {
                            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            --box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                        }
                        .content-wrapper {
                            background: #f8f9fc;
                        }
                        .booking-page-container {
                            max-width: 900px;
                            margin: 30px auto;
                        }
                        .form-card {
                            background: white;
                            border-radius: 20px;
                            border: none;
                            box-shadow: var(--box-shadow);
                            overflow: hidden;
                        }
                        .form-header {
                            background: var(--primary-gradient);
                            padding: 3rem 2rem;
                            color: white;
                            text-align: center;
                        }
                        .form-header h2 { font-weight: 800; letter-spacing: -0.5px; }
                        .form-body { padding: 3rem; }
                        
                        .section-title {
                            display: flex;
                            align-items: center;
                            gap: 12px;
                            margin-bottom: 2rem;
                            padding-bottom: 10px;
                            border-bottom: 2px solid #f1f3f9;
                            color: #2d3436;
                            font-weight: 700;
                        }
                        .section-title i {
                            width: 35px; height: 35px; background: #f1f3f9; border-radius: 8px;
                            display: flex; align-items: center; justify-content: center; color: #764ba2;
                        }
                        
                        .service-highlight {
                            background: #f8f9fa;
                            border-radius: 12px;
                            padding: 1.5rem;
                            margin-bottom: 2.5rem;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            border-left: 5px solid #764ba2;
                        }
                        .service-highlight-info h6 { color: #636e72; font-size: 0.75rem; text-transform: uppercase; font-weight: 700; margin: 0; }
                        .service-highlight-info h4 { color: #2d3436; font-weight: 700; margin: 5px 0 0 0; }
                        .service-highlight-price { font-size: 1.5rem; font-weight: 800; color: #2ecc71; }
                        
                        .form-group label {
                            font-weight: 700;
                            color: #4a4a4a;
                            font-size: 0.9rem;
                            margin-bottom: 8px;
                        }
                        .input-group-text {
                            background: #f8f9fa;
                            border-right: none;
                            color: #764ba2;
                        }
                        .form-control {
                            border-radius: 8px;
                            border: 1px solid #e1e4e8;
                            padding: 12px 15px;
                            font-weight: 500;
                            /* removed transition */
                        }
                        .form-control:focus {
                            border-color: #764ba2;
                            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
                        }
                        .btn-book-now {
                            background: var(--primary-gradient);
                            border: none;
                            padding: 1.2rem;
                            border-radius: 12px;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 1px;
                            color: white;
                            width: 100%;
                            /* removed transition */
                            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.2);
                        }
                        .btn-book-now:hover {
                            transform: translateY(-3px);
                            box-shadow: 0 15px 30px rgba(118, 75, 162, 0.3);
                            opacity: 0.95;
                        }
                    </style>

    <div class="booking-page-container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="mdi mdi-auto-fix mr-2"></i> Book Your Event</h2>
                <p class="mb-0 opacity-80">Fill in the details below to start your royal experience</p>
            </div>
            
            <div class="form-body">
                <?php if(!empty($message)) { ?>
                    <div class="alert alert-success border-0 shadow-sm rounded-lg p-3 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="mdi mdi-check-circle-outline mr-3" style="font-size: 1.5rem;"></i>
                            <span class="font-weight-bold"><?php echo htmlspecialchars($message); ?></span>
                        </div>
                    </div>
                <?php } ?>

                <?php if(!empty($error)) { ?>
                    <div class="alert alert-danger border-0 shadow-sm rounded-lg p-3 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="mdi mdi-alert-circle-outline mr-3" style="font-size: 1.5rem;"></i>
                            <span class="font-weight-bold"><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    </div>
                <?php } ?>

                <?php if($service) { ?>
                    <div class="service-highlight">
                        <div class="service-highlight-info">
                            <h6>Selected Package</h6>
                            <h4><?php echo htmlspecialchars($service->ServiceName); ?></h4>
                        </div>
                        <div class="service-highlight-price">
                            RWF <?php echo number_format($service->ServicePrice); ?>
                        </div>
                    </div>
                <?php } ?>

                <form method="POST">
                    <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">

                    <div class="section-title">
                        <i><i class="mdi mdi-account-card-details"></i></i>
                        <span>Contact Information</span>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Your Name</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user->FirstName . ' ' . $user->LastName); ?>" readonly style="background-color: #f1f3f9;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user->Email); ?>" readonly style="background-color: #f1f3f9;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Mobile Number</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user->MobileNumber); ?>" readonly style="background-color: #f1f3f9;">
                            </div>
                        </div>
                    </div>

                    <div class="section-title mt-4">
                        <i><i class="mdi mdi-clipboard-text-outline"></i></i>
                        <span>Event Basics</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="mdi mdi-star-circle mr-1 text-primary"></i> Event Type</label>
                                <select class="form-control" name="eventtype" required>
                                    <option value="">Choose Type...</option>
                                    <?php foreach($event_types as $et) { ?>
                                        <option value="<?php echo htmlspecialchars($et->EventTypeName); ?>">
                                            <?php echo htmlspecialchars($et->EventTypeName); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="mdi mdi-calendar-clock mr-1 text-primary"></i> Event Date</label>
                                <input type="date" class="form-control" name="eventdate" id="eventdate" required>
                            </div>
                        </div>
                    </div>

                    <div class="section-title mt-4">
                        <i><i class="mdi mdi-map-marker-radius"></i></i>
                        <span>Logistics & Budget</span>
                    </div>

                    <div class="form-group">
                        <label>Venue / Location Address</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-map-search"></i></span>
                            </div>
                            <input type="text" class="form-control" name="venue" placeholder="e.g. Royal Palace Ballroom, Downtown" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Expected Guests</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="mdi mdi-account-group"></i></span>
                                    </div>
                                    <input type="number" class="form-control" name="guests" placeholder="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Target Budget (RWF)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="mdi mdi-cash-multiple"></i></span>
                                    </div>
                                    <input type="number" class="form-control" name="budget" placeholder="0.00" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label>Special Requests or Notes</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Tell us more about your vision..."></textarea>
                    </div>

                    <div class="mt-5">
                        <button type="submit" class="btn-book-now">
                            Confirm Booking <i class="mdi mdi-arrow-right ml-2"></i>
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="user_browse_services.php" class="text-muted small font-weight-bold">
                            <i class="mdi mdi-arrow-left"></i> Back to Services
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
                </div>
                <?php @include("includes/footer.php");?>
            </div>
        </div>
    </div>
    <?php @include("includes/foot.php");?>
    <script>
        // Set minimum date to today
        const eventDateInput = document.getElementById('eventdate');
        if(eventDateInput) {
            eventDateInput.min = new Date().toISOString().split('T')[0];
        }
    </script>
</body>
</html>
