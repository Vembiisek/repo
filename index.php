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

// helper to save profile data
function saveProfile(array $profile): bool {
    $json = json_encode($profile, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents('profile.json', $json) !== false;
}

// process form submission for new interest
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_interest'])) {
    $newInterest = trim($_POST['new_interest']);
    
    if (empty($newInterest)) {
        $message = 'Pole nesmí být prázdné.';
        $messageType = 'error';
    } else {
        $profile = loadProfile();
        $interests = $profile['interests'] ?? [];
        
        // check for duplicates (case-insensitive)
        $interestExists = false;
        foreach ($interests as $interest) {
            if (strtolower($interest['title']) === strtolower($newInterest)) {
                $interestExists = true;
                break;
            }
        }
        
        if ($interestExists) {
            $message = 'Tento zájem už existuje.';
            $messageType = 'error';
        } else {
            // add new interest
            $profile['interests'][] = [
                'title' => $newInterest,
                'description' => ''
            ];
            
            if (saveProfile($profile)) {
                $message = 'Zájem byl úspěšně přidán.';
                $messageType = 'success';
            } else {
                $message = 'Chyba při ukládání zájemu.';
                $messageType = 'error';
            }
        }
    }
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
    <link rel="stylesheet" href="style.css">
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

    <h2>Přidat nový zájem</h2>
    
    <?php if (!empty($message)): ?>
        <p class="message <?php echo htmlspecialchars($messageType); ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>
    
    <form method="POST">
        <input type="text" name="new_interest" placeholder="Zadejte nový zájem" required>
        <button type="submit">Přidat zájem</button>
    </form>
</body>
</html>
