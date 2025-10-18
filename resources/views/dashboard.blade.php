<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>



     @extends('main')
    @section('body')
   <div class="col-md-10 p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2>Welcome back, Admin!</h2>
                        <p class="text-muted mb-0">Here's what's happening with your school today</p>
                    </div>
                    <div>
                        <button class="btn btn-outline-secondary me-2">
                            <i class="fas fa-bell"></i>
                            <span class="badge bg-danger ms-1">3</span>
                        </button>
                        <button class="btn btn-outline-secondary">
                            <i class="fas fa-user-circle"></i> Profile
                        </button>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">Total Students</p>
                                        <h3 class="mb-0">1,247</h3>
                                        <small class="text-success"><i class="fas fa-arrow-up"></i> 12% from last month</small>
                                    </div>
                                    <div class="stat-icon icon-blue text-white">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">Total Teachers</p>
                                        <h3 class="mb-0">89</h3>
                                        <small class="text-success"><i class="fas fa-arrow-up"></i> 5% from last month</small>
                                    </div>
                                    <div class="stat-icon icon-green text-white">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">Active Courses</p>
                                        <h3 class="mb-0">42</h3>
                                        <small class="text-info"><i class="fas fa-minus"></i> No change</small>
                                    </div>
                                    <div class="stat-icon icon-orange text-white">
                                        <i class="fas fa-book"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">New Registrations</p>
                                        <h3 class="mb-0">34</h3>
                                        <small class="text-warning"><i class="fas fa-arrow-down"></i> 3% from last month</small>
                                    </div>
                                    <div class="stat-icon icon-red text-white">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="mb-3">Quick Actions</h5>
                    </div>
                    <div class="col-md-3 mb-3">
                       <a href="{{route('studentform')}}">
                         <button class="btn btn-primary w-100 quick-action-btn">
                            <i class="fas fa-user-plus fa-2x mb-2"></i>
                            <div>Add New Student</div>
                        </button>


                       </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{route('teacherform')}}" >
                            <button class="btn btn-success w-100 quick-action-btn">
                            <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i>
                            <div>Add New Teacher</div>
                        </button>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{route('courseform')}}">

                            <button class="btn btn-info w-100 quick-action-btn text-white">
                            <i class="fas fa-book-open fa-2x mb-2"></i>
                            <div>Create Course</div>
                        </button>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                      <a href="{{route('reportform')}}">

                          <button class="btn btn-warning w-100 quick-action-btn text-white">
                            <i class="fas fa-file-alt fa-2x mb-2"></i>
                            <div>Generate Report</div>
                        </button>
                      </a>
                    </div>
                </div>

                <!-- Recent Activity & Quick Links -->
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <div class="recent-activity">
                            <h5 class="mb-3">Recent Activity</h5>
                            <div class="activity-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <i class="fas fa-user-plus text-primary me-2"></i>
                                        <strong>John Doe</strong> registered as a new student
                                    </div>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <i class="fas fa-edit text-warning me-2"></i>
                                        <strong>Sarah Smith</strong> updated course "Mathematics 101"
                                    </div>
                                    <small class="text-muted">5 hours ago</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <i class="fas fa-trash text-danger me-2"></i>
                                        <strong>Admin</strong> removed inactive teacher account
                                    </div>
                                    <small class="text-muted">1 day ago</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <i class="fas fa-calendar text-success me-2"></i>
                                        <strong>System</strong> generated monthly attendance report
                                    </div>
                                    <small class="text-muted">2 days ago</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <i class="fas fa-book text-info me-2"></i>
                                        <strong>Mike Johnson</strong> added new course "Physics 202"
                                    </div>
                                    <small class="text-muted">3 days ago</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="recent-activity">
                            <h5 class="mb-3">Quick Links</h5>
                            <div class="list-group">
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-list me-2"></i> View All Students
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-users me-2"></i> Manage Teachers
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-clipboard-list me-2"></i> Course Management
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-calendar-check me-2"></i> Attendance Records
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-dollar-sign me-2"></i> Fee Management
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-chart-line me-2"></i> Analytics Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>   
@endsection
    
</body>
</html>