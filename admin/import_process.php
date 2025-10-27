<?php
require_once '../config.php';
// Add security check for admin login here later

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_FILES["csv_file"]) && !empty($_POST['raffle_event_id'])) {
    $fileName = $_FILES["csv_file"]["tmp_name"];
    $raffle_event_id = intval($_POST['raffle_event_id']);

    if ($_FILES["csv_file"]["size"] > 0) {
        $file = fopen($fileName, "r");
        fgetcsv($file); // Skip the header row

        $pdo->beginTransaction();

        $stmt_participant = $pdo->prepare("INSERT INTO participants (first_name, middle_name, last_name, extension_name, school_id, position, deped_email, phone_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $importedCount = 0;
        $skippedCount = 0;

        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            // CSV Format: First Name, Middle Name, Last Name, Extension Name, District, School, Position, DepEd Email, Phone Number
            // If more than 8 columns, assume the first two are extra (timestamp and email address), use columns 2-9
            // If exactly 8 columns, use columns 0-7
            $numColumns = count($column);
            if ($numColumns < 8) {
                $skippedCount++;
                continue;
            }
            $offset = $numColumns > 8 ? 2 : 0;
            $firstName = trim($column[$offset]);
            $middleName = trim($column[$offset + 1]);
            $lastName = trim($column[$offset + 2]);
            $extensionName = trim($column[$offset + 3]);
            $districtName = trim($column[$offset + 4]);
            $schoolName = trim($column[$offset + 5]);
            $position = trim($column[$offset + 6]);
            $depedEmail = trim($column[$offset + 7]);
            $phoneNumber = preg_replace('/\D/', '', trim($column[$offset + 8])); // Remove non-digits

            // Rule: No DepEd Email, No Participation
            if (empty($depedEmail) || !filter_var($depedEmail, FILTER_VALIDATE_EMAIL)) {
                $skippedCount++;
                continue;
            }

            // Rule: First Name and Last Name are required
            if (empty($firstName) || empty($lastName)) {
                $skippedCount++;
                continue;
            }

            // Find or create school_id by district and school name (case insensitive lookup, create if not exists)
            $schoolId = null;
            if (!empty($districtName) && !empty($schoolName)) {
                $districtName = trim($districtName);
                $schoolName = trim($schoolName);

                // Find or create district
                $districtStmt = $pdo->prepare("SELECT id FROM districts WHERE LOWER(district_name) = LOWER(?)");
                $districtStmt->execute([strtolower($districtName)]);
                $districtResult = $districtStmt->fetch(PDO::FETCH_ASSOC);
                if ($districtResult) {
                    $districtId = $districtResult['id'];
                } else {
                    $insertDistrictStmt = $pdo->prepare("INSERT INTO districts (district_name) VALUES (?)");
                    $insertDistrictStmt->execute([$districtName]);
                    $districtId = $pdo->lastInsertId();
                }

                // Find or create school
                $schoolStmt = $pdo->prepare("SELECT id FROM schools WHERE district_id = ? AND LOWER(school_name) = LOWER(?)");
                $schoolStmt->execute([$districtId, strtolower($schoolName)]);
                $schoolResult = $schoolStmt->fetch(PDO::FETCH_ASSOC);
                if ($schoolResult) {
                    $schoolId = $schoolResult['id'];
                } else {
                    $insertSchoolStmt = $pdo->prepare("INSERT INTO schools (school_name, district_id) VALUES (?, ?)");
                    $insertSchoolStmt->execute([$schoolName, $districtId]);
                    $schoolId = $pdo->lastInsertId();
                }
            }

            try {
                if ($stmt_participant->execute([$firstName, $middleName, $lastName, $extensionName, $schoolId, $position, $depedEmail, $phoneNumber])) {
                    $participant_id = $pdo->lastInsertId();

                    // Get all existing raffle events
                    $events = $pdo->query("SELECT id FROM raffle_events")->fetchAll(PDO::FETCH_COLUMN);

                    // Link participant to all existing raffle events
                    if (!empty($events)) {
                        $stmt_link = $pdo->prepare("INSERT INTO participant_event (participant_id, raffle_event_id) VALUES (?, ?)");
                        foreach ($events as $event_id) {
                            $stmt_link->execute([$participant_id, $event_id]);
                        }
                    }

                    $importedCount++;
                } else {
                    $skippedCount++;
                }
            } catch (PDOException $e) {
                // Handle duplicate key errors or other database errors
                $skippedCount++;
            }
        }

        $pdo->commit();
        fclose($file);

        header("Location: import.php?success=$importedCount participants imported. $skippedCount records skipped (invalid data, missing required fields, or duplicates).");
        exit();
    }
} else {
    header("Location: import.php?error=No file uploaded or raffle event not selected.");
    exit();
}
?>
