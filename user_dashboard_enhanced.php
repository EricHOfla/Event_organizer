<?php
session_start();
include('includes/dbconnection.php');
include('includes/access_control.php');

// Redirect if not logged in
if (strlen($_SESSION['odmsaid'])==0) {
    header('location:index.php');
} else {
    // Get user info
    $aid = $_SESSION['odmsaid'];
    $sql = "SELECT * FROM tbladmin WHERE ID=:aid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':aid', $aid, PDO::PARAM_STR);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_OBJ);
    
    // Get user role label
    $role = htmlspecialchars($_SESSION['user_role']);
    $role_label = ($role == "Admin") ? "Administrator" : ($role == "Superuser" ? "Super Administrator" : "User");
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
                    <!-- Welcome Section -->
                    <div class="row">
                        <div class="col-md-12 grid-margin">
                            <div class="card bg-gradient-primary text-white">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h1 class="mb-1">Welcome back, <?php echo htmlspecialchars($user->FirstName); ?>!</h1>
                                            <p class="mb-0 opacity-7">Manage your event bookings and services from your personal dashboard.</p>
                                        </div>
                                        <div>
                                            <span class="badge badge-outline-light px-3 py-2">
                                                <i class="mdi mdi-account-star mr-1"></i> <?php echo htmlspecialchars($role_label); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Section -->
                    <div class="row">
                        <?php
                        // Get user's bookings count
                        $sql = "SELECT COUNT(*) as total FROM tblbooking WHERE UserID = :uid";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':uid', $aid, PDO::PARAM_INT);
                        $query->execute();
                        $total_bookings = $query->fetch(PDO::FETCH_OBJ)->total;

                        // Get approved bookings
                        $sql = "SELECT COUNT(*) as approved FROM tblbooking WHERE UserID = :uid AND Status='Approved'";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':uid', $aid, PDO::PARAM_INT);
                        $query->execute();
                        $approved = $query->fetch(PDO::FETCH_OBJ)->approved;

                        // Get pending bookings
                        $sql = "SELECT COUNT(*) as pending FROM tblbooking WHERE UserID = :uid AND (Status='Pending' OR Status='' OR Status IS NULL)";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':uid', $aid, PDO::PARAM_INT);
                        $query->execute();
                        $pending = $query->fetch(PDO::FETCH_OBJ)->pending;
                        ?>

                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-info card-img-holder text-white">
                                <div class="card-body">
                                    <h4 class="font-weight-normal mb-3">Total Events <i class="mdi mdi-calendar-check mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5"><?php echo $total_bookings; ?></h2>
                                    <h6 class="card-text">All your requested events</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-success card-img-holder text-white">
                                <div class="card-body">
                                    <h4 class="font-weight-normal mb-3">Approved <i class="mdi mdi-check-circle mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5"><?php echo $approved; ?></h2>
                                    <h6 class="card-text">Successfully booked events</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-warning card-img-holder text-white">
                                <div class="card-body">
                                    <h4 class="font-weight-normal mb-3">Pending <i class="mdi mdi-clock mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5"><?php echo $pending; ?></h2>
                                    <h6 class="card-text">Events awaiting confirmation</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Recent Bookings -->
                        <div class="col-md-8 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">My Recent Bookings</h4>
                                    <?php
                                    $sql = "SELECT * FROM tblbooking WHERE UserID = :uid ORDER BY ID DESC LIMIT 5";
                                    $query = $dbh->prepare($sql);
                                    $query->bindParam(':uid', $aid, PDO::PARAM_INT);
                                    $query->execute();
                                    $bookings = $query->fetchAll(PDO::FETCH_OBJ);

                                    if(count($bookings) > 0) { ?>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th> ID </th>
                                                        <th> Event Type </th>
                                                        <th> Date </th>
                                                        <th> Status </th>
                                                        <th> Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    foreach($bookings as $booking) {
                                                        $status_class = '';
                                                        if($booking->Status == 'Approved') $status_class = 'badge-success';
                                                        elseif($booking->Status == 'Pending' || empty($booking->Status)) $status_class = 'badge-warning';
                                                        else $status_class = 'badge-danger';
                                                        ?>
                                                        <tr>
                                                            <td> #<?php echo htmlspecialchars($booking->BookingID); ?> </td>
                                                            <td> <?php echo htmlspecialchars($booking->EventType); ?> </td>
                                                            <td> <?php echo htmlspecialchars($booking->EventDate); ?> </td>
                                                            <td> <label class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($booking->Status ?: 'Pending'); ?></label> </td>
                                                            <td>
                                                                <button type="button" class="btn btn-info btn-sm rounded edit_data4" id="<?php echo ($booking->ID); ?>" title="View Details">
                                                                    <i class="mdi mdi-eye"></i>
                                                                </button>
                                                                <?php if($booking->Status == 'Approved') { ?>
                                                                    <a href="invoice_generating.php?invid=<?php echo htmlentities($booking->ID);?>" class="btn btn-success btn-sm rounded ml-1" title="Digital Invoice">
                                                                        <i class="mdi mdi-file-document"></i>
                                                                    </a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php } else { ?>
                                        <div class="text-center py-5">
                                            <i class="mdi mdi-calendar-blank mdi-48px text-muted"></i>
                                            <p class="mt-3 text-muted">No bookings found yet.</p>
                                            <a href="user_create_booking.php" class="btn btn-primary btn-sm mt-3">Start Booking</a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Profile Info -->
                        <div class="col-md-4 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h4 class="card-title text-left">Your Profile</h4>
                                    <img src="<?php echo ($user->Photo == 'avatar15.jpg') ? 'assets/img/avatars/avatar15.jpg' : 'assets/img/profileimages/'.htmlspecialchars($user->Photo); ?>" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #764ba2; padding: 3px;" alt="Profile" />
                                    <h4><?php echo htmlspecialchars($user->FirstName . ' ' . $user->LastName); ?></h4>
                                    <p class="text-muted"><?php echo htmlspecialchars($user->EmailId); ?></p>
                                    <hr>
                                    <div class="text-left">
                                        <p><i class="mdi mdi-phone mr-2 text-primary"></i> <?php echo htmlspecialchars($user->MobileNumber); ?></p>
                                        <p><i class="mdi mdi-shield-check mr-2 text-primary"></i> Role: <?php echo htmlspecialchars($role_label); ?></p>
                                    </div>
                                    <div class="mt-4">
                                        <a href="profile.php" class="btn btn-outline-primary btn-sm btn-block">Edit Profile</a>
                                        <a href="change_password.php" class="btn btn-outline-info btn-sm btn-block">Change Password</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Action Cards -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Quick Actions</h4>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="user_browse_services.php" class="text-decoration-none">
                                                <div class="p-3 border rounded text-center bg-light hover-shadow transition">
                                                    <i class="mdi mdi-star mdi-24px text-warning"></i>
                                                    <p class="mt-2 text-dark font-weight-bold">Browse Services</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="user_create_booking.php" class="text-decoration-none">
                                                <div class="p-3 border rounded text-center bg-light hover-shadow transition">
                                                    <i class="mdi mdi-calendar-plus mdi-24px text-success"></i>
                                                    <p class="mt-2 text-dark font-weight-bold">New Booking</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="user_my_bookings.php" class="text-decoration-none">
                                                <div class="p-3 border rounded text-center bg-light hover-shadow transition">
                                                    <i class="mdi mdi-history mdi-24px text-info"></i>
                                                    <p class="mt-2 text-dark font-weight-bold">Booking History</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="logout.php" class="text-decoration-none">
                                                <div class="p-3 border rounded text-center bg-light hover-shadow transition">
                                                    <i class="mdi mdi-logout mdi-24px text-danger"></i>
                                                    <p class="mt-2 text-dark font-weight-bold">Sign Out</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal for viewing booking details -->
                <div id="editData4" class="modal fade">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Booking Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" id="info_update4">
                                <!-- Content loaded via AJAX from view_newbookings.php -->
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
<?php } ?>
