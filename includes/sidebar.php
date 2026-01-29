 <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <!-- Profile Section -->
        <li class="nav-item nav-profile">
            <?php
            $aid=$_SESSION['odmsaid'];
            $sql="SELECT * from  tbladmin where ID=:aid";
            $query = $dbh -> prepare($sql);
            $query->bindParam(':aid',$aid,PDO::PARAM_STR);
            $query->execute();
            $results=$query->fetchAll(PDO::FETCH_OBJ);
            $cnt=1;
            if($query->rowCount() > 0)
            { 
                foreach($results as $row)
                {
                    ?>
                    <a href="#" class="nav-link">
                        <div class="nav-profile-image">
                            <?php 
                            if($row->Photo=="avatar15.jpg")
                            { 
                                ?>
                                <img class="img-avatar" src="assets/img/avatars/avatar15.jpg" alt="">
                                <?php 
                            } else { 
                                ?>
                                <img class="img-avatar" src="assets/img/profileimages/<?php  echo $row->Photo;?>" alt=""> 
                                <?php 
                            } ?>
                        </div>
                        <div class="nav-profile-text d-flex flex-column">
                            <span class="font-weight-bold mb-2"><?php  echo $row->FirstName;?> <?php  echo $row->LastName;?></span>
                            <span class="text-secondary text-small" style="font-size: 11px;">
                                <i class="mdi mdi-shield"></i> <?php echo htmlspecialchars($_SESSION['user_role']); ?>
                            </span>
                        </div>
                        <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
                    </a>
                    <?php 
                }
            } ?>
        </li>

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link" href="dashboard.php">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        <!-- Admin Only: Manage Events -->
        <?php if(is_admin()) { ?>
        <li class="nav-item">
            <a class="nav-link" href="manage_event.php">
                <span class="menu-title">Manage Events</span>
                <i class="mdi mdi-calendar-multiple menu-icon"></i>
            </a>
        </li>
        <?php } ?>

        <!-- Services - Both Admin and User can see -->
        <li class="nav-item">
            <a class="nav-link" href="manage_service.php">
                <span class="menu-title">Services</span>
                <i class="mdi mdi-briefcase menu-icon"></i>
            </a>
        </li>

        <!-- Booking Management - Admin Only -->
        <?php if(is_admin()) { ?>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#booking-mgmt" aria-expanded="false" aria-controls="booking-mgmt">
                <span class="menu-title">Bookings</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-calendar-check menu-icon"></i>
            </a>
            <div class="collapse" id="booking-mgmt">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="all_bookings.php"><i class="mdi mdi-buffer"></i> All Bookings</a></li>
                    <li class="nav-item"> <a class="nav-link" href="new_bookings.php"><i class="mdi mdi-plus-circle"></i> New Booking</a></li>
                    <li class="nav-item"> <a class="nav-link" href="approved_bookings.php"><i class="mdi mdi-check-circle"></i> Approved</a></li>
                    <li class="nav-item"> <a class="nav-link" href="cancelled_bookings.php"><i class="mdi mdi-close-circle"></i> Cancelled</a></li>
                </ul>
            </div>
        </li>
        <?php } ?>

        <!-- Company Management - Admin Only -->
        <?php if(is_admin()) { ?>
        <li class="nav-item">
            <a class="nav-link" href="companyprofile.php">
                <span class="menu-title">Company Profile</span>
                <i class="mdi mdi-bank menu-icon"></i>
            </a>
        </li>
        <?php } ?>

        <!-- User Management - Admin & Superuser Only -->
        <?php if(is_admin()) { ?>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#user-mgmt" aria-expanded="false" aria-controls="user-mgmt">
                <span class="menu-title">User Management</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>
            <div class="collapse" id="user-mgmt">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="userregister.php"><i class="mdi mdi-account-plus"></i> Register User</a></li>
                    <?php if(is_superuser()) { ?>
                    <li class="nav-item"> <a class="nav-link" href="user_permission.php"><i class="mdi mdi-lock-outline"></i> User Roles</a></li>
                    <?php } ?>
                </ul>
            </div>
        </li>
        <?php } ?>

        <!-- Reports - Admin Only -->
        <?php if(is_admin()) { ?>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#reports" aria-expanded="false" aria-controls="reports">
                <span class="menu-title">Reports</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-file-chart menu-icon"></i>
            </a>
            <div class="collapse" id="reports">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="booking_report.php"><i class="mdi mdi-file-table"></i> Bookings</a></li>
                    <li class="nav-item"> <a class="nav-link" href="btndates_report.php"><i class="mdi mdi-calendar"></i> Dates</a></li>
                    <li class="nav-item"> <a class="nav-link" href="event_report.php"><i class="mdi mdi-list"></i> Events</a></li>
                </ul>
            </div>
        </li>
        <?php } ?>

        <!-- Divider -->
        <li class="nav-item" style="border-top: 1px solid #e9ecef; margin: 10px 0;"></li>

        <!-- My Profile - All Users -->
        <li class="nav-item">
            <a class="nav-link" href="profile.php">
                <span class="menu-title">My Profile</span>
                <i class="mdi mdi-account menu-icon"></i>
            </a>
        </li>

        <!-- My Account Settings - All Users -->
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#account-settings" aria-expanded="false" aria-controls="account-settings">
                <span class="menu-title">Account Settings</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-cog menu-icon"></i>
            </a>
            <div class="collapse" id="account-settings">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="change_password.php"><i class="mdi mdi-key"></i> Change Password</a></li>
                    <li class="nav-item"> <a class="nav-link" href="update_image.php"><i class="mdi mdi-image"></i> Profile Photo</a></li>
                </ul>
            </div>
        </li>

        <!-- Logout -->
        <li class="nav-item">
            <a class="nav-link" href="logout.php" style="color: #dc3545;">
                <span class="menu-title">Logout</span>
                <i class="mdi mdi-logout menu-icon"></i>
            </a>
        </li>
    </ul>

    <style>
        .nav-item:hover .nav-link {
            background-color: #f8f9fa;
        }
        .nav-link.active {
            background-color: #e8f1ff;
            color: #007bff;
        }
        .nav-link i {
            margin-right: 8px;
        }
    </style>
</nav>