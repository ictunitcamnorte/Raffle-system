<?php
require_once '../config.php';

if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

$participant_id = intval($_GET['id'] ?? 0);

if ($participant_id <= 0) {
    header("Location: participants.php?error=Invalid participant ID.");
    exit;
}

// Fetch participant data for confirmation
$stmt = $pdo->prepare("SELECT first_name, last_name, deped_email FROM participants WHERE id = ?");
$stmt->execute([$participant_id]);
$participant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$participant) {
    header("Location: participants.php?error=Participant not found.");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm_delete'])) {
        try {
            $pdo->beginTransaction();

            // Delete from participant_event table first (foreign key constraint)
            $stmt = $pdo->prepare("DELETE FROM participant_event WHERE participant_id = ?");
            $stmt->execute([$participant_id]);

            // Delete from winners table if they have won
            $stmt = $pdo->prepare("DELETE FROM winners WHERE participant_id = ?");
            $stmt->execute([$participant_id]);

            // Delete the participant
            $stmt = $pdo->prepare("DELETE FROM participants WHERE id = ?");
            $stmt->execute([$participant_id]);

            $pdo->commit();

            header("Location: participants.php?success=Participant deleted successfully.");
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            header("Location: participants.php?error=Failed to delete participant. Please try again.");
            exit;
        }
    } else {
        header("Location: participants.php");
        exit;
    }
}

include '../header.php';
?>

<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Delete Participant</h1>

    <div class="bg-red-50 border border-red-200 rounded-lg p-6 max-w-2xl">
        <div class="flex items-center mb-4">
            <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-medium text-red-800">Confirm Deletion</h3>
                <p class="text-sm text-red-700 mt-1">Are you sure you want to delete this participant? This action cannot be undone.</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded border mb-4">
            <h4 class="font-semibold text-gray-800">Participant Details:</h4>
            <p class="text-gray-600 mt-2">
                <strong>Name:</strong> <?= htmlspecialchars($participant['first_name'] . ' ' . $participant['last_name']) ?><br>
                <strong>Email:</strong> <?= htmlspecialchars($participant['deped_email']) ?>
            </p>
        </div>

        <div class="flex space-x-4">
            <form method="POST" class="inline">
                <input type="hidden" name="confirm_delete" value="1">
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition duration-300">
                    Yes, Delete Participant
                </button>
            </form>
            <a href="participants.php" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition duration-300">
                Cancel
            </a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
