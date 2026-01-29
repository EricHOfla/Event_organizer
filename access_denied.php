<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');
include('includes/access_control.php');

$reason = isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : '';
$feature_map = [
    'createuser' => 'create new users',
    'deleteuser' => 'delete users',
    'createbid' => 'create services',
    'updatebid' => 'update services'
];
$feature_name = $feature_map[$reason] ?? 'this resource';
?>
<!DOCTYPE html>
<html lang="en">
<?php @include("includes/head.php");?>
<body>
    <div class="container-scroller">
        <?php @include("includes/header.php");?>
        
        <div class="container-fluid page-body-wrapper">
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body text-center p-5">
                                    <div class="mb-5">
                                        <div class="bg-light d-inline-block rounded-circle p-4 mb-4">
                                            <i class="mdi mdi-shield-lock-outline" style="font-size: 80px; color: #dc3545;"></i>
                                        </div>
                                        <h1 class="display-4 font-weight-bold text-dark">Access Denied</h1>
                                        <p class="lead text-muted px-md-5">
                                            You've reached a restricted area. Your current account role does not have the necessary permissions to access <u><?php echo $feature_name; ?></u>.
                                        </p>
                                    </div>
                                    
                                    <div class="row justify-content-center mb-5">
                                        <div class="col-md-6 border rounded p-4 bg-white shadow-sm">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="text-muted">Your Role</span>
                                                <span class="badge badge-warning px-3 py-2"><?php echo htmlspecialchars($_SESSION['user_role'] ?? 'Unknown'); ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted">Required Level</span>
                                                <span class="badge badge-danger px-3 py-2">Administrator Access</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-center gap-3 mt-4">
                                        <a href="dashboard.php" class="btn btn-gradient-primary btn-lg px-4 mr-3">
                                            <i class="mdi mdi-home-outline"></i> Return Dashboard
                                        </a>
                                        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg px-4">
                                            <i class="mdi mdi-undo-variant"></i> Go Back
                                        </a>
                                    </div>
                                    
                                    <div class="mt-5 pt-4 border-top">
                                        <p class="mb-2 text-muted small uppercase font-weight-bold letter-spacing-1">Need Assistance?</p>
                                        <div class="d-flex justify-content-center align-items-center text-primary">
                                            <?php
                                            $sql = "SELECT companyemail, companyphone FROM tblcompany LIMIT 1";
                                            $query = $dbh->prepare($sql);
                                            $query->execute();
                                            $company = $query->fetch(PDO::FETCH_OBJ);
                                            if ($company) {
                                                echo '<span class="mx-3"><i class="mdi mdi-email-outline mr-1"></i> ' . htmlspecialchars($company->companyemail) . '</span>';
                                                echo '<span class="mx-3"><i class="mdi mdi-phone-outline mr-1"></i> ' . htmlspecialchars($company->companyphone) . '</span>';
                                            }
                                            ?>
                                        </div>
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
