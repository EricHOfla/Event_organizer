<?php
include_once('includes/checklogin.php');
check_login();
include_once('includes/access_control.php');

if(isset($_POST['submit'])) {
    $adminid = $_SESSION['odmsaid'];
    $current_password = $_POST['currentpassword'];
    $newpassword = $_POST['newpassword'];

    // Get current password from database
    $sql = "SELECT Password FROM tbladmin WHERE ID=:adminid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':adminid', $adminid, PDO::PARAM_INT);
    $query->execute();
    $row = $query->fetch(PDO::FETCH_OBJ);

    if($row) {
        $password_valid = false;
        
        // Check if current password matches (MD5 or bcrypt)
        if(strlen($row->Password) == 32) {
            if($row->Password === md5($current_password)) {
                $password_valid = true;
            }
        } else {
            if(password_verify($current_password, $row->Password)) {
                $password_valid = true;
            }
        }
        
        if($password_valid) {
            $hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);
            $update_sql = "UPDATE tbladmin SET Password=:newpassword WHERE ID=:adminid";
            $update_query = $dbh->prepare($update_sql);
            $update_query->bindParam(':adminid', $adminid, PDO::PARAM_INT);
            $update_query->bindParam(':newpassword', $hashed_password, PDO::PARAM_STR);
            $update_query->execute();

            echo '<script>alert("Security settings updated! Password changed successfully.")</script>';
        } else {
            echo '<script>alert("Verification failed! Current password is incorrect.")</script>';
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
                            --security-gradient: linear-gradient(135deg, #3a1c71 0%, #d76d77 50%, #ffaf7b 100%);
                            --premium-shadow: 0 15px 35px rgba(0,0,0,0.1);
                        }
                        .security-card {
                            max-width: 600px;
                            margin: 40px auto;
                            background: white;
                            border-radius: 20px;
                            overflow: hidden;
                            box-shadow: var(--premium-shadow);
                            border: none;
                        }
                        .security-header {
                            background: var(--security-gradient);
                            padding: 3rem 2rem;
                            color: white;
                            text-align: center;
                        }
                        .security-header h2 { font-weight: 800; letter-spacing: -0.5px; }
                        .security-header i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.9; }
                        
                        .form-container { padding: 3rem; }
                        
                        .form-group label {
                            font-weight: 700;
                            color: #4a4a4a;
                            font-size: 0.85rem;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                            margin-bottom: 10px;
                            display: block;
                        }
                        
                        .premium-input-group {
                            background: #f8f9fc;
                            border: 1px solid #e1e4e8;
                            border-radius: 12px;
                            padding: 5px 15px;
                            transition: all 0.3s ease;
                            display: flex;
                            align-items: center;
                        }
                        
                        .premium-input-group:focus-within {
                            background: white;
                            border-color: #d76d77;
                            box-shadow: 0 0 0 4px rgba(215, 109, 119, 0.1);
                        }
                        
                        .premium-input-group i {
                            color: #d76d77;
                            font-size: 1.2rem;
                            margin-right: 12px;
                        }
                        
                        .premium-input-group .form-control {
                            background: transparent;
                            border: none;
                            padding: 12px 0;
                            font-weight: 500;
                            height: auto;
                        }
                        
                        .premium-input-group .form-control:focus {
                            box-shadow: none;
                        }
                        
                        .btn-update-pwd {
                            background: var(--security-gradient);
                            border: none;
                            padding: 1.2rem;
                            border-radius: 12px;
                            font-weight: 700;
                            text-transform: uppercase;
                            color: white;
                            width: 100%;
                            margin-top: 1rem;
                            transition: all 0.3s;
                            box-shadow: 0 10px 20px rgba(215, 109, 119, 0.3);
                        }
                        
                        .btn-update-pwd:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 15px 30px rgba(215, 109, 119, 0.4);
                            opacity: 0.95;
                        }
                        
                        .password-hint {
                            font-size: 0.75rem;
                            color: #888;
                            margin-top: 8px;
                            font-style: italic;
                        }
                    </style>

                    <div class="security-card">
                        <div class="security-header">
                            <i class="mdi mdi-shield-lock-outline"></i>
                            <h2>Security Settings</h2>
                            <p class="mb-0 opacity-80">Protect your account with a strong password</p>
                        </div>
                        
                        <div class="form-container">
                            <form method="POST" onsubmit="return checkpass();" name="changepassword">
                                <div class="form-group">
                                    <label>Current Password</label>
                                    <div class="premium-input-group">
                                        <i class="mdi mdi-lock-open-outline"></i>
                                        <input type="password" class="form-control" name="currentpassword" placeholder="Enter your current password" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>New Password</label>
                                    <div class="premium-input-group">
                                        <i class="mdi mdi-key-variant"></i>
                                        <input type="password" class="form-control" name="newpassword" id="newpassword" placeholder="Create new password" required minlength="4">
                                    </div>
                                    <p class="password-hint">Must be at least 4 characters long.</p>
                                </div>
                                
                                <div class="form-group mb-5">
                                    <label>Confirm New Password</label>
                                    <div class="premium-input-group">
                                        <i class="mdi mdi-check-all"></i>
                                        <input type="password" class="form-control" name="confirmpassword" id="confirmpassword" placeholder="Repeat new password" required>
                                    </div>
                                </div>
                                
                                <button type="submit" name="submit" class="btn-update-pwd">
                                    Update Security Clearance <i class="mdi mdi-arrow-right ml-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php @include("includes/footer.php");?>
            </div>
        </div>
    </div>

    <?php @include("includes/foot.php");?>
    
    <script type="text/javascript">
        function checkpass() {
            if(document.changepassword.newpassword.value != document.changepassword.confirmpassword.value) {
                alert('New Password and Confirm Password field does not match');
                document.changepassword.confirmpassword.focus();
                return false;
            }
            return true;
        }
    </script>
</body>
</html>