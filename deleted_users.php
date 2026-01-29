<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_GET['restoreid']))
{
    $rid=intval($_GET['restoreid']);
    $sql="update tbladmin set Status='1' where ID=:rid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':rid',$rid,PDO::PARAM_INT);
    if ($query->execute()){
        echo "<script>alert('Personnel account has been successfully reinstated.');</script>"; 
        echo "<script>window.location.href = 'userregister.php'</script>";
    }else{
        echo '<script>alert("Restoration failed! Please check your connection.")</script>';
    }
}
?>

<div class="archived-personnel-ledger">
    <div class="p-4 bg-light border-bottom mb-4">
        <h5 class="font-weight-bold text-dark mb-1">Administrative Archive</h5>
        <p class="text-muted small mb-0">Record of de-provisioned staff accounts and access history.</p>
    </div>

    <div class="table-responsive px-4 pb-4">
        <table class="table table-hover align-items-center" id="dataTableHover">
            <thead class="bg-light">
                <tr>
                    <th class="font-weight-bold">Staff Identifier</th>
                    <th class="font-weight-bold">Contact</th>
                    <th class="font-weight-bold">Last Active</th>
                    <th class="font-weight-bold text-center">Authorization</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql="SELECT * from tbladmin where Status='0'";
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
                                    <div class="avatar-sm bg-secondary rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; opacity: 0.6;">
                                        <i class="mdi mdi-account-off text-white"></i>
                                    </div>
                                    <span class="font-weight-bold text-muted"><?php echo htmlentities($row->UserName);?></span>
                                </div>
                            </td>
                            <td>
                                <div class="small text-muted">
                                    <p class="mb-0"><i class="mdi mdi-phone-remove mr-1"></i><?php echo htmlentities($row->MobileNumber);?></p>
                                    <p class="mb-0"><i class="mdi mdi-email-off-outline mr-1"></i><?php echo htmlentities($row->Email);?></p>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-inverse-secondary small">
                                    <i class="mdi mdi-clock-outline mr-1"></i>
                                    <?php echo date('M d, Y', strtotime($row->AdminRegdate));?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="deleted_users.php?restoreid=<?php echo ($row->ID);?>" 
                                   onclick="return confirm('Reinstate administrative access for this user?');" 
                                   class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-xs">
                                    <i class="mdi mdi-account-check mr-1"></i> Reinstate
                                </a>
                            </td>
                        </tr>
                        <?php 
                    }
                } else { ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="mdi mdi-shield-outline mdi-36px text-muted"></i>
                            <p class="mt-2 text-muted">The personnel archive is currently empty.</p>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
