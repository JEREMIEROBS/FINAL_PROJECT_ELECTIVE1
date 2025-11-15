<?php
/**
 * Role-Based Access Control (RBAC) Configuration
 * Defines what functionality each role can access
 */

// Define role constants
define('ROLE_ADMIN', 1);
define('ROLE_STAFF', 2);
define('ROLE_USER', 3);

/**
 * Permission matrix: Define which roles can access which features
 * Format: 'feature' => [role_ids]
 */
$rolePermissions = [
    // Maintenance Features (Admin Only)
    'maintenance' => [ROLE_ADMIN,ROLE_STAFF],
    'users' => [ROLE_ADMIN],
    'roles' => [ROLE_ADMIN],
    'departments' => [ROLE_ADMIN,ROLE_STAFF],
    'courses' => [ROLE_ADMIN],
    
    // Academic Features (Admin & Staff)
    'students' => [ROLE_ADMIN, ROLE_STAFF],
    'enrollment' => [ROLE_ADMIN, ROLE_STAFF],
    
    // Dashboard (All)
    'dashboard' => [ROLE_ADMIN, ROLE_STAFF, ROLE_USER],
    
    // Profile & Settings (All Authenticated Users)
    'profile' => [ROLE_ADMIN, ROLE_STAFF, ROLE_USER],
    'activity_log' => [ROLE_ADMIN, ROLE_STAFF, ROLE_USER],
];

/**
 * Get role name by ID
 */
function getRoleNameById($role_id) {
    $roles = [
        ROLE_ADMIN => 'Admin',
        ROLE_STAFF => 'Staff',
        ROLE_USER => 'User'
    ];
    return isset($roles[$role_id]) ? $roles[$role_id] : 'Unknown';
}

/**
 * Check if current user has permission for a feature
 */
function hasPermission($feature) {
    global $rolePermissions;
    
    if (!isAuthenticated()) {
        return false;
    }
    
    $current_role = getCurrentUserRole();
    
    if (!isset($rolePermissions[$feature])) {
        // Feature not defined in permissions, deny access
        return false;
    }
    
    return in_array($current_role, $rolePermissions[$feature]);
}

/**
 * Check if current user has specific role
 */
function checkUserRole($role_id) {
    return getCurrentUserRole() === $role_id;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return checkUserRole(ROLE_ADMIN);
}

/**
 * Check if user is staff or admin
 */
function isStaffOrAdmin() {
    $role = getCurrentUserRole();
    return $role === ROLE_ADMIN || $role === ROLE_STAFF;
}

/**
 * Require specific permission or deny access
 */
function requirePermission($feature, $redirect_to = '../../App/View/index.php') {
    if (!hasPermission($feature)) {
        $_SESSION['error_message'] = 'You do not have permission to access this feature.';
        header('Location: ' . $redirect_to);
        exit();
    }
}

/**
 * Require admin access or deny
 */
function requireAdmin($redirect_to = '../../App/View/index.php') {
    if (!isAdmin()) {
        $_SESSION['error_message'] = 'This feature is only available to administrators.';
        header('Location: ' . $redirect_to);
        exit();
    }
}

/**
 * Get all available menu items for current user
 */
function getAvailableMenuItems() {
    $menu_items = [];
    
    // Dashboard (everyone)
    $menu_items['dashboard'] = [
        'label' => 'Dashboard',
        'url' => 'index.php',
        'icon' => 'fa-tachometer-alt',
        'section' => 'Main'
    ];
    
    // Academic (Staff & Admin)
    if (isStaffOrAdmin()) {
        $menu_items['students'] = [
            'label' => 'Students',
            'url' => 'students.php',
            'icon' => 'fa-graduation-cap',
            'section' => 'Academic'
        ];
        
        $menu_items['enrollment'] = [
            'label' => 'Enrollment',
            'url' => 'enrollment.php',
            'icon' => 'fa-graduation-cap',
            'section' => 'Academic'
        ];
    }
    
    // Maintenance (Admin Only)
    if (isAdmin()) {
        $menu_items['courses'] = [
            'label' => 'Courses',
            'url' => 'courses.php',
            'icon' => 'fa-book',
            'section' => 'Maintenance'
        ];
        
        $menu_items['department'] = [
            'label' => 'Department',
            'url' => 'department.php',
            'icon' => 'fa-building',
            'section' => 'Maintenance'
        ];
        
        $menu_items['users'] = [
            'label' => 'Users',
            'url' => 'user.php',
            'icon' => 'fa-user',
            'section' => 'Maintenance'
        ];
        
        $menu_items['roles'] = [
            'label' => 'Roles',
            'url' => 'role.php',
            'icon' => 'fa-user-shield',
            'section' => 'Maintenance'
        ];
    }
    
    return $menu_items;
}

?>
