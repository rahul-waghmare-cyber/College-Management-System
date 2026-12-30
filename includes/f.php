<?php
session_start();
if(!isset($_SESSION['email'])){ header('Location: index.php'); exit; }
include(__DIR__.'/connection.php');
if(empty($_SESSION['token'])) $_SESSION['token']=bin2hex(random_bytes(16));
function h($s){ return htmlspecialchars((string)$s); }
function posted(){ return $_SERVER['REQUEST_METHOD']=='POST' && hash_equals($_SESSION['token'],$_POST['token']??''); }
function token(){ return '<input type="hidden" name="token" value="'.$_SESSION['token'].'">'; }
function rows($sql){ global $connection; return mysqli_fetch_all(mysqli_query($connection,$sql),MYSQLI_ASSOC); }
function run($sql,$types,...$v){ global $connection; $s=mysqli_prepare($connection,$sql); mysqli_stmt_bind_param($s,$types,...$v); mysqli_stmt_execute($s); return $s; }
function top($title){ include(__DIR__.'/header.php'); echo '<div class="container my-4"><h4>'.h($title).'</h4>'; }
function table($head,$data){
  echo '<div class="table-responsive"><table class="table table-bordered table-sm"><tr>';
  foreach($head as $x) echo '<th>'.h($x).'</th>';
  echo '</tr>';
  foreach($data as $r){ echo '<tr>'; foreach($r as $x) echo '<td>'.h($x).'</td>'; echo '</tr>'; }
  echo '</table></div>';
}
