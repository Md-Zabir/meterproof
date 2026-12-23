<?php require '../includes/app.php'; role('manager');
function save_photo(){
  $f=$_FILES['photo']??null;
  if(!$f||$f['error']!==UPLOAD_ERR_OK)throw new Exception('Upload a meter photograph (max 2 MB).');
  if($f['size']>2*1024*1024)throw new Exception('Photograph is larger than 2 MB.');
  $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $ok=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
  if(($ok[$ext]??'')!==$mime||!getimagesize($f['tmp_name']))throw new Exception('Only real JPG, PNG or WEBP images are allowed.');
  $name=bin2hex(random_bytes(16)).".$ext";
  if(!move_uploaded_file($f['tmp_name'],__DIR__."/../uploads/$name"))throw new Exception('Could not save the photograph.');
  return $name;}
handle(function(){global $pdo;
  $a=post('action');$id=(int)post('id');
  if($a==='add'){
    $cur=num('current_reading');$date=post('reading_date');
    $d=DateTime::createFromFormat('Y-m-d',$date);
    if(!$d||$d->format('Y-m-d')!==$date||$date>date('Y-m-d'))throw new Exception('Enter a valid date, not in the future.');
    $pdo->beginTransaction();
    $m=q('SELECT * FROM meters WHERE id=? FOR UPDATE',[(int)post('meter_id')])->fetch();
    if(!$m)throw new Exception('Unknown meter.');
    $last=q("SELECT * FROM meter_readings WHERE meter_id=? AND approval_status<>'rejected' ORDER BY reading_date DESC,id DESC LIMIT 1",[$m['id']])->fetch();
    if($last&&$last['approval_status']==='pending')throw new Exception('Review the pending reading for this meter first.');
    if($last&&substr($date,0,7)<=substr($last['reading_date'],0,7))throw new Exception('Date must be in a later month than the last reading.');
    $prev=(float)($last['current_reading']??$m['initial_reading']);
    if($cur<$prev)throw new Exception("Current reading cannot be lower than the previous reading ($prev).");
    q('INSERT INTO meter_readings(meter_id,previous_reading,current_reading,consumption,reading_date,photograph) VALUES(?,?,?,?,?,?)',[$m['id'],$prev,$cur,round($cur-$prev,2),$date,save_photo()]);
    $pdo->commit();return 'Reading saved. Review and approve it below.';}
  if($a==='approve'||$a==='reject'){
    q("UPDATE meter_readings SET approval_status=? WHERE id=? AND approval_status='pending'",[$a==='approve'?'approved':'rejected',$id]);return 'Reading reviewed.';}
  if($a==='bill'){
    $r=q("SELECT r.*,m.price_per_unit FROM meter_readings r JOIN meters m ON m.id=r.meter_id WHERE r.id=? AND r.approval_status='approved'",[$id])->fetch();
    if(!$r)throw new Exception('Only approved readings can be billed.');
    $extra=num('extra');$due=post('due_date');
    if(!preg_match('/^\d{4}-\d\d-\d\d$/',$due)||!strtotime($due)||$due<$r['reading_date'])throw new Exception('Due date must be on or after the reading date.');
    $cost=round($r['consumption']*$r['price_per_unit'],2);
    q('INSERT INTO bills(reading_id,billing_period,consumption_cost,additional_charges,total_amount,due_date) VALUES(?,?,?,?,?,?)',[$id,substr($r['reading_date'],0,7),$cost,$extra,$cost+$extra,$due]);return 'Bill generated.';}
});
$sel="SELECT m.id,m.meter_type,m.meter_number,u.building_name,u.apartment_number FROM meters m JOIN units u ON u.id=m.unit_id ORDER BY u.id";
top('Meter readings'); ?>
<form method="post" enctype="multipart/form-data" class="panel mb-4"><?= csrf() ?><div class="row g-2">
<label class="col-md-4">Meter<select class="form-select" name="meter_id"><?php foreach(q($sel) as $m) echo "<option value='{$m['id']}'>".e("{$m['building_name']} {$m['apartment_number']}, {$m['meter_type']} {$m['meter_number']}")."</option>"; ?></select></label>
<label class="col-md-2">Current reading<input class="form-control" type="number" step="0.01" min="0" name="current_reading" required></label>
<label class="col-md-2">Date<input class="form-control" type="date" name="reading_date" value="<?= date('Y-m-d') ?>" required></label>
<label class="col-md-4">Photograph (max 2 MB)<input class="form-control" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" required></label></div>
<button class="btn btn-primary mt-3" name="action" value="add">Save reading</button></form>
<div class="row g-3"><?php
$rows=q("SELECT r.*,m.meter_type,m.meter_number,u.building_name,u.apartment_number,b.id bill_id FROM meter_readings r JOIN meters m ON m.id=r.meter_id JOIN units u ON u.id=m.unit_id LEFT JOIN bills b ON b.reading_id=r.id ORDER BY (r.approval_status='pending') DESC,(r.approval_status='approved' AND b.id IS NULL) DESC,r.reading_date DESC,r.id DESC LIMIT 60");
foreach($rows as $r){ $h=csrf()."<input type='hidden' name='id' value='{$r['id']}'>";
 echo "<div class='col-md-6 col-lg-4'><div class='panel'>".photo($r)."<h2>".e("{$r['building_name']} {$r['apartment_number']}")."</h2><p>".ucfirst($r['meter_type'])." ".e($r['meter_number']).", {$r['reading_date']}<br>{$r['previous_reading']} to {$r['current_reading']} = <b>{$r['consumption']} units</b></p>".badge($r['approval_status']);
 if($r['approval_status']==='pending') echo "<form method='post' class='mt-2'>$h<button class='btn btn-success' name='action' value='approve'>Approve</button> <button class='btn btn-outline-danger' name='action' value='reject'>Reject</button></form>";
 elseif($r['bill_id']) echo " <span class='badge text-bg-secondary'>Billed</span>";
 elseif($r['approval_status']==='approved') echo "<form method='post' class='mt-2'>$h<label class='w-100'>Additional charges<input class='form-control' type='number' step='0.01' min='0' name='extra' value='0'></label><label class='w-100'>Due date<input class='form-control' type='date' name='due_date' value='".date('Y-m-d',strtotime('+15 days'))."'></label><button class='btn btn-primary mt-2' name='action' value='bill'>Generate bill</button></form>";
 echo "</div></div>"; } ?></div>
<?php bottom();
