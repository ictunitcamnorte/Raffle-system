<?php
require_once 'config.php';

try {
    // Read the migration SQL file
    $sql = file_get_contents('migration_add_position.sql');

    // Split the SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^(USE|SET|SELECT)/i', $statement)) {
            echo "Executing: " . substr($statement, 0, 100) . "...\n";
            $pdo->exec($statement);
        }
    }

    echo "Migration completed successfully!\n";

} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
