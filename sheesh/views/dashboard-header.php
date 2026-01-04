<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard - SKILLPRO'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --sidebar-width: 280px;
        }
        body {
            background-color: #fafafa;
        }
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: #000;
            color: #fff;
            padding: 2rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            display: block;
            color: #fff;
            text-decoration: none;
            letter-spacing: -1px;
        }
        .nav-sidebar {
            list-style: none;
            padding: 0;
        }
        .nav-sidebar li {
            margin-bottom: 0.5rem;
        }
        .nav-sidebar a {
            color: #888;
            text-decoration: none;
            padding: 0.8rem 1.2rem;
            display: flex;
            align-items: center;
            border-radius: 12px;
            transition: all 0.2s;
            font-weight: 500;
        }
        .nav-sidebar a:hover, .nav-sidebar a.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
        }
        .nav-sidebar i {
            width: 24px;
            margin-right: 12px;
        }
        .top-bar {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 1rem 2rem;
            margin: -2rem -2rem 2rem -2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .bento-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 24px;
            padding: 2rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .bento-card:hover {
            border-color: #000;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        @media (max-width: 992px) {
            .sidebar {
                width: 0;
                padding: 0;
                overflow: hidden;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <aside class="sidebar">
        <a href="index.php" class="sidebar-brand">SKILLPRO</a>
        <ul class="nav-sidebar">
            <?php 
            $current_page = basename($_SERVER['PHP_SELF']);
            $role = $_SESSION['role'] ?? 'student';
            
            if ($role === 'admin'): ?>
                <!-- Administrator Navigation -->
                <li><a href="admin-dashboard.php" class="<?php echo $current_page == 'admin-dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-th-large"></i> Overview</a></li>
                <li><a href="admin-courses.php" class="<?php echo ($current_page == 'admin-courses.php') ? 'active' : ''; ?>"><i class="fas fa-book"></i> Courses</a></li>
                <li><a href="admin-users.php" class="<?php echo $current_page == 'admin-users.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="admin-enrollments.php" class="<?php echo $current_page == 'admin-enrollments.php' ? 'active' : ''; ?>"><i class="fas fa-user-graduate"></i> Enrollments</a></li>
                <li><a href="admin-settings.php" class="<?php echo $current_page == 'admin-settings.php' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="admin-reports.php" class="<?php echo $current_page == 'admin-reports.php' ? 'active' : ''; ?>"><i class="fas fa-chart-pie"></i> Reports</a></li>
            <?php elseif ($role === 'instructor'): ?>
                <!-- Instructor Navigation -->
                <li><a href="instructor-dashboard.php" class="<?php echo $current_page == 'instructor-dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-desktop"></i> Dashboard</a></li>
                <li><a href="instructor-courses.php" class="<?php echo ($current_page == 'instructor-courses.php' || $current_page == 'instructor-content.php') ? 'active' : ''; ?>"><i class="fas fa-plus-circle"></i> My Courses</a></li>
                <li><a href="instructor-assignments.php" class="<?php echo $current_page == 'instructor-assignments.php' ? 'active' : ''; ?>"><i class="fas fa-tasks"></i> Assignments</a></li>
                <li><a href="instructor-students.php" class="<?php echo $current_page == 'instructor-students.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> My Students</a></li>
            <?php else: ?>
                <!-- Student Navigation -->
                <li><a href="student-dashboard.php" class="<?php echo ($current_page == 'student-dashboard.php' || $current_page == 'student-course-view.php') ? 'active' : ''; ?>"><i class="fas fa-columns"></i> Dashboard</a></li>
                <li><a href="courses.php" class="<?php echo $current_page == 'courses.php' ? 'active' : ''; ?>"><i class="fas fa-search"></i> Find Courses</a></li>
                <li><a href="student-progress.php" class="<?php echo $current_page == 'student-progress.php' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> My Progress</a></li>
            <?php endif; ?>
            <li class="mt-5"><hr style="border-color: rgba(255,255,255,0.1)"></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <header class="top-bar">
            <h5 class="mb-0 fw-bold"><?php echo htmlspecialchars($page_title); ?></h5>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted fw-medium"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <div style="width: 40px; height: 40px; background: #000; color: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
            </div>
        </header>
