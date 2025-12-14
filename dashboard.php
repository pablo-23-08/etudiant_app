<?php
require_once 'includes/header.php';

$auth->requireAuth();
$studentManager = new Student();
$students = $studentManager->getAll();
$recentStudents = array_slice($students, 0, 5);
?>
        <div class="dashboard-header">
            <h2><i class="fas fa-tachometer-alt"></i> <?php echo $t('welcome_dashboard'); ?></h2>
            <p>Bonjour <?php echo $_SESSION['username']; ?>, voici un aperçu de votre système.</p>
        </div>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo count($students); ?></h3>
                    <p><?php echo $t('total_students'); ?></p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo date('d/m/Y'); ?></h3>
                    <p>Date du jour</p>
                </div>
            </div>
        </div>
        
        <div class="recent-students">
            <div class="section-header">
                <h3><i class="fas fa-history"></i> <?php echo $t('recent_students'); ?></h3>
                <a href="students.php" class="btn-view-all">
                    <?php echo $t('view_all'); ?> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <?php if (empty($recentStudents)): ?>
                <p class="no-data"><?php echo $t('no_students'); ?></p>
            <?php else: ?>
                <div class="students-grid">
                    <?php foreach ($recentStudents as $student): ?>
                        <div class="student-card">
                            <div class="student-avatar">
                                <?php echo strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1)); ?>
                            </div>
                            <div class="student-info">
                                <h4><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h4>
                                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($student['email']); ?></p>
                                <?php if ($student['phone']): ?>
                                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($student['phone']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="student-actions">
                                <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
<?php require_once 'includes/footer.php'; ?>
