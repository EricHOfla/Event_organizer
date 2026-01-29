<?php
include('includes/checklogin.php');
check_login();
include('includes/access_control.php');
check_permission('Admin');

if(isset($_POST['submit']))
{
    $companyemail=$_POST['companyemail'];
    $companyname=$_POST['companyname'];
    $companyaddress=$_POST['companyaddress'];
    $regno=$_POST['regno'];
    $mobno=$_POST['mobilenumber'];
    $country=$_POST['country'];

    $sql="update tblcompany set companyaddress=:companyaddress,companyemail=:companyemail,regno=:regno,companyphone=:mobilenumber,companyname=:companyname,country=:country";
    $query = $dbh->prepare($sql);
    $query->bindParam(':companyaddress',$companyaddress,PDO::PARAM_STR);
    $query->bindParam(':companyemail',$companyemail,PDO::PARAM_STR);
    $query->bindParam(':companyname',$companyname,PDO::PARAM_STR);
    $query->bindParam(':regno',$regno,PDO::PARAM_STR);
    $query->bindParam(':mobilenumber',$mobno,PDO::PARAM_STR);
    $query->bindParam(':country',$country,PDO::PARAM_STR);
    
    if ($query->execute()){
        echo '<script>alert("Corporate profile has been successfully updated.")</script>';
    }else{
        echo '<script>alert("Update failed! Please check your connection.")</script>';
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
                    <div class="page-header flex-column align-items-start border-0 mb-4">
                        <h2 class="page-title text-dark font-weight-bold mb-1">Corporate Identity</h2>
                        <p class="text-muted small">Manage your agency's public profile and contact information.</p>
                    </div>

                    <div class="row">
                        <?php
                        $sql="SELECT * from tblcompany";
                        $query = $dbh -> prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        if($query->rowCount() > 0)
                        {
                            foreach($results as $row)
                            {  
                                ?>
                                <div class="col-md-4 grid-margin">
                                    <div class="card shadow-sm border-0" style="border-radius: 15px;">
                                        <div class="card-body text-center py-5">
                                            <div class="mb-4 position-relative d-inline-block">
                                                <div class="rounded shadow-sm bg-white d-flex align-items-center justify-content-center overflow-hidden" style="width: 140px; height: 140px; border: 4px solid #fff;">
                                                    <?php if(!empty($row->companylogo) && $row->companylogo != 'avatar15.jpg' && file_exists('assets/img/companyimages/'.$row->companylogo)): ?>
                                                        <img src="assets/img/companyimages/<?php echo $row->companylogo;?>" alt="Brand Logo" style="width: 140px; height: 140px; object-fit: contain; background: white;">
                                                    <?php else: ?>
                                                        <i class="mdi mdi-office-building text-primary" style="font-size: 80px;"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <a href="update_logo.php?id=<?php echo $row->companyname;?>" class="btn btn-primary btn-icon btn-sm position-absolute shadow" style="bottom: 0; right: 0; border-radius: 50%;">
                                                    <i class="mdi mdi-camera"></i>
                                                </a>
                                            </div>
                                            <h4 class="font-weight-bold text-dark mb-1"><?php echo htmlentities($row->companyname);?></h4>
                                            <p class="text-muted small mb-3">Est. <?php echo htmlentities($row->regno);?></p>
                                            <div class="badge badge-gradient-info px-4 py-2 rounded-pill">Official Profile</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8 grid-margin">
                                    <div class="card shadow-sm border-0" style="border-radius: 15px;">
                                        <div class="card-body p-4">
                                            <h5 class="card-title font-weight-bold text-dark mb-4">Core Information</h5>
                                            <form method="post" class="forms-sample">
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="font-weight-bold small text-muted uppercase">Agency Name</label>
                                                        <div class="input-group bg-light rounded shadow-xs border">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-office-building text-primary"></i></span>
                                                            </div>
                                                            <input type="text" class="form-control bg-transparent border-0" name="companyname" value="<?php echo htmlentities($row->companyname);?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="font-weight-bold small text-muted uppercase">Registration Number</label>
                                                        <div class="input-group bg-light rounded shadow-xs border">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-certificate text-primary"></i></span>
                                                            </div>
                                                            <input type="text" class="form-control bg-transparent border-0" name="regno" value="<?php echo htmlentities($row->regno);?>" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-12">
                                                        <label class="font-weight-bold small text-muted uppercase">Headquarters Address</label>
                                                        <div class="input-group bg-light rounded shadow-xs border">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-map-marker text-primary"></i></span>
                                                            </div>
                                                            <input type="text" class="form-control bg-transparent border-0" name="companyaddress" value="<?php echo htmlentities($row->companyaddress);?>" placeholder="Full physical address" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="font-weight-bold small text-muted uppercase">Public Email Address</label>
                                                        <div class="input-group bg-light rounded shadow-xs border">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-email-outline text-primary"></i></span>
                                                            </div>
                                                            <input type="email" class="form-control bg-transparent border-0" name="companyemail" value="<?php echo htmlentities($row->companyemail);?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="font-weight-bold small text-muted uppercase">Primary Contact Phone</label>
                                                        <div class="input-group bg-light rounded shadow-xs border">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-phone text-primary"></i></span>
                                                            </div>
                                                            <input type="text" class="form-control bg-transparent border-0" name="mobilenumber" value="<?php echo htmlentities($row->companyphone);?>" required maxlength="15">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mb-4">
                                                    <div class="form-group col-md-6">
                                                        <label class="font-weight-bold small text-muted uppercase">Operating Country</label>
                                                        <div class="input-group bg-light rounded shadow-xs border">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-earth text-primary"></i></span>
                                                            </div>
                                                            <input type="text" class="form-control bg-transparent border-0" name="country" value="<?php echo htmlentities($row->country);?>" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button type="submit" name="submit" class="btn btn-gradient-primary btn-lg btn-block shadow-sm">
                                                    <i class="mdi mdi-content-save mr-2"></i> Update Corporate Profile
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                            }
                        } ?>
                </div>
                <?php @include("includes/footer.php");?>
            </div>
        </div>
    </div>
    
  <?php @include("includes/foot.php");?>
</body>
</html>
