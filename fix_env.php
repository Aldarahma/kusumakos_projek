<?php
// Fix .env: replace all DB_ lines with correct MySQL config
$env = file_get_contents('.env');

// Remove all lines that start with DB_ or # DB_ (commented)
$lines = explode("\n", $env);
$newLines = [];
foreach ($lines as $line) {
    $trimmed = trim($line);
    if (preg_match('/^DB_/', $trimmed)) {
        continue; // skip active DB_ lines
    }
    if (preg_match('/^# DB_/', $trimmed)) {
        continue; // skip commented DB_ lines
    }
    $newLines[] = $line;
}
$env = implode("\n", $newLines);

// Append fresh MySQL config
$env .= "\nDB_CONNECTION=mysql\n";
$env .= "DB_HOST=127.0.0.1\n";
$env .= "DB_PORT=3306\n";
$env .= "DB_DATABASE=koskusuma\n";
$env .= "DB_USERNAME=root\n";
$env .= "DB_PASSWORD=\n";

file_put_contents('.env', $env);
echo "Done. .env updated successfully.\n";
