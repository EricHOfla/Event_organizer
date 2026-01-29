<?php
session_start();
include_once('includes/dbconnection.php');
include_once('includes/access_control.php');

if(isset($_POST['update_event'])) {
    check_permission('Admin');
    $eid = $_POST['eid'];
    $event = $_POST['event'];
    
    $sql = "UPDATE tbleventtype SET EventType=:event, EventTypeName=:event WHERE ID=:eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':event', $event, PDO::PARAM_STR);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    
    if($query->execute()) {
        echo '<script>alert("Event category updated successfully.")</script>';
        echo "<script>window.location.href = 'manage_event.php'</script>";
    } else {
        echo '<script>alert("Update failed! Please try again.")</script>';
    }
}

if(isset($_POST['edit_id'])) {
    $eid = $_POST['edit_id'];
    $sql = "SELECT * FROM tbleventtype WHERE ID=:eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    $query->execute();
    $row = $query->fetch(PDO::FETCH_OBJ);
    if($row) {
?>
<form class="forms-sample" method="post" action="update_event_action.php">
    <input type="hidden" name="eid" value="<?php echo $row->ID; ?>">
    <div class="form-group mb-4">
        <label for="event" class="font-weight-bold text-dark">Update Category Name</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-light border-right-0"><i class="mdi mdi-tag-text-outline text-primary"></i></span>
            </div>
            <input type="text" name="event" class="form-control border-left-0" value="<?php echo htmlentities($row->EventType); ?>" required>
        </div>
    </div>
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-light mr-2" data-dismiss="modal">Cancel</button>
        <button type="submit" name="update_event" class="btn btn-gradient-primary px-4 shadow">
            <i class="mdi mdi-content-save mr-1"></i> Update Category
        </button>
    </div>
</form>
<?php
    }
}
?>
