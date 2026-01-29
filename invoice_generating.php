<?php
// Emergency Debug & Modern Invoice
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('includes/checklogin.php');
check_login();

// 1. Get ID from URL
$id = $_GET['invid'] ?? '';

if (empty($id)) {
    die("<div style='padding:50px; text-align:center; font-family:sans-serif;'>
            <h2 style='color:red;'>Selection Error</h2>
            <p>No valid Invoice ID was found in the request.</p>
            <a href='dashboard.php' style='color:blue;'>Return to Dashboard</a>
         </div>");
}

// 2. Fetch DATA with maximum compatibility
try {
    // Try both ID and BookingID
    $stmt = $dbh->prepare("SELECT b.*, s.ServiceName, s.ServicePrice, s.SerDes 
                           FROM tblbooking b 
                           LEFT JOIN tblservice s ON b.ServiceID = s.ID 
                           WHERE b.ID = ? OR b.BookingID = ?");
    $stmt->execute([$id, $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$data) {
        die("<div style='padding:50px; text-align:center; font-family:sans-serif;'>
                <h2 style='color:orange;'>Record Not Found</h2>
                <p>We couldn't find a booking with ID: <b>".htmlspecialchars($id)."</b></p>
                <p>Check if the record exists in the 'All Bookings' section.</p>
                <a href='all_bookings.php'>Back to Bookings</a>
             </div>");
    }
} catch (Exception $e) {
    die("Data connectivity failure: " . $e->getMessage());
}

// 3. Company Data
$q_comp = $dbh->query("SELECT * FROM tblcompany LIMIT 1");
$comp = $q_comp->fetch(PDO::FETCH_ASSOC);

// 4. Client Info Fallback
$c_name = $data['Name'];
$c_phone = $data['MobileNumber'];
$c_email = $data['Email'];

if (empty($c_name) && !empty($data['UserID'])) {
    $u_stmt = $dbh->prepare("SELECT FirstName, LastName, MobileNumber, Email FROM tbladmin WHERE ID = ?");
    $u_stmt->execute([$data['UserID']]);
    $u = $u_stmt->fetch(PDO::FETCH_ASSOC);
    if ($u) {
        $c_name = $u['FirstName'] . " " . $u['LastName'];
        if(!$c_phone) $c_phone = $u['MobileNumber'];
        if(!$c_email) $c_email = $u['Email'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice - #<?php echo $data['BookingID'] ?? $data['ID']; ?></title>
    <link rel="stylesheet" href="assets/vendor/mdi/css/materialdesignicons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f7f6; margin: 0; padding: 20px; color: #333; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 40px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 30px; }
        .company-info h1 { margin: 0; color: #764ba2; font-size: 24px; font-weight: 800; }
        .company-info p { margin: 5px 0; font-size: 13px; color: #666; }
        .invoice-meta { text-align: right; }
        .invoice-meta h2 { margin: 0; font-size: 28px; font-weight: 800; color: #333; }
        
        .client-section { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .client-box h4 { margin: 0 0 10px 0; font-size: 12px; color: #999; text-transform: uppercase; letter-spacing: 1px; }
        .client-box p { margin: 2px 0; font-weight: 600; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f9f9f9; text-align: left; padding: 12px; font-size: 11px; text-transform: uppercase; color: #999; border-bottom: 1px solid #eee; }
        td { padding: 15px 12px; border-bottom: 1px solid #eee; }
        .total-row td { border-top: 2px solid #764ba2; font-weight: 800; font-size: 20px; padding-top: 20px; }
        
        .status-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .status-Approved { background: #e6f7e9; color: #28a745; }
        .status-Pending { background: #fff4e6; color: #f08c00; }
        .status-Cancelled { background: #fff0f0; color: #fa5252; }
        
        .no-print-zone { text-align: center; margin-bottom: 20px; }
        .btn-print { background: #764ba2; color: #fff; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; font-weight: 700; }
        .btn-print:hover { background: #5a3a7d; transform: translateY(-2px); }
        /* Global Animation Killer */ 
        *, *::before, *::after { 
            animation: none !important; 
            transition: none !important; 
            transition-duration: 0s !important; 
            animation-duration: 0s !important; 
        } 
        /* Universal Hover Reset */
        *:hover {
            transform: none !important;
            transition: none !important;
            animation: none !important;
        }        
        @media print {
            body { background: #fff; padding: 0; }
            .invoice-box { box-shadow: none; border: none; max-width: 100%; }
            .no-print-zone { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print-zone">
    <button class="btn-print" onclick="window.print()">
        <i class="mdi mdi-printer"></i> PRINT OFFICIAL INVOICE
    </button>
    <button class="btn-print" style="background:#6c757d;" onclick="window.history.back()">
        BACK
    </button>
</div>

<div class="invoice-box">
    <div class="header">
        <div class="company-info">
            <h1><?php echo strtoupper($comp['companyname'] ?? 'ROYAL EVENT SOFTWARE'); ?></h1>
            <p><?php echo $comp['companyaddress'] ?? 'Event Management Excellence'; ?></p>
            <p><?php echo $comp['companyemail'] ?? ''; ?> | <?php echo $comp['companyphone'] ?? ''; ?></p>
        </div>
        <div class="invoice-meta">
            <h2>INVOICE</h2>
            <p style="margin:0; font-weight:700;">#<?php echo $data['BookingID'] ?? $data['ID']; ?></p>
            <p style="margin:5px 0 0 0; font-size:12px; color:#999;"><?php echo date('d M Y'); ?></p>
        </div>
    </div>

    <div class="client-section">
        <div class="client-box">
            <h4>Billed To:</h4>
            <p style="font-size:18px; color:#000;"><?php echo $c_name ?: 'Valued Client'; ?></p>
            <p style="font-weight:400; color:#666;"><?php echo $c_phone ?: ''; ?></p>
            <p style="font-weight:400; color:#666;"><?php echo $c_email ?: ''; ?></p>
        </div>
        <div class="client-box" style="text-align:right;">
            <h4>Event Schedule:</h4>
            <p><?php echo $data['EventType'] ?? 'General Event'; ?></p>
            <p style="font-weight:400; color:#666;">Date: <?php echo $data['EventDate'] ? date('d M Y', strtotime($data['EventDate'])) : 'TBD'; ?></p>
            <p style="font-weight:400; color:#666;"><?php echo $data['EventStartingtime'] ?? ''; ?></p>
            <span class="status-badge status-<?php echo $data['Status'] ?: 'Pending'; ?>">
                <?php echo $data['Status'] ?: 'Pending'; ?>
            </span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Service Details</th>
                <th style="text-align:right;">Total Investment</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <p style="margin:0; font-weight:700;"><?php echo $data['ServiceName'] ?? 'Event Management Package'; ?></p>
                    <p style="margin:5px 0 0 0; font-size:12px; color:#666; line-height:1.4;">
                        <?php echo $data['SerDes'] ?? 'Complete event coordination and setup services.'; ?>
                    </p>
                    <?php if(!empty($data['AdditionalInformation'])): ?>
                        <p style="margin:10px 0 0 0; font-size:11px; color:#764ba2;">Note: <?php echo $data['AdditionalInformation']; ?></p>
                    <?php endif; ?>
                </td>
                <td style="text-align:right; font-weight:700; vertical-align:top;">
                    RWF <?php echo number_format((float)($data['ServicePrice'] ?? 0), 2); ?>
                </td>
            </tr>
            <tr class="total-row">
                <td style="text-align:right; font-size:12px; color:#999; font-weight:400;">GRAND TOTAL:</td>
                <td style="text-align:right; color:#764ba2;">
                    RWF <?php echo number_format((float)($data['ServicePrice'] ?? 0), 2); ?>
                </td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:50px; border-top:1px solid #eee; padding-top:20px; font-size:11px; color:#999; text-align:center;">
        <p>This is a computer-generated document. No signature required.</p>
        <p>Venue: <?php echo $data['VenueAddress'] ?: ($data['Venue'] ?: 'Not specified'); ?></p>
    </div>
</div>

</body>
</html>