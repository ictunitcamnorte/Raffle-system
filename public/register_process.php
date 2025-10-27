<?php
require_once '../config.php';

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $middle_name = sanitize($_POST['middle_name']);
    $last_name = sanitize($_POST['last_name']);
    $extension_name = sanitize($_POST['extension_name']);
    $school_id = intval($_POST['school']);
    $position = sanitize($_POST['position']);
    $deped_email = sanitize($_POST['deped_email']);
    $phone_number = sanitize($_POST['phone_number']);
    $terms = isset($_POST['terms']);

    // Validate DepEd email domain (case insensitive)
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@deped\.gov\.ph$/i', $deped_email)) {
        header("Location: register.php?error=Invalid DepEd email address.");
        exit;
    }

    // Validate phone number (exactly 11 digits, numbers only)
    if (!preg_match('/^[0-9]{11}$/', $phone_number)) {
        header("Location: register.php?error=Phone number must be exactly 11 digits and contain only numbers.");
        exit;
    }

    if (!$terms) {
        header("Location: register.php?error=You must accept the terms and conditions.");
        exit;
    }

    // Check for duplicate deped_email
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM participants WHERE deped_email = ?");
    $stmt->execute([$deped_email]);
    if ($stmt->fetchColumn() > 0) {
        header("Location: register.php?error=This participant has been already registered to raffle.");
        exit;
    }

    // Insert participant and automatically add to all existing events
    try {
        $pdo->beginTransaction();

        // Insert participant
        $stmt = $pdo->prepare("INSERT INTO participants (first_name, middle_name, last_name, extension_name, school_id, position, deped_email, phone_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$first_name, $middle_name, $last_name, $extension_name, $school_id, $position, $deped_email, $phone_number]);
        $participant_id = $pdo->lastInsertId();

        // Get all existing raffle events
        $events = $pdo->query("SELECT id FROM raffle_events")->fetchAll(PDO::FETCH_COLUMN);

        // Add participant to all existing events
        if (!empty($events)) {
            $stmt_event = $pdo->prepare("INSERT INTO participant_event (participant_id, raffle_event_id) VALUES (?, ?)");
            foreach ($events as $event_id) {
                $stmt_event->execute([$participant_id, $event_id]);
            }
        }

        $pdo->commit();
        header("Location: register.php?success=1");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: register.php?error=Registration failed. Please try again.");
        exit;
    }
} else {
    header("Location: register.php");
    exit;
}
?>
