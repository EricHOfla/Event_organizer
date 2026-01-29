<?php
include('includes/checklogin.php');
check_login();
include('includes/access_control.php');
check_permission('Admin');

if(isset($_GET['delid']))
{
    $rid=intval($_GET['delid']);
    $sql="update tbladmin set Status='0' where ID=:rid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':rid',$rid,PDO::PARAM_INT);
    if ($query->execute()){
        echo "<script>alert('Personnel account has been successfully deactivated.');</script>"; 
        echo "<script>window.location.href = 'userregister.php'</script>";
    }else{
        echo '<script>alert("Suspension failed! Please check your connection.")</script>';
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
                    <h2 class="page-title text-dark font-weight-bold mb-1">Administrative Personnel</h2>
                    <p class="text-muted small">Manage the agency staff and their access levels within the system.</p>
                </div>

                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card shadow-sm border-0" style="border-radius: 15px;">
                            <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 font-weight-bold">Internal Staff Roster</h5>
                                <div>
                                    <button type="button" class="btn btn-inverse-info btn-rounded btn-sm mr-2" data-toggle="modal" data-target="#delete">
                                        <i class="mdi mdi-account-off mr-1"></i> Blocked & Archive
                                    </button>
                                    <button type="button" class="btn btn-gradient-success btn-rounded btn-sm shadow-sm" data-toggle="modal" data-target="#registeruser">
                                        <i class="mdi mdi-account-plus mr-1"></i> New Enrollment
                                    </button>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-items-center" id="dataTableHover">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="font-weight-bold">Staff Member</th>
                                                <th class="font-weight-bold">Contact Info</th>
                                                <th class="font-weight-bold">Enrolled On</th>
                                                <th class="font-weight-bold text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql="SELECT * from tbladmin where Status='1'";
                                            $query = $dbh -> prepare($sql);
                                            $query->execute();
                                            $results=$query->fetchAll(PDO::FETCH_OBJ);
                                            if($query->rowCount() > 0)
                                            {
                                                foreach($results as $row)
                                                {    
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-sm bg-gradient-info rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                                                    <span class="text-white small font-weight-bold"><?php echo substr($row->FirstName, 0, 1).substr($row->LastName, 0, 1); ?></span>
                                                                </div>
                                                                <div>
                                                                    <span class="d-block font-weight-bold text-dark mb-0"><?php echo htmlentities($row->FirstName);?> <?php echo htmlentities($row->LastName);?></span>
                                                                    <span class="badge badge-inverse-primary badge-xs rounded-pill">Staff Personnel</span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="small">
                                                                <p class="mb-0 text-dark"><i class="mdi mdi-phone-outline mr-1 text-muted"></i><?php echo htmlentities($row->MobileNumber);?></p>
                                                                <p class="mb-0 text-muted"><i class="mdi mdi-email-outline mr-1"></i><?php echo htmlentities($row->Email);?></p>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="text-muted small">
                                                                <i class="mdi mdi-calendar-check mr-1"></i>
                                                                <?php echo date('M d, Y', strtotime($row->AdminRegdate));?>
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <button class="btn btn-inverse-primary btn-icon edit_data mr-1" id="<?php echo ($row->ID); ?>" title="Edit Credentials">
                                                                <i class="mdi mdi-account-edit"></i>
                                                            </button>
                                                            <a href="userregister.php?delid=<?php echo ($row->ID);?>" onclick="return confirm('Suspend this user\'s access? They will no longer be able to log in.');" title="Mandatory Deactivation" class="btn btn-inverse-danger btn-icon ml-1">
                                                                <i class="mdi mdi-account-lock-outline"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php 
                                                }
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrollment Modal -->
            <div class="modal fade" id="registeruser" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                        <div class="modal-header bg-gradient-success text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                            <h5 class="modal-title font-weight-bold"><i class="mdi mdi-account-plus mr-2"></i> Personnel Enrollment</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body p-4">
                            <?php @include("newuser_form.php");?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Archive Modal -->
            <div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                        <div class="modal-header bg-gradient-info text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                            <h5 class="modal-title font-weight-bold"><i class="mdi mdi-archive-outline mr-2"></i> Deactivated Account Ledger</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body p-0">
                            <?php @include("deleted_users.php");?>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light shadow-sm" data-dismiss="modal">Close Archive</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editData" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                        <div class="modal-header bg-gradient-primary text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                            <h5 class="modal-title font-weight-bold"><i class="mdi mdi-account-edit mr-2"></i> Update Staff Profile</h5>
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
                url:"update_user.php",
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
