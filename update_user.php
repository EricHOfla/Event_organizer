<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['save_personnel_updates']))
{
  $adminid = $_SESSION['editid2'];
  $fName2 = $_POST['firstname2'];
  $lName2 = $_POST['lastname2'];
  $mobno2 = $_POST['phone2'];
  $email2 = $_POST['email2'];
  
  $sql4="UPDATE tbladmin SET FirstName=:firstname2, LastName=:lastname2, MobileNumber=:mobilenumber2, Email=:email2 WHERE ID=:aid";
  $query4 = $dbh->prepare($sql4);
  $query4->bindParam(':firstname2', $fName2, PDO::PARAM_STR);
  $query4->bindParam(':lastname2', $lName2, PDO::PARAM_STR);
  $query4->bindParam(':email2', $email2, PDO::PARAM_STR);
  $query4->bindParam(':mobilenumber2', $mobno2, PDO::PARAM_STR);
  $query4->bindParam(':aid', $adminid, PDO::PARAM_INT);
  
  if ($query4->execute()){
    echo '<script>alert("Personnel credentials have been successfully synchronized.")</script>';
    echo '<script>window.location.reload();</script>';
  } else {
    echo '<script>alert("Synchronization failed! Please check your connection.")</script>';
  }
}

$eid = $_POST['edit_id'];
$sql = "SELECT * FROM tbladmin WHERE ID = :eid";
$query = $dbh->prepare($sql);
$query->bindParam(':eid', $eid, PDO::PARAM_INT);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);

if($row) {
    $_SESSION['editid2'] = $row->ID;
?>
<div class="personnel-update-container">
    <div class="mb-4 text-center">
        <div class="avatar-md bg-gradient-primary rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
            <i class="mdi mdi-account-cog text-white mdi-36px"></i>
        </div>
        <h5 class="font-weight-bold text-dark mb-0"><?php echo htmlentities($row->FirstName . ' ' . $row->LastName); ?></h5>
        <p class="text-muted small">Update official credentials for this account.</p>
    </div>

    <form method="post" class="forms-sample">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold small text-muted uppercase">First Name</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-account-outline text-primary"></i></span>
                    </div>
                    <input type="text" name="firstname2" class="form-control bg-transparent border-0" value="<?php echo htmlentities($row->FirstName); ?>" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold small text-muted uppercase">Last Name</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-account-box-outline text-primary"></i></span>
                    </div>
                    <input type="text" name="lastname2" class="form-control bg-transparent border-0" value="<?php echo htmlentities($row->LastName); ?>" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold small text-muted uppercase">Phone Reach</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-phone-classic text-primary"></i></span>
                    </div>
                    <input type="text" name="phone2" class="form-control bg-transparent border-0" value="<?php echo htmlentities($row->MobileNumber); ?>" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold small text-muted uppercase">Official Email</label>
                <div class="input-group bg-light rounded shadow-xs border">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-email-seal text-primary"></i></span>
                    </div>
                    <input type="email" name="email2" class="form-control bg-transparent border-0" value="<?php echo htmlentities($row->Email); ?>" required>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-4 border-top d-flex justify-content-between">
            <button type="button" class="btn btn-light shadow-sm" data-dismiss="modal">Discard</button>
            <button type="submit" name="save_personnel_updates" class="btn btn-gradient-primary shadow px-5">
                Commit Updates
            </button>
        </div>
    </form>
</div>
<?php } ?>
