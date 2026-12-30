<?php include('includes/f.php');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="students.csv"');
$o=fopen('php://output','w');
$cols=['roll_no','fname','lname','father_name','mother_name','dob','gender','category','mobile','class','address','status','fee_status'];
fputcsv($o,$cols,',','"','');
foreach(rows('select '.implode(',',$cols).' from students order by roll_no') as $r){
  $r=array_map(function($v){ return preg_match('/^[=+\-@]/',(string)$v)?"'".$v:$v; },$r);
  fputcsv($o,$r,',','"','');
}
