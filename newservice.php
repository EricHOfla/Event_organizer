<?php
session_start();
error_reporting(0);
include_once('includes/dbconnection.php');
include_once('includes/access_control.php');

if(isset($_POST['submit_service']))
{
  check_permission('Admin'); // Ensure Admin permission
  $servicename = $_POST['servicename'];
  $servicedes = $_POST['servicedes'];
  $price = $_POST['price'];

  $sql = "INSERT INTO tblservice(ServiceName, SerDes, ServicePrice, CategoryName) VALUES(:servicename, :servicedes, :price, 'General')";
  $query = $dbh->prepare($sql);
  $query->bindParam(':servicename', $servicename, PDO::PARAM_STR);
  $query->bindParam(':servicedes', $servicedes, PDO::PARAM_STR);
  $query->bindParam(':price', $price, PDO::PARAM_STR);
  $query->execute();
  
  $LastInsertId = $dbh->lastInsertId();
  if ($LastInsertId > 0) {
    echo '<script>alert("Service has been successfully registered.")</script>';
    echo "<script>window.location.href = 'manage_service.php'</script>";
  } else {
    echo '<script>alert("An error occurred. Please try again.")</script>';
  }
}
?>
<form class="forms-sample" method="post">
    <div class="row">
        <div class="col-md-8">
            <div class="form-group">
                <label for="servicename" class="font-weight-bold text-dark">Service Name</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light"><i class="mdi mdi-star text-info"></i></span>
                    </div>
                    <input type="text" name="servicename" class="form-control" id="servicename" placeholder="e.g. Premium Floral Decor" required>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="price" class="font-weight-bold text-dark">Base Price (RWF)</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light font-weight-bold">RWF</span>
                    </div>
                    <input type="number" name="price" class="form-control" id="price" placeholder="0.00" required>
                </div>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <label for="servicedes" class="font-weight-bold text-dark">Service Description</label>
        <textarea class="form-control" name="servicedes" id="servicedes" rows="5" placeholder="Detail what is included in this service package..." required style="line-height: 1.5;"></textarea>
    </div>

    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
        <button type="button" class="btn btn-light mr-2 shadow-sm" data-dismiss="modal">Cancel</button>
        <button type="submit" name="submit_service" class="btn btn-info px-4 shadow">
            <i class="mdi mdi-check mr-1"></i> Register Service
        </button>
    </div>
</form>