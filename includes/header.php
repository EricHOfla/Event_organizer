    <div class="se-pre-con" style="display: none !important;"></div>
    <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="<?php echo is_admin() ? 'dashboard.php' : 'user_dashboard_enhanced.php'; ?>">
          <img src="assets/img/companyimages/logo.jpg" alt="logo" style="height: 50px; width: auto; border-radius: 5px;" />
          <span style="font-weight: 700; color: #3a1c71; margin-left: 10px; font-size: 1.2rem;"></span>
        </a>
        <a class="navbar-brand brand-logo-mini" href="<?php echo is_admin() ? 'dashboard.php' : 'user_dashboard_enhanced.php'; ?>">
          <img src="assets/img/companyimages/logo.jpg" alt="logo" style="height: 30px; width: auto;" />
        </a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="mdi mdi-menu"></span>
        </button>
        <div class="search-field d-none d-md-block">
          <form class="d-flex align-items-center h-100" action="#">
            <div class="input-group">
              <div class="input-group-prepend bg-transparent">
                <i class="input-group-text border-0 mdi mdi-magnify"></i>
              </div>
              <input type="text" class="form-control bg-transparent border-0" placeholder="Search bookings...">
            </div>
          </form>
        </div>
        <ul class="navbar-nav navbar-nav-right">
          <?php if(is_admin()) { 
              $sql_pending = "SELECT COUNT(*) as total FROM tblbooking WHERE Status IS NULL OR Status = 'Pending'";
              $count_pending = $dbh->query($sql_pending)->fetchColumn();
          ?>
          <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
              <i class="mdi mdi-bell-outline"></i>
              <?php if($count_pending > 0) { ?>
                <span class="count-symbol bg-danger"></span>
              <?php } ?>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
              <h6 class="p-3 mb-0">Booking Notifications</h6>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item preview-item" href="new_bookings.php">
                <div class="preview-thumbnail">
                  <div class="preview-icon bg-gradient-warning text-white">
                    <i class="mdi mdi-calendar"></i>
                  </div>
                </div>
                <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                  <h6 class="preview-subject font-weight-normal mb-1">Pending Requests</h6>
                  <p class="text-gray ellipsis mb-0"> You have <?php echo $count_pending; ?> new booking inquiries </p>
                </div>
              </a>
              <div class="dropdown-divider"></div>
              <h6 class="p-3 mb-0 text-center"><a href="new_bookings.php" class="text-primary small">See all requests</a></h6>
            </div>
          </li>
          <?php } else { 
              // User Notifications
              $uid_notif = $_SESSION['odmsaid'];
              $sql_notif = "SELECT * FROM tblnotifications WHERE UserID = :uid AND Status = 0 ORDER BY CreationDate DESC LIMIT 5";
              $query_notif = $dbh->prepare($sql_notif);
              $query_notif->bindParam(':uid', $uid_notif, PDO::PARAM_INT);
              $query_notif->execute();
              $user_notifs = $query_notif->fetchAll(PDO::FETCH_OBJ);
              $notif_count = count($user_notifs);
          ?>
          <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
              <i class="mdi mdi-bell-outline"></i>
              <?php if($notif_count > 0) { ?>
                <span class="count-symbol bg-danger"></span>
              <?php } ?>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown" style="min-width: 300px;">
              <h6 class="p-3 mb-0">Notifications</h6>
              <div class="dropdown-divider"></div>
              <?php if($notif_count > 0) {
                  foreach($user_notifs as $un) { ?>
                  <a class="dropdown-item preview-item" href="user_booking_details.php?id=<?php echo $un->BookingID; ?>">
                    <div class="preview-thumbnail">
                      <div class="preview-icon bg-gradient-danger text-white">
                        <i class="mdi mdi-alert-circle-outline"></i>
                      </div>
                    </div>
                    <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                      <h6 class="preview-subject font-weight-normal mb-1">Status Update</h6>
                      <p class="text-gray small ellipsis mb-0" style="white-space: normal; line-height: 1.2;"> <?php echo htmlentities($un->Message); ?> </p>
                    </div>
                  </a>
                  <div class="dropdown-divider"></div>
              <?php } } else { ?>
                  <div class="p-4 text-center">
                    <i class="mdi mdi-bell-off-outline text-muted mdi-24px"></i>
                    <p class="text-muted small mt-2">No new notifications</p>
                  </div>
              <?php } ?>
              <h6 class="p-3 mb-0 text-center"><a href="user_my_bookings.php" class="text-primary small">Manage all bookings</a></h6>
            </div>
          </li>
          <?php } ?>
          <li class="nav-item nav-profile dropdown">
            <?php
            $aid=$_SESSION['odmsaid'];
            $sql="SELECT * from tbladmin where ID=:aid";
            $query = $dbh -> prepare($sql);
            $query->bindParam(':aid',$aid,PDO::PARAM_STR);
            $query->execute();
            $results=$query->fetchAll(PDO::FETCH_OBJ);
            if($query->rowCount() > 0) {
              foreach($results as $row) { ?>
                <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                  <div class="nav-profile-img bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 50%;">
                    <?php if(!empty($row->Photo) && $row->Photo != 'avatar15.jpg' && file_exists('assets/img/profileimages/'.$row->Photo)): ?>
                      <img src="assets/img/profileimages/<?php echo htmlentities($row->Photo); ?>" alt="profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    <?php else: ?>
                      <i class="mdi mdi-account text-primary"></i>
                    <?php endif; ?>
                    <span class="availability-status online"></span>
                  </div>
                  <div class="nav-profile-text">
                    <p class="mb-1 text-black"><?php echo htmlentities($row->FirstName . ' ' . $row->LastName); ?></p>
                  </div>
                </a>
            <?php } } ?>
            <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="profile.php">
                <i class="mdi mdi-account mr-2 text-primary"></i> My Profile </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="change_password.php">
                <i class="mdi mdi-key mr-2 text-info"></i> Security Settings </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="logout.php">
                <i class="mdi mdi-logout mr-2 text-danger"></i> Signout </a>
            </div>
          </li>
          <li class="nav-item d-none d-lg-block full-screen-link">
            <a class="nav-link">
              <i class="mdi mdi-fullscreen" id="fullscreen-button"></i>
            </a>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    
    <!-- Navigation Menu (Desktop: Top-Bar Secondary, Mobile: Off-Canvas Sidebar) -->
    <nav class="navbar-secondary sidebar-offcanvas" id="main-navigation">
      <div class="container">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="<?php echo is_admin() ? 'dashboard.php' : 'user_dashboard_enhanced.php'; ?>">
              <i class="mdi mdi-home"></i> <span>Dashboard</span>
            </a>
          </li>
          <?php if(is_admin()) { ?>
          <li class="nav-item">
            <a class="nav-link" href="manage_event.php">
              <i class="mdi mdi-calendar-multiple"></i> <span>Events</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="manage_service.php">
              <i class="mdi mdi-briefcase"></i> <span>Services</span>
            </a>
          </li>
          <?php } else { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="quickLinks" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-rocket"></i> <span>Quick Actions</span>
            </a>
            <div class="dropdown-menu" aria-labelledby="quickLinks">
              <a class="dropdown-item" href="user_create_booking.php">
                <i class="mdi mdi-plus-circle-outline mr-2 text-primary"></i> Create Booking
              </a>
              <a class="dropdown-item" href="user_browse_services.php">
                <i class="mdi mdi-magnify mr-2 text-info"></i> Browse Services
              </a>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="user_my_bookings.php">
              <i class="mdi mdi-calendar-check"></i> <span>My Bookings</span>
            </a>
          </li>
          <?php } ?>
          <?php if(is_admin()) { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="bkDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-calendar-check"></i> <span>Bookings</span>
            </a>
            <div class="dropdown-menu" aria-labelledby="bkDropdown">
              <a class="dropdown-item" href="all_bookings.php">All Bookings</a>
              <a class="dropdown-item" href="new_bookings.php">New Booking</a>
              <a class="dropdown-item" href="approved_bookings.php">Approved</a>
              <a class="dropdown-item" href="cancelled_bookings.php">Cancelled</a>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="companyprofile.php">
              <i class="mdi mdi-bank"></i> <span>Company</span>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="usrDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-account-multiple"></i> <span>Users</span>
            </a>
            <div class="dropdown-menu" aria-labelledby="usrDropdown">
              <a class="dropdown-item" href="userregister.php">Register User</a>
              <?php if(is_superuser()) { ?>
                <a class="dropdown-item" href="user_permission.php">User Roles/Permissions</a>
              <?php } ?>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="rptDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-file-chart"></i> <span>Reports</span>
            </a>
            <div class="dropdown-menu" aria-labelledby="rptDropdown">
              <a class="dropdown-item" href="event_report.php">Events Report</a>
              <a class="dropdown-item" href="booking_report.php">Bookings Report</a>
              <a class="dropdown-item" href="btndates_report.php">Date Wise Report</a>
            </div>
          </li>
          <?php } ?>
        </ul>
      </div>
    </nav>

