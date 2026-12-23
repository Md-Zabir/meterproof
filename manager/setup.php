<?php require '../includes/app.php'; role('manager');
function resident_id(){$r=(int)post('resident_id');if(!$r)return null;if(!q("SELECT 1 FROM users WHERE id=? AND role='resident'",[$r])->fetch())throw new Exception('Unknown resident.');return $r;}
handle(function(){
  $a=post('action');$id=(int)post('id');
  if($a==='resident'){
    $email=need('email',120);if(!filter_var($email,FILTER_VALIDATE_EMAIL))throw new Exception('Invalid email.');
    if(strlen($_POST['password']??'')<8)throw new Exception('Password needs 8+ characters.');
    q("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'resident')",[need('name'),$email,password_hash($_POST['password'],PASSWORD_DEFAULT)]);return 'Resident added.';}
  if($a==='unit'){q('INSERT INTO units(building_name,apartment_number,resident_id) VALUES(?,?,?)',[need('building_name'),need('apartment_number',20),resident_id()]);return 'Apartment added.';}
  if($a==='unit_edit'){q('UPDATE units SET building_name=?,apartment_number=?,resident_id=? WHERE id=?',[need('building_name'),need('apartment_number',20),resident_id(),$id]);return 'Apartment updated.';}
  if($a==='unit_delete'){q('DELETE FROM units WHERE id=?',[$id]);return 'Apartment deleted.';}
  if($a==='meter'){$t=post('meter_type');if(!in_array($t,['electricity','water']))throw new Exception('Choose a meter type.');
    q('INSERT INTO meters(unit_id,meter_type,meter_number,price_per_unit,initial_reading) VALUES(?,?,?,?,?)',[(int)post('unit_id'),$t,need('meter_number',40),num('price'),num('initial')]);return 'Meter added.';}
  if($a==='price'){q('UPDATE meters SET price_per_unit=? WHERE id=?',[num('price'),$id]);return 'Price updated.';}
});
$res=q("SELECT id,name FROM users WHERE role='resident' ORDER BY name")->fetchAll();
$units=q('SELECT * FROM units ORDER BY building_name,apartment_number')->fetchAll();
function options($res,$sel=0){$h='<option value="">Vacant</option>';foreach($res as $r)$h.="<option value='{$r['id']}'".($r['id']==$sel?' selected':'').">".e($r['name'])."</option>";return $h;}
function field($n,$l,$t='text'){echo "<input class='form-control mb-2' type='$t' name='$n' placeholder='$l' aria-label='$l' required".($t==='number'?" step='0.01' min='0'":'').">";}
top('Apartments, residents and meters'); ?>
<div class="row g-3 mb-4">
<div class="col-md-4"><form method="post" class="panel"><h2>Add resident</h2><?= csrf() ?><?php field('name','Full name');field('email','Email','email');field('password','Password (8+ characters)','password'); ?><button class="btn btn-primary" name="action" value="resident">Add resident</button></form></div>
<div class="col-md-4"><form method="post" class="panel"><h2>Add apartment</h2><?= csrf() ?><?php field('building_name','Building name');field('apartment_number','Apartment number'); ?><select class="form-select mb-2" name="resident_id"><?= options($res) ?></select><button class="btn btn-primary" name="action" value="unit">Add apartment</button></form></div>
<div class="col-md-4"><form method="post" class="panel"><h2>Add meter</h2><?= csrf() ?><select class="form-select mb-2" name="unit_id" required><?php foreach($units as $u) echo "<option value='{$u['id']}'>".e($u['building_name'].' '.$u['apartment_number'])."</option>"; ?></select><select class="form-select mb-2" name="meter_type"><option>electricity</option><option>water</option></select><?php field('meter_number','Meter number');field('price','Price per unit','number');field('initial','Starting reading','number'); ?><button class="btn btn-primary" name="action" value="meter">Add meter</button></form></div></div>
<h2>Apartments</h2>
<?php foreach($units as $u): ?><form method="post" class="row g-2 mb-2"><?= csrf() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
<div class="col-md-3"><input class="form-control" name="building_name" value="<?= e($u['building_name']) ?>"></div><div class="col-md-2"><input class="form-control" name="apartment_number" value="<?= e($u['apartment_number']) ?>"></div><div class="col-md-4"><select class="form-select" name="resident_id"><?= options($res,$u['resident_id']) ?></select></div>
<div class="col-md-3"><button class="btn btn-outline-primary" name="action" value="unit_edit">Save</button> <button class="btn btn-outline-danger" name="action" value="unit_delete" onclick="return confirm('Delete this apartment?')">Delete</button></div></form><?php endforeach; ?>
<h2 class="mt-4">Meters</h2><div class="table-responsive"><table class="table"><tr><th>Apartment<th>Type<th>Number<th>Price per unit</tr>
<?php foreach(q('SELECT m.*,u.building_name,u.apartment_number FROM meters m JOIN units u ON u.id=m.unit_id ORDER BY u.id,meter_type') as $m) echo "<tr><td>".e($m['building_name'].' '.$m['apartment_number'])."<td>{$m['meter_type']}<td>".e($m['meter_number'])."<td><form method='post' class='d-flex gap-2'>".csrf()."<input type='hidden' name='id' value='{$m['id']}'><input class='form-control price' type='number' step='0.01' min='0' name='price' value='{$m['price_per_unit']}'><button class='btn btn-sm btn-outline-primary' name='action' value='price'>Save</button></form>"; ?></table></div>
<?php bottom();
