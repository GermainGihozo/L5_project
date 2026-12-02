<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>CS-301 Class Portal</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="site-logo">
                    <span class="logo-icon">🎓</span>
                    <div class="logo-text">
                        <h1>CS-301</h1>
                        <p>Web Development with PHP</p>
                    </div>
                </div>
                <nav class="main-nav">
                    <ul>
                        <li><a href="index.php" class="<?php echo ($current_page == 'home') ? 'active' : ''; ?>">Overview</a></li>
                        <li><a href="students.php" class="<?php echo ($current_page == 'students') ? 'active' : ''; ?>">Students</a></li>
                        <li><a href="schedule.php" class="<?php echo ($current_page == 'schedule') ? 'active' : ''; ?>">Schedule</a></li>
                        <li><a href="assignments.php" class="<?php echo ($current_page == 'assignments') ? 'active' : ''; ?>">Assignments</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
