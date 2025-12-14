<?php
require_once 'includes/header.php';

$auth->requireAuth();
$studentManager = new Student();

// Gérer la recherche
$searchTerm = $_GET['search'] ?? '';
if (!empty($searchTerm)) {
    $students = $studentManager->search($searchTerm);
} else {
    $students = $studentManager->getAll();
}
?>
        <div class="page-header">
            <h2><i class="fas fa-users"></i> <?php echo $t('student_list'); ?></h2>
            <a href="add_student.php" class="btn-primary">
                <i class="fas fa-user-plus"></i> <?php echo $t('add_student'); ?>
            </a>
        </div>
        
        <div class="search-container">
            <form method="GET" class="search-form">
                <div class="search-box">
                    <input type="text" 
                           name="search" 
                           placeholder="<?php echo $t('search'); ?>" 
                           value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <button type="submit" class="btn-search">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
        
        <?php if (empty($students)): ?>
            <div class="no-data">
                <i class="fas fa-user-slash"></i>
                <p><?php echo $t('no_students'); ?></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th><?php echo $t('first_name'); ?></th>
                            <th><?php echo $t('last_name'); ?></th>
                            <th><?php echo $t('email'); ?></th>
                            <th><?php echo $t('phone'); ?></th>
                            <th><?php echo $t('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo $student['id']; ?></td>
                                <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['phone'] ?? '-'); ?></td>
                                <td class="actions">
                                    <a href="edit_student.php?id=<?php echo $student['id']; ?>" 
                                       class="btn-edit" 
                                       title="<?php echo $t('edit'); ?>">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete_student.php?id=<?php echo $student['id']; ?>" 
                                       class="btn-delete" 
                                       title="<?php echo $t('delete'); ?>"
                                       onclick="return confirm('<?php echo $t('confirm_delete'); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
