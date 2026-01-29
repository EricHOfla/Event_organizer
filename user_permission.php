<?php
include('includes/checklogin.php');
check_login();
include('includes/access_control.php');
check_permission('Superuser');

if(isset($_GET['delid']))
{
    $rid=intval($_GET['delid']);
    $sql="update tbladmin set Status='0' where ID=:rid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':rid',$rid,PDO::PARAM_INT);
    $query->execute();
    echo "<script>alert('Administrative access has been suspended for this account.');</script>"; 
    echo "<script>window.location.href = 'userregister.php'</script>";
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
                        <h2 class="page-title text-dark font-weight-bold mb-1">Access Control Matrix</h2>
                        <p class="text-muted small">Configure granular permissions for different administrative roles within the system.</p>
                    </div>

                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-items-center" id="dataTableHover">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="font-weight-bold">Role Name</th>
                                                    <th class="font-weight-bold">User Management</th>
                                                    <th class="font-weight-bold">Service Management</th>
                                                    <th class="font-weight-bold text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql="SELECT * from permissions";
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
                                                                    <div class="avatar-sm bg-gradient-primary rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                                        <i class="mdi mdi-shield-account text-white small"></i>
                                                                    </div>
                                                                    <span class="font-weight-bold text-dark"><?php echo htmlentities($row->permission);?></span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="small">
                                                                    <span class="badge <?php echo $row->createuser ? 'badge-inverse-success' : 'badge-inverse-secondary'; ?> mr-1">
                                                                        <i class="mdi <?php echo $row->createuser ? 'mdi-check' : 'mdi-close'; ?> mr-1"></i>Create
                                                                    </span>
                                                                    <span class="badge <?php echo $row->deleteuser ? 'badge-inverse-danger' : 'badge-inverse-secondary'; ?>">
                                                                        <i class="mdi <?php echo $row->deleteuser ? 'mdi-check' : 'mdi-close'; ?> mr-1"></i>Delete
                                                                    </span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="small">
                                                                    <span class="badge <?php echo $row->createbid ? 'badge-inverse-info' : 'badge-inverse-secondary'; ?> mr-1">
                                                                        <i class="mdi <?php echo $row->createbid ? 'mdi-check' : 'mdi-close'; ?> mr-1"></i>Register
                                                                    </span>
                                                                    <span class="badge <?php echo $row->updatebid ? 'badge-inverse-warning' : 'badge-inverse-secondary'; ?>">
                                                                        <i class="mdi <?php echo $row->updatebid ? 'mdi-check' : 'mdi-close'; ?> mr-1"></i>Modify
                                                                    </span>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <button class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-xs edit_data" id="<?php echo ($row->id); ?>">
                                                                    <i class="mdi mdi-security mr-1"></i> Configure
                                                                </button>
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

                <!-- Modal for Change Permissions -->
                <div id="editData" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                            <div class="modal-header bg-gradient-primary text-white border-0 py-4" style="border-radius: 15px 15px 0 0;">
                                <h5 class="modal-title font-weight-bold"><i class="mdi mdi-key-variant mr-2"></i> Modify Authorization Layer</h5>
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
                    url:"change_permissions.php",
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
