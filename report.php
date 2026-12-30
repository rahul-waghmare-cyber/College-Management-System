<?php include('includes/f.php'); top('Class-wise Report');
table(['Class','Students','Active','Fee Paid','Fee Pending'], rows("select class, count(*), sum(status='Active'), sum(fee_status=1), sum(fee_status<>1) from students group by class order by class")); ?>
</div>
