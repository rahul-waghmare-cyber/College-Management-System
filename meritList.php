<?php include('includes/f.php'); top('Merit List');
$sum=[]; foreach(['hindi','english','maths','science','social_sec'] as $s) for($i=1;$i<=3;$i++) $sum[]="r.$s$i";
$list=rows("select s.roll_no, concat(s.fname,' ',s.lname) name, s.class, ".implode('+',$sum)." total from result r join students s on s.roll_no=r.roll_no order by total desc");
$out=[]; foreach($list as $i=>$r){
  $p=round($r['total']/15,2);
  $g=$p>=75?'Distinction':($p>=60?'First':($p>=45?'Second':($p>=35?'Pass':'Fail')));
  $out[]=[$i+1,$r['roll_no'],$r['name'],$r['class'],$r['total'].'/1500',$p.'%',$g];
}
table(['Rank','Roll No','Name','Class','Total','Percent','Grade'],$out); ?>
</div>
