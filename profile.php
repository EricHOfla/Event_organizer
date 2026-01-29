<?php
include_once('includes/checklogin.php');
check_login();
include_once('includes/access_control.php');
if(isset($_POST['submit']))
{
  $adminid=$_SESSION['odmsaid'];
  $AName=$_POST['username'];
  $fName=$_POST['firstname'];
  $lName=$_POST['lastname'];
  $mobno=$_POST['mobilenumber'];
  $email=$_POST['email'];
  $sql="update tbladmin set UserName=:adminname,FirstName=:firstname,LastName=:lastname,MobileNumber=:mobilenumber,Email=:email where ID=:aid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':adminname',$AName,PDO::PARAM_STR);
  $query->bindParam(':firstname',$fName,PDO::PARAM_STR);
  $query->bindParam(':lastname',$lName,PDO::PARAM_STR);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':mobilenumber',$mobno,PDO::PARAM_STR);
  $query->bindParam(':aid',$adminid,PDO::PARAM_STR);
  $query->execute();
  echo '<script>alert("Profile has been updated")</script>';
}
?>

<!DOCTYPE html>
<html lang="en">
<?php @include("includes/head.php");?>
<body>
<!--  Author Name: Nikhil Bhalerao From India 
 for any PHP, Codeignitor, Laravel OR Python work contact me at +919423979339 OR ndbhalerao91@gmail.com  
 Visit website : www.nikhilbhalerao.com -->
    <div class="container-scroller">
        
        <?php @include("includes/header.php");?>
        
        <div class="container-fluid page-body-wrapper">
            
            
            <div class="main-panel">
                <div class="content-wrapper">
                    <style>
                        :root {
                            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        }
                        .profile-container { max-width: 900px; margin: 0 auto; }
                        .profile-header-card {
                            background: var(--primary-gradient);
                            border-radius: 20px 20px 0 0;
                            padding: 3rem;
                            color: white;
                            text-align: center;
                            position: relative;
                        }
                        .profile-avatar-wrapper {
                            position: relative;
                            display: inline-block;
                            margin-bottom: 1.5rem;
                        }
                        .profile-avatar {
                            width: 140px; height: 140px;
                            border-radius: 50%;
                            border: 5px solid rgba(255,255,255,0.2);
                            object-fit: cover;
                            background: white;
                        }
                        .edit-avatar-btn {
                            position: absolute; bottom: 5px; right: 5px;
                            background: white; color: #764ba2;
                            width: 35px; height: 35px; border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                            transition: all 0.3s;
                        }
                        .edit-avatar-btn:hover { transform: scale(1.1); color: #667eea; }
                        
                        .profile-body-card {
                            background: white;
                            border-radius: 0 0 20px 20px;
                            padding: 3rem;
                            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
                        }
                        .form-label-premium {
                            font-weight: 700; color: #4a4a4a;
                            font-size: 0.8rem; text-transform: uppercase;
                            letter-spacing: 1px; margin-bottom: 8px;
                            display: block;
                        }
                        .input-group-premium {
                            background: #f8f9fa; border: 1px solid #e1e4e8;
                            border-radius: 10px; overflow: hidden;
                            transition: all 0.3s;
                        }
                        .input-group-premium:focus-within {
                            border-color: #764ba2; box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
                        }
                        .input-group-premium .form-control {
                            background: transparent; border: none; padding: 12px 15px;
                        }
                        .input-group-premium .input-group-text {
                            background: transparent; border: none; color: #764ba2;
                        }
                        .btn-update-profile {
                            background: var(--primary-gradient);
                            color: white; border: none; padding: 1rem 3rem;
                            border-radius: 12px; font-weight: 700;
                            text-transform: uppercase; letter-spacing: 1px;
                            transition: all 0.3s;
                            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.2);
                        }
                        .btn-update-profile:hover {
                            transform: translateY(-3px);
                            box-shadow: 0 15px 30px rgba(118, 75, 162, 0.3);
                        }
                    </style>

                    <div class="profile-container">
                                    <?php
                                    $adminid=$_SESSION['odmsaid'];
                                    $sql="SELECT * from  tbladmin where ID=:aid";
                                    $query = $dbh -> prepare($sql);
                                    $query->bindParam(':aid',$adminid,PDO::PARAM_STR);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    if($query->rowCount() > 0) {
                                        foreach($results as $row) {  
                                            ?>
                                            <div class="profile-header-card shadow">
                                                <div class="profile-avatar-wrapper">
                                                    <div class="profile-avatar bg-white d-flex align-items-center justify-content-center overflow-hidden" style="width: 140px; height: 140px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.2);">
                                                        <?php if(!empty($row->Photo) && $row->Photo != 'avatar15.jpg' && file_exists('assets/img/profileimages/'.$row->Photo)): ?>
                                                            <img src="assets/img/profileimages/<?php echo $row->Photo; ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                                                        <?php else: ?>
                                                            <i class="mdi mdi-account text-primary" style="font-size: 80px;"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                    <a href="update_image.php?id=<?php echo $adminid;?>" class="edit-avatar-btn" title="Change Photo">
                                                        <i class="mdi mdi-camera"></i>
                                                    </a>
                                                </div>
                                                <h2 class="font-weight-bold mb-1"><?php echo htmlspecialchars($row->FirstName . ' ' . $row->LastName); ?></h2>
                                                <p class="opacity-70 mb-0">Member since <?php echo date('M Y', strtotime($row->AdminRegdate)); ?></p>
                                            </div>

                                            <div class="profile-body-card">
                                                <form method="post">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-4">
                                                            <label class="form-label-premium">System Role</label>
                                                            <div class="input-group-premium d-flex align-items-center bg-light">
                                                                <span class="input-group-text"><i class="mdi mdi-shield-check"></i></span>
                                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row->AdminName);?>" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 mb-4">
                                                            <label class="form-label-premium">User Name</label>
                                                            <div class="input-group-premium d-flex align-items-center">
                                                                <span class="input-group-text"><i class="mdi mdi-account-circle"></i></span>
                                                                <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($row->UserName);?>" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 mb-4">
                                                            <label class="form-label-premium">First Name</label>
                                                            <div class="input-group-premium d-flex align-items-center">
                                                                <span class="input-group-text"><i class="mdi mdi-pencil"></i></span>
                                                                <input type="text" class="form-control" name="firstname" value="<?php echo htmlspecialchars($row->FirstName);?>" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 mb-4">
                                                            <label class="form-label-premium">Last Name</label>
                                                            <div class="input-group-premium d-flex align-items-center">
                                                                <span class="input-group-text"><i class="mdi mdi-pencil"></i></span>
                                                                <input type="text" class="form-control" name="lastname" value="<?php echo htmlspecialchars($row->LastName);?>" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-12 mb-4">
                                                            <label class="form-label-premium">Email Address</label>
                                                            <div class="input-group-premium d-flex align-items-center">
                                                                <span class="input-group-text"><i class="mdi mdi-email"></i></span>
                                                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($row->Email);?>" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-12 mb-5">
                                                            <label class="form-label-premium">Contact Number</label>
                                                            <div class="input-group-premium d-flex align-items-center">
                                                                <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                                                                <input type="text" class="form-control" name="mobilenumber" value="<?php echo htmlspecialchars($row->MobileNumber);?>" required maxlength="10">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="text-center">
                                                        <button type="submit" name="submit" class="btn-update-profile shadow">
                                                            <i class="mdi mdi-check-circle-outline mr-2"></i> Save Changes
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                            <?php 
                                        }
                                    } ?>
                </div> <!-- content-wrapper -->
                <?php @include("includes/footer.php");?>
            </div> <!-- main-panel -->
        </div> <!-- page-body-wrapper -->
    </div> <!-- container-scroller -->

    <?php @include("includes/foot.php");?>
<!--  Author Name: Nikhil Bhalerao From India 
 for any PHP, Codeignitor, Laravel OR Python work contact me at +919423979339 OR ndbhalerao91@gmail.com  
 Visit website : www.nikhilbhalerao.com -->
</body>
<!--  Author Name: Nikhil Bhalerao From India 
 for any PHP, Codeignitor, Laravel OR Python work contact me at +919423979339 OR ndbhalerao91@gmail.com  
 Visit website : www.nikhilbhalerao.com -->
</html>