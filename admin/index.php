<?php
include '../header.php';

if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header('Location: login.php');
    exit;
}

// Get stats
$total_participants = $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn();
$total_winners = $pdo->query("SELECT COUNT(*) FROM winners")->fetchColumn();
$eligible_participants = $pdo->query("SELECT COUNT(*) FROM participants WHERE has_won = 0")->fetchColumn();
$total_events = $pdo->query("SELECT COUNT(*) FROM raffle_events")->fetchColumn();
?>

<div class="min-h-screen bg-blue-100 p-6">
    <div class="container mx-auto">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i data-feather="users" class="w-6 h-6 text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Participants</p>
                        <p class="text-2xl font-bold text-gray-800"><?= $total_participants ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full">
                        <i data-feather="trophy" class="w-6 h-6 text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Winners</p>
                        <p class="text-2xl font-bold text-gray-800"><?= $total_winners ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i data-feather="user-check" class="w-6 h-6 text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Eligible Participants</p>
                        <p class="text-2xl font-bold text-gray-800"><?= $eligible_participants ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i data-feather="calendar" class="w-6 h-6 text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Raffle Events</p>
                        <p class="text-2xl font-bold text-gray-800"><?= $total_events ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="import.php" class="bg-blue-500 hover:bg-blue-600 text-white p-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                    <i data-feather="upload" class="w-6 h-6 mb-2 mx-auto"></i>
                    <span class="font-medium">Import Participants</span>
                </a>
                <a href="export.php" class="bg-green-500 hover:bg-green-600 text-white p-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                    <i data-feather="download" class="w-6 h-6 mb-2 mx-auto"></i>
                    <span class="font-medium">Export Data</span>
                </a>
                <a href="winners.php" class="bg-purple-500 hover:bg-purple-600 text-white p-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                    <i data-feather="gift" class="w-6 h-6 mb-2 mx-auto"></i>
                    <span class="font-medium">View Winners</span>
                </a>
                <a href="draw.php" class="bg-red-500 hover:bg-red-600 text-white p-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                    <i data-feather="shuffle" class="w-6 h-6 mb-2 mx-auto"></i>
                    <span class="font-medium">Draw Winner</span>
                </a>
                <a href="events.php" class="bg-indigo-500 hover:bg-indigo-600 text-white p-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                    <i data-feather="calendar" class="w-6 h-6 mb-2 mx-auto"></i>
                    <span class="font-medium">Manage Events</span>
                </a>
                <a href="add_participant.php" class="bg-orange-500 hover:bg-orange-600 text-white p-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                    <i data-feather="user-plus" class="w-6 h-6 mb-2 mx-auto"></i>
                    <span class="font-medium">Add Participant</span>
                </a>
                <a href="participants.php" class="bg-teal-500 hover:bg-teal-600 text-white p-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                    <i data-feather="users" class="w-6 h-6 mb-2 mx-auto"></i>
                    <span class="font-medium">View Participants</span>
                </a>
            </div>
        </div>

        <!-- Recent Winners -->
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Winners</h2>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Winner</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Prize Category</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Draw Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("
                            SELECT CONCAT(p.first_name, ' ', p.last_name) AS winner_name,
                                   COALESCE(r.prize_name, w.prize_category, 'General Prize') AS prize_category, w.draw_date
                            FROM winners w
                            JOIN participants p ON w.participant_id = p.id
                            LEFT JOIN raffle_events r ON w.raffle_event_id = r.id
                            ORDER BY w.draw_date DESC LIMIT 5
                        ");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr class="border-t">
                                <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['winner_name']) ?></td>
                                <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['prize_category']) ?></td>
                                <td class="px-4 py-2 text-sm text-gray-900"><?= date('M d, Y H:i', strtotime($row['draw_date'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize Feather icons when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        } else {
            // Fallback: try again after a short delay if feather is not loaded yet
            setTimeout(function() {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }, 100);
        }
    });
</script>

<?php include '../footer.php'; ?>
