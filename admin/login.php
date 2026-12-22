<?php
require_once __DIR__ . '/../app/functions.php';
if(is_admin())redirect('admin/index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$s=db()->prepare("SELECT * FROM admins WHERE email=?");$s->execute([trim($_POST['email']??'')]);$a=$s->fetch();
 if($a && password_verify($_POST['password']??'',$a['password_hash'])){session_regenerate_id(true);$_SESSION[ADMIN_SESSION_KEY]=$a['id'];redirect('admin/index.php');}
 $error='Incorrect email or password.';
}
render_header('Admin login');
?><section class="section-wrap page-section narrow"><p class="eyebrow">PRIVATE AREA</p><h1 class="page-title">Store admin</h1><?php if($error): ?><p class="error-msg"><?= e($error) ?></p><?php endif; ?><form class="track-form" method="post"><?= csrf_field() ?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="button button-dark">Sign in</button></form></section><?php render_footer(); ?>
