<!DOCTYPE html>
<html lang="en">
    <?php
        // Include authentication and RBAC protection
        require_once __DIR__ . '/middleware/ProtectAuth.php';
        require_once __DIR__ . '/middleware/RBACProtect.php';
        require_once __DIR__ . '/../Config/RBAC.php';
        include 'template/header.php';
    ?>
    
    <body class="sb-nav-fixed">

        <?php include 'template/header_navigation.php'; ?>

        <div id="layoutSidenav">
            <?php include 'template/sidebar_navigation.php'; ?>
            <!--CONTENT OF THE PAGE -->
            <div id="layoutSidenav_content">

                <!-- CONTENT HERE -->
                 <main>
                    <div class="container-fluid px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="mt-4">Courses</h1>
                                <ol class="breadcrumb mb-4">
                                    <li class="breadcrumb-item"><a href="dashboard.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Courses</li>
                                </ol>
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCourseModal">
                                    <i class="fas fa-plus"></i> Add New Course
                                </button>
                            </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-book me-1"></i>
                                    Course List
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="table" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Course ID</th>
                                            <th>Course Name</th>
                                            <th>Course Code</th>
                                            <th>Units</th>
                                            <th>Department</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                
                                        <tr>
                                            <td>CRS001</td>
                                            <td>Introduction to Programming</td>
                                            <td>CS101</td>
                                            <td>3</td>
                                            <td>Computer Science</td>
                                            <td>
                                                <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#updateCourseModal">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCourseModal">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                <!-- END CONTENT-->
                <?php include 'template/footer.php'; ?>
            </div>
        </div>

        <!-- Create Course Modal -->
        <div class="modal fade" id="createCourseModal" tabindex="-1" aria-labelledby="createCourseModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createCourseModalLabel"><i class="fas fa-book"></i>Create New Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="createCourseForm">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="course_name" class="form-label">Course Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="course_name" name="course_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="course_code" class="form-label">Course Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="course_code" name="course_code" placeholder="e.g., CS101" required>
                            </div>
                            <div class="mb-3">
                                <label for="units" class="form-label">Units <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="units" name="units" min="1" max="6" required>
                            </div>
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select" id="department_id" name="department_id" required>
                                    <option value="">Select Department</option>
                                    <option value="1">Computer Science</option>
                                    <option value="2">Engineering</option>
                                    <option value="3">Business</option>
                                    <option value="4">Arts & Sciences</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Course description (optional)"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Create Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Update Course Modal -->
        <div class="modal fade" id="updateCourseModal" tabindex="-1" aria-labelledby="updateCourseModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateCourseModalLabel"><i class="fas fa-book"></i>Update Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="updateCourseForm">
                        <div class="modal-body">
                            <input type="hidden" id="course_id" name="course_id">
                            <div class="mb-3">
                                <label for="course_name_edit" class="form-label">Course Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="course_name_edit" name="course_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="course_code_edit" class="form-label">Course Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="course_code_edit" name="course_code" placeholder="e.g., CS101" required>
                            </div>
                            <div class="mb-3">
                                <label for="units_edit" class="form-label">Units <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="units_edit" name="units" min="1" max="6" required>
                            </div>
                            <div class="mb-3">
                                <label for="department_id_edit" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select" id="department_id_edit" name="department_id" required>
                                    <option value="">Select Department</option>
                                    <option value="1">Computer Science</option>
                                    <option value="2">Engineering</option>
                                    <option value="3">Business</option>
                                    <option value="4">Arts & Sciences</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="description_edit" class="form-label">Description</label>
                                <textarea class="form-control" id="description_edit" name="description" rows="3" placeholder="Course description (optional)"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Course Modal -->
        <div class="modal fade" id="deleteCourseModal" tabindex="-1" aria-labelledby="deleteCourseModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title text-white" id="deleteCourseModalLabel"><i class="fas fa-exclamation-triangle me-2"></i>Delete Course</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="deleteCourseForm">
                        <div class="modal-body">
                            <input type="hidden" id="delete_course_id" name="course_id">
                            <div class="alert alert-warning" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Warning!</strong> This action cannot be undone. Are you sure you want to delete this course?
                            </div>
                            <div class="mb-3">
                                <label for="delete_course_name" class="form-label">Course to Delete:</label>
                                <input type="text" class="form-control" id="delete_course_name" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_delete_course" class="form-label">Type the course code to confirm: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="confirm_delete_course" name="confirm_delete" placeholder="Type course code here" required>
                                <small class="text-muted">This is to prevent accidental deletion.</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash-alt me-2"></i>Delete Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Logout Modal -->
        <?php include 'template/script.php'; ?>
    </body>
</html>