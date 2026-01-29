<?php
session_start();
// error_reporting(0);
include_once('includes/dbconnection.php');

if(isset($_POST['signup'])) { 
    $fname=$_POST['username'];
    $firstname=$_POST['firstname'];
    $lastname=$_POST['lastname'];
    $email=$_POST['emailid']; 
    $mobile=$_POST['mobileno'];
    $password=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'User'; // Default role for public registration
    $staffid = 'U' . mt_rand(1000, 9999); // Auto-generated ID
    
    // Check if username already exists
    $sql_check ="SELECT UserName FROM tbladmin WHERE UserName=:uname OR Email=:email";
    $query_check = $dbh->prepare($sql_check);
    $query_check->bindParam(':uname', $fname, PDO::PARAM_STR);
    $query_check->bindParam(':email', $email, PDO::PARAM_STR);
    $query_check->execute();
    
    if($query_check->rowCount() > 0) {
        echo "<script>alert('Username or Email already exists. Please use different credentials.');</script>";
    } else {
        $sql="INSERT INTO tbladmin(Staffid, AdminName, UserName, FirstName, LastName, Email, MobileNumber, Password) VALUES(:staffid, :role, :fname, :firstname, :lastname, :email, :mobile, :password)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname',$fname,PDO::PARAM_STR);
        $query->bindParam(':firstname',$firstname,PDO::PARAM_STR);
        $query->bindParam(':lastname',$lastname,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':staffid',$staffid,PDO::PARAM_STR);
        $query->bindParam(':role',$role,PDO::PARAM_STR);
        $query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
        $query->bindParam(':password',$password,PDO::PARAM_STR);
        
        if($query->execute()){
            echo "<script>alert('Registration successful! You can now log in.');</script>";
            echo "<script>window.location.href = 'index.php';</script>";
        } else {
            echo "<script>alert('Registration failed. Please try again.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sign Up - Royal Event Organizer</title>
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
        }
        .login-container { max-width: 900px; height: auto; min-height: 450px !important; margin: 20px auto; }
        .login-side-image { min-height: 400px; }
        .login-form-side { padding: 1.5rem !important; }
        .form-group-custom { margin-bottom: 0.8rem !important; }
        .form-control-custom { padding: 8px 15px !important; }
        .login-btn-custom { padding: 10px !important; margin-top: 0.5rem !important; }
        h2 { margin-bottom: 0.2rem !important; font-size: 1.5rem !important; }
        p.subtitle { margin-bottom: 1rem !important; font-size: 0.8rem !important; }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-side-image">
            <div style="position: absolute; bottom: 20px; left: 20px; color: white; z-index: 2;">
                <h2 style="font-weight: 700; margin-bottom: 5px; color: white;">Join Us</h2>
                <p style="font-size: 0.9rem; opacity: 0.9;">Fast registration for your next event.</p>
            </div>
        </div>
        <div class="login-form-side">
            <div class="brand-logo-custom" style="margin-bottom: 1rem !important;">
                <img src="assets/img/companyimages/logo.jpg" alt="Logo" style="max-height: 40px; width: auto;">
            </div>
            <h2 class="text-center">Create Account</h2>
            <p class="subtitle text-center">Quick & Secure Registration</p>
            
            <form method="post" name="signup" onSubmit="return valid();">
                <div class="row">
                    <div class="col-md-6 form-group-custom">
                        <input type="text" class="form-control-custom" name="firstname" placeholder="First Name" required>
                    </div>
                    <div class="col-md-6 form-group-custom">
                        <input type="text" class="form-control-custom" name="lastname" placeholder="Last Name" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 form-group-custom">
                        <input type="text" class="form-control-custom" name="username" placeholder="Username" required>
                    </div>
                    <div class="col-md-6 form-group-custom">
                        <input type="email" class="form-control-custom" name="emailid" placeholder="Email Address" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 form-group-custom">
                        <input type="text" class="form-control-custom" name="mobileno" placeholder="Mobile Number" maxlength="10" required>
                    </div>
                    <div class="col-md-6 form-group-custom">
                        <input type="password" class="form-control-custom" name="password" placeholder="Password" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 form-group-custom" style="margin-top: -10px;">
                        <input type="password" class="form-control-custom" name="confirmpassword" placeholder="Confirm Password" required>
                    </div>
                </div>
                
                <button type="submit" name="signup" class="login-btn-custom">REGISTER NOW</button>
                
                <div style="margin-top: 2rem; text-align: center; font-size: 0.9rem; color: #666;">
                    Already have an account? <a href="index.php" style="color: #764ba2; font-weight: 600; text-decoration: none;">Sign In</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script>
    function valid() {
        if(document.signup.password.value != document.signup.confirmpassword.value) {
            alert("Password and Confirm Password field do not match!");
            document.signup.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
</body>
</html>
