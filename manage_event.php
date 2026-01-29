<?php
include_once('includes/checklogin.php');
check_login();
include_once('includes/access_control.php');
check_permission('Admin'); // Only Admin and Superuser can manage events

// Delete logic
if(isset($_GET['delid']))
{
  $rid=intval($_GET['delid']);
  $sql="delete from tbleventtype where ID=:rid";
  $query=$dbh->prepare($sql);
  $query->bindParam(':rid',$rid,PDO::PARAM_INT);
  $query->execute();
  echo "<script>alert('Event type deleted successfully');</script>"; 
  echo "<script>window.location.href = 'manage_event.php'</script>";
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
              <div class="card bg-gradient-primary text-white">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h2 class="mb-1">Event Categories</h2>
                      <p class="mb-0 opacity-7">Manage the different types of events your agency handles.</p>
                    </div>
                    <button type="button" class="btn btn-light btn-rounded shadow-sm" data-toggle="modal" data-target="#addsector">
                      <i class="mdi mdi-plus-circle mr-1"></i> Add New Category
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover align-items-center" id="dataTableHover">
                      <thead class="bg-light">
                        <tr>
                          <th class="font-weight-bold" style="width: 80px;">#</th>
                          <th class="font-weight-bold">Event Type Name</th>
                          <th class="font-weight-bold">Created Date</th>
                          <th class="font-weight-bold text-center" style="width: 150px;">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT * from tbleventtype ORDER BY ID DESC";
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
                                  <div class="icon-box bg-light text-primary mr-3 rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="mdi mdi-bullseye"></i>
                                  </div>
                                  <span class="font-weight-bold text-dark"><?php echo htmlentities($row->EventType);?></span>
                                </div>
                              </td>
                              <td>
                                <span class="text-muted small">
                                  <i class="mdi mdi-calendar-clock mr-1"></i>
                                  <?php echo date('M d, Y', strtotime($row->CreationDate));?>
                                </span>
                              </td>
                              <td class="text-center">
                                 <button class="btn btn-outline-primary btn-sm rounded-circle p-2 edit_data mr-1" 
                                         id="<?php echo ($row->ID); ?>" 
                                         title="Edit Category">
                                   <i class="mdi mdi-pencil" style="font-size: 1.1rem;"></i>
                                 </button>
                                 <a href="manage_event.php?delid=<?php echo ($row->ID);?>" 
                                    onclick="return confirm('Note: Deleting this category may affect existing bookings. Continue?');" 
                                    class="btn btn-outline-danger btn-sm rounded-circle p-2" 
                                    title="Delete Category">
                                   <i class="mdi mdi-delete-forever" style="font-size: 1.1rem;"></i>
                                 </a>
                               </td>
                            </tr>
                            <?php 
                            $cnt=$cnt+1;
                          }
                        } else { ?>
                          <tr>
                            <td colspan="4" class="text-center py-5">
                              <i class="mdi mdi-folder-outline mdi-48px text-muted"></i>
                              <p class="mt-2 text-muted">No event categories found. Start by adding one!</p>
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

        <!-- Add Event Modal -->
        <div class="modal fade" id="addsector" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-primary text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-plus-circle mr-2"></i> Register New Event Type</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4">
                <?php @include("newevent.php");?>
              </div>
            </div>
          </div>
        </div>

        <!-- Edit Event Modal -->
        <div id="editData" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
              <div class="modal-header bg-gradient-info text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil mr-2"></i> Update Event Category</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4" id="info_update">
                <!-- Loaded via AJAX -->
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
        $(document).on('click','.edit_data',function() {
            var edit_id=$(this).attr('id');
            $.ajax({
                url:"update_event_action.php",
                type:"post",
                data:{edit_id:edit_id},
                success:function(data) {
                    $("#info_update").html(data);
                    $("#editData").modal('show');
                }
            });
        });
    });
  </script>
</body>
</html>
