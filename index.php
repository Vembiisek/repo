<?php
session_start();

// Database connection and initialization
try {
    $db = new PDO("sqlite:profile.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create table if it doesn't exist
    $db->exec("
        CREATE TABLE IF NOT EXISTS interests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE
        )
    ");
} catch (PDOException $e) {
    $_SESSION['message'] = 'Chyba při připojení k databázi: ' . $e->getMessage();
    $_SESSION['messageType'] = 'error';
}

// Process form submissions using PRG pattern
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($db)) {
    try {
        // Handle adding new interest
        if (isset($_POST['action']) && $_POST['action'] === 'add') {
            $newInterest = trim($_POST['new_interest'] ?? '');
            
            if (empty($newInterest)) {
                $_SESSION['message'] = 'Pole nesmí být prázdné.';
                $_SESSION['messageType'] = 'error';
            } else {
                // Use prepared statement to prevent SQL injection
                $stmt = $db->prepare("INSERT INTO interests (name) VALUES (?)");
                $stmt->execute([$newInterest]);
                
                $_SESSION['message'] = 'Zájem byl přidán.';
                $_SESSION['messageType'] = 'success';
            }
        }
        
        // Handle deleting interest
        elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $interestId = (int)($_POST['interest_id'] ?? -1);
            
            if ($interestId > 0) {
                $stmt = $db->prepare("DELETE FROM interests WHERE id = ?");
                $stmt->execute([$interestId]);
                
                $_SESSION['message'] = 'Zájem byl odstraněn.';
                $_SESSION['messageType'] = 'success';
            }
        }
        
        // Handle editing interest
        elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
            $interestId = (int)($_POST['interest_id'] ?? -1);
            $editedInterest = trim($_POST['edit_interest'] ?? '');
            
            if (empty($editedInterest)) {
                $_SESSION['message'] = 'Pole nesmí být prázdné.';
                $_SESSION['messageType'] = 'error';
            } elseif ($interestId > 0) {
                $stmt = $db->prepare("UPDATE interests SET name = ? WHERE id = ?");
                $stmt->execute([$editedInterest, $interestId]);
                
                $_SESSION['message'] = 'Zájem byl upraven.';
                $_SESSION['messageType'] = 'success';
            }
        }
    } catch (PDOException $e) {
        // Handle unique constraint violation (duplicate entry)
        if ($e->getCode() == '23000') {
            $_SESSION['message'] = 'Tento zájem už existuje.';
            $_SESSION['messageType'] = 'error';
        } else {
            $_SESSION['message'] = 'Chyba při zpracování: ' . $e->getMessage();
            $_SESSION['messageType'] = 'error';
        }
    }
    
    header('Location: index.php');
    exit;
}

// Load interests from database
$interests = [];
if (isset($db)) {
    try {
        $stmt = $db->query("SELECT * FROM interests ORDER BY name ASC");
        $interests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $_SESSION['message'] = 'Chyba při načítání zájmů: ' . $e->getMessage();
        $_SESSION['messageType'] = 'error';
    }
}

// Load other profile data from JSON (if available)
$profile = [];
$json = @file_get_contents('profile.json');
if ($json !== false) {
    $profile = json_decode($json, true) ?: [];
}
$name = $profile['name'] ?? '';
$skills = $profile['skills'] ?? [];

// Sort skills alphabetically
if (!empty($skills)) {
    usort($skills, function($a, $b) {
        return strcmp($a['name'] ?? '', $b['name'] ?? '');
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
            <?php foreach ($interests as $interest): ?>
                <div class="interest-item">
                    <div class="interest-title">
                        <strong><?php echo htmlspecialchars($interest['name']); ?></strong>
                    </div>
                    <div class="interest-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="interest_id" value="<?php echo htmlspecialchars($interest['id']); ?>">
                            <button type="submit" class="btn-delete">Smazat</button>
                        </form>
                        <button class="btn-edit" onclick="toggleEditForm(<?php echo htmlspecialchars($interest['id']); ?>)">Upravit</button>
                    </div>
                    <form method="POST" class="interest-edit-form" id="edit-form-<?php echo htmlspecialchars($interest['id']); ?>" style="display: none;">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="interest_id" value="<?php echo htmlspecialchars($interest['id']); ?>">
                        <input type="text" name="edit_interest" value="<?php echo htmlspecialchars($interest['name']); ?>" required>
                        <button type="submit" class="btn-save">Uložit</button>
                        <button type="button" class="btn-cancel" onclick="toggleEditForm(<?php echo htmlspecialchars($interest['id']); ?>)">Zrušit</button>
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
        function toggleEditForm(id) {
            const form = document.getElementById('edit-form-' + id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>
