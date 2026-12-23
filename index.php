<?php require 'includes/app.php'; top('Every bill, backed by the meter'); ?>
<p class="lead">Record electricity and water readings, photograph the meter, and let residents check the proof behind each bill.</p>
<a class="btn btn-primary btn-lg mb-4" href="login.php">Log in</a>
<?= pic('apartment.jpg','Apartment building') ?>
<div class="row g-3 mt-1"><?php foreach(['electricity'=>'Electricity meters','water'=>'Water meters','maintenance'=>'Maintenance checks'] as $f=>$l) echo "<div class='col-md-4'><div class='panel'>".pic("$f.jpg",$l)."<h2>$l</h2></div></div>"; ?></div>
<?php bottom();
