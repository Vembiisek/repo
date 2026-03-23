# repo

This repository now includes a PHP profile page (`index.php`) that reads data from `profile.json`.

## Usage

1. Ensure you have a PHP server (e.g., `php -S localhost:8000`).
2. Place the workspace directory as the document root or navigate to it.
3. Visit [http://localhost:8000/index.php](http://localhost:8000/index.php) to view the profile.

The PHP page uses `file_get_contents`, `json_decode(..., true)` and `foreach` loops. Output is sanitized with `htmlspecialchars()`.

Styling is kept minimal and inline; feel free to customize further.

## Features

- **Profile Display**: Shows name, skills, and interests from `profile.json`
- **Add Interest Form**: Users can submit new interests via a POST form
- **Duplicate Prevention**: Prevents adding the same interest twice (case-insensitive comparison)
- **Data Persistence**: New interests are saved to `profile.json` and survive page reloads
- **User Feedback**: Shows success or error messages for form submission

## Form Submission

The form validates:
- Input is not empty
- Input is not a duplicate (case-insensitive)
- Data is properly saved to file

Uses functions like `in_array()`, `strtolower()`, `file_put_contents()`, and `json_encode()`.

