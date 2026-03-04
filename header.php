<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
include_once('connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISP TICKETS</title>
    <!-- Material UI Roboto Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <style>
        :root {
            /* Material Design Colors */
            --primary: #1976d2; /* Blue 700 */
            --primary-dark: #115293;
            --secondary: #dc004e; /* Pink A400 */
            --background: #f5f5f5; /* Grey 100 */
            --surface: #ffffff;
            --error: #d32f2f; /* Red 700 */
            --success: #388e3c; /* Green 700 */
            --text-primary: rgba(0, 0, 0, 0.87);
            --text-secondary: rgba(0, 0, 0, 0.60);
            --sidebar-width: 250px;
            --header-height: 64px;
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background-color: var(--background);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar Styles --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--surface);
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 1.25rem;
            font-weight: 500;
            color: var(--primary);
            border-bottom: 1px solid rgba(0,0,0,0.12);
        }

        .sidebar-nav {
            flex: 1;
            padding-top: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text-primary);
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .nav-item:hover {
            background-color: rgba(0, 0, 0, 0.04);
        }
        
        .nav-item.active {
            background-color: rgba(25, 118, 210, 0.08); /* Primary color with low opacity */
            color: var(--primary);
            font-weight: 500;
        }

        .nav-item .material-icons {
            margin-right: 32px;
            color: var(--text-secondary);
        }
        
        .nav-item.active .material-icons {
            color: var(--primary);
        }

        /* --- Main Content Area --- */
        .main-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- Top Header Styles --- */
        .top-header {
            height: var(--header-height);
            background-color: var(--primary);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 24px;
            box-shadow: 0 2px 4px -1px rgba(0,0,0,0.2), 0 4px 5px 0 rgba(0,0,0,0.14), 0 1px 10px 0 rgba(0,0,0,0.12);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .top-header h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 500;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-logout {
            background-color: transparent;
            color: white;
            border: 1px solid rgba(255,255,255,0.5);
            padding: 6px 16px;
            border-radius: 4px;
            text-transform: uppercase;
            font-weight: 500;
            font-family: 'Roboto', sans-serif;
            text-decoration: none;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-logout:hover {
            background-color: rgba(255,255,255,0.1);
        }

        /* --- Content Container --- */
        .content-container {
            flex: 1;
            padding: 24px;
        }
        
        /* Material UI Paper Card */
        .paper {
            background: var(--surface);
            border-radius: 4px;
            box-shadow: 0px 2px 1px -1px rgba(0,0,0,0.2), 0px 1px 1px 0px rgba(0,0,0,0.14), 0px 1px 3px 0px rgba(0,0,0,0.12);
            padding: 24px;
            margin-bottom: 24px;
        }

        /* Shared Buttons */
        .md-btn {
            padding: 6px 16px;
            border-radius: 4px;
            font-weight: 500;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            box-shadow: 0px 3px 1px -2px rgba(0,0,0,0.2), 0px 2px 2px 0px rgba(0,0,0,0.14), 0px 1px 5px 0px rgba(0,0,0,0.12);
            transition: box-shadow 0.2s, background-color 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: inherit;
        }
        
        .md-btn:hover {
            box-shadow: 0px 2px 4px -1px rgba(0,0,0,0.2), 0px 4px 5px 0px rgba(0,0,0,0.14), 0px 1px 10px 0px rgba(0,0,0,0.12);
        }

        .md-btn-primary { background-color: var(--primary); color: white; }
        .md-btn-primary:hover { background-color: var(--primary-dark); }
        
        .md-btn-success { background-color: var(--success); color: white; }
        .md-btn-error { background-color: var(--error); color: white; }
        .md-btn-text { 
            background: transparent; color: var(--primary); box-shadow: none; 
        }
        .md-btn-text:hover { background-color: rgba(25, 118, 210, 0.04); box-shadow: none;}

        /* Shared Forms */
        .md-input-group {
            margin-bottom: 16px;
            display: flex;
            align-items: center;
        }
        .md-input-group label {
            width: 140px;
            flex-shrink: 0;
            display: block;
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0px;
            padding-right: 16px;
            box-sizing: border-box;
            font-weight: 500;
        }
        .md-input {
            width: 100%;
            padding: 10px 12px;
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            border: 1px solid rgba(0, 0, 0, 0.23);
            border-radius: 4px;
            box-sizing: border-box;
            background: transparent;
        }
        .md-input:focus {
            outline: none;
            border-color: var(--primary);
            border-width: 2px;
            padding: 9px 11px; /* adjust padding for thicker border */
        }
        
        /* Shared Table */
        .md-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 16px; 
            background: var(--surface);
            box-shadow: 0px 2px 1px -1px rgba(0,0,0,0.2), 0px 1px 1px 0px rgba(0,0,0,0.14), 0px 1px 3px 0px rgba(0,0,0,0.12);
            border-radius: 4px;
            overflow: hidden;
        }
        .md-table th { 
            text-align: left; 
            padding: 16px; 
            border-bottom: 1px solid rgba(224, 224, 224, 1);
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.875rem;
        }
        .md-table td { 
            padding: 16px; 
            border-bottom: 1px solid rgba(224, 224, 224, 1);
            color: var(--text-primary);
            font-size: 0.875rem;
        }
        .md-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.04);
        }

        /* Status colors */
        .text-success { color: var(--success); }
        .text-error { color: var(--error); }

        @media print {
            .sidebar, .top-header { display: none !important; }
            .main-wrapper { margin-left: 0 !important; }
            .content-container { padding: 0 !important; }
            .md-table { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="material-icons" style="margin-right: 10px; color: var(--primary);">confirmation_number</span>
            ISP Tickets
        </div>
        <div class="sidebar-nav">
            <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
            
            <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <span class="material-icons">dashboard</span>
                Dashboard
            </a>

            <?php if($_SESSION['role'] === 'admin'): ?>
            <a href="classes.php" class="nav-item <?php echo ($current_page == 'classes.php' || $current_page == 'class.php') ? 'active' : ''; ?>">
                <span class="material-icons">class</span>
                Manage Classes
            </a>

            <a href="destinations.php" class="nav-item <?php echo ($current_page == 'destinations.php' || $current_page == 'add_destination.php' || $current_page == 'edit_destination.php') ? 'active' : ''; ?>">
                <span class="material-icons">location_on</span>
                Manage Destinations
            </a>
            
            <a href="students.php" class="nav-item <?php echo ($current_page == 'students.php') ? 'active' : ''; ?>">
                <span class="material-icons">people</span>
                Manage Students
            </a>
            <?php endif; ?>

            <a href="payments_list.php" class="nav-item <?php echo (strpos($current_page, 'payment') !== false) ? 'active' : ''; ?>">
                <span class="material-icons">payments</span>
                Payments
            </a>

            <?php if($_SESSION['role'] === 'admin'): ?>
            <a href="report.php" class="nav-item <?php echo ($current_page == 'report.php') ? 'active' : ''; ?>">
                <span class="material-icons">assessment</span>
                Reports
            </a>

            <a href="settings.php" class="nav-item <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
                <span class="material-icons">settings</span>
                Settings
            </a>

            <a href="users.php" class="nav-item <?php echo ($current_page == 'users.php' || $current_page == 'adduser.php') ? 'active' : ''; ?>">
                <span class="material-icons">admin_panel_settings</span>
                Manage Users
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        
        <!-- Top Header -->
        <header class="top-header">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
            <div class="user-info">
                <a href="logout.php" class="btn-logout">
                    <span class="material-icons" style="font-size: 18px;">logout</span>
                    Logout
                </a>
            </div>
        </header>

        <!-- Page Content Starts Here -->
        <div class="content-container">
