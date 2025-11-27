<?php
    session_start();
    if(!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin'){
        header("Location: ../Login.php");
        exit();
    }
?>

<!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
            </div>
            <div class="sidebar-brand">R4P Admin</div>
        </div>
        
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="../Admin/AdminIndex.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-chart-simple-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../Admin/AnimalManagement.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-paw-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Animal Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="medicalRecords.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-kit-medical-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Medical Records</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../CrueltyReportingDash.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-triangle-exclamation-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Cruelty Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../Admin/viewDonations.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-hand-holding-dollar-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Donations & Sponsors</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../Admin/userManagement.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-users-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">User Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../Admin/reports.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-chart-pie-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Reports & Analytics</span>
                </a>
            </li>
        </ul>
        
        <button class="toggle-sidebar">
            <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
        </button>
    </div>




   <!-- Main Content -->
    <main class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div class="page-header">
                <span class="header">Add Kennel</span>
            </div>
            
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-avatar"><img src="../../Images/pochita.jpg"></div>
                    <div class="user-details">
                        <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                        <div class="user-role"><?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
                    </div>
                </div>
                <a href = "../../BE/logout.php">
                <button class="logout-btn" onclick = "return confirm('Are you sure you want to logout?');">
                    <img src="../../Images/right-from-bracket-solid-full.svg" alt="exit" class="exit-icon"/>
                </button>
                </a>
            </div>
        </div>