
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Online Classroom - Student</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #1cc88a;
            --secondary-color: #858796;
            --dark-bg: #0f3460;
            --card-shadow: 0 4px 6px rgba(0,0,0,0.1);
            --hover-shadow: 0 8px 15px rgba(0,0,0,0.15);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fc;
            overflow-x: hidden;
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--dark-bg) 0%, #1a1a2e 100%);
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

        .sidebar-brand span { color: var(--primary-color); }

        .sidebar-user {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), #36b9cc);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            color: #fff;
        }

        .sidebar-user h4 { color: #fff; margin-bottom: 5px; font-size: 1.1rem; }
        .sidebar-user p { color: rgba(255,255,255,0.6); font-size: 0.85rem; margin: 0; }

        .sidebar-nav { padding: 20px 0; }

        .nav-item { margin: 5px 15px; }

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

        .nav-link i { margin-right: 12px; font-size: 1.2rem; width: 25px; text-align: center; }

        .nav-link.dashboard { color: var(--primary-color); }
        .nav-link.profile { color: #9b59b6; }
        .nav-link.assessment { color: #e74a3b; }
        .nav-link.result { color: #f39c12; }
        .nav-link.query { color: #3498db; }
        .nav-link.video { color: #e91e63; }
        .nav-link.live { color: #00bcd4; }
        .nav-link.logout { color: #e74a3b; }
        .nav-link.course { color: #9b59b6; }
        .nav-link.quiz { color: #e91e63; }
        .nav-link.forum { color: #f39c12; }
        .nav-link.report { color: #3498db; }

        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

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

        .topbar-title h2 { color: #2d3748; font-size: 1.5rem; font-weight: 600; margin: 0; }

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
            text-decoration: none;
        }

        .topbar-btn-danger {
            background: #e74a3b;
            color: #fff;
        }

        .topbar-btn-danger:hover { background: #c0392b; }

        .admin-content { padding: 30px; }

        .welcome-section { margin-bottom: 30px; }
        .welcome-section h1 { font-size: 1.8rem; color: #2d3748; margin-bottom: 8px; }
        .welcome-section span { color: var(--primary-color); }
        .welcome-section p { color: var(--secondary-color); margin: 0; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

        .stat-card:hover { transform: translateY(-5px); box-shadow: var(--hover-shadow); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }

        .stat-card.assessment::before { background: #e74a3b; }
        .stat-card.result::before { background: #f39c12; }
        .stat-card.query::before { background: #3498db; }
        .stat-card.video::before { background: #e91e63; }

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

        .stat-card.assessment .stat-icon { background: rgba(231, 74, 59, 0.15); color: #e74a3b; }
        .stat-card.result .stat-icon { background: rgba(243, 156, 18, 0.15); color: #f39c12; }
        .stat-card.query .stat-icon { background: rgba(52, 152, 219, 0.15); color: #3498db; }
        .stat-card.video .stat-icon { background: rgba(233, 30, 99, 0.15); color: #e91e63; }

        .stat-card h3 { font-size: 2rem; color: #2d3748; margin-bottom: 5px; font-weight: 700; }
        .stat-card p { color: var(--secondary-color); font-size: 0.9rem; margin: 0; }

        .section-title {
            color: #2d3748;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i { color: var(--primary-color); }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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

        .action-card:hover .action-icon { transform: scale(1.1); }

        .action-card.profile:hover .action-icon { background: #9b59b6; color: #fff; }
        .action-card.assessment:hover .action-icon { background: #e74a3b; color: #fff; }
        .action-card.result:hover .action-icon { background: #f39c12; color: #fff; }
        .action-card.query:hover .action-icon { background: #3498db; color: #fff; }
        .action-card.video:hover .action-icon { background: #e91e63; color: #fff; }
        .action-card.live:hover .action-icon { background: #00bcd4; color: #fff; }
        .action-card.logout:hover .action-icon { background: #e74a3b; color: #fff; }

        .action-card.profile .action-icon { background: rgba(155, 89, 182, 0.15); color: #9b59b6; }
        .action-card.assessment .action-icon { background: rgba(231, 74, 59, 0.15); color: #e74a3b; }
        .action-card.result .action-icon { background: rgba(243, 156, 18, 0.15); color: #f39c12; }
        .action-card.query .action-icon { background: rgba(52, 152, 219, 0.15); color: #3498db; }
        .action-card.video .action-icon { background: rgba(233, 30, 99, 0.15); color: #e91e63; }
        .action-card.live .action-icon { background: rgba(0, 188, 212, 0.15); color: #00bcd4; }
        .action-card.logout .action-icon { background: rgba(231, 74, 59, 0.15); color: #e74a3b; }
        .action-card.course .action-icon { background: rgba(155, 89, 182, 0.15); color: #9b59b6; }
        .action-card.quiz .action-icon { background: rgba(233, 30, 99, 0.15); color: #e91e63; }
        .action-card.forum .action-icon { background: rgba(243, 156, 18, 0.15); color: #f39c12; }
        .action-card.report .action-icon { background: rgba(52, 152, 219, 0.15); color: #3498db; }
        
        .action-card.course:hover .action-icon { background: #9b59b6; color: #fff; }
        .action-card.quiz:hover .action-icon { background: #e91e63; color: #fff; }
        .action-card.forum:hover .action-icon { background: #f39c12; color: #fff; }
        .action-card.report:hover .action-icon { background: #3498db; color: #fff; }

        .action-card h4 { color: #2d3748; font-size: 1rem; margin: 0 0 8px; }
        .action-card p { color: var(--secondary-color); font-size: 0.85rem; margin: 0; }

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

        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.active { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .mobile-toggle { display: block; }
            .sidebar-overlay.active { display: block; }
            .stats-grid { grid-template-columns: 1fr; }
            .admin-content { padding: 20px; }
        }
    </style>

    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body>
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <h3><i class="fa fa-graduation-cap"></i> Student <span>Portal</span></h3>
        </div>
        
        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="fa fa-user-graduate"></i>
            </div>
            <h4><?php echo isset($userfname) ? $userfname . ' ' . $userlname : 'Student'; ?></h4>
            <p>Online Classroom</p>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="welcomestudent" class="nav-link dashboard active">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="mydetailsstudent.php?myds=<?php echo isset($userid) ? $userid : ''; ?>" class="nav-link profile">
                    <i class="fa fa-user"></i>
                    My Profile
                </a>
            </div>
            <div class="nav-item">
                <a href="takeassessment.php?seno=<?php echo isset($sEno) ? $sEno : ''; ?>" class="nav-link assessment">
                    <i class="fa fa-pencil-alt"></i>
                    Take Assessment
                </a>
            </div>
            <div class="nav-item">
                <a href="viewresult.php?seno=<?php echo isset($sEno) ? $sEno : ''; ?>" class="nav-link result">
                    <i class="fa fa-chart-bar"></i>
                    View Results
                </a>
            </div>
            <div class="nav-item">
                <a href="askquery.php?eid=<?php echo isset($userid) ? $userid : ''; ?>" class="nav-link query">
                    <i class="fa fa-question-circle"></i>
                    Ask Query
                </a>
            </div>
            <div class="nav-item">
                <a href="viewvideos.php?eid=<?php echo isset($userid) ? $userid : ''; ?>" class="nav-link video">
                    <i class="fa fa-video"></i>
                    Videos
                </a>
            </div>
            <div class="nav-item">
                <a href="courseview.php" class="nav-link course">
                    <i class="fa fa-book-open"></i>
                    Course Content
                </a>
            </div>
            <div class="nav-item">
                <a href="quizinterface.php" class="nav-link quiz">
                    <i class="fa fa-brain"></i>
                    Quiz Interface
                </a>
            </div>
            <div class="nav-item">
                <a href="reportview.php" class="nav-link report">
                    <i class="fa fa-chart-pie"></i>
                    Performance Report
                </a>
            </div>
            <div class="nav-item" style="margin-top: 30px;">
                <a href="logoutstudent" class="nav-link logout">
                    <i class="fa fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </nav>
    </aside>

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
                <a href="logoutstudent">
                    <button class="topbar-btn topbar-btn-danger">
                        <i class="fa fa-sign-out-alt"></i>
                        Logout
                    </button>
                </a>
            </div>
        </div>
