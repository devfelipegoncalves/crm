<?php
// ============================================
// index.php
// ============================================
?>
<?php
require_once 'config/database.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: cliente/meus_chamados.php');
    }
} else {
    header('Location: auth/login.php');
}
exit;
?>