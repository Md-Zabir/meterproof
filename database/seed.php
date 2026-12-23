<?php // Demonstration data. Run once: php database/seed.php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/../config/db.php';
if ($pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()) exit("Already seeded.\n");
function add($sql,$v){global $pdo;$pdo->prepare($sql)->execute($v);return $pdo->lastInsertId();}
$u='INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)';
foreach([1,2] as $i) add($u,["Demo Manager $i","manager$i@meterproof.test",password_hash('Manager@123',PASSWORD_DEFAULT),'manager']);
$names=['Ayesha Rahman','Tanvir Hasan','Nusrat Jahan','Imran Kabir','Farzana Akter','Sabbir Ahmed','Mithila Das','Rafiq Islam','Sadia Karim','Arif Chowdhury'];
foreach($names as $i=>$n){
 $r=add($u,["$n (demo)",'resident'.($i+1).'@meterproof.test',password_hash('Resident@123',PASSWORD_DEFAULT),'resident']);
 $unit=add('INSERT INTO units(building_name,apartment_number,resident_id) VALUES(?,?,?)',[$i<5?'Lakeview Residency (demo)':'Green Court (demo)',($i%5+1).'A',$r]);
 foreach(['electricity'=>[9.5,1200,140,'E'],'water'=>[45,300,12,'W']] as $type=>[$price,$start,$use,$c]){
  $m=add('INSERT INTO meters(unit_id,meter_type,meter_number,price_per_unit,initial_reading) VALUES(?,?,?,?,?)',[$unit,$type,"DEMO-$c-".(100+$i),$price,$start]);
  $prev=$start;
  for($k=4;$k>=1;$k--){
   $date=date('Y-m-25',strtotime("first day of -$k month"));
   $used=$use+($i*3+$k*5)%17; $cur=$prev+$used; $cost=round($used*$price,2);
   $rid=add("INSERT INTO meter_readings(meter_id,previous_reading,current_reading,consumption,reading_date,approval_status) VALUES(?,?,?,?,?,'approved')",[$m,$prev,$cur,$used,$date]);
   $bill=add('INSERT INTO bills(reading_id,billing_period,consumption_cost,additional_charges,total_amount,due_date,status) VALUES(?,?,?,?,?,?,?)',[$rid,substr($date,0,7),$cost,50,$cost+50,date('Y-m-d',strtotime("$date +15 days")),$k>1?'paid':'unpaid']);
   if($k==1 && $type=='electricity' && $i<3) add('INSERT INTO bill_queries(resident_id,bill_id,complaint,status,manager_response) VALUES(?,?,?,?,?)',[$r,$bill,'[Demo] The usage looks higher than usual. Please check.',['open','in review','resolved'][$i],[null,'[Demo] We are checking the meter.','[Demo] Reading verified as correct.'][$i]]);
   $prev=$cur;
  }
 }
}
echo "Demo data added.\n";
