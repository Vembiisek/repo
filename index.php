<?php
session_start();

// Helper to load and validate profile data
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

// Helper to save profile data
function saveProfile(array $profile): bool {
    $json = json_encode($profile, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents('profile.json', $json) !== false;
}

// Helper to check if interest exists (case-insensitive)
function interestExists(array $interests, string $title, ?int $excludeIndex = null): bool {
    foreach ($interests as $index => $interest) {
        if ($excludeIndex !== null && $index === $excludeIndex) {
            continue;
        }
        if (strtolower($interest['title']) === strtolower($title)) {
            return true;
        }
    }
    return false;
}

// Process form submissions using PRG pattern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle adding new interest
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $newInterest = trim($_POST['new_interest'] ?? '');
        
        if (empty($newInterest)) {
            $_SESSION['message'] = 'Pole nesmí být prázdné.';
            $_SESSION['messageType'] = 'error';
        } else {
            $profile = loadProfile();
            $interests = $profile['interests'] ?? [];
            
            if (interestExists($interests, $newInterest)) {
                $_SESSION['message'] = 'Tento zájem už existuje.';
                $_SESSION['messageType'] = 'error';
            } else {
                $profile['interests'][] = [
                    'title' => $newInterest,
                    'description' => ''
                ];
                
                if (saveProfile($profile)) {
                    $_SESSION['message'] = 'Zájem byl úspěšně přidán.';
                    $_SESSION['messageType'] = 'success';
                } else {
                    $_SESSION['message'] = 'Chyba při ukládání zájmu.';
                    $_SESSION['messageType'] = 'error';
                }
            }
        }
        header('Location: index.php');
        exit;
    }
    
    // Handle deleting interest
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $deleteIndex = (int)($_POST['interest_id'] ?? -1);
        
        if ($deleteIndex >= 0) {
            $profile = loadProfile();
            $interests = $profile['interests'] ?? [];
            
            if (isset($interests[$deleteIndex])) {
                unset($interests[$deleteIndex]);
                $interests = array_values($interests);
                $profile['interests'] = $interests;
                
                if (saveProfile($profile)) {
                    $_SESSION['message'] = 'Zájem byl odstraněn.';
                    $_SESSION['messageType'] = 'success';
                } else {
                    $_SESSION['message'] = 'Chyba při odstraňování zájmu.';
                    $_SESSION['messageType'] = 'error';
                }
            }
        }
        header('Location: index.php');
        exit;
    }
    
    // Handle editing interest
    if (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $editIndex = (int)($_POST['interest_id'] ?? -1);
        $editedInterest = trim($_POST['edit_interest'] ?? '');
        
        if (empty($editedInterest)) {
            $_SESSION['message'] = 'Pole nesmí být prázdné.';
            $_SESSION['messageType'] = 'error';
        } else {
            $profile = loadProfile();
            $interests = $profile['interests'] ?? [];
            
            if ($editIndex >= 0 && isset($interests[$editIndex])) {
                if (interestExists($interests, $editedInterest, $editIndex)) {
                    $_SESSION['message'] = 'Tento zájem už existuje.';
                    $_SESSION['messageType'] = 'error';
                } else {
                    $interests[$editIndex]['title'] = $editedInterest;
                    $profile['interests'] = $interests;
                    
                    if (saveProfile($profile)) {
                        $_SESSION['message'] = 'Zájem byl upraven.';
                        $_SESSION['messageType'] = 'success';
                    } else {
                        $_SESSION['message'] = 'Chyba při úpravě zájmu.';
                        $_SESSION['messageType'] = 'error';
                    }
                }
            }
        }
        header('Location: index.php');
        exit;
    }
}

// Load profile data for display
$profile = loadProfile();
$name = $profile['name'] ?? '';
$skills = $profile['skills'] ?? [];
$interests = $profile['interests'] ?? [];

// Sort items alphabetically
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

// Get message from session (PRG pattern - get message and clear it immediately)
$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['messageType'] ?? '';
unset($_SESSION['message'], $_SESSION['messageType']);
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
        <div class="interests-container">
            <?php foreach ($interests as $index => $interest): ?>
                <div class="interest-item">
                    <div class="interest-title">
                        <strong><?php echo htmlspecialchars($interest['title']); ?></strong>
                    </div>
                    <div class="interest-description">
                        <?php echo htmlspecialchars($interest['description']); ?>
                    </div>
                    <div class="interest-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="interest_id" value="<?php echo $index; ?>">
                            <button type="submit" class="btn-delete">Smazat</button>
                        </form>
                        <button class="btn-edit" onclick="toggleEditForm(<?php echo $index; ?>)">Upravit</button>
                    </div>
                    <form method="POST" class="interest-edit-form" id="edit-form-<?php echo $index; ?>" style="display: none;">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="interest_id" value="<?php echo $index; ?>">
                        <input type="text" name="edit_interest" value="<?php echo htmlspecialchars($interest['title']); ?>" required>
                        <button type="submit" class="btn-save">Uložit</button>
                        <button type="button" class="btn-cancel" onclick="toggleEditForm(<?php echo $index; ?>)">Zrušit</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><em>Žádné zájmy ani projekty nejsou k dispozici.</em></p>
    <?php endif; ?>

    <h2>Přidat nový zájem</h2>
    
    <?php if (!empty($message)): ?>
        <p class="message <?php echo htmlspecialchars($messageType); ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>
    
    <form method="POST" class="add-interest-form">
        <input type="hidden" name="action" value="add">
        <input type="text" name="new_interest" placeholder="Zadejte nový zájem" required>
        <button type="submit">Přidat zájem</button>
    </form>

    <script>
        function toggleEditForm(index) {
            const form = document.getElementById('edit-form-' + index);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>
