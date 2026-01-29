<?php
session_start();
error_reporting(0);
include_once('includes/dbconnection.php');
include_once('includes/access_control.php');

if(isset($_POST['submit_event']))
 {
    check_permission('Admin'); // Ensure user has permission
    $event = $_POST['event'];
    $sql = "INSERT INTO tbleventtype(EventType, EventTypeName) VALUES(:event, :event)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':event', $event, PDO::PARAM_STR);
    $query->execute();
    $LastInsertId = $dbh->lastInsertId();
    if ($LastInsertId > 0) {
        echo '<script>alert("Event category has been added.")</script>';
        echo "<script>window.location.href = 'manage_event.php'</script>";
    } else {
        echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}
?>
<form class="forms-sample" method="post">
    <div class="form-group mb-4">
        <label for="event" class="font-weight-bold text-dark">Event Type Name</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-light border-right-0"><i class="mdi mdi-tag-text-outline text-primary"></i></span>
            </div>
            <input type="text" name="event" class="form-control border-left-0" id="event" placeholder="e.g. Wedding, Corporate Gala" required>
        </div>
        <small class="text-muted mt-2 d-block">This category will be available for customers in the booking form.</small>
    </div>
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-light mr-2" data-dismiss="modal">Cancel</button>
        <button type="submit" name="submit_event" class="btn btn-primary px-4 shadow">
            <i class="mdi mdi-check mr-1"></i> Create Category
        </button>
    </div>
</form>