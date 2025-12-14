<?php
require_once 'includes/header.php';

$auth->requireAuth();
$studentManager = new Student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'birth_date' => $_POST['birth_date'],
        'address' => $_POST['address']
    ];
    
    if ($studentManager->create($data)) {
        $_SESSION['message'] = $t('student_added');
        $_SESSION['message_type'] = 'success';
        header('Location: students.php');
        exit();
    } else {
        $error = "Une erreur s'est produite lors de l'ajout de l'étudiant.";
    }
}
?>
        <div class="page-header">
            <h2><i class="fas fa-user-plus"></i> <?php echo $t('new_student'); ?></h2>
            <a href="students.php" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> <?php echo $t('cancel'); ?>
            </a>
        </div>
        
        <div class="form-container">
            <form method="POST" class="student-form">
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name"><?php echo $t('first_name'); ?> *</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               required 
                               maxlength="50">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name"><?php echo $t('last_name'); ?> *</label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               required 
                               maxlength="50">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email"><?php echo $t('email'); ?> *</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               maxlength="100">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone"><?php echo $t('phone'); ?></label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               maxlength="20">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="birth_date"><?php echo $t('birth_date'); ?></label>
                    <input type="date" 
                           id="birth_date" 
                           name="birth_date">
                </div>
                
                <div class="form-group">
                    <label for="address"><?php echo $t('address'); ?></label>
                    <textarea id="address" 
                              name="address" 
                              rows="3" 
                              maxlength="500"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> <?php echo $t('save'); ?>
                    </button>
                    <a href="students.php" class="btn-secondary">
                        <i class="fas fa-times"></i> <?php echo $t('cancel'); ?>
                    </a>
                </div>
            </form>
        </div>
<?php require_once 'includes/footer.php'; ?>
