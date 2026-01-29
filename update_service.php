<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit_update']))
{
  $eid = $_SESSION['edid'];
  $servicename = $_POST['servicename'];
  $servicedes = $_POST['servicedes'];
  $price = $_POST['price'];

  $sql = "UPDATE tblservice SET ServiceName = :servicename, SerDes = :servicedes, ServicePrice = :price WHERE ID = :eid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':eid', $eid, PDO::PARAM_INT);
  $query->bindParam(':servicename', $servicename, PDO::PARAM_STR);
  $query->bindParam(':servicedes', $servicedes, PDO::PARAM_STR);
  $query->bindParam(':price', $price, PDO::PARAM_STR);
  
  if ($query->execute()){
    echo '<script>alert("Service details updated successfully.")</script>';
    echo "<script>window.location.href = 'manage_service.php'</script>";
  } else {
    echo '<script>alert("Update failed. Please try again.")</script>';
  }
}
?>

<form class="forms-sample" method="post">
    <?php
    $eid = $_POST['edit_id'];
    $sql = "SELECT * FROM tblservice WHERE ID = :eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if($query->rowCount() > 0) {
        foreach($results as $row) { 
            $_SESSION['edid'] = $row->ID;
            ?>        
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group mb-4">
                        <label for="servicename" class="font-weight-bold text-dark small uppercase">Service Name</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="mdi mdi-star text-primary"></i></span>
                            </div>
                            <input type="text" name="servicename" class="form-control" value="<?php echo htmlspecialchars($row->ServiceName);?>" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-4">
                        <label for="price" class="font-weight-bold text-dark small uppercase">Base Price (RWF)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light font-weight-bold">RWF</span>
                            </div>
                            <input type="number" name="price" class="form-control" value="<?php echo htmlspecialchars($row->ServicePrice);?>" required>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-group mb-4">
                <label for="servicedes" class="font-weight-bold text-dark small uppercase">Package Description</label>
                <textarea class="form-control" name="servicedes" rows="6" style="line-height: 1.6; border-radius: 8px;" required><?php echo htmlspecialchars($row->SerDes);?></textarea>
            </div>
            <?php
        }
    } ?>
    
    <div class="modal-footer px-0 pb-0 border-top-0 pt-3">
        <button type="button" class="btn btn-light shadow-sm" data-dismiss="modal">Close</button>
        <button type="submit" name="submit_update" class="btn btn-primary px-4 shadow">
            <i class="mdi mdi-content-save mr-1"></i> Save Changes
        </button>
    </div>
</form>