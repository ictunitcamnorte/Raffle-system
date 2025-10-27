<?php
require_once '../config.php';

// Check admin authentication - must happen before any output
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

// Get event ID from URL
$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$event_id) {
    header("Location: events.php");
    exit;
}

// Fetch event data
$stmt = $pdo->prepare("SELECT * FROM raffle_events WHERE id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    header("Location: events.php");
    exit;
}

// Handle form submission - must happen before any output
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_event'])) {
    $event_name = sanitize($_POST['event_name']);
    $event_date = $_POST['event_date'];
    $prize_name = sanitize($_POST['prize_name']);

    if (!empty($event_name) && !empty($event_date) && !empty($prize_name)) {
        $stmt = $pdo->prepare("UPDATE raffle_events SET event_name = ?, event_date = ?, prize_name = ? WHERE id = ?");
        $stmt->execute([$event_name, $event_date, $prize_name, $event_id]);
        header("Location: events.php?updated=1");
        exit;
    } else {
        $error = "Please fill in all fields.";
    }
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

include '../header.php';
?>

<div class="min-h-screen bg-blue-100 p-6">
    <div class="container mx-auto max-w-4xl">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="events.php" class="mr-4 p-2 bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                        <i data-feather="arrow-left" class="w-5 h-5 text-slate-600"></i>
                    </a>
                    <div>
                        <h1 class="text-4xl font-bold text-slate-800 mb-2 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Edit Event</h1>
                        <p class="text-slate-600 text-lg">Update event details</p>
                    </div>
                </div>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Edit Event Form -->
        <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-200 backdrop-blur-sm">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                    <i data-feather="edit" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Edit Event Details</h2>
                    <p class="text-slate-600">Modify the event information below</p>
                </div>
            </div>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label for="event_name" class="block text-sm font-semibold text-slate-700">Event Name</label>
                    <input type="text" id="event_name" name="event_name" required
                        value="<?= htmlspecialchars($event['event_name']) ?>"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 bg-white text-slate-900 transition-all duration-200 placeholder-slate-400">
                </div>
                <div class="space-y-2">
                    <label for="event_date" class="block text-sm font-semibold text-slate-700">Event Date</label>
                    <input type="date" id="event_date" name="event_date" required
                        value="<?= $event['event_date'] ?>"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 bg-white text-slate-900 transition-all duration-200">
                </div>
                <div class="space-y-2">
                    <label for="prize_name" class="block text-sm font-semibold text-slate-700">Prize Name</label>
                    <input type="text" id="prize_name" name="prize_name" required
                        value="<?= htmlspecialchars($event['prize_name']) ?>"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 bg-white text-slate-900 transition-all duration-200 placeholder-slate-400"
                        placeholder="e.g., Laptop, Gift Certificate, etc.">
                </div>
                <div class="md:col-span-3 flex gap-4">
                    <button type="submit" name="update_event"
                        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        <i data-feather="save" class="inline w-5 h-5 mr-2"></i>Update Event
                    </button>
                    <a href="events.php"
                        class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        <i data-feather="x" class="inline w-5 h-5 mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Initialize Feather icons
document.addEventListener('DOMContentLoaded', function() {
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
});
</script>
