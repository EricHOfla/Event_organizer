
<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/access_control.php');

if(isset($_SESSION['odmsaid']))
{
    if(is_admin()) {
        header('location:dashboard.php');
    } else {
        header('location:user_dashboard_enhanced.php');
    }
    exit;
}

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password_input=$_POST['password'];
    
    // First, get user by username only
    $sql ="SELECT * FROM tbladmin WHERE UserName=:username";
    $query=$dbh->prepare($sql);
    $query-> bindParam(':username', $username, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    
    if($query->rowCount() > 0)
    {
        $user = $results[0];
        $password_valid = false;
        
        // Check if password is MD5 (32 characters) or bcrypt
        if(strlen($user->Password) == 32) {
            // Old MD5 password - compare with MD5
            if($user->Password === md5($password_input)) {
                $password_valid = true;
                // TODO: Prompt user to update password
            }
        } else {
            // New bcrypt password - use password_verify
            if(password_verify($password_input, $user->Password)) {
                $password_valid = true;
            }
        }
        
        if($password_valid) {
            $_SESSION['odmsaid']=$user->ID;
            $_SESSION['login']=$user->UserName;
            $_SESSION['permission']=$user->AdminName;
            $_SESSION['user_role']=$user->AdminName; // Store role for access control
            $get=$user->Status;
            
            // Regenerate session ID for security
            session_regenerate_id(true);
        $aa= $_SESSION['odmsaid'];
        $sql="SELECT * from tbladmin  where ID=:aa";
        $query = $dbh -> prepare($sql);
        $query->bindParam(':aa',$aa,PDO::PARAM_STR);
        $query->execute();
        $results=$query->fetchAll(PDO::FETCH_OBJ);
        $cnt=1;
        if($query->rowCount() > 0)
        {
            foreach($results as $row)
            {            
                if($row->Status=="1")
                { 
                    echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";                  

                } else
                { 
                    echo "<script>
                    alert('Your account was disabled Approach Admin');document.location ='index.php';
                    </script>";
                }
            } 
        }
        } else {
            echo "<script>alert('Invalid username or password');</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Royal Event Organizer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/vendor/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/css/login-custom.css">
    <style>
        /* Global Animation Killer */ 
        *, *::before, *::after { 
            animation: none !important; 
            transition: none !important; 
            transition-duration: 0s !important; 
            animation-duration: 0s !important; 
        } 
        /* Universal Hover Reset */
        *:hover {
            transform: none !important;
            transition: none !important;
            animation: none !important;
        }        /* Hidden Preloader */ 
        .se-pre-con { display: none !important; }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-side-image">
            <div style="position: absolute; bottom: 40px; left: 40px; color: white; z-index: 2;">
                <h1 style="font-weight: 700; margin-bottom: 10px;">Royal Event</h1>
                <p style="font-size: 1.1rem; opacity: 0.9;">Making your special moments unforgettable.</p>
            </div>
        </div>
        <div class="login-form-side">
            <div class="brand-logo-custom">
                <img src="assets/img/companyimages/logo.jpg" alt="Logo">
            </div>
            <h2>Welcome Back</h2>
            <p>Please enter your credentials to access the system.</p>
            
            <form role="form" method="post" enctype="multipart/form-data">  
                <div class="form-group-custom">
                    <input type="text" class="form-control-custom" name="username" placeholder="Username" required>
                </div>
                <div class="form-group-custom">
                    <input type="password" name="password" class="form-control-custom" placeholder="Password" required>
                </div>
                <button name="login" class="login-btn-custom">SIGN IN</button>
                
                <a href="forgot_password.php" class="forgot-password-link"> 
                    Forgot Password?
                </a>
            </form>
            
            <div style="margin-top: 2rem; text-align: center; font-size: 0.9rem; color: #666;">
                Don't have an account? <a href="signup.php" style="color: #764ba2; font-weight: 600; text-decoration: none;">Register here</a>
            </div>
        </div>
    </div>
    
    <script src="assets/vendor/jquery/jquery.min.js"></script>
</body>
</html>