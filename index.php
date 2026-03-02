<?php
// Load and decode profile data
$json = file_get_contents('profile.json');
$profile = json_decode($json, true);

$name = isset($profile['name']) ? $profile['name'] : '';
$skills = isset($profile['skills']) ? $profile['skills'] : [];
$interests = isset($profile['interests']) ? $profile['interests'] : [];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($name); ?></h1>

    <?php if (!empty($skills)): ?>
        <h2>Dovednosti</h2>
        <ul>
            <?php foreach ($skills as $skill): ?>
                <li><?php echo htmlspecialchars($skill['name']); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($interests)): ?>
        <h2>Zájmy a projekty</h2>
        <ul>
            <?php foreach ($interests as $interest): ?>
                <li><strong><?php echo htmlspecialchars($interest['title']); ?></strong>: <?php echo htmlspecialchars($interest['description']); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
