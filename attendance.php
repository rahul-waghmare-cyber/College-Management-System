<?php include('includes/f.php');
mysqli_query($connection,"create table if not exists attendance(roll_no int not null, day date not null, present tinyint not null, primary key(roll_no,day))");
$class=(int)($_REQUEST['class']??0);
$day=$_REQUEST['day']??date('Y-m-d');
if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$day) || $day>date('Y-m-d')) $day=date('Y-m-d');
if(posted() && !empty($_POST['mark'])){
  foreach($_POST['mark'] as $roll=>$p)
    run('insert into attendance values(?,?,?) on duplicate key update present=values(present)','isi',(int)$roll,$day,$p=='1'?1:0);
  header("Location: attendance.php?class=$class&day=$day&saved=1"); exit;
}
top('Attendance'); ?>
<form method="get" class="form-inline mb-3">
<select class="form-control mr-2 mb-2" name="class" required><option value="">Select class</option>
<?php foreach(rows("select distinct class from students where status='Active' order by class") as $c){ ?>
<option value="<?=(int)$c['class']?>" <?=$class==$c['class']?'selected':''?>>Class <?=(int)$c['class']?></option>
<?php } ?></select>
<input class="form-control mr-2 mb-2" type="date" name="day" value="<?=h($day)?>" max="<?=date('Y-m-d')?>">
<button class="btn btn-primary mb-2">Show</button></form>
<?php if(isset($_GET['saved'])) echo '<div class="alert alert-success">Attendance saved.</div>';
if($class){
  $list=rows("select s.roll_no, concat(s.fname,' ',s.lname) name, a.present from students s left join attendance a on a.roll_no=s.roll_no and a.day='$day' where s.class=$class and s.status='Active' order by s.roll_no"); ?>
<form method="post"><?=token()?><input type="hidden" name="class" value="<?=$class?>"><input type="hidden" name="day" value="<?=h($day)?>">
<div class="table-responsive"><table class="table table-sm"><tr><th>Roll</th><th>Name</th><th>Present</th><th>Absent</th></tr>
<?php foreach($list as $s){ $r=(int)$s['roll_no']; $absent=$s['present']==='0'; ?>
<tr><td><?=$r?></td><td><?=h($s['name'])?></td>
<td><input type="radio" name="mark[<?=$r?>]" value="1" <?=$absent?'':'checked'?>></td>
<td><input type="radio" name="mark[<?=$r?>]" value="0" <?=$absent?'checked':''?>></td></tr>
<?php } ?></table></div>
<button class="btn btn-primary">Save Attendance</button></form>
<h4 class="mt-4">Attendance Report</h4>
<?php table(['Roll','Name','Days','Present','Percent'], rows("select s.roll_no, concat(s.fname,' ',s.lname), count(a.day), coalesce(sum(a.present),0), concat(coalesce(round(avg(a.present)*100,1),0),'%') from students s left join attendance a on a.roll_no=s.roll_no where s.class=$class and s.status='Active' group by s.roll_no, s.fname, s.lname order by s.roll_no"));
} ?>
</div>
