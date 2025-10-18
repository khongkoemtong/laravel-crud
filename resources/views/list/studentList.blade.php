@extends('main')

@section('body')
<style>
    body {
        background-color: #f8f9fa;
    }
    
    .stat-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .recent-activity {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .student-card {
        background: white;
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 15px;
        transition: transform 0.2s;
    }
    .student-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .student-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 20px;
    }
    .info-badge {
        background-color: #f8f9fa;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 14px;
        margin: 5px;
        display: inline-block;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .icon-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .icon-green { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .icon-orange { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .icon-red { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .action-btn {
        border: none;
        background: none;
        color: #6c757d;
        padding: 5px 10px;
        cursor: pointer;
        transition: color 0.2s;
    }
    .action-btn:hover {
        color: #667eea;
    }
</style>

<div class="col-md-10 p-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Student Management</h2>
            <p class="text-muted mb-0">Manage and view all student information</p>
        </div>
        <div>
            <button class="btn btn-outline-secondary me-2">
                <i class="fas fa-filter"></i> Filter
            </button>
            <button class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Add Student
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- same stat cards as before -->
    </div>

    <!-- Student List -->
    <div class="recent-activity">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Student List</h5>
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input id="searchInput" type="text" class="form-control" placeholder="Search students...">
            </div>
        </div>

        <!-- Student Cards -->
        <div id="studentList">
            @forEach ($students as $showstudent)
            <div class="student-card">
                <div class="card-body">
                  

                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="student-avatar me-3">JS</div>
                                <div>
                                    <h6 class="mb-0 student-name">{{$showstudent->name}}</h6>
                                    <small class="text-muted">Student ID: {{$showstudent->id}}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <span class="info-badge"><i class="fas fa-birthday-cake"></i> Age: {{$showstudent->age}}</span>
                            <span class="info-badge"><i class="fas fa-venus-mars"></i> {{$showstudent->gender}}</span>
                            <span class="info-badge"><i class="fas fa-phone"></i> {{$showstudent->phone}}</span>
                        </div>
                        <div class="col-md-2 text-end">
                            <button class="action-btn"><i class="fas fa-eye"></i></button>
                            <button class="action-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn"><i class="fas fa-trash"></i></button>
                        </div>

                    
                    </div>
                      
                </div>
            </div>
             @endforEach

            <!-- (Repeat student cards as before for Emily, Michael, etc.) -->
        </div>
    </div>
</div>

<!-- JavaScript Search Filter -->
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let students = document.querySelectorAll('#studentList .student-card');

        students.forEach(card => {
            let name = card.querySelector('.student-name').textContent.toLowerCase();
            if (name.includes(searchValue)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endsection
