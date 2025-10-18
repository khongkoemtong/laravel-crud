<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 5px 0;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .icon-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .icon-green { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); }
        .icon-orange { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .icon-red { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); }
        
        .recent-activity {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .activity-item {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .quick-action-btn {
            border-radius: 10px;
            padding: 15px;
            transition: all 0.3s;
        }
        .quick-action-btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-4">
                    <h4 class="mb-4"><i class="fas fa-graduation-cap"></i> EduManage</h4>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="{{route('dashboard')}}"><i class="fas fa-home me-2"></i> Dashboard</a>
                        <a class="nav-link" href="{{route('studentlist')}}"><i class="fas fa-user-graduate me-2"></i> Students</a>
                        <a class="nav-link" href="#"><i class="fas fa-chalkboard-teacher me-2"></i> Teachers</a>
                        <a class="nav-link" href="#"><i class="fas fa-book me-2"></i> Courses</a>
                        <a class="nav-link" href="#"><i class="fas fa-calendar-alt me-2"></i> Schedule</a>
                        <a class="nav-link" href="#"><i class="fas fa-chart-bar me-2"></i> Reports</a>
                        <a class="nav-link" href="#"><i class="fas fa-cog me-2"></i> Settings</a>
                        <hr class="bg-white">
                        <a class="nav-link"  href="{{route('registerpage')}}"><i class="fas fa-sign-out-alt me-2" ></i> Logout</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->

            @yield('body')
          
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
