
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Online Classroom - Admin</title>

    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/modern-business.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --danger-color: #e74a3b;
            --warning-color: #f6c23e;
            --info-color: #36b9cc;
            --dark-bg: #1a1a2e;
            --card-shadow: 0 4px 6px rgba(0,0,0,0.1);
            --hover-shadow: 0 8px 15px rgba(0,0,0,0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fc;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--dark-bg) 0%, #16213e 100%);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h3 {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            letter-spacing: 1px;
        }

        .sidebar-brand span {
            color: var(--primary-color);
        }

        .sidebar-user {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            color: #fff;
        }

        .sidebar-user h4 {
            color: #fff;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .sidebar-user p {
            color: var(--secondary-color);
            font-size: 0.85rem;
            margin: 0;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-item {
            margin: 5px 15px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
            transform: translateX(5px);
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 25px;
            text-align: center;
        }

        .nav-link.dashboard { color: var(--primary-color); }
        .nav-link.students { color: var(--success-color); }
        .nav-link.faculty { color: var(--warning-color); }
        .nav-link.guest { color: var(--info-color); }
        .nav-link.logout { color: var(--danger-color); }

        /* Main Content */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Top Bar */
        .admin-topbar {
            background: #fff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title h2 {
            color: #2d3748;
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-btn-outline {
            background: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }

        .topbar-btn-outline:hover {
            background: var(--primary-color);
            color: #fff;
        }

        .topbar-btn-danger {
            background: var(--danger-color);
            color: #fff;
        }

        .topbar-btn-danger:hover {
            background: #c0392b;
        }

        /* Content Area */
        .admin-content {
            padding: 30px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }

        .stat-card.students::before { background: var(--success-color); }
        .stat-card.faculty::before { background: var(--warning-color); }
        .stat-card.guest::before { background: var(--info-color); }
        .stat-card.revenue::before { background: var(--primary-color); }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .stat-card.students .stat-icon { background: rgba(28, 200, 138, 0.15); color: var(--success-color); }
        .stat-card.faculty .stat-icon { background: rgba(246, 194, 62, 0.15); color: var(--warning-color); }
        .stat-card.guest .stat-icon { background: rgba(54, 185, 204, 0.15); color: var(--info-color); }
        .stat-card.revenue .stat-icon { background: rgba(78, 115, 223, 0.15); color: var(--primary-color); }

        .stat-card h3 {
            font-size: 2rem;
            color: #2d3748;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .stat-card p {
            color: var(--secondary-color);
            font-size: 0.9rem;
            margin: 0;
        }

        .stat-trend {
            display: inline-flex;
            align-items: center;
            font-size: 0.8rem;
            margin-top: 10px;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .stat-trend.up {
            background: rgba(28, 200, 138, 0.15);
            color: var(--success-color);
        }

        .stat-trend.down {
            background: rgba(231, 76, 60, 0.15);
            color: var(--danger-color);
        }

        /* Quick Actions */
        .section-title {
            color: #2d3748;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary-color);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
            text-decoration: none;
        }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 15px;
            transition: all 0.3s ease;
        }

        .action-card:hover .action-icon {
            transform: scale(1.1);
        }

        .action-card.students:hover .action-icon { background: var(--success-color); color: #fff; }
        .action-card.faculty:hover .action-icon { background: var(--warning-color); color: #fff; }
        .action-card.guest:hover .action-icon { background: var(--info-color); color: #fff; }
        .action-card.logout:hover .action-icon { background: var(--danger-color); color: #fff; }

        .action-card.students .action-icon { background: rgba(28, 200, 138, 0.15); color: var(--success-color); }
        .action-card.faculty .action-icon { background: rgba(246, 194, 62, 0.15); color: var(--warning-color); }
        .action-card.guest .action-icon { background: rgba(54, 185, 204, 0.15); color: var(--info-color); }
        .action-card.logout .action-icon { background: rgba(231, 74, 59, 0.15); color: var(--danger-color); }

        .action-card h4 {
            color: #2d3748;
            font-size: 1rem;
            margin: 0 0 8px;
        }

        .action-card p {
            color: var(--secondary-color);
            font-size: 0.85rem;
            margin: 0;
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            background: var(--primary-color);
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.active {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .admin-content {
                padding: 20px;
            }
        }
    </style>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <h3><i class="fa fa-graduation-cap"></i> <span>Admin</span> Panel</h3>
        </div>
        
        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="fa fa-user-shield"></i>
            </div>
            <h4>Administrator</h4>
            <p>System Manager</p>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="welcomeadmin" class="nav-link dashboard active">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="studentdetails" class="nav-link students">
                    <i class="fa fa-user-graduate"></i>
                    Student Details
                </a>
            </div>
            <div class="nav-item">
                <a href="facultydetails" class="nav-link faculty">
                    <i class="fa fa-chalkboard-teacher"></i>
                    Faculty Details
                </a>
            </div>
            <div class="nav-item">
                <a href="guestdetails" class="nav-link guest">
                    <i class="fa fa-user-friends"></i>
                    Guest Details
                </a>
            </div>
            <div class="nav-item" style="margin-top: 30px;">
                <a href="logoutadmin" class="nav-link logout">
                    <i class="fa fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <div class="admin-topbar">
            <div style="display: flex; align-items: center; gap: 15px;">
                <button class="mobile-toggle" onclick="toggleSidebar()">
                    <i class="fa fa-bars"></i>
                </button>
                <div class="topbar-title">
                    <h2>Dashboard</h2>
                </div>
            </div>
            <div class="topbar-actions">
                <a href="logoutadmin">
                    <button class="topbar-btn topbar-btn-danger">
                        <i class="fa fa-sign-out-alt"></i>
                        Logout
                    </button>
                </a>
            </div>
        </div>
