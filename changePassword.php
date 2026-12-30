<?php include('includes/f.php');
$msg='';
if(posted()){
  $s=run('select id from admin where email=? and password=?','ss',$_SESSION['email'],$_POST['old']);
  $a=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
  if(!$a) $msg='Current password is wrong.';
  elseif(strlen($_POST['new'])<8) $msg='New password needs at least 8 characters.';
  else { run('update admin set password=? where id=?','si',$_POST['new'],$a['id']); $msg='Password changed.'; }
}
top('Change Password'); ?>
<p><?=h($msg)?></p>
<form method="post" style="max-width:340px"><?=token()?>
<input class="form-control mb-2" type="password" name="old" placeholder="Current password" required>
<input class="form-control mb-2" type="password" name="new" placeholder="New password" minlength="8" required>
<button class="btn btn-primary">Change</button></form>
</div>
