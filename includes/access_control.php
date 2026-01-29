<?php
/**
 * Access Control System for Royal Event Organizer
 * Handles role-based permissions and access control
 */

// Prevent direct access
if (!defined('ACCESS_CONTROL_INCLUDED')) {
    define('ACCESS_CONTROL_INCLUDED', true);
}

/**
 * Check if user has required role level
 * Role hierarchy: Superuser > Admin > User
 * 
 * @param string $required_role The minimum role required ('Superuser', 'Admin', 'User')
 * @return void Redirects to access denied page if insufficient permissions
 */
if (!function_exists('check_permission')) {
    function check_permission($required_role) {
        if (!isset($_SESSION['odmsaid'])) {
            header('Location: index.php');
            exit();
        }
        
        // Refresh role from DB if needed
        if (!isset($_SESSION['user_role'])) {
            $_SESSION['user_role'] = get_user_role($_SESSION['odmsaid']);
        }
        
        $user_role = $_SESSION['user_role'];
        $normalized_user = ucfirst(strtolower(trim($user_role)));
        $normalized_req = ucfirst(strtolower(trim($required_role)));
        
        $role_vals = ['Superuser' => 3, 'Admin' => 2, 'User' => 1];
        $u_lvl = $role_vals[$normalized_user] ?? 1;
        $r_lvl = $role_vals[$normalized_req] ?? 1;
        
        if ($u_lvl < $r_lvl) {
            header('Location: access_denied.php?reason=' . urlencode($required_role));
            exit();
        }
    }
}

/**
 * Check if user has specific permission from permissions table
 * 
 * @param string $permission_name Name of permission (createuser, deleteuser, createbid, updatebid)
 * @return bool True if user has permission, false otherwise
 */
if (!function_exists('has_permission')) {
    function has_permission($permission_name) {
        global $dbh;
        
        if (!isset($_SESSION['odmsaid'])) {
            return false;
        }

        if (!isset($_SESSION['user_role'])) {
            $_SESSION['user_role'] = get_user_role($_SESSION['odmsaid']);
        }
        
        $user_role = $_SESSION['user_role'];
        // Normalize role for database lookups in permissions table
        $normalized_role = ucfirst(strtolower(trim($user_role)));
        
        try {
            $sql = "SELECT $permission_name FROM permissions WHERE permission = :role";
            $query = $dbh->prepare($sql);
            $query->bindParam(':role', $normalized_role, PDO::PARAM_STR);
            $query->execute();
            $result = $query->fetch(PDO::FETCH_OBJ);
            
            if ($result && $result->$permission_name == '1') {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Permission check error: " . $e->getMessage());
        }
        
        return false;
    }
}

/**
 * Check permission and redirect if denied
 * 
 * @param string $permission_name Name of permission to check
 * @return void Redirects to access denied page if permission not granted
 */
if (!function_exists('require_permission')) {
    function require_permission($permission_name) {
        if (!has_permission($permission_name)) {
            header('Location: access_denied.php?reason=' . urlencode($permission_name));
            exit();
        }
    }
}

/**
 * Get user's role from database
 * 
 * @param int $user_id User ID
 * @return string User role (Superuser, Admin, User)
 */
if (!function_exists('get_user_role')) {
    function get_user_role($user_id) {
        global $dbh;
        
        try {
            $sql = "SELECT AdminName FROM tbladmin WHERE ID = :id";
            $query = $dbh->prepare($sql);
            $query->bindParam(':id', $user_id, PDO::PARAM_INT);
            $query->execute();
            $result = $query->fetch(PDO::FETCH_OBJ);
            
            if ($result) {
                return $result->AdminName;
            }
        } catch (PDOException $e) {
            error_log("Get user role error: " . $e->getMessage());
        }
        
        return 'User'; // Default to lowest privilege
    }
}

/**
 * Check if current user is admin or superuser
 * 
 * @return bool True if admin or superuser
 */
if (!function_exists('is_admin')) {
    function is_admin() {
        if (!isset($_SESSION['odmsaid'])) return false;
        
        if (!isset($_SESSION['user_role'])) {
            $_SESSION['user_role'] = get_user_role($_SESSION['odmsaid']);
        }
        
        $user_role = ucfirst(strtolower(trim($_SESSION['user_role'] ?? 'User')));
        return in_array($user_role, ['Admin', 'Superuser']);
    }
}

/**
 * Check if current user is superuser
 * 
 * @return bool True if superuser
 */
if (!function_exists('is_superuser')) {
    function is_superuser() {
        if (!isset($_SESSION['odmsaid'])) return false;

        if (!isset($_SESSION['user_role'])) {
            $_SESSION['user_role'] = get_user_role($_SESSION['odmsaid']);
        }
        
        $user_role = ucfirst(strtolower(trim($_SESSION['user_role'] ?? 'User')));
        return $user_role === 'Superuser';
    }
}

/**
 * Display access denied message (can be used in pages)
 * 
 * @param string $feature Feature that was denied
 * @return string HTML alert message
 */
if (!function_exists('access_denied_message')) {
    function access_denied_message($feature = 'this feature') {
        return '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Access Denied!</strong> You do not have permission to access ' . htmlspecialchars($feature) . '.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
    }
}

/**
 * Log access attempt for security audit
 * 
 * @param string $action Action attempted
 * @param bool $success Whether access was granted
 */
if (!function_exists('log_access_attempt')) {
    function log_access_attempt($action, $success = true) {
        $user_id = $_SESSION['odmsaid'] ?? 0;
        $user_role = $_SESSION['user_role'] ?? 'Unknown';
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $timestamp = date('Y-m-d H:i:s');
        $status = $success ? 'SUCCESS' : 'DENIED';
        
        $log_entry = "[$timestamp] User ID: $user_id | Role: $user_role | IP: $ip_address | Action: $action | Status: $status\n";
        error_log($log_entry, 3, 'logs/access_log.txt');
    }
}
?>
