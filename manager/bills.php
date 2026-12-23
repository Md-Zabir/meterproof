<?php require '../includes/app.php'; role('manager');
handle(function(){q("UPDATE bills SET status='paid' WHERE id=?",[(int)post('id')]);return 'Bill marked as paid.';});
top('Monthly bills'); ?>
<div class="table-responsive"><table class="table"><tr><th>Bill<th>Apartment<th>Month<th>Type<th>Units<th>Cost<th>Extra<th>Total<th>Due<th>Status</tr>
<?php foreach(q('SELECT b.*,r.consumption,m.meter_type,u.building_name,u.apartment_number FROM bills b JOIN meter_readings r ON r.id=b.reading_id JOIN meters m ON m.id=r.meter_id JOIN units u ON u.id=m.unit_id ORDER BY billing_period DESC,u.id') as $b){
 echo "<tr><td>#{$b['id']}<td>".e("{$b['building_name']} {$b['apartment_number']}")."<td>{$b['billing_period']}<td>{$b['meter_type']}<td>{$b['consumption']}<td>{$b['consumption_cost']}<td>{$b['additional_charges']}<td><b>{$b['total_amount']}</b><td>{$b['due_date']}<td>".badge($b['status']);
 if($b['status']==='unpaid') echo "<form method='post' class='d-inline'>".csrf()."<input type='hidden' name='id' value='{$b['id']}'><button class='btn btn-sm btn-link'>Mark paid</button></form>"; } ?></table></div>
<?php bottom();
