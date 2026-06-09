<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'CV-Queen' ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

<!--
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('/') ?>">CV-Queen</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/about') ?>">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/services') ?>">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/contact') ?>">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/cv') ?>">Generate CV</a></li>
      </ul>
    </div>
  </div>
</nav>
-->
 
  
    <nav class="navbar navbar-expand-lg navbar-light py-4">
	<div class="container-fluid">
		<a class="navbar-brand" href="<?= base_url('/') ?>">
			<img class="img-fluid" src="https://getbootstrap.com/docs/5.1/assets/brand/bootstrap-logo.svg" alt="" width="48px" height="48px">
      <h6>CV-Queen</h6>
    </a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav_lc" aria-controls="nav_lc" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="nav_lc">
			<ul class="navbar-nav my-3 my-lg-0 ms-lg-3 me-auto">
				<li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/about') ?>">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/services') ?>">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/contact') ?>">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/cv') ?>">Generate CV</a></li>
			</ul>
			<div><a class="btn btn-outline-secondary me-2" href="#">Instructions</a>
          <a class="btn btn-primary" href="#">Generate CV</a>
      </div>
		</div>
	</div>
</nav>
 
 
  



<div class="container mt-4">
    <?= $this->renderSection('content') ?>
</div>




<footer>

<section class="">
	<div class="container">
		<div class="row row-cols-1 row-cols-sm-2 row-cols-md-5 py-5 my-5 border-top">
			<div class="col mb-3">
				<div class="lc-block mb-3"><a class="navbar-brand" href="https://library.livecanvas.com/sections/">
						<img class="img-fluid me-1" src="https://getbootstrap.com/docs/5.1/assets/brand/bootstrap-logo.svg" alt="my brand" width="48px" height="48px" lc-helper="image">
					</a></div>
				<div class="lc-block">
					<div editable="rich">

						<p class="text-muted">© 2022 Acme, Inc</p>
					</div>
				</div>

			</div>
			<div class="col offset-md-2 mb-3">
				<div class="lc-block mb-4">
					<div editable="rich">
						<h4>Get Started</h4>
					</div>
				</div>
				<!-- /lc-block -->
				<div class="lc-block small"> <style>
	.footer-links-list ul { padding-left:0 }
	.footer-links-list ul li {margin-bottom:15px; list-style-type:none;padding-left:0 }
	.footer-links-list a {text-decoration:none; color:var(--bs-body-color);}
	
</style>
					<div editable="rich" class="footer-links-list">

						<ul>
							<li><a href="#">One Item</a> </li>
							<li><a href="#">Second Item</a></li>
							<li><a href="#">Third Item</a> </li>
							<li><a href="#">Fourth Item</a> </li>
						</ul>

					</div>
				</div>
				<!-- /lc-block -->
			</div>
			<div class="col mb-3">
				<div class="lc-block mb-4">
					<div editable="rich">
						<h4>About us</h4>
					</div>
				</div>
				<!-- /lc-block -->
				<div class="lc-block small">
					<div editable="rich" class="footer-links-list">

						<ul>
							<li><a href="#">Story</a> </li>
							<li><a href="#">Work with us</a></li>
							<li><a href="#">Blog</a> </li>
							<li><a href="#">News</a> </li>
						</ul>

					</div>
				</div>
				<!-- /lc-block -->
			</div>
			<div class="col mb-3">
				<div class="lc-block mb-4">
					<div editable="rich">
						<h4>Downloads</h4>
					</div>
				</div>
				<!-- /lc-block -->
				<div class="lc-block small">
					<div editable="rich" class="footer-links-list">

						<ul>
							<li><a href="#">First Element</a> </li>
							<li><a href="#">Second Element</a> </li>
							<li><a href="#">Third Element</a> </li>
							<li><a href="#">Fourth Element</a> </li>
						</ul>

					</div>
				</div>
				<!-- /lc-block -->
			</div>
		</div>
	</div>
</section>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
