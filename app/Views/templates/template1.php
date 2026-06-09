<h1><?= esc($name) ?></h1>
<p>Email: <?= esc($email) ?> | Phone: <?= esc($phone) ?></p>

<h3>Education</h3>
<ul>
    <?php foreach($education as $edu): ?>
        <li><?= esc($edu) ?></li>
    <?php endforeach; ?>
</ul>

<h3>Experience</h3>
<ul>
    <?php foreach($experience as $exp): ?>
        <li><?= esc($exp) ?></li>
    <?php endforeach; ?>
</ul>

<h3>Projects</h3>
<ul>
    <?php foreach($projects as $proj): ?>
        <li><?= esc($proj) ?></li>
    <?php endforeach; ?>
</ul>

<h3>References</h3>
<ul>
    <?php foreach($references as $ref): ?>
        <li><?= esc($ref) ?></li>
    <?php endforeach; ?>
</ul>
