<!DOCTYPE html>
<html lang="en">
    <?php include 'template/header.php'; ?>
    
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
                                <h1 class="mt-4">Faculty</h1>
                                <ol class="breadcrumb mb-4">
                                    <li class="breadcrumb-item"><a href="dashboard.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Faculty</li>
                                </ol>
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add New Faculty
                                </button>
                            </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-chalkboard-teacher me-1"></i>
                                    Faculty List
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="facultyTable" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Department</th>
                                            <th>Position</th>
                                            <th>Contact</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>F001</td>
                                            <td>
                                                <img src="https://randomuser.me/api/portraits/men/1.jpg" alt="Faculty" class="faculty-img me-2">
                                                Dr. John Smith
                                            </td>
                                            <td>Computer Science</td>
                                            <td>Department Head</td>
                                            <td>john.smith@msu.edu</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                            <td class="action-buttons">
                                                <button class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewingFaculty"><i class="fas fa-eye"></i></button>
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deletingFaculty"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>F002</td>
                                            <td>
                                                <img src="https://randomuser.me/api/portraits/women/1.jpg" alt="Faculty" class="faculty-img me-2">
                                                Prof. Maria Garcia
                                            </td>
                                            <td>Information Technology</td>
                                            <td>Professor</td>
                                            <td>maria.garcia@msu.edu</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                            <td class="action-buttons">
                                                <button class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewingFaculty"><i class="fas fa-eye"></i></button>
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deletingFaculty"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>F003</td>
                                            <td>
                                                <img src="https://randomuser.me/api/portraits/men/2.jpg" alt="Faculty" class="faculty-img me-2">
                                                Dr. Robert Chen
                                            </td>
                                            <td>Computer Science</td>
                                            <td>Associate Professor</td>
                                            <td>robert.chen@msu.edu</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                            <td class="action-buttons">
                                                <button class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewingFaculty"><i class="fas fa-eye"></i></button>
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deletingFaculty"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>F004</td>
                                            <td>
                                                <img src="https://randomuser.me/api/portraits/women/2.jpg" alt="Faculty" class="faculty-img me-2">
                                                Prof. Sarah Johnson
                                            </td>
                                            <td>Information Technology</td>
                                            <td>Assistant Professor</td>
                                            <td>sarah.johnson@msu.edu</td>
                                            <td><span class="badge bg-warning text-dark">On Leave</span></td>
                                            <td class="action-buttons">
                                                <button class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewingFaculty"><i class="fas fa-eye"></i></button>
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deletingFaculty"><i class="fas fa-trash"></i></button>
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
        <!-- Logout Modal -->
        <?php include 'template/script.php'; ?>
    </body>
</html>