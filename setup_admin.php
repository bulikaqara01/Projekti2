<?php
require_once __DIR__ . '/app/functions.php';
$count=(int)db()->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$message='';
if($count===0){
 $hash=password_hash('ChangeMe123!',PASSWORD_DEFAULT);
 db()->prepare("INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)")->execute(['Store Administrator','admin@oldmoney.local',$hash]);
 $message='Admin account created. Email: admin@oldmoney.local · Password: ChangeMe123! Delete this setup_admin.php file now.';
}else{$message='An administrator already exists. Setup is locked.';}
render_header('Administrator setup');
?><section class="section-wrap page-section narrow"><h1 class="page-title">Admin setup</h1><p><?= e($message) ?></p><a class="button button-dark" href="<?= e(url('admin/login.php')) ?>">Go to admin login</a></section><?php render_footer(); ?>
