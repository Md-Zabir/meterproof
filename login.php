<?php require 'includes/app.php';
handle(function(){
  $u=q('SELECT * FROM users WHERE email=?',[post('email')])->fetch();
  if(!$u||!password_verify($_POST['password']??'',$u['password']))throw new Exception('Wrong email or password.');
  session_regenerate_id(true);$_SESSION['uid']=$u['id'];$_SESSION['role']=$u['role'];
  header("Location: {$u['role']}/dashboard.php");exit;});
top('Log in'); ?>
<form method="post" class="panel narrow"><?= csrf() ?>
<label class="form-label w-100">Email<input class="form-control" type="email" name="email" required></label>
<label class="form-label w-100">Password<input class="form-control" type="password" name="password" required></label>
<button class="btn btn-primary">Log in</button></form>
<?php bottom();
