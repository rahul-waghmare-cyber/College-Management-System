<?php include('includes/f.php');
mysqli_query($connection,"create table if not exists notices(id int auto_increment primary key, message varchar(500) not null, created timestamp default current_timestamp)");
if(posted()){
  if(!empty($_POST['delete'])) run('delete from notices where id=?','i',$_POST['delete']);
  elseif(trim($_POST['message']??'')!=='') run('insert into notices(message) values(?)','s',trim($_POST['message']));
  header('Location: notices.php'); exit;
}
top('Notice Board'); ?>
<form method="post" class="mb-3"><?=token()?><textarea class="form-control mb-2" name="message" maxlength="500" placeholder="Write a notice" required></textarea><button class="btn btn-primary">Add Notice</button></form>
<?php foreach(rows('select * from notices order by id desc') as $n){ ?>
<div class="alert alert-info"><?=h($n['message'])?><br><small><?=h($n['created'])?></small>
<form method="post" class="d-inline float-right"><?=token()?><button class="btn btn-sm btn-danger" name="delete" value="<?=(int)$n['id']?>">Delete</button></form></div>
<?php } ?>
</div>
