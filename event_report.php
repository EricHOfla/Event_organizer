<?php
include('includes/checklogin.php');
check_login();
include('includes/access_control.php');
check_permission('Admin');

if(isset($_GET['delid']))
{
  $rid=intval($_GET['delid']);
  $sql="DELETE FROM tbleventtype WHERE ID=:rid";
  $query=$dbh->prepare($sql);
  $query->bindParam(':rid',$rid,PDO::PARAM_INT);
  if($query->execute()){
    echo "<script>alert('Event category records have been permanently cleared.');</script>"; 
    echo "<script>window.location.href = 'manage_event.php'</script>";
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
            <h2 class="page-title text-dark font-weight-bold mb-1">Event Portfolio Audit</h2>
            <p class="text-muted small">Historical overview of the agency's specialized event categories and their activation timelines.</p>
          </div>

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-transparent border-0 py-3">
                   <h5 class="card-title mb-0 font-weight-bold">Service Classification Ledger</h5>
                </div>
                
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover align-items-center" id="dataTableHover">
                      <thead class="bg-light">
                        <tr>
                          <th class="font-weight-bold" style="width: 100px;">Index</th>
                          <th class="font-weight-bold">Classification Name</th>
                          <th class="font-weight-bold">Activation Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT * FROM tbleventtype ORDER BY CreationDate DESC";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        if($query->rowCount() > 0)
                        {
                          $cnt=1;
                          foreach($results as $row)
                          { ?>
                            <tr>
                              <td>
                                <span class="badge badge-inverse-primary rounded-pill px-3"><?php echo str_pad($cnt, 2, '0', STR_PAD_LEFT);?></span>
                              </td>
                              <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-gradient-info rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="mdi mdi-calendar-star text-white small"></i>
                                    </div>
                                    <span class="font-weight-bold text-dark"><?php echo htmlentities($row->EventType ?? 'N/A');?></span>
                                </div>
                              </td>
                              <td>
                                <div class="text-muted small">
                                    <i class="mdi mdi-clock-check-outline mr-1"></i>
                                    <?php echo date('F d, Y', strtotime($row->CreationDate));?>
                                    <span class="d-block text-gray-500 mt-1"><?php echo date('H:i A', strtotime($row->CreationDate));?></span>
                                </div>
                              </td>
                            </tr>
                            <?php 
                            $cnt=$cnt+1;
                          }
                        } else { ?>
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="text-muted mb-3">
                                        <i class="mdi mdi-folder-outline mdi-48px"></i>
                                    </div>
                                    <p class="font-weight-medium">No event classifications found in the system archives.</p>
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
        
        <?php @include("includes/footer.php");?>
      </div>
    </div>
  </div>

  <?php @include("includes/foot.php");?>
</body>
</html>
