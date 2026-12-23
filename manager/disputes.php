<?php require '../includes/app.php'; role('manager');
handle(function(){
  $s=post('status');if(!in_array($s,['in review','resolved','rejected']))throw new Exception('Choose a status.');
  q('UPDATE bill_queries SET status=?,manager_response=? WHERE id=?',[$s,need('response',1000),(int)post('id')]);return 'Response sent.';});
top('Billing disputes');
foreach(q('SELECT d.*,u.name,b.billing_period,b.total_amount,r.id reading_id,r.photograph,r.previous_reading,r.current_reading FROM bill_queries d JOIN users u ON u.id=d.resident_id JOIN bills b ON b.id=d.bill_id JOIN meter_readings r ON r.id=b.reading_id ORDER BY d.id DESC') as $d){
 echo "<div class='panel mb-3'><h2>".e($d['name']).", bill #{$d['bill_id']} ({$d['billing_period']}, {$d['total_amount']})</h2>".badge($d['status'])."<p class='mt-2'>".e($d['complaint'])."</p><p>Reading {$d['previous_reading']} to {$d['current_reading']}</p>".photo(['id'=>$d['reading_id'],'photograph'=>$d['photograph']]);
 echo "<form method='post' class='mt-2'>".csrf()."<input type='hidden' name='id' value='{$d['id']}'><textarea class='form-control mb-2' name='response' maxlength='1000' required aria-label='Response'>".e($d['manager_response'])."</textarea><select class='form-select mb-2' name='status'><option>in review</option><option>resolved</option><option>rejected</option></select><button class='btn btn-primary'>Send response</button></form></div>"; }
bottom();
