<?php
// Class Information Portal - Assignments Page
$page_title = "Assignments";
$current_page = "assignments";
include 'includes/data.php';
include 'includes/header.php';

// Categorize assignments
$completed = array_filter($assignments, function($a) { return $a['status'] === 'completed'; });
$active = array_filter($assignments, function($a) { return $a['status'] === 'active'; });
$upcoming = array_filter($assignments, function($a) { return $a['status'] === 'upcoming'; });
?>

<main class="container">
    <section class="page-header">
        <h1>📝 Assignments</h1>
        <p class="lead">Track your assignments and deadlines for <?php echo $class_info['code']; ?></p>
        <div class="stats-inline">
            <span class="stat-badge completed-badge"><?php echo count($completed); ?> Completed</span>
            <span class="stat-badge active-badge"><?php echo count($active); ?> Active</span>
            <span class="stat-badge upcoming-badge"><?php echo count($upcoming); ?> Upcoming</span>
        </div>
    </section>

    <?php if (count($active) > 0): ?>
    <section class="assignments-section">
        <h2>🔥 Active Assignments</h2>
        <div class="assignments-list">
            <?php foreach ($active as $assignment): 
                $days_until = floor((strtotime($assignment['due_date']) - time()) / (60 * 60 * 24));
            ?>
                <div class="assignment-card active">
                    <div class="assignment-header">
                        <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                        <span class="assignment-points"><?php echo $assignment['points']; ?> points</span>
                    </div>
                    <p class="assignment-description"><?php echo htmlspecialchars($assignment['description']); ?></p>
                    <div class="assignment-footer">
                        <span class="due-date">
                            📅 Due: <?php echo date('F j, Y', strtotime($assignment['due_date'])); ?>
                            <?php if ($days_until <= 7): ?>
                                <span class="urgent">(<?php echo $days_until; ?> days left)</span>
                            <?php endif; ?>
                        </span>
                        <span class="status-badge status-active">Active</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (count($upcoming) > 0): ?>
    <section class="assignments-section">
        <h2>📅 Upcoming Assignments</h2>
        <div class="assignments-list">
            <?php foreach ($upcoming as $assignment): ?>
                <div class="assignment-card upcoming">
                    <div class="assignment-header">
                        <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                        <span class="assignment-points"><?php echo $assignment['points']; ?> points</span>
                    </div>
                    <p class="assignment-description"><?php echo htmlspecialchars($assignment['description']); ?></p>
                    <div class="assignment-footer">
                        <span class="due-date">
                            📅 Due: <?php echo date('F j, Y', strtotime($assignment['due_date'])); ?>
                        </span>
                        <span class="status-badge status-upcoming">Upcoming</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (count($completed) > 0): ?>
    <section class="assignments-section">
        <h2>✅ Completed Assignments</h2>
        <div class="assignments-list">
            <?php foreach ($completed as $assignment): ?>
                <div class="assignment-card completed">
                    <div class="assignment-header">
                        <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                        <span class="assignment-points"><?php echo $assignment['points']; ?> points</span>
                    </div>
                    <p class="assignment-description"><?php echo htmlspecialchars($assignment['description']); ?></p>
                    <div class="assignment-footer">
                        <span class="due-date">
                            ✓ Submitted: <?php echo date('F j, Y', strtotime($assignment['due_date'])); ?>
                        </span>
                        <span class="status-badge status-completed">Completed</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="grading-info">
        <h2>Grading Breakdown</h2>
        <div class="grading-grid">
            <div class="grading-item">
                <div class="grading-category">Assignments</div>
                <div class="grading-percentage">40%</div>
            </div>
            <div class="grading-item">
                <div class="grading-category">Midterm Exam</div>
                <div class="grading-percentage">25%</div>
            </div>
            <div class="grading-item">
                <div class="grading-category">Final Project</div>
                <div class="grading-percentage">25%</div>
            </div>
            <div class="grading-item">
                <div class="grading-category">Participation</div>
                <div class="grading-percentage">10%</div>
            </div>
        </div>
        <div class="info-box" style="margin-top: 1.5rem;">
            <p><strong>Total Points Available:</strong> <?php echo array_sum(array_column($assignments, 'points')); ?> points from assignments</p>
            <p><strong>Submission Policy:</strong> Late submissions lose 10% per day. No submissions accepted after 3 days past due date.</p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
