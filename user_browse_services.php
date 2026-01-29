<?php
session_start();
include('includes/dbconnection.php');
include('includes/access_control.php');

// Redirect if not logged in
if (strlen($_SESSION['odmsaid'])==0) {
    header('location:index.php');
    exit;
}

$user_id = $_SESSION['odmsaid'];
$sql = "SELECT * FROM tbladmin WHERE ID=:id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $user_id, PDO::PARAM_STR);
$query->execute();
$user = $query->fetch(PDO::FETCH_OBJ);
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
                        :root {
                            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            --glass-bg: rgba(255, 255, 255, 0.9);
                            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                        }
                        .content-wrapper {
                            background: #f4f7fa;
                            padding: 2.5rem 1.5rem;
                        }
                        .page-header {
                            background: var(--primary-gradient);
                            border-radius: 15px;
                            padding: 3rem 2rem;
                            color: white;
                            margin-bottom: 2.5rem;
                            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.2);
                            position: relative;
                            overflow: hidden;
                        }
                        .page-header::after {
                            content: "";
                            position: absolute;
                            top: -50%;
                            right: -10%;
                            width: 300px;
                            height: 300px;
                            background: rgba(255, 255, 255, 0.1);
                            border-radius: 50%;
                        }
                        .filter-card {
                            background: white;
                            border-radius: 12px;
                            padding: 1.5rem;
                            margin-bottom: 2.5rem;
                            box-shadow: var(--card-shadow);
                            border: none;
                        }
                        .filter-btn {
                            border-radius: 30px;
                            padding: 0.5rem 1.2rem;
                            margin: 4px;
                            border: 1px solid #e0e0e0;
                            /* removed transition */
                            font-weight: 500;
                            background: white;
                            color: #555;
                        }
                        .filter-btn:hover, .filter-btn.active {
                            background: var(--primary-gradient);
                            color: white;
                            border-color: transparent;
                            transform: translateY(-2px);
                            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.3);
                        }
                        .services-grid {
                            display: grid;
                            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                            gap: 2rem;
                        }
                        .service-card {
                            background: var(--glass-bg);
                            border-radius: 20px;
                            border: 1px solid rgba(255, 255, 255, 0.3);
                            box-shadow: var(--card-shadow);
                            /* removed transition */
                            overflow: hidden;
                            height: 100%;
                            display: flex;
                            flex-direction: column;
                        }
                        .service-card:hover {
                            transform: translateY(-12px);
                            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
                        }
                        .service-img-placeholder {
                            height: 200px;
                            background: #eee;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            background: linear-gradient(45deg, #f3f4f7, #e2e5ec);
                        }
                        .service-img-placeholder i {
                            font-size: 4rem;
                            color: #cbd2e1;
                        }
                        .service-body {
                            padding: 1.8rem;
                            flex-grow: 1;
                            display: flex;
                            flex-direction: column;
                        }
                        .service-badge {
                            font-size: 0.75rem;
                            text-transform: uppercase;
                            letter-spacing: 1px;
                            font-weight: 700;
                            color: #764ba2;
                            background: rgba(118, 75, 162, 0.1);
                            padding: 4px 12px;
                            border-radius: 20px;
                            margin-bottom: 1rem;
                            display: inline-block;
                        }
                        .service-name {
                            font-size: 1.4rem;
                            font-weight: 700;
                            color: #2d3436;
                            margin-bottom: 0.8rem;
                            line-height: 1.2;
                        }
                        .service-desc {
                            color: #636e72;
                            font-size: 0.95rem;
                            line-height: 1.6;
                            margin-bottom: 1.5rem;
                        }
                        .price-tag {
                            font-size: 1.8rem;
                            font-weight: 800;
                            color: #2ecc71;
                            margin-top: auto;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                        }
                        .price-tag small {
                            font-size: 0.9rem;
                            color: #b2bec3;
                            font-weight: 400;
                        }
                        .btn-book {
                            background: var(--primary-gradient);
                            color: white;
                            border: none;
                            padding: 1rem;
                            border-radius: 12px;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 1px;
                            /* removed transition */
                            margin-top: 1.5rem;
                            display: block;
                            text-align: center;
                            text-decoration: none;
                        }
                        .btn-book:hover {
                            opacity: 0.9;
                            color: white;
                            transform: scale(1.02);
                        }
                        .empty-state {
                            text-align: center;
                            padding: 5rem 2rem;
                            background: white;
                            border-radius: 20px;
                            box-shadow: var(--card-shadow);
                        }
                        .empty-state i {
                            font-size: 5rem;
                            background: var(--primary-gradient);
                            -webkit-background-clip: text;
                            -webkit-text-fill-color: transparent;
                            margin-bottom: 1.5rem;
                        }
                    </style>

    <!-- Page Header -->
    <div class="page-header shadow-sm">
        <h1 class="display-4 font-weight-bold mb-2">Browse Services</h1>
        <p class="lead mb-0">Discover exceptional services tailored for your royal event</p>
    </div>

    <!-- Filter Section -->
    <div class="filter-card">
        <h5 class="mb-3 font-weight-bold text-dark"><i class="mdi mdi-filter-variant mr-2"></i> Categories</h5>
        <div class="d-flex flex-wrap">
            <a href="user_browse_services.php" class="filter-btn <?php echo !isset($_GET['category']) || empty($_GET['category']) ? 'active' : ''; ?>">
                All Services
            </a>
            <?php
            $sql = "SELECT DISTINCT CategoryName FROM tblservice";
            $query = $dbh->prepare($sql);
            $query->execute();
            $categories = $query->fetchAll(PDO::FETCH_OBJ);
            
            foreach($categories as $cat) {
                $isActive = isset($_GET['category']) && $_GET['category'] == $cat->CategoryName ? 'active' : '';
                echo '<a href="user_browse_services.php?category='.urlencode($cat->CategoryName).'" class="filter-btn '.$isActive.'">
                        '.htmlspecialchars($cat->CategoryName).'
                      </a>';
            }
            ?>
        </div>
    </div>

    <!-- Services Grid -->
    <?php
    $whereClause = "";
    if(isset($_GET['category']) && !empty($_GET['category'])) {
        $whereClause = " WHERE CategoryName = :category";
    }

    $sql = "SELECT * FROM tblservice" . $whereClause . " ORDER BY ServiceName ASC";
    $query = $dbh->prepare($sql);
    
    if($whereClause) {
        $query->bindParam(':category', $_GET['category'], PDO::PARAM_STR);
    }
    
    $query->execute();
    $services = $query->fetchAll(PDO::FETCH_OBJ);
    ?>

    <?php if(count($services) > 0) { ?>
        <div class="services-grid">
            <?php foreach($services as $service) { ?>
                <div class="service-card">
                    <div class="service-img-placeholder">
                        <?php 
                        $icon = "mdi-star";
                        if(stripos($service->CategoryName, 'Decor') !== false) $icon = "mdi-flower";
                        if(stripos($service->CategoryName, 'Music') !== false || stripos($service->CategoryName, 'Entertain') !== false) $icon = "mdi-music-note";
                        if(stripos($service->CategoryName, 'Photo') !== false) $icon = "mdi-camera";
                        if(stripos($service->CategoryName, 'Food') !== false || stripos($service->CategoryName, 'Cater') !== false) $icon = "mdi-food";
                        ?>
                        <i class="mdi <?php echo $icon; ?>"></i>
                    </div>
                    <div class="service-body">
                        <span class="service-badge"><?php echo htmlspecialchars($service->CategoryName); ?></span>
                        <h3 class="service-name"><?php echo htmlspecialchars($service->ServiceName); ?></h3>
                        <p class="service-desc text-muted"><?php echo htmlspecialchars($service->SerDes); ?></p>
                        
                        <div class="price-tag">
                            RWF <?php echo number_format($service->ServicePrice); ?>
                            <small>/ Event</small>
                        </div>

                        <a href="user_create_booking.php?service_id=<?php echo htmlspecialchars($service->ID); ?>" class="btn-book">
                            Book Now <i class="mdi mdi-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="empty-state">
            <i class="mdi mdi-flask-empty-outline"></i>
            <h2 class="font-weight-bold">No Services Found</h2>
            <p class="text-muted">We couldn't find any services in this category yet. Check back soon!</p>
            <a href="user_browse_services.php" class="btn btn-gradient-primary btn-lg mt-3 px-5 rounded-pill">View All Services</a>
        </div>
    <?php } ?>

                </div>
                <?php @include("includes/footer.php");?>
            </div>
        </div>
    </div>
    <?php @include("includes/foot.php");?>
    <script>
        function filterByCategory(category) {
            window.location.href = 'user_browse_services.php' + (category ? '?category=' + encodeURIComponent(category) : '');
        }
    </script>
</body>
</html>
