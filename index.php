<?php
// helper to load and validate profile data
function loadProfile(): array {
    $json = @file_get_contents('profile.json');
    if ($json === false) {
        return [];
    }
    $data = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        return [];
    }
    return $data;
}

$profile = loadProfile();

// provide defaults using null coalescing
$name = $profile['name'] ?? '';
$skills = $profile['skills'] ?? [];
$interests = $profile['interests'] ?? [];

// sort items alphabetically for consistent order
if (!empty($skills)) {
    usort($skills, function($a, $b) {
        return strcmp($a['name'] ?? '', $b['name'] ?? '');
    });
}
if (!empty($interests)) {
    usort($interests, function($a, $b) {
        return strcmp($a['title'] ?? '', $b['title'] ?? '');
    });
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        h1 { color: #333; }
        ul { list-style-type: disc; margin-left: 1.5rem; }
        li { margin: 0.3rem 0; }
    </style>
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
    <?php else: ?>
        <p><em>Žádné dovednosti není k dispozici.</em></p>
    <?php endif; ?>

    <?php if (!empty($interests)): ?>
        <h2>Zájmy a projekty</h2>
        <ul>
            <?php foreach ($interests as $interest): ?>
                <li><strong><?php echo htmlspecialchars($interest['title']); ?></strong>: <?php echo htmlspecialchars($interest['description']); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p><em>Žádné zájmy ani projekty nejsou k dispozici.</em></p>
    <?php endif; ?>
</body>
</html>
