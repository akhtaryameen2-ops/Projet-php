<?php
$sessionPath = session_save_path();

if (empty($sessionPath)) {
    $sessionPath = sys_get_temp_dir();
}

$files = glob($sessionPath . '/sess_*');
foreach ($files as $file) {
    if (is_file($file)) {
        unlink($file);
    }
}
?>
<!-- c. Une page Reset Sessions avec comme titre RESET qui servira d’arrêter toutes les sessions. -->
