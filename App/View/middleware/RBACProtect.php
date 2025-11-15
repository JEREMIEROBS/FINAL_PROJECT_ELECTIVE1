<?php
/**
 * Role-Based Access Control Middleware
 * Protects pages from unauthorized access
 */


require_once __DIR__ . '/../../Config/Auth.php';
require_once __DIR__ . '/../../Config/RBAC.php';

// Ensure user is authenticated
if (!isAuthenticated()) {
    header('Location: ../../index.php?auth=required');
    exit();
}

// Get the current page name to determine required permission
$current_file = basename($_SERVER['PHP_SELF']);

// Map file names to required permissions
$file_permissions = [
    'user.php' => 'users',
    'role.php' => 'roles',
    'department.php' => 'departments',
    'courses.php' => 'courses',
    'students.php' => 'students',
    'enrollment.php' => 'enrollment',
    'profilesetting.php' => 'profile',
    'activitylog.php' => 'activity_log',
];

// Check if current file requires specific permission
if (isset($file_permissions[$current_file])) {
    $required_permission = $file_permissions[$current_file];
    if (!hasPermission($required_permission)) {
        $_SESSION['error_message'] = 'Access Denied: You do not have permission to access this page. [' . getRoleNameById(getCurrentUserRole()) . ']';
        header('Location: index.php');
        exit();
    }
}

?>
