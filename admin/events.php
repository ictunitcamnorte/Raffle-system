<?php
require_once '../config.php';

// Handle clear all events before output
if (isset($_GET['clear_all'])) {
    try {
        $pdo->beginTransaction();

        // Delete all participant-event relationships
        $pdo->exec("DELETE FROM participant_event");

        // Delete all winners
        $pdo->exec("DELETE FROM winners");

        // Delete all events
        $pdo->exec("DELETE FROM raffle_events");

        $pdo->commit();
        header("Location: events.php?success=All events cleared successfully");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: events.php?error=Failed to clear events: " . $e->getMessage());
        exit;
    }
}

// Handle delete event before any output
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $event_id = $_GET['delete'];
    try {
        $pdo->beginTransaction();

        // Delete winners for this event first
        $stmt = $pdo->prepare("DELETE FROM winners WHERE raffle_event_id = ?");
        $stmt->execute([$event_id]);

        // Delete participant-event relationships for this event
        $stmt = $pdo->prepare("DELETE FROM participant_event WHERE raffle_event_id = ?");
        $stmt->execute([$event_id]);

        // Delete the event
        $stmt = $pdo->prepare("DELETE FROM raffle_events WHERE id = ?");
        $stmt->execute([$event_id]);

        $pdo->commit();
        header("Location: events.php?deleted=1");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: events.php?error=Failed to delete event: " . $e->getMessage());
        exit;
    }
}

include '../header.php';

// Check admin authentication
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

// Handle form submission for new event
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_event'])) {
    $event_name = sanitize($_POST['event_name']);
    $event_date = $_POST['event_date'];
    $prize_name = sanitize($_POST['prize_name']);

    if (!empty($event_name) && !empty($event_date) && !empty($prize_name)) {
        $stmt = $pdo->prepare("INSERT INTO raffle_events (event_name, event_date, prize_name) VALUES (?, ?, ?)");
        $stmt->execute([$event_name, $event_date, $prize_name]);
        $success = "Event added successfully!";
    } else {
        $error = "Please fill in all fields.";
    }
}

