<?php
// Class Information Portal - Home Page
$page_title = "Class Overview";
$current_page = "home";
include 'includes/data.php';
include 'includes/header.php';
?>

<main class="container">
    <section class="hero">
        <h1><?php echo $class_info['name']; ?></h1>
        <p class="lead"><?php echo $class_info['description']; ?></p>
        <div class="class-meta">
            <span><strong>Course Code:</strong> <?php echo $class_info['code']; ?></span>
            <span><strong>Instructor:</strong> <?php echo $class_info['instructor']; ?></span>
            <span><strong>Semester:</strong> <?php echo $class_info['semester']; ?></span>
        </div>
    </section>

    <section class="stats">
        <h2>Class Statistics</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo getStudentCount(); ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo getActiveAssignmentsCount(); ?></div>
                <div class="stat-label">Active Assignments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo getClassAverageGPA(); ?></div>
                <div class="stat-label">Average GPA</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $class_info['credits']; ?></div>
                <div class="stat-label">Credit Hours</div>
            </div>
        </div>
    </section>

    <section class="announcements">
        <h2>📢 Recent Announcements</h2>
        <?php foreach (array_slice($announcements, 0, 3) as $announcement): ?>
            <div class="announcement-card">
                <div class="announcement-header">
                    <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
                    <span class="announcement-date"><?php echo date('M j, Y', strtotime($announcement['date'])); ?></span>
                </div>
                <p><?php echo htmlspecialchars($announcement['content']); ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="quick-info">
        <h2>Class Information</h2>
        <div class="info-grid">
            <div class="info-card">
                <h3>📍 Location</h3>
                <p><?php echo $class_info['room']; ?></p>
            </div>
            <div class="info-card">
                <h3>📧 Contact</h3>
                <p><?php echo $class_info['email']; ?></p>
            </div>
            <div class="info-card">
                <h3>⏰ Class Times</h3>
                <p>Mon/Wed/Fri<br>10:00 AM - 11:30 AM</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
