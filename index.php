<?php require 'includes/app.php'; top('Every bill, backed by the meter'); ?>
<section class="hero row g-0 mb-5">
<div class="col-lg-5 hero-copy">
<span class="eyebrow"><i class="bi bi-speedometer2"></i> CLEAR, TRUSTED UTILITY BILLING</span>
<h2>Proof behind every bill.</h2>
<p>Track electricity and water readings, see the meter photo, and know exactly where each charge comes from.</p>
<a class="btn btn-primary btn-lg" href="login.php">Explore your dashboard <i class="bi bi-arrow-right"></i></a>
</div>
<div class="col-lg-7 hero-photo"><?= pic('apartment.jpg','Modern apartment building') ?></div>
</section>
<section class="features-heading">
<span class="eyebrow">A BETTER VIEW OF YOUR HOME</span>
<h2>Utilities, made easier to manage.</h2>
<p>Everything residents and property managers need, all in one place.</p>
</section>
<div class="row g-4"><?php
$features=[
  ['electricity','Electricity meters','Review readings and follow electricity use.','bi-lightning-charge-fill'],
  ['water','Water meters','Keep water readings and monthly bills in view.','bi-droplet-fill'],
  ['maintenance','Maintenance checks','Make every meter check easier to verify.','bi-tools']
];
foreach($features as [$image,$title,$description,$icon]) echo "<div class='col-md-4'><article class='feature-card'><div class='feature-image'>".pic("$image.jpg",$title)."<span class='feature-icon'><i class='bi $icon'></i></span></div><div class='feature-copy'><h3>$title</h3><p>$description</p></div></article></div>";
?></div>
<?php bottom();
