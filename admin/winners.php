<?php
require_once '../config.php';

// Check admin authentication
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

// Handle clear all winners before output
if (isset($_GET['clear_all'])) {
    try {
        $pdo->beginTransaction();

        // Delete all winners
        $pdo->exec("DELETE FROM winners");

        $pdo->commit();
        header("Location: winners.php?success=All winners cleared successfully");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: winners.php?error=Failed to clear winners: " . $e->getMessage());
        exit;
    }
}

include '../header.php';
?>

<div class="min-h-screen bg-blue-100 p-6">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-800">All Winners</h2>
                    <div class="flex items-center space-x-2">
                        <i data-feather="trophy" class="w-5 h-5 text-yellow-500"></i>
                        <span class="text-sm text-gray-600">Total Winners:
                            <?php
                            $total_winners = $pdo->query("SELECT COUNT(*) FROM winners")->fetchColumn();
                            echo $total_winners;
                            ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
                <div id="success-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mx-6 mt-4" role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline"> <?= htmlspecialchars($_GET['success']) ?></span>
                </div>
                <script>
                    setTimeout(() => {
                        const successMessage = document.getElementById('success-message');
                        if (successMessage) {
                            successMessage.style.display = 'none';
                        }
                    }, 3000);
                </script>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div id="error-message" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 mx-6 mt-4" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline"> <?= htmlspecialchars($_GET['error']) ?></span>
                </div>
                <script>
                    setTimeout(() => {
                        const errorMessage = document.getElementById('error-message');
                        if (errorMessage) {
                            errorMessage.style.display = 'none';
                        }
                    }, 3000);
                </script>
            <?php endif; ?>

            <!-- Search and Actions Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Search Form -->
                    <div class="flex-1 max-w-md">
                        <form method="GET" class="relative">
                            <div class="relative">
                                <input type="text" id="search" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                    placeholder="Search winners by name..."
                                    class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-feather="search" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <?php if (!empty($_GET['search'])): ?>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <a href="winners.php" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                                            <span class="text-lg">×</span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="mt-2 w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                <i data-feather="search" class="inline w-4 h-4 mr-2"></i>Search
                            </button>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button id="clearAllBtn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition duration-300 flex items-center">
                            <i data-feather="trash-2" class="w-4 h-4 mr-2"></i> Clear All
                        </button>
                    </div>
                </div>

                <!-- Search Stats -->
                <?php if (!empty($_GET['search'])): ?>
                    <div class="mt-4 flex items-center space-x-4 text-sm text-gray-600 bg-gray-50 rounded-lg p-3">
                        <div class="flex items-center space-x-1">
                            <span>ℹ️</span>
                            <span>Searching for: <strong>"<?= htmlspecialchars($_GET['search']) ?>"</strong></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i data-feather="user" class="inline w-4 h-4 mr-1"></i> Winner Name
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i data-feather="gift" class="inline w-4 h-4 mr-1"></i> Prize Category
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i data-feather="calendar" class="inline w-4 h-4 mr-1"></i> Event
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i data-feather="clock" class="inline w-4 h-4 mr-1"></i> Draw Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i data-feather="settings" class="inline w-4 h-4 mr-1"></i> Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        // Handle search functionality
                        $search = $_GET['search'] ?? '';
                        $query = "
                            SELECT w.id, CONCAT(p.first_name, ' ', p.last_name) AS winner_name, p.position,
                                   COALESCE(r.prize_name, w.prize_category, 'General Prize') AS prize_category,
                                   COALESCE(r.event_name, 'General Event') AS event_name,
                                   w.draw_date
                            FROM winners w
                            JOIN participants p ON w.participant_id = p.id
                            LEFT JOIN raffle_events r ON w.raffle_event_id = r.id
                        ";
                        $params = [];

                        if (!empty($search)) {
                            $query .= " WHERE (p.first_name LIKE ? OR p.last_name LIKE ? OR CONCAT(p.first_name, ' ', p.last_name) LIKE ?)";
                            $search_param = "%$search%";
                            $params = [$search_param, $search_param, $search_param];
                        }

                        $query .= " ORDER BY w.draw_date DESC";

                        $stmt = $pdo->prepare($query);
                        $stmt->execute($params);
                        $count = 0;
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            $count++;
                            $bg_class = $count % 2 == 0 ? 'bg-gray-50' : 'bg-white';
                        ?>
                            <tr class="<?= $bg_class ?> hover:bg-blue-50 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                                                <span class="text-sm font-medium text-white">
                                                    <?= strtoupper(substr($row['winner_name'], 0, 1)) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?= htmlspecialchars($row['winner_name']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i data-feather="gift" class="w-3 h-3 mr-1"></i>
                                        <?= htmlspecialchars($row['prize_category']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <i data-feather="calendar" class="inline w-4 h-4 mr-1 text-gray-400"></i>
                                    <?= htmlspecialchars($row['event_name']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <i data-feather="clock" class="inline w-4 h-4 mr-1 text-gray-400"></i>
                                    <?= date('M d, Y H:i', strtotime($row['draw_date'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="delete_winner.php?id=<?= $row['id'] ?>"
                                       class="text-red-600 hover:text-red-900 transition duration-200"
                                       onclick="return confirm('Are you sure you want to delete this winner?')">
                                        <i data-feather="trash-2" class="inline w-4 h-4 mr-1"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($count == 0): ?>
                <div class="p-12 text-center">
                    <i data-feather="trophy" class="w-16 h-16 text-gray-300 mx-auto mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Winners Found</h3>
                    <p class="text-gray-500">
                        <?php if (!empty($search)): ?>
                            No winners match your search criteria.
                        <?php else: ?>
                            Winners will appear here once the raffle draws begin.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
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
                <h3 class="text-lg font-semibold text-gray-900">Confirm Clear All Winners</h3>
            </div>
        </div>
        <p class="text-gray-600 mb-6">Are you sure you want to clear <strong>ALL</strong> winners? This action cannot be undone.</p>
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

        // Modal functionality for Clear All confirmation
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
</script>

<?php include '../footer.php'; ?>
