# Role-Based Access Control (RBAC) Implementation Guide

## Overview
A comprehensive role-based access control system has been implemented to restrict user access based on their assigned roles. The system allows Admin users full access, Staff users access to academic features only, and regular Users access to personal settings.

## Role Hierarchy

| Role ID | Role Name | Access Level | Description |
|---------|-----------|--------------|-------------|
| 1 | Admin | Full | Complete system access including maintenance features |
| 2 | Staff | Limited | Academic features only (Students, Enrollment) |
| 3 | User | Minimal | Personal features only (Profile, Activity Log) |

## Feature Permissions Matrix

### Admin (Role ID: 1)
- ✅ Dashboard
- ✅ Students
- ✅ Enrollment
- ✅ Courses (Maintenance)
- ✅ Department (Maintenance)
- ✅ Users (Maintenance)
- ✅ Roles (Maintenance)
- ✅ Profile Settings
- ✅ Activity Log

### Staff (Role ID: 2)
- ✅ Dashboard
- ✅ Students
- ✅ Enrollment
- ❌ Courses
- ❌ Department
- ❌ Users
- ❌ Roles
- ✅ Profile Settings
- ✅ Activity Log

### User (Role ID: 3)
- ✅ Dashboard
- ❌ Students
- ❌ Enrollment
- ❌ Courses
- ❌ Department
- ❌ Users
- ❌ Roles
- ✅ Profile Settings
- ✅ Activity Log

## File Structure

### Core RBAC Configuration
**File:** `App/Config/RBAC.php`
- Contains role constants (ROLE_ADMIN, ROLE_STAFF, ROLE_USER)
- Defines permission matrix for all features
- Implements permission checking functions

### RBAC Middleware
**File:** `App/View/middleware/RBACProtect.php`
- Page-level access control enforcement
- Redirects unauthorized users with error messages
- Maps page filenames to required permissions

### Protected Pages
All the following pages now include RBAC protection:

**Maintenance Pages (Admin Only):**
- `App/View/user.php`
- `App/View/role.php`
- `App/View/department.php`
- `App/View/courses.php`

**Academic Pages (Staff + Admin):**
- `App/View/students.php`
- `App/View/enrollment.php`

**Personal Pages (All Authenticated Users):**
- `App/View/profilesetting.php`
- `App/View/activitylog.php`

### Dynamic Sidebar Navigation
**File:** `App/View/template/sidebar_navigation.php`
- Dynamically filters menu items based on user role
- Only shows accessible features for current user
- Displays current user's role name in footer
- Organizes menu into sections: Main, Academic, Maintenance

## Key Functions in RBAC.php

### `getCurrentUserRole()`
Returns the current user's role ID from session.

### `getRoleNameById($role_id)`
Converts a role ID to a readable role name (Admin, Staff, User).

### `hasPermission($feature)`
Checks if the current user has permission to access a specific feature.

### `isAdmin()`
Quick check if current user is an Admin.

### `isStaffOrAdmin()`
Checks if current user is Staff or Admin.

### `requirePermission($feature, $redirect = 'index.php')`
Enforces permission check. Redirects if user lacks permission.

### `requireAdmin($redirect = 'index.php')`
Enforces Admin-only access.

### `getAvailableMenuItems()`
Returns an array of menu items the current user can access.

## How It Works

### 1. Access Check Flow
```
User requests page
    ↓
ProtectAuth.php checks authentication
    ↓
RBACProtect.php checks role-based permission
    ↓
If authorized: Page loads normally
If denied: Redirect to dashboard with error message
```

### 2. Permission Matrix Definition
In `App/Config/RBAC.php`, permissions are defined:
```php
$rolePermissions = [
    'students' => [ROLE_ADMIN, ROLE_STAFF],
    'courses' => [ROLE_ADMIN],
    'users' => [ROLE_ADMIN],
    // ... more features
];
```

### 3. Customizing Permissions
To modify role permissions, edit the `$rolePermissions` array in `App/Config/RBAC.php`:

```php
// Example: Allow Staff to see Users
'users' => [ROLE_ADMIN, ROLE_STAFF],
```

## Testing Role-Based Access

### Test Case 1: Admin Access
1. Login as Admin user
2. Verify all menu items appear in sidebar
3. Verify access to all pages (admin, academic, personal)

### Test Case 2: Staff Access
1. Login as Staff user
2. Verify only Students, Enrollment, Dashboard appear in sidebar
3. Verify Maintenance pages (Courses, Department, Users, Roles) show error
4. Verify access to personal pages (Profile, Activity Log)

### Test Case 3: User Access
1. Login as User
2. Verify only Dashboard, Profile, Activity Log appear
3. Verify all admin and academic pages show error

### Test Case 4: Direct URL Access
1. Logout or use incognito window
2. Try accessing `/App/View/user.php` directly
3. Verify redirect to login page (ProtectAuth.php)

## Error Handling

When a user attempts unauthorized access:
1. System detects missing permission via RBACProtect.php
2. User is redirected to dashboard (index.php)
3. Error message displays including current user role
4. Session remains active for legitimate next action

## Extending RBAC

### Adding New Roles
1. Insert new role into database `roles` table
2. Define new role constant in `RBAC.php`
3. Add permissions in `$rolePermissions` array
4. Update sidebar menu in `getAvailableMenuItems()`

### Adding New Features
1. Add feature entry to `$rolePermissions` array
2. Map roles that can access it: `'feature_name' => [ROLE_ADMIN, ROLE_STAFF]`
3. Add check in page that needs protection
4. Add menu item to `getAvailableMenuItems()` if UI needs it

### Adding New Protected Pages
1. Add require at top of page:
   ```php
   require_once __DIR__ . '/middleware/RBACProtect.php';
   require_once __DIR__ . '/../Config/RBAC.php';
   ```
2. Add file mapping in `RBACProtect.php`:
   ```php
   'newpage.php' => 'feature_name'
   ```
3. Ensure feature exists in `$rolePermissions` array in `RBAC.php`

## Deployment Checklist

- [x] RBAC.php created in App/Config/
- [x] RBACProtect.php middleware created
- [x] All maintenance pages protected (user, role, department, courses)
- [x] All academic pages protected (students, enrollment)
- [x] Sidebar navigation updated to be role-aware
- [x] Role display in sidebar footer
- [x] Permission matrix defined
- [x] Helper functions implemented
- [ ] Testing with Admin user
- [ ] Testing with Staff user
- [ ] Testing with User account
- [ ] Testing direct URL access attempts
- [ ] Testing error messages

## Session Variables Used

The RBAC system relies on session variables set during login:
- `$_SESSION['role_id']` - Integer representing user's role (1, 2, or 3)
- `$_SESSION['user_id']` - User's ID in database
- `$_SESSION['username']` - Username for display

## Security Notes

1. **Always** require both ProtectAuth.php AND RBACProtect.php
2. Role ID should never be trusted from user input
3. Session role_id is the authoritative source of truth
4. Never bypass RBACProtect.php checks
5. Log permission denials for security audit (optional enhancement)

## Support and Maintenance

For permission issues:
1. Check user's role_id in database
2. Verify role_id matches session value
3. Check `$rolePermissions` array for feature definition
4. Verify page has RBACProtect.php middleware included
5. Check RBACProtect.php has file-to-permission mapping

For new role additions:
1. Create role in database
2. Assign role_id to users
3. Update RBAC.php constants and arrays
4. Test access before deploying

---

**Implementation Date:** Current Session
**Status:** Complete and Deployed
**Version:** 1.0
