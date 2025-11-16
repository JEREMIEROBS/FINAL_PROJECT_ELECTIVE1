<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Welcome <i><?php echo $currentUser; ?></i></h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><i class="fas fa-tachometer-alt"></i>Dashboard / Overview</li>
        </ol>
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <div>
                                <div class="small">Total Students</div>
                                <h4 class="mb-0"><?php echo $dashboardModel->getCountStudent(); ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="students.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-chalkboard-teacher fa-2x"></i>
                            </div>
                            <div>
                                <div class="small">Total Courses</div>
                                <h4 class="mb-0"><?php echo $dashboardModel->getCountCourse(); ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="courses.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                            <div>
                                <div class="small">Total Department</div>
                                <h4 class="mb-0"><?php echo $dashboardModel->getCountDepartment(); ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="department.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-calendar fa-2x"></i>
                            </div>
                            <div>
                                <div class="small">Total Users</div>
                                <h4 class="mb-0"><?php echo $dashboardModel->getCountUser(); ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="user.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-xl-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-book me-1"></i>
                        JavaScript Guide
                    </div>
                    <div class="card-body">
                        <h5>Getting Started with JavaScript</h5>
                        <p>JavaScript is a versatile programming language used to create dynamic and interactive web content. It allows you to implement complex features on web pages, such as interactive forms, animations, and real-time updates.</p>
                        <h6>Key Concepts:</h6>
                        <ul>
                            <li><strong>Variables:</strong> Containers for storing data values. Use <code>let</code>, <code>const</code>, or <code>var</code> to declare variables.</li>
                            <li><strong>Data Types:</strong> Common types include strings, numbers, booleans, arrays, and objects.</li>
                            <li><strong>Functions:</strong> Blocks of code designed to perform a particular task. They can take inputs (parameters) and return outputs.</li>
                            <li><strong>Events:</strong> Actions that occur in the browser, such as clicks or key presses, which can trigger JavaScript functions.</li>
                            <li><strong>DOM Manipulation:</strong> The Document Object Model (DOM) represents the structure of a web page. JavaScript can be used to dynamically change the content and style of web pages by interacting with the DOM.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>



        <div class="row">
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-bullhorn me-1"></i>
                        Recent Announcements
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">First Semester Enrollment Open</h6>
                                    <small class="text-muted">3 days ago</small>
                                </div>
                                <p class="mb-1">Enrollment for First Semester 2025-2026 is now open.</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Research Conference 2025</h6>
                                    <small class="text-muted">5 days ago</small>
                                </div>
                                <p class="mb-1">Annual Research Conference scheduled for October 2025.</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">University Sports Festival</h6>
                                    <small class="text-muted">1 week ago</small>
                                </div>
                                <p class="mb-1">University-wide sports festival starting next month.</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-calendar me-1"></i>
                        Upcoming Events
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Faculty Meeting</h6>
                                    <small class="text-muted">Tomorrow</small>
                                </div>
                                <p class="mb-1">General Faculty Meeting at Main Auditorium</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Student Council Election</h6>
                                    <small class="text-muted">Next Week</small>
                                </div>
                                <p class="mb-1">Annual Student Council Election</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Foundation Day</h6>
                                    <small class="text-muted">2 weeks from now</small>
                                </div>
                                <p class="mb-1">MSU Foundation Day Celebration</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>