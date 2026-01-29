<?php
include_once('includes/checklogin.php');
check_login();
include_once('includes/access_control.php');
check_permission('Admin'); // Admin and Superuser can manage services

// Delete logic
if(isset($_GET['delid']))
{
  $rid=intval($_GET['delid']);
  $sql="delete from tblservice where ID=:rid";
  $query=$dbh->prepare($sql);
  $query->bindParam(':rid',$rid,PDO::PARAM_INT);
  $query->execute();
  echo "<script>alert('Service deleted successfully');</script>"; 
  echo "<script>window.location.href = 'manage_service.php'</script>";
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
          
          <div class="row">
            <div class="col-12 grid-margin">
              <div class="card bg-gradient-info text-white">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h2 class="mb-1">Service Management</h2>
                      <p class="mb-0 opacity-7">Premium packages and add-ons available for your events.</p>
                    </div>
                    <button type="button" class="btn btn-light btn-rounded shadow-sm" data-toggle="modal" data-target="#addsector">
                      <i class="mdi mdi-plus-circle mr-1"></i> Add New Service
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card shadow-sm border-0">
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover align-items-center" id="dataTableHover">
                      <thead class="bg-light">
                        <tr>
                          <th class="font-weight-bold" style="width: 60px;">#</th>
                          <th class="font-weight-bold">Service Details</th>
                          <th class="font-weight-bold">Base Price</th>
                          <th class="font-weight-bold">Creation Date</th>
                          <th class="font-weight-bold text-center" style="width: 150px;">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT * from tblservice ORDER BY ID DESC";
                        $query = $dbh -> prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        $cnt=1;
                        if($query->rowCount() > 0) {
                          foreach($results as $row) { ?>
                            <tr>
                              <td><?php echo htmlentities($cnt);?></td>
                              <td>
                                <div class="d-flex align-items-center">
                                  <div class="service-icon bg-info-light text-info mr-3 rounded text-center p-2" style="width: 45px; height: 45px; background: rgba(54, 162, 235, 0.1);">
                                    <i class="mdi mdi-star-circle mdi-24px"></i>
                                  </div>
                                  <div>
                                    <h6 class="mb-0 font-weight-bold text-dark"><?php echo htmlentities($row->ServiceName);?></h6>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;"><?php echo htmlentities($row->SerDes);?></small>
                                  </div>
                                </div>
                              </td>
                              <td>
                                <span class="badge badge-outline-success font-weight-bold" style="font-size: 1rem;">
                                  RWF <?php echo number_format($row->ServicePrice);?>
                                </span>
                              </td>
                              <td>
                                <span class="text-muted small">
                                  <i class="mdi mdi-calendar-check mr-1 text-primary"></i>
                                  <?php echo date('M d, Y', strtotime($row->CreationDate));?>
                                </span>
                              </td>
                              <td class="text-center">
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle p-2 edit_data mr-1" id="<?php echo ($row->ID); ?>" title="Edit Service">
                                  <i class="mdi mdi-pencil" style="font-size: 1rem;"></i>
                                </a>
                                <a href="manage_service.php?delid=<?php echo ($row->ID);?>" 
                                   onclick="return confirm('Note: Deleting this service will remove it from future customer selections. Continue?');" 
                                   class="btn btn-outline-danger btn-sm rounded-circle p-2" 
                                   title="Delete Service">
                                  <i class="mdi mdi-delete-forever" style="font-size: 1rem;"></i>
                                </a>
                              </td>
                            </tr>
                            <?php 
                            $cnt=$cnt+1;
                          }
                        } else { ?>
                          <tr>
                            <td colspan="5" class="text-center py-5">
                              <i class="mdi mdi-star-outline mdi-48px text-muted"></i>
                              <p class="mt-2 text-muted">No services registered yet. Click "Add New Service" to begin.</p>
                            </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Add Service Modal -->
        <div class="modal fade" id="addsector" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-info text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-star-circle mr-2"></i> Register New Service</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4">
                <?php @include("newservice.php");?>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Edit Service Modal -->
        <div id="editData" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-primary text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil mr-2"></i> Modify Service Details</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4" id="info_update">
                <!-- Content loaded via AJAX from update_service.php -->
              </div>
            </div>
          </div>
        </div>
        
        <?php @include("includes/footer.php");?>
      </div>
    </div>
  </div>
  
  <?php @include("includes/foot.php");?>
  <script type="text/javascript">
    $(document).ready(function(){
      $(document).on('click','.edit_data',function(){
        var edit_id=$(this).attr('id');
        $.ajax({
          url:"update_service.php",
          type:"post",
          data:{edit_id:edit_id},
          success:function(data){
            $("#info_update").html(data);
            $("#editData").modal('show');
          }
        });
      });
    });
  </script>
</body>
</html>
