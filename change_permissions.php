<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit_permission']))
{
    $eid = $_SESSION['edid'];
    $createuser = isset($_POST['createuser']) ? 1 : 0;
    $deleteuser = isset($_POST['deleteuser']) ? 1 : 0;
    $createbid = isset($_POST['createbid']) ? 1 : 0;
    $updatebid = isset($_POST['updatebid']) ? 1 : 0;

    $sql="UPDATE permissions SET createuser = :createuser, deleteuser = :deleteuser, createbid = :createbid, updatebid = :updatebid WHERE id = :eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    $query->bindParam(':createuser', $createuser, PDO::PARAM_INT);
    $query->bindParam(':deleteuser', $deleteuser, PDO::PARAM_INT);
    $query->bindParam(':createbid', $createbid, PDO::PARAM_INT);
    $query->bindParam(':updatebid', $updatebid, PDO::PARAM_INT);
    
    if($query->execute()){
        echo '<script>alert("Permissions have been successfully updated.")</script>';
        echo '<script>window.location.reload();</script>';
    }
}

$eid = $_POST['edit_id'];
$sql = "SELECT * FROM permissions WHERE id = :eid";
$query = $dbh->prepare($sql);
$query->bindParam(':eid', $eid, PDO::PARAM_INT);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);

if($row) {
    $_SESSION['edid'] = $row->id;
?>
<div class="permission-edit-container">
    <div class="mb-4 text-center">
        <div class="badge badge-outline-primary px-3 py-2 rounded-pill font-weight-bold mb-2">
            ROLE: <?php echo strtoupper(htmlentities($row->permission)); ?>
        </div>
        <p class="text-muted small">Update the functional capabilities for this administrative tier.</p>
    </div>

    <form method="post" class="forms-sample">
        <div class="row">
            <!-- User Management -->
            <div class="col-6 mb-3">
                <div class="p-3 border rounded shadow-xs bg-light">
                    <div class="d-flex align-items-center mb-2">
                        <i class="mdi mdi-account-group text-primary mr-2"></i>
                        <span class="font-weight-bold small text-dark">USER MGMT</span>
                    </div>
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="createuser" name="createuser" value="1" <?php if($row->createuser == 1) echo 'checked'; ?>>
                        <label class="custom-control-label small text-muted" for="createuser">Create Accounts</label>
                    </div>
                    <div class="custom-control custom-switch mt-2">
                        <input type="checkbox" class="custom-control-input" id="deleteuser" name="deleteuser" value="1" <?php if($row->deleteuser == 1) echo 'checked'; ?>>
                        <label class="custom-control-label small text-muted" for="deleteuser">Remove Accounts</label>
                    </div>
                </div>
            </div>

            <!-- Service Management -->
            <div class="col-6 mb-3">
                <div class="p-3 border rounded shadow-xs bg-light">
                    <div class="d-flex align-items-center mb-2">
                        <i class="mdi mdi-briefcase-check text-success mr-2"></i>
                        <span class="font-weight-bold small text-dark">SERVICE MGMT</span>
                    </div>
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="createbid" name="createbid" value="1" <?php if($row->createbid == 1) echo 'checked'; ?>>
                        <label class="custom-control-label small text-muted" for="createbid">Register Packages</label>
                    </div>
                    <div class="custom-control custom-switch mt-2">
                        <input type="checkbox" class="custom-control-input" id="updatebid" name="updatebid" value="1" <?php if($row->updatebid == 1) echo 'checked'; ?>>
                        <label class="custom-control-label small text-muted" for="updatebid">Modify Catalog</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top d-flex justify-content-between">
            <button type="button" class="btn btn-light shadow-sm" data-dismiss="modal">Discard</button>
            <button type="submit" name="submit_permission" class="btn btn-gradient-primary shadow px-5">
                Commit Changes
            </button>
        </div>
    </form>
</div>
<?php } ?>