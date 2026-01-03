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
        }
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
        }
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            display: block;
            color: #fff;
            text-decoration: none;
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
            border-radius: 8px;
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
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 1.5rem;
        }
        .bento-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s;
        }
        .bento-card:hover {
            border-color: #000;
        }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <aside class="sidebar">
        <a href="index.php" class="sidebar-brand">SKILLPRO</a>
        <ul class="nav-sidebar">
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="admin-dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Overview</a></li>
                <li><a href="admin-courses.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-courses.php' ? 'active' : ''; ?>"><i class="fas fa-book"></i> Courses</a></li>
                <li><a href="admin-users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-users.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="admin-enrollments.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-enrollments.php' ? 'active' : ''; ?>"><i class="fas fa-user-graduate"></i> Enrollments</a></li>
            <?php elseif ($_SESSION['role'] === 'instructor'): ?>
                <li><a href="instructor-dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'instructor-dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-chalkboard-teacher"></i> My Courses</a></li>
                <li><a href="admin-courses.php?action=add"><i class="fas fa-plus-circle"></i> Create Course</a></li>
            <?php else: ?>
                <li><a href="student-dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'student-dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-th-large"></i> My Learning</a></li>
                <li><a href="courses.php"><i class="fas fa-search"></i> Browse Courses</a></li>
            <?php endif; ?>
            <li class="mt-5"><hr style="border-color: rgba(255,255,255,0.1)"></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <header class="top-bar">
            <h4 class="mb-0 fw-bold"><?php echo htmlspecialchars($page_title); ?></h4>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <div style="width: 32px; height: 32px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user text-muted small"></i>
                </div>
            </div>
        </header>
