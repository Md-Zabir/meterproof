<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
require __DIR__.'/../config/db.php';
$base = in_array(basename(dirname($_SERVER['SCRIPT_NAME'])),['manager','resident']) ? '../' : '';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Invalid or expired form (or the upload was too large). Go back and reload.'); }
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function q($sql,$v=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($v);return $s;}
function post($k){return is_string($_POST[$k]??null)?trim($_POST[$k]):'';}
function num($k){$v=post($k);if(!is_numeric($v)||$v<0||$v>999999999)throw new Exception('Enter a valid non-negative number.');return round((float)$v,2);}
function need($k,$max=80){$v=post($k);if($v===''||mb_strlen($v)>$max)throw new Exception(ucfirst(str_replace('_',' ',$k))." is required (max $max characters).");return $v;}
function csrf(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function role($r){global $base;
  $u=q('SELECT id,name,role FROM users WHERE id=?',[$_SESSION['uid']??0])->fetch();
  if(!$u){header("Location: {$base}login.php");exit;}
  if($u['role']!==$r){http_response_code(403);exit('Access denied.');}
  return $u;}
// Run a POST handler, then redirect with a message.
function handle(callable $fn){
  if($_SERVER['REQUEST_METHOD']!=='POST')return;
  try{$_SESSION['msg']=['success',$fn()?:'Saved.'];}
  catch(PDOException $x){$_SESSION['msg']=['danger','Could not save: duplicate value or record still in use.'];}
  catch(Exception $x){$_SESSION['msg']=['danger',$x->getMessage()];}
  header('Location: '.basename($_SERVER['SCRIPT_NAME']));exit;}
function badge($s){$c=['approved'=>'success','paid'=>'success','resolved'=>'success','pending'=>'warning','unpaid'=>'warning','open'=>'warning','in review'=>'info','rejected'=>'danger'][$s]??'secondary';return "<span class='badge text-bg-$c'>".e(ucfirst($s))."</span>";}
function pic($file,$alt){global $base;return is_file(__DIR__."/../assets/images/$file")?"<img class='cover' src='{$base}assets/images/$file' alt='".e($alt)."'>":'';}
function photo($r){global $base;return $r['photograph']?"<a href='{$base}photo.php?id={$r['id']}' target='_blank'><img class='meter-photo' src='{$base}photo.php?id={$r['id']}' alt='Meter photograph'></a>":"<div class='meter-photo none'><i class='bi bi-camera'></i> No photograph</div>";}
function stats($a){echo "<div class='row g-3 mb-4'>";foreach($a as $l=>$v)echo "<div class='col-6 col-lg-3'><div class='stat'><strong>".e($v)."</strong>".e($l)."</div></div>";echo "</div>";}
// CSS bar chart of monthly consumption for one meter type.
function chart($type,$where='1=1',$v=[]){
  $rows=array_reverse(q("SELECT b.billing_period p,SUM(r.consumption) c FROM bills b JOIN meter_readings r ON r.id=b.reading_id JOIN meters m ON m.id=r.meter_id JOIN units u ON u.id=m.unit_id WHERE m.meter_type=? AND $where GROUP BY p ORDER BY p DESC LIMIT 6",array_merge([$type],$v))->fetchAll());
  $max=max(array_merge([1],array_column($rows,'c')));
  echo "<div class='col-md-6'><div class='panel'><h2>".ucfirst($type)." consumption (units)</h2><div class='chart'>";
  foreach($rows as $r)echo "<div><span>".e(+$r['c'])."</span><i class='$type' style='height:".round($r['c']/$max*120)."px'></i><small>".date('M y',strtotime($r['p'].'-01'))."</small></div>";
  echo ($rows?'':'No bills yet.')."</div></div></div>";}
function top($title){global $base;$r=$_SESSION['role']??'';
  $links=$r==='manager'?['manager/dashboard.php'=>'Dashboard','manager/setup.php'=>'Apartments','manager/readings.php'=>'Readings','manager/bills.php'=>'Bills','manager/disputes.php'=>'Disputes']:($r==='resident'?['resident/dashboard.php'=>'My apartment']:[]);
  echo "<!doctype html><html lang='en'><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>".e($title)." | MeterProof</title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'><link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css' rel='stylesheet'><link href='{$base}assets/css/style.css' rel='stylesheet'><body>";
  echo "<nav class='navbar navbar-expand-md navbar-dark'><div class='container'><a class='navbar-brand' href='{$base}index.php'><i class='bi bi-speedometer2'></i> MeterProof</a><button class='navbar-toggler' data-bs-toggle='collapse' data-bs-target='#n' aria-label='Menu'><span class='navbar-toggler-icon'></span></button><div class='collapse navbar-collapse' id='n'><div class='navbar-nav ms-auto'>";
  foreach($links as $h=>$l)echo "<a class='nav-link' href='$base$h'>$l</a>";
  echo $r?"<form method='post' action='{$base}logout.php'>".csrf()."<button class='nav-link btn btn-link'>Log out</button></form>":"<a class='nav-link' href='{$base}login.php'>Log in</a>";
  echo "</div></div></div></nav><main class='container py-4'><h1>".e($title)."</h1>";
  if($m=$_SESSION['msg']??null){echo "<div class='alert alert-{$m[0]}'>".e($m[1])."</div>";unset($_SESSION['msg']);}}
function bottom(){echo "</main><script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script></body></html>";}
