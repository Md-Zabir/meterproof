<?php require 'includes/app.php';
$u=q('SELECT id,role FROM users WHERE id=?',[$_SESSION['uid']??0])->fetch();
$r=q('SELECT r.photograph,u.resident_id FROM meter_readings r JOIN meters m ON m.id=r.meter_id JOIN units u ON u.id=m.unit_id WHERE r.id=?',[(int)($_GET['id']??0)])->fetch();
if(!$u||!$r||!$r['photograph']||($u['role']!=='manager'&&$r['resident_id']!=$u['id'])){http_response_code(403);exit('Access denied.');}
$f=__DIR__.'/uploads/'.basename($r['photograph']);
if(!is_file($f)){http_response_code(404);exit;}
header('Content-Type: '.mime_content_type($f));header('X-Content-Type-Options: nosniff');readfile($f);
