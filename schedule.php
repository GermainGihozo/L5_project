<?php
// Class Information Portal - Schedule Page
$page_title = "Schedule";
$current_page = "schedule";
include 'includes/data.php';
include 'includes/header.php';
?>

<main class="container">
    <section class="page-header">
        <h1>📅 Class Schedule</h1>
        <p class="lead">Weekly schedule for <?php echo $class_info['code']; ?> - <?php echo $class_info['semester']; ?></p>
    </section>

    <section class="schedule-section">
        <div class="schedule-info">
            <div class="info-box">
                <p><strong>Instructor:</strong> <?php echo $class_info['instructor']; ?></p>
                <p><strong>Room:</strong> <?php echo $class_info['room']; ?></p>
                <p><strong>Office Hours:</strong> Tuesday & Thursday, 2:00 PM - 4:00 PM</p>
            </div>
        </div>

        <div class="schedule-grid">
            <?php foreach ($schedule as $class): ?>
                <div class="schedule-card">
                    <div class="schedule-day"><?php echo $class['day']; ?></div>
                    <div class="schedule-details">
                        <div class="schedule-time">
                            <span class="time-icon">🕐</span>
                            <?php echo $class['time']; ?>
                        </div>
                        <div class="schedule-topic">
                            <h3><?php echo htmlspecialchars($class['topic']); ?></h3>
                        </div>
                        <div class="schedule-location">
                            <span class="location-icon">📍</span>
                            <?php echo $class['room']; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="semester-calendar">
        <h2>Important Dates</h2>
        <div class="calendar-grid">
            <div class="calendar-item">
                <div class="calendar-date">
                    <span class="date-day">25</span>
                    <span class="date-month">Mar</span>
                </div>
                <div class="calendar-info">
                    <h3>Midterm Exam</h3>
                    <p>Covers weeks 1-7</p>
                </div>
            </div>
            <div class="calendar-item">
                <div class="calendar-date">
                    <span class="date-day">15</span>
                    <span class="date-month">Apr</span>
                </div>
                <div class="calendar-info">
                    <h3>Project Presentations</h3>
                    <p>Database Integration Project</p>
                </div>
            </div>
            <div class="calendar-item">
                <div class="calendar-date">
                    <span class="date-day">05</span>
                    <span class="date-month">May</span>
                </div>
                <div class="calendar-info">
                    <h3>Final Project Due</h3>
                    <p>Web Application Submission</p>
                </div>
            </div>
            <div class="calendar-item">
                <div class="calendar-date">
                    <span class="date-day">12</span>
                    <span class="date-month">May</span>
                </div>
                <div class="calendar-info">
                    <h3>Final Exam</h3>
                    <p>Comprehensive assessment</p>
                </div>
            </div>
        </div>
    </section>

    <section class="office-hours">
        <h2>Need Help?</h2>
        <div class="help-grid">
            <div class="help-card">
                <h3>👨‍🏫 Office Hours</h3>
                <p>Tuesday & Thursday</p>
                <p>2:00 PM - 4:00 PM</p>
                <p>Office: Building A, Room 310</p>
            </div>
            <div class="help-card">
                <h3>💬 Online Support</h3>
                <p>Email: <?php echo $class_info['email']; ?></p>
                <p>Response time: Within 24 hours</p>
                <p>Class Forum: Available on LMS</p>
            </div>
            <div class="help-card">
                <h3>🤝 Study Groups</h3>
                <p>Peer study sessions</p>
                <p>Wednesdays, 3:00 PM - 5:00 PM</p>
                <p>Library Study Room 4</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