<style>
.navbar-secondary {
  background: white;
  border-bottom: 1px solid #eee;
  padding: 10px 0;
  box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
  z-index: 99;
  transition: all 0.3s ease;
}
.navbar-secondary .nav {
  display: flex;
  justify-content: center;
  list-style: none;
  padding: 0;
  margin: 0;
}
.navbar-secondary .nav-item {
  margin: 0 15px;
}
.navbar-secondary .nav-link {
  color: #555;
  font-weight: 500;
  padding: 8px 12px;
  border-radius: 8px;
  transition: all 0.3s;
  display: flex;
  align-items: center;
  gap: 8px;
  text-decoration: none;
}
.navbar-secondary .nav-link:hover {
  background: #f8f9fa;
  color: #3a1c71;
}
.navbar-secondary .nav-link i {
  font-size: 1.1rem;
  color: #764ba2;
}
.navbar-secondary .dropdown-menu {
  border: none;
  box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
  border-radius: 10px;
  padding: 10px;
}

/* Mobile Sidebar Styling */
@media (max-width: 991px) {
  .navbar-secondary {
    position: fixed;
    top: 70px; /* Navbar height */
    bottom: 0;
    right: -260px; /* Hide by default */
    width: 260px;
    background: white;
    box-shadow: -5px 0 15px rgba(0,0,0,0.1);
    padding: 20px;
    overflow-y: auto;
    border: none;
  }
  .navbar-secondary.active {
    right: 0;
  }
  .navbar-secondary .nav {
    flex-direction: column;
    justify-content: flex-start;
  }
  .navbar-secondary .nav-item {
    margin: 5px 0;
    width: 100%;
  }
  .navbar-secondary .nav-link {
    width: 100%;
  }
  .navbar-secondary .dropdown-menu {
    position: static !important;
    transform: none !important;
    box-shadow: none;
    background: #f8f9fa;
    margin-left: 15px;
  }
}
</style>

