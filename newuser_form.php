<?php
session_start();
error_reporting(0);
include_once('includes/dbconnection.php');
include_once('includes/access_control.php');

if(!empty($_POST["fullname"])) {
  $fullname= $_POST["fullname"];
  
  $sql ="SELECT UserName FROM tbladmin WHERE UserName=:fullname";
  $query= $dbh -> prepare($sql);
  $query-> bindParam(':fullname', $fullname, PDO::PARAM_STR);
  $query-> execute();
  
  if($query -> rowCount() > 0) {
    echo "<script>alert('Personnel ID (Username) already exists in our system.');</script>";
  } else {
    if(isset($_POST['signup'])) { 
        require_permission('createuser');
        $fname=$_POST['fullname'];
        $firstname=$_POST['firstname'];
        $lastname=$_POST['lastname'];
        $email=$_POST['emailid']; 
        $staffid=$_POST['staffid']; 
        $mobile=$_POST['mobileno'];
        $dignity=$_POST['dignity']; 
        $password=password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $sql="INSERT INTO tbladmin(Staffid, AdminName, UserName, FirstName, LastName, Email, MobileNumber, Password) VALUES(:staffid, :dignity, :fname, :firstname, :lastname, :email, :mobile, :password)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname',$fname,PDO::PARAM_STR);
        $query->bindParam(':firstname',$firstname,PDO::PARAM_STR);
        $query->bindParam(':lastname',$lastname,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':staffid',$staffid,PDO::PARAM_STR);
        $query->bindParam(':dignity',$dignity,PDO::PARAM_STR);
        $query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
        $query->bindParam(':password',$password,PDO::PARAM_STR);
        
        if($query->execute()){
            echo "<script>alert('New personnel successfully enrolled into the system.');</script>";
            echo "<script>window.location.reload();</script>";
        } else {
            echo "<script>alert('Enrollment error! Please verify data and try again.');</script>";
        }
    }
  }
}
?>

<div class="personnel-enrollment-card">
    <form method="post" name="signup" onSubmit="return valid();" class="forms-sample">
        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Access Permission Layer</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-shield-check text-primary"></i></span>
                    </div>
                    <select class="form-control bg-transparent border-0" name="dignity" id="dignity" required>
                        <option value="">Choose role...</option>
                        <option value="Admin">Executive Admin</option>
                        <option value="User">Operational Staff</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Official Staff ID</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-badge-account-horizontal text-primary"></i></span>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" name="staffid" placeholder="ET-000" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Primary UID (Username)</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-identifier text-primary"></i></span>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" name="fullname" id="fullname" placeholder="Unique system ID" onBlur="checkAvailability2()" required>
                </div>
                <span id="user-availability-status2" class="d-block mt-1 small"></span>
            </div>
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Email Verification</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-email-mark-as-unread text-primary"></i></span>
                    </div>
                    <input type="email" class="form-control bg-transparent border-0" name="emailid" id="emailid" onBlur="checkAvailability()" placeholder="Official email" required>
                </div>
                <span id="user-availability-status" class="d-block mt-1 small"></span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">First Legal Name</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-account-card-details text-primary"></i></span>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" name="firstname" placeholder="Given name" required>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Last Surname</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-account-circle text-primary"></i></span>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" name="lastname" placeholder="Family name" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Contact Magnitude</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-cellphone text-primary"></i></span>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" name="mobileno" placeholder="10 Digits" maxlength="10" required>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Authentication Key</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-lock-reset text-primary"></i></span>
                    </div>
                    <input type="password" class="form-control bg-transparent border-0" name="password" placeholder="Secure cipher" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="font-weight-bold small text-muted uppercase">Confirm Key</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-lock-outline text-primary"></i></span>
                    </div>
                    <input type="password" class="form-control bg-transparent border-0" name="confirmpassword" placeholder="Verification" required>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-4 border-top">
            <button type="submit" name="signup" id="submit" class="btn btn-gradient-success btn-lg btn-block shadow-sm">
                <i class="mdi mdi-account-check mr-2"></i> Finalize Personnel Enrollment
            </button>
        </div>
    </form>
</div>

<script>
    function checkAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data:'emailid='+$("#emailid").val(),
            type: "POST",
            success:function(data){
                $("#user-availability-status").html(data);
                $("#loaderIcon").hide();
            }
        });
    }

    function checkAvailability2() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data:'fullname='+$("#fullname").val(),
            type: "POST",
            success:function(data){
                $("#user-availability-status2").html(data);
                $("#loaderIcon").hide();
            }
        });
    }

    function valid() {
        if(document.signup.password.value != document.signup.confirmpassword.value) {
            alert("Entry mismatch: Password and confirmation do not align.");
            document.signup.confirmpassword.focus();
            return false;
        }
        return true;
    }
</script>
