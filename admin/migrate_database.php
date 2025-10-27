<?php
require_once '../config.php';

// Check admin authentication
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

include '../header.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['run_migration'])) {
    try {
        $messages = [];

        // Check if prize_name column exists in raffle_events
        $stmt = $pdo->query("SHOW COLUMNS FROM raffle_events LIKE 'prize_name'");
        $prize_column_exists = $stmt->fetch();

        if (!$prize_column_exists) {
            // Add the prize_name column
            $pdo->exec("ALTER TABLE raffle_events ADD COLUMN prize_name VARCHAR(255) NOT NULL DEFAULT 'General Prize'");

            // Update existing events to have a default prize name
            $pdo->exec("UPDATE raffle_events SET prize_name = 'General Prize' WHERE prize_name IS NULL OR prize_name = ''");

            $messages[] = "The 'prize_name' column has been added to the raffle_events table.";
        } else {
            $messages[] = "The 'prize_name' column already exists in raffle_events.";
        }

        // Check if position column exists in participants
        $stmt = $pdo->query("SHOW COLUMNS FROM participants LIKE 'position'");
        $position_column_exists = $stmt->fetch();

        if (!$position_column_exists) {
            // Add the position column
            $pdo->exec("ALTER TABLE participants ADD COLUMN position VARCHAR(100) AFTER school_id");

            $messages[] = "The 'position' column has been added to the participants table.";
        } else {
            $messages[] = "The 'position' column already exists in participants.";
        }

        $message = "Migration completed successfully! " . implode(" ", $messages);
        $message_type = 'success';

    } catch (PDOException $e) {
        $message = "Migration failed: " . $e->getMessage();
        $message_type = 'error';
    }
}
?>

<div class="min-h-screen bg-blue-100 p-6">
    <div class="container mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow-xl mb-8">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-xl flex items-center justify-center mr-4">
                    <i data-feather="database" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Database Migration</h2>
                    <p class="text-slate-600">Add missing columns to support event-specific prizes and participant positions</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-lg <?php
                    echo $message_type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : '';
                    echo $message_type === 'error' ? 'bg-red-100 border border-red-400 text-red-700' : '';
                    echo $message_type === 'info' ? 'bg-blue-100 border border-blue-400 text-blue-700' : '';
                ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg mb-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i data-feather="alert-triangle" class="w-5 h-5 text-yellow-600"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Migration Required</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>The database needs to be updated to support event-specific prizes and participant positions. This migration will:</p>
                            <ul class="list-disc list-inside mt-2 space-y-1">
                                <li>Add a <code class="bg-yellow-200 px-1 rounded">prize_name</code> column to the <code class="bg-yellow-200 px-1 rounded">raffle_events</code> table</li>
                                <li>Add a <code class="bg-yellow-200 px-1 rounded">position</code> column to the <code class="bg-yellow-200 px-1 rounded">participants</code> table</li>
                                <li>Set default prize names for existing events</li>
                                <li>Enable the system to show specific prizes and participant positions</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Run Database Migration</h3>
                        <p class="text-gray-600">Click the button below to add the missing columns</p>
                    </div>
                    <button type="submit" name="run_migration"
                        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        <i data-feather="play" class="inline w-5 h-5 mr-2"></i>Run Migration
                    </button>
                </div>
            </form>

            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-2">What this migration does:</h4>
                <ol class="list-decimal list-inside text-sm text-gray-700 space-y-1">
                    <li>Checks if the <code class="bg-gray-200 px-1 rounded">prize_name</code> column exists in the <code class="bg-gray-200 px-1 rounded">raffle_events</code> table</li>
                    <li>Checks if the <code class="bg-gray-200 px-1 rounded">position</code> column exists in the <code class="bg-gray-200 px-1 rounded">participants</code> table</li>
                    <li>If missing, adds the columns</li>
                    <li>Updates existing events to have default prize names</li>
                    <li>Allows the system to display event-specific prizes and participant positions</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize Feather icons when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>

<?php include '../footer.php'; ?>