// Fetch all events with participant count
$stmt = $pdo->query("
    SELECT re.*, COUNT(pe.participant_id) as participant_count
    FROM raffle_events re
    LEFT JOIN participant_event pe ON re.id = pe.raffle_event_id
    GROUP BY re.id
    ORDER BY re.event_date DESC
");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>

<div class="min-h-screen bg-blue-100 p-6">
    <div class="container mx-auto">
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-slate-800 mb-2 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent"></h1>
                    <p class="text-slate-600 text-lg"></p>
                </div>
                <div class="flex gap-3">
                    <button id="clearAllBtn" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        Clear All
                    </button>
                </div>
            </div>
        </div>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <!-- Add New Event Form -->
    <div class="bg-white p-8 rounded-2xl shadow-xl mb-8 border border-slate-200 backdrop-blur-sm">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                <i data-feather="plus" class="w-6 h-6 text-white"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Add New Event</h2>
                <p class="text-slate-600">Create a new raffle event to get started</p>
            </div>
        </div>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="space-y-2">
                <label for="event_name" class="block text-sm font-semibold text-slate-700">Event Name</label>
                <input type="text" id="event_name" name="event_name" required
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 bg-white text-slate-900 transition-all duration-200 placeholder-slate-400">
            </div>
            <div class="space-y-2">
                <label for="event_date" class="block text-sm font-semibold text-slate-700">Event Date</label>
                <input type="date" id="event_date" name="event_date" required
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 bg-white text-slate-900 transition-all duration-200">
            </div>
            <div class="space-y-2">
                <label for="prize_name" class="block text-sm font-semibold text-slate-700">Prize Name</label>
                <input type="text" id="prize_name" name="prize_name" required
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 bg-white text-slate-900 transition-all duration-200 placeholder-slate-400"
                    placeholder="e.g., Laptop, Gift Certificate, etc.">
            </div>
            <div class="flex items-end">
                <button type="submit" name="add_event"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                    <i data-feather="plus" class="inline w-5 h-5 mr-2"></i>Add Event
                </button>
            </div>
        </form>
    </div>

    <!-- Events List -->
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-200 backdrop-blur-sm">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mr-4">
                <i data-feather="calendar" class="w-6 h-6 text-white"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Existing Events</h2>
                <p class="text-slate-600">Manage your created raffle events</p>
            </div>
        </div>
        <?php if (empty($events)): ?>
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-feather="calendar" class="w-12 h-12 text-slate-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-600 mb-2">No Events Yet</h3>
                <p class="text-slate-500">Create your first raffle event to get started</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gradient-to-r from-slate-100 to-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider">Event Name</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider">Prize</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider">Participants</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        <?php foreach ($events as $event): ?>
                            <tr class="hover:bg-slate-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center mr-3">
                                            <i data-feather="calendar" class="w-4 h-4 text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">
                                                <?= htmlspecialchars($event['event_name']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-slate-900 font-medium">
                                        <?= date('M d, Y', strtotime($event['event_date'])) ?>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        <?= date('l', strtotime($event['event_date'])) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-slate-900 font-medium">
                                        <i class="fas fa-gift text-yellow-500 mr-1"></i>
                                        <?= htmlspecialchars($event['prize_name']) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        <i data-feather="users" class="w-3 h-3 mr-1"></i>
                                        <?= $event['participant_count'] ?> participants
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    <?= date('M d, Y H:i', strtotime($event['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="editEvent(<?= $event['id'] ?>)"
                                            class="inline-flex items-center px-3 py-2 border border-blue-300 text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 hover:border-blue-400 transition-all duration-200">
                                            <i class="fas fa-edit mr-1"></i>Edit
                                        </button>
                                        <button onclick="deleteEvent(<?= $event['id'] ?>, '<?= htmlspecialchars($event['event_name']) ?>')"
                                            class="inline-flex items-center px-3 py-2 border border-red-300 text-red-700 bg-red-50 rounded-lg hover:bg-red-100 hover:border-red-400 transition-all duration-200">
                                            <i class="fas fa-trash mr-1"></i>Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>


<!-- Modal for Clear All Confirmation -->
<div id="clearAllModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6 mx-4">
        <div class="flex items-center mb-4">
            <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <i data-feather="alert-triangle" class="w-6 h-6 text-red-600"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Confirm Clear All Events</h3>
            </div>
        </div>
        <p class="text-gray-600 mb-6">Are you sure you want to clear <strong>ALL</strong> events? This action cannot be undone and will also clear all winners and participant linkages.</p>
        <div class="flex justify-end gap-3">
            <button id="cancelClearAll" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-800 transition duration-200 font-medium">
                Cancel
            </button>
            <a href="?clear_all=1" id="confirmClearAll" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white transition duration-200 font-medium">
                Clear All
            </a>
        </div>
    </div>
</div>

<!-- Success Modal for Event Added -->
<div id="eventAddedModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="eventAddedModalContent">
        <div class="p-6">
            <div class="flex items-center justify-center mb-4">
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-bold text-center text-gray-900 mb-2">Success!</h3>
            <p class="text-gray-600 text-center mb-6">Event has been added successfully.</p>
            <div class="flex justify-center">
                <button onclick="hideEventAddedModal()" class="bg-green-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-green-700 transition duration-200">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal for Event Deleted -->
<div id="eventDeletedModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="eventDeletedModalContent">
        <div class="p-6">
            <div class="flex items-center justify-center mb-4">
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-bold text-center text-gray-900 mb-2">Success!</h3>
            <p class="text-gray-600 text-center mb-6">Event has been deleted successfully.</p>
            <div class="flex justify-center">
                <button onclick="hideEventDeletedModal()" class="bg-green-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-green-700 transition duration-200">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal for Event Updated -->
<div id="eventUpdatedModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="eventUpdatedModalContent">
        <div class="p-6">
            <div class="flex items-center justify-center mb-4">
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-bold text-center text-gray-900 mb-2">Success!</h3>
            <p class="text-gray-600 text-center mb-6">Event has been updated successfully.</p>
            <div class="flex justify-center">
                <button onclick="hideEventUpdatedModal()" class="bg-green-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-green-700 transition duration-200">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Modal functionality for Clear All confirmation
document.addEventListener('DOMContentLoaded', function() {
    const clearAllBtn = document.getElementById('clearAllBtn');
    const clearAllModal = document.getElementById('clearAllModal');
    const cancelClearAll = document.getElementById('cancelClearAll');
    const confirmClearAll = document.getElementById('confirmClearAll');

    // Show modal when Clear All button is clicked
    clearAllBtn.addEventListener('click', function() {
        clearAllModal.classList.remove('hidden');
    });

    // Hide modal when Cancel button is clicked
    cancelClearAll.addEventListener('click', function() {
        clearAllModal.classList.add('hidden');
    });

    // Hide modal when clicking outside the modal content
    clearAllModal.addEventListener('click', function(e) {
        if (e.target === clearAllModal) {
            clearAllModal.classList.add('hidden');
        }
    });

    // Handle confirm action (the link will handle the navigation)
    confirmClearAll.addEventListener('click', function() {
        clearAllModal.classList.add('hidden');
    });
});

// Function to handle event deletion with confirmation
function deleteEvent(eventId, eventName) {
    if (confirm(`Are you sure you want to delete the event "${eventName}"? This action cannot be undone.`)) {
        window.location.href = `?delete=${eventId}`;
    }
}

function editEvent(eventId) {
    // Redirect to the edit event page with the event ID as a query parameter
    window.location.href = `edit_event.php?id=${eventId}`;
}

// Show modals for success messages if present
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('deleted')) {
        showEventDeletedModal();
        // Remove the query param from URL without reload
        history.replaceState(null, '', window.location.pathname);
    }
    if (urlParams.has('success')) {
        showEventAddedModal();
        history.replaceState(null, '', window.location.pathname);
    }
    if (urlParams.has('updated')) {
        showEventUpdatedModal();
        history.replaceState(null, '', window.location.pathname);
    }
});

function showEventAddedModal() {
    const modal = document.getElementById('eventAddedModal');
    const modalContent = document.getElementById('eventAddedModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function hideEventAddedModal() {
    const modal = document.getElementById('eventAddedModal');
    const modalContent = document.getElementById('eventAddedModalContent');
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function showEventDeletedModal() {
    const modal = document.getElementById('eventDeletedModal');
    const modalContent = document.getElementById('eventDeletedModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function hideEventDeletedModal() {
    const modal = document.getElementById('eventDeletedModal');
    const modalContent = document.getElementById('eventDeletedModalContent');
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function showEventUpdatedModal() {
    const modal = document.getElementById('eventUpdatedModal');
    const modalContent = document.getElementById('eventUpdatedModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function hideEventUpdatedModal() {
    const modal = document.getElementById('eventUpdatedModal');
    const modalContent = document.getElementById('eventUpdatedModalContent');
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}
</script>
