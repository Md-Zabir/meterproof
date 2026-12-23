<?php require '../includes/app.php'; role('manager'); top('Manager dashboard');
$c=fn($s)=>q($s)->fetchColumn();
stats(['Apartments'=>$c('SELECT COUNT(*) FROM units'),'Pending readings'=>$c("SELECT COUNT(*) FROM meter_readings WHERE approval_status='pending'"),'Unpaid total'=>number_format((float)$c("SELECT COALESCE(SUM(total_amount),0) FROM bills WHERE status='unpaid'"),2),'Open disputes'=>$c("SELECT COUNT(*) FROM bill_queries WHERE status IN('open','in review')")]);
echo "<div class='row g-3'>";chart('electricity');chart('water');echo "</div>"; bottom();
