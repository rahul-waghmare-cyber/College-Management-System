<?php include('includes/f.php'); top('Student ID Card'); ?>
<form method="get" class="form-inline mb-3 d-print-none"><input class="form-control mr-2" type="number" name="roll" placeholder="Roll No" required><button class="btn btn-primary">Show</button></form>
<?php if(isset($_GET['roll'])){
  $roll=(int)$_GET['roll']; $r=rows("select * from students where roll_no=$roll");
  if(!$r) echo '<p>Student not found.</p>';
  else { $s=$r[0]; ?>
<div class="card border-primary" style="max-width:340px">
  <div class="card-header bg-primary text-white text-center">Shri D.D. Vispute College of Science, Commerce &amp; Management</div>
  <div class="card-body">
    <h5><?=h($s['fname'].' '.$s['lname'])?></h5>
    Roll No: <?=h($s['roll_no'])?><br>Class: <?=h($s['class'])?><br>DOB: <?=h($s['dob'])?><br>Mobile: <?=h($s['mobile'])?><br>Address: <?=h($s['address'])?>
  </div>
</div>
<p class="mt-2 d-print-none">Print: browser menu &rarr; Share / Print</p>
<?php }} ?>
</div>
