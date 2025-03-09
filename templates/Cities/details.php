<?php
?>

<h1><?= $city->country ?></h1>

<h2>Les villes</h2>

<h1><?= $city->name ?></h1>
<ul>
<?php foreach ($cities as $city): ?>
        <li>
            <?= h($city->name) ?> 
        </li>
    <?php endforeach; ?>

</ul>
