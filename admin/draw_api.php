<?php
header('Content-Type: application/json');
require_once '../config.php';
// Add admin security check here

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

$action = $input['action'] ?? null;
$raffle_event_id = $input['raffle_event_id'] ?? null;

if (!$raffle_event_id || !is_numeric($raffle_event_id)) {
    echo json_encode(['success' => false, 'message' => 'Invalid raffle event ID.']);
    exit;
}

$stmt_check_event = $pdo->prepare("SELECT id FROM raffle_events WHERE id = ?");
$stmt_check_event->execute([$raffle_event_id]);
if ($stmt_check_event->rowCount() == 0) {
    echo json_encode(['success' => false, 'message' => 'Raffle event not found.']);
    exit;
}

try {
    if ($action === 'get_participants') {
        // Fetch participants linked to the event who have not won in this event
        $stmt = $pdo->prepare("
            SELECT p.id, p.first_name, p.last_name, p.position
            FROM participants p
            INNER JOIN participant_event pe ON p.id = pe.participant_id
            LEFT JOIN winners w ON p.id = w.participant_id AND w.raffle_event_id = ?
            WHERE pe.raffle_event_id = ? AND (w.id IS NULL)
            ORDER BY p.first_name, p.last_name
        ");
        $stmt->execute([$raffle_event_id, $raffle_event_id]);
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'participants' => $participants]);
        exit;
    } elseif ($action === 'draw_winner') {
        $pdo->beginTransaction();

        // Select random eligible participant for the event
        $stmt = $pdo->prepare("
            SELECT p.id, p.first_name, p.last_name, p.position
            FROM participants p
            INNER JOIN participant_event pe ON p.id = pe.participant_id
            LEFT JOIN winners w ON p.id = w.participant_id AND w.raffle_event_id = ?
            WHERE pe.raffle_event_id = ? AND (w.id IS NULL)
            ORDER BY RAND()
            LIMIT 1
        ");
        $stmt->execute([$raffle_event_id, $raffle_event_id]);
        $winner = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$winner) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'No eligible participants remaining.']);
            exit;
        }

        $winner_id = $winner['id'];

        // Get event-specific prize name
        $stmt_prize = $pdo->prepare("SELECT prize_name FROM raffle_events WHERE id = ?");
        $stmt_prize->execute([$raffle_event_id]);
        $event = $stmt_prize->fetch(PDO::FETCH_ASSOC);
        $prize_category = $event['prize_name'] ?? 'General Prize';

        // Insert winner record
        $stmt_insert = $pdo->prepare("INSERT INTO winners (participant_id, raffle_event_id, prize_category) VALUES (?, ?, ?)");
        $stmt_insert->execute([$winner_id, $raffle_event_id, $prize_category]);

        $pdo->commit();

        echo json_encode(['success' => true, 'winner' => $winner, 'prize' => $prize_category]);
        exit;
    } elseif ($action === 'clear_participants') {
        $pdo->beginTransaction();

        // Delete all participant-event relationships for this event
        $stmt_delete_pe = $pdo->prepare("DELETE FROM participant_event WHERE raffle_event_id = ?");
        $stmt_delete_pe->execute([$raffle_event_id]);

        // Delete all winners for this event
        $stmt_delete_winners = $pdo->prepare("DELETE FROM winners WHERE raffle_event_id = ?");
        $stmt_delete_winners->execute([$raffle_event_id]);

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'All participants cleared from the event.']);
        exit;
    } elseif ($action === 'import_all_participants') {
        // Import all existing participants to the current event
        $pdo->beginTransaction();

        try {
            // Get all participant IDs
            $participants = $pdo->query("SELECT id FROM participants")->fetchAll(PDO::FETCH_COLUMN);

            if (empty($participants)) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => 'No participants found in the database.']);
                exit;
            }

            // Link all participants to the current event (ignore duplicates)
            $stmt_link = $pdo->prepare("INSERT IGNORE INTO participant_event (participant_id, raffle_event_id) VALUES (?, ?)");
            $linkedCount = 0;

            foreach ($participants as $participant_id) {
                $stmt_link->execute([$participant_id, $raffle_event_id]);
                $linkedCount += $stmt_link->rowCount();
            }

            $pdo->commit();

            echo json_encode([
                'success' => true,
                'message' => "$linkedCount participants linked to this event."
            ]);
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Import failed: ' . $e->getMessage()]);
            exit;
        }
    } elseif ($action === 'export_eligible_participants') {
        // Fetch participants linked to the event who have not won in this event
        $stmt = $pdo->prepare("
            SELECT p.id, p.first_name, p.last_name, p.position
            FROM participants p
            INNER JOIN participant_event pe ON p.id = pe.participant_id
            LEFT JOIN winners w ON p.id = w.participant_id AND w.raffle_event_id = ?
            WHERE pe.raffle_event_id = ? AND (w.id IS NULL)
            ORDER BY p.first_name, p.last_name
        ");
        $stmt->execute([$raffle_event_id, $raffle_event_id]);
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Output CSV
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="eligible_participants.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'First Name', 'Last Name', 'Position']);

        foreach ($participants as $participant) {
            fputcsv($output, [$participant['id'], $participant['first_name'], $participant['last_name'], $participant['position']]);
        }

        fclose($output);
        exit;
    } elseif ($action === 'get_event_prize') {
        // Get event-specific prize name
        $stmt_prize = $pdo->prepare("SELECT prize_name FROM raffle_events WHERE id = ?");
        $stmt_prize->execute([$raffle_event_id]);
        $event = $stmt_prize->fetch(PDO::FETCH_ASSOC);
        $prize_name = $event['prize_name'] ?? 'General Prize';

        echo json_encode(['success' => true, 'prize' => $prize_name]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        exit;
    }
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'A database error occurred.']);
    exit;
}
?>
