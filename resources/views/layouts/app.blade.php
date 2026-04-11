<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Asset System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { overflow-x: hidden; }
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #495057;
        }
.dropdown-menu {
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

    .table-small {
        font-size: 13px;
    }

    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-2 sidebar">
            <h4 class="p-3">Asset</h4>

            <a href="/dashboard">Dashboard</a>
            <a href="/import">นำเข้าข้อมูล</a>
            <a href="/assets">ทะเบียนสินทรัพย์</a>
            <a href="/reports/maintenance">รายการบำรุงรักษา</a>
            <a href="/reports/submit">ส่งรายงานบำรุงรักษา</a>
            <a href="/logout">ออกจากระบบ</a>
        </div>

        <!-- Content -->
        <div class="col-10">

          <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-3">
    <div class="container-fluid">

        <span class="navbar-brand fw-bold">
            Asset System
        </span>

        <div class="ms-auto">

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center"
                        type="button"
                        data-bs-toggle="dropdown">

                    <!-- Avatar -->
                   <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
     style="width:35px;height:35px;font-weight:bold;">
    {{ mb_substr(session('user.name') ?? 'U', 0, 1, 'UTF-8') }}
</div>
 <!-- Name -->
                    {{ session('user.name') }}
                </button>

                <!-- PANEL -->
                <ul class="dropdown-menu dropdown-menu-end p-3" style="min-width: 300px;">

                    <li>
                        <h6 class="mb-1">
                            {{ session('user.name') }} {{ session('user.surname') }}
                        </h6>
                        <small class="text-muted">
                            {{ session('user.Position') }}
                        </small>
                    </li>

                    <hr>

                    <li><small>{{ session('user.jobname') }}</small></li>
                    <li><small>{{ session('user.div_name') }}</small></li>
                    <li><small>{{ session('user.dep_name') }}</small></li>

                    <hr>

                    <li>
                        <a href="/logout" class="btn btn-danger w-100">
                            Logout
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </div>
</nav>
            <!-- Main Content -->
            <div class="p-3">
                @yield('content')
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
