# repo

This repository now includes a PHP profile page (`index.php`) that reads data from `profile.json`.

## Usage

1. Ensure you have a PHP server (e.g., `php -S localhost:8000`).
2. Place the workspace directory as the document root or navigate to it.
3. Visit [http://localhost:8000/index.php](http://localhost:8000/index.php) to view the profile.

The PHP page uses `file_get_contents`, `json_decode(..., true)` and `foreach` loops. Output is sanitized with `htmlspecialchars()`.

Styling is kept minimal and inline; feel free to customize further.
