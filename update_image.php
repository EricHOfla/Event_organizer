<?php
include_once('includes/checklogin.php');
check_login();
include_once('includes/access_control.php');

$adminid = $_SESSION['odmsaid'];
$msg = "";

if(isset($_POST['submit'])) {
    $productimage1 = $_FILES["productimage1"]["name"];
    if(!empty($productimage1)) {
        $extension = strtolower(pathinfo($productimage1, PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");
        
        if(!in_array($extension, $allowed_extensions)) {
            echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
        } else {
            $new_img_name = md5($productimage1 . time()) . "." . $extension;
            move_uploaded_file($_FILES["productimage1"]["tmp_name"], "assets/img/profileimages/" . $new_img_name);
            
            $sql = "UPDATE tbladmin SET Photo=:photo WHERE ID=:aid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':photo', $new_img_name, PDO::PARAM_STR);
            $query->bindParam(':aid', $adminid, PDO::PARAM_INT);
            $query->execute();
            
            $msg = "Profile image updated successfully!";
            echo "<script>alert('$msg'); window.location.href='profile.php';</script>";
        }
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
                    <style>
                        .upload-card {
                            max-width: 600px;
                            margin: 40px auto;
                            background: white;
                            border-radius: 20px;
                            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
                            overflow: hidden;
                        }
                        .upload-header {
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            padding: 2.5rem;
                            color: white;
                            text-align: center;
                        }
                        .current-avatar-big {
                            width: 150px; height: 150px;
                            border-radius: 50%;
                            border: 5px solid rgba(255,255,255,0.2);
                            object-fit: cover;
                            margin-bottom: 1rem;
                            background: white;
                        }
                        .form-body { padding: 3rem; }
                        .custom-file-upload {
                            border: 2px dashed #e1e4e8;
                            border-radius: 12px;
                            padding: 2rem;
                            text-align: center;
                            cursor: pointer;
                            transition: all 0.3s;
                        }
                        .custom-file-upload:hover { border-color: #764ba2; background: #f8f9fa; }
                    </style>

                    <div class="upload-card">
                        <?php
                        $sql = "SELECT * from tbladmin where ID=:aid";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':aid', $adminid, PDO::PARAM_INT);
                        $query->execute();
                        $row = $query->fetch(PDO::FETCH_OBJ);
                        ?>
                        <div class="upload-header">
                            <div class="current-avatar-big mx-auto bg-white d-flex align-items-center justify-content-center overflow-hidden mb-3" style="width: 150px; height: 150px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.2);">
                                <?php if(!empty($row->Photo) && $row->Photo != 'avatar15.jpg' && file_exists('assets/img/profileimages/'.$row->Photo)): ?>
                                    <img src="assets/img/profileimages/<?php echo $row->Photo; ?>" alt="Current" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="mdi mdi-account text-primary" style="font-size: 100px;"></i>
                                <?php endif; ?>
                            </div>
                            <h4>Update Profile Photo</h4>
                            <p class="mb-0 small opacity-80"><?php echo htmlspecialchars($row->FirstName . ' ' . $row->LastName); ?></p>
                        </div>
                        
                        <div class="form-body">
                            <form method="post" enctype="multipart/form-data">
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold text-dark small mb-2 uppercase">Select New Image</label>
                                    <input type="file" name="productimage1" class="form-control h-auto p-3" style="border-radius: 10px;" required>
                                    <p class="text-muted small mt-2 italic">Recommended: Square image, max 2MB (JPG, PNG, GIF)</p>
                                </div>
                                
                                <div class="mt-4">
                                    <button type="submit" name="submit" class="btn btn-gradient-primary btn-lg btn-block shadow" style="border-radius: 12px; font-weight: 700;">
                                        UPLOAD & REFRESH PROFILE
                                    </button>
                                    <a href="profile.php" class="btn btn-light btn-block mt-2" style="border-radius: 12px;">Cancel</a>
                                </div>
                            </form>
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