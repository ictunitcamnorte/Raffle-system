<?php
require_once '../config.php';

// Handle clear all participants before output
if (isset($_GET['clear_all'])) {
    try {
        $pdo->beginTransaction();

        // Delete all participant-event relationships
        $pdo->exec("DELETE FROM participant_event");

        // Delete all winners
        $pdo->exec("DELETE FROM winners");

        // Delete all participants
        $pdo->exec("DELETE FROM participants");

        $pdo->commit();
        header("Location: participants.php?success=All participants cleared successfully");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: participants.php?error=Failed to clear participants: " . $e->getMessage());
        exit;
    }
}

include '../header.php';

// Check admin authentication
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

// Handle search and sort
$search = $_GET['search'] ?? '';
$search_type = $_GET['search_type'] ?? 'all';
$sort_by = $_GET['sort'] ?? 'created_at';
$sort_order = $_GET['order'] ?? 'DESC';

$query = "SELECT p.*, s.school_name, d.district_name, p.position
          FROM participants p
          LEFT JOIN schools s ON p.school_id = s.id
          LEFT JOIN districts d ON s.district_id = d.id";
$params = [];
$where_conditions = [];

if (!empty($search)) {
if ($search_type === 'all') {
    $where_conditions[] = "(p.deped_email LIKE ? OR p.phone_number LIKE ? OR p.first_name LIKE ? OR p.last_name LIKE ? OR s.school_name LIKE ? OR d.district_name LIKE ? OR p.position LIKE ?)";
    $params = array_fill(0, 7, "%$search%");
    } elseif ($search_type === 'deped_email') {
        $where_conditions[] = "p.deped_email LIKE ?";
        $params[] = "%$search%";
    } elseif ($search_type === 'phone_number') {
        $where_conditions[] = "p.phone_number LIKE ?";
        $params[] = "%$search%";
    } elseif ($search_type === 'name') {
        $where_conditions[] = "(p.first_name LIKE ? OR p.last_name LIKE ? OR p.middle_name LIKE ?)";
        $params = array_fill(0, 3, "%$search%");
    } elseif ($search_type === 'school') {
        $where_conditions[] = "s.school_name LIKE ?";
        $params[] = "%$search%";
    }
}

if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

// Validate sort column
$allowed_sort_columns = ['first_name', 'last_name', 'deped_email', 'phone_number', 'school_name', 'district_name', 'created_at'];
if (!in_array($sort_by, $allowed_sort_columns)) {
    $sort_by = 'created_at';
}

// Validate sort order
if (!in_array(strtoupper($sort_order), ['ASC', 'DESC'])) {
    $sort_order = 'DESC';
}

// Handle sorting for joined columns
$sort_column = $sort_by;
if ($sort_by === 'school') {
    $sort_column = 'school_name';
} elseif ($sort_by === 'district') {
    $sort_column = 'district_name';
}

$query .= " ORDER BY $sort_column $sort_order";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getSortLink($column, $current_sort, $current_order, $search, $search_type) {
    $new_order = ($current_sort === $column && $current_order === 'ASC') ? 'DESC' : 'ASC';
    $params = [];
    if (!empty($search)) $params[] = "search=" . urlencode($search);
    if (!empty($search_type) && $search_type !== 'all') $params[] = "search_type=" . urlencode($search_type);
    $params[] = "sort=" . $column;
    $params[] = "order=" . $new_order;
    return "?" . implode("&", $params);
}

function getSortIcon($column, $current_sort, $current_order) {
    if ($current_sort !== $column) {
        return '<i data-feather="chevron-up" class="inline w-3 h-3 ml-1 opacity-30"></i>';
    }
    return $current_order === 'ASC'
        ? '<i data-feather="chevron-up" class="inline w-3 h-3 ml-1 text-blue-600"></i>'
        : '<i data-feather="chevron-down" class="inline w-3 h-3 ml-1 text-blue-600"></i>';
}
?>

<div class="min-h-screen bg-blue-100 p-6">
    <div class="container mx-auto">
    <!-- Modal for Clear All Confirmation -->
    <div id="clearAllModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6 mx-4">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i data-feather="alert-triangle" class="w-6 h-6 text-red-600"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Confirm Clear All Participants</h3>
                </div>
            </div>
            <p class="text-gray-600 mb-6">Are you sure you want to clear <strong>ALL</strong> participants? This action cannot be undone and will also clear all winners and event linkages.</p>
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

    <!-- Success/Error Messages -->
    <?php if (isset($_GET['success'])): ?>
        <div id="success-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline"> <?= htmlspecialchars($_GET['success']) ?></span>
        </div>
        <script>
            setTimeout(() => {
                const successMessage = document.getElementById('success-message');
                if (successMessage) {
                    successMessage.style.display = 'none';
                }
            }, 2000);
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div id="error-message" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline"> <?= htmlspecialchars($_GET['error']) ?></span>
        </div>
        <script>
            setTimeout(() => {
                const errorMessage = document.getElementById('error-message');
                if (errorMessage) {
                    errorMessage.style.display = 'none';
                }
            }, 2000);
        </script>
    <?php endif; ?>

    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>

            </div>
            <div class="flex gap-3">
                <button id="clearAllBtn" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-medium transition duration-300 transform hover:scale-105">
                    <i data-feather="trash-2" class="inline w-5 h-5 mr-2"></i> Clear All
                </button>
                <a href="add_participant.php" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-medium transition duration-300 transform hover:scale-105">
                    <i data-feather="user-plus" class="inline w-5 h-5 mr-2"></i> Add Participant
                </a>
            </div>
        </div>
    </div>

    <!-- Modern Search Form -->
    <div class="bg-gradient-to-r from-blue-50 to-blue-50 p-6 rounded-xl shadow-lg mb-8 border border-blue-100">
        <div class="flex items-center mb-4">
            <div class="flex items-center space-x-2">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <span class="text-blue-600 font-bold text-lg">🔍</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Search & Filter Participants</h3>
            </div>
        </div>

        <form method="GET" class="space-y-4">
            <!-- Search Input -->
            <div class="relative">
                <input type="text" id="search" name="search" value="<?= sanitize($search) ?>"
                    placeholder="Search participants by name, email, phone, school, or position..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white shadow-sm hover:shadow-md">
                <?php if (!empty($search)): ?>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <a href="participants.php" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                            <span class="text-lg">×</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Filter Dropdown and Actions -->
            <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-end">
                <div class="flex-1 max-w-xs">
                    <label for="search_type" class="block text-sm font-medium text-gray-700 mb-2">
                        Filter by
                    </label>
                    <select id="search_type" name="search_type"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white shadow-sm hover:shadow-md">
                        <option value="all" <?= $search_type === 'all' ? 'selected' : '' ?>>All Fields</option>
                        <option value="name" <?= $search_type === 'name' ? 'selected' : '' ?>>Name</option>
                        <option value="deped_email" <?= $search_type === 'deped_email' ? 'selected' : '' ?>>DepEd Email</option>
                        <option value="phone_number" <?= $search_type === 'phone_number' ? 'selected' : '' ?>>Phone Number</option>
                        <option value="school" <?= $search_type === 'school' ? 'selected' : '' ?>>School</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        🔍 Search
                    </button>

                    <?php if (!empty($search) || $search_type !== 'all'): ?>
                        <a href="participants.php"
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white font-medium rounded-lg hover:from-gray-600 hover:to-gray-700 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            🔄 Reset
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Search Stats -->
            <?php if (!empty($search)): ?>
                <div class="flex items-center space-x-4 text-sm text-gray-600 bg-white/50 rounded-lg p-3">
                    <div class="flex items-center space-x-1">
                        <span>ℹ️</span>
                        <span>Searching for: <strong>"<?= sanitize($search) ?>"</strong></span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <span>👥</span>
                        <span>Found: <strong><?= count($participants) ?> participants</strong></span>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Participants Table -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold mb-4">Participants (<?= count($participants) ?>)</h2>
        <?php if (empty($participants)): ?>
            <p class="text-gray-500">No participants found.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                <a href="<?= getSortLink('last_name', $sort_by, $sort_order, $search, $search_type) ?>" class="hover:text-gray-700 flex items-center">
                                    Name <?= getSortIcon('last_name', $sort_by, $sort_order) ?>
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                <a href="<?= getSortLink('deped_email', $sort_by, $sort_order, $search, $search_type) ?>" class="hover:text-gray-700 flex items-center">
                                    DepEd Email <?= getSortIcon('deped_email', $sort_by, $sort_order) ?>
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                <a href="<?= getSortLink('phone_number', $sort_by, $sort_order, $search, $search_type) ?>" class="hover:text-gray-700 flex items-center">
                                    Phone <?= getSortIcon('phone_number', $sort_by, $sort_order) ?>
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                <a href="<?= getSortLink('district', $sort_by, $sort_order, $search, $search_type) ?>" class="hover:text-gray-700 flex items-center">
                                    District <?= getSortIcon('district', $sort_by, $sort_order) ?>
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                <a href="<?= getSortLink('school', $sort_by, $sort_order, $search, $search_type) ?>" class="hover:text-gray-700 flex items-center">
                                    School <?= getSortIcon('school', $sort_by, $sort_order) ?>
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Position</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                <a href="<?= getSortLink('created_at', $sort_by, $sort_order, $search, $search_type) ?>" class="hover:text-gray-700 flex items-center">
                                    Registered <?= getSortIcon('created_at', $sort_by, $sort_order) ?>
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($participants as $participant): ?>
                            <tr>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($participant['first_name'] . ' ' . $participant['middle_name'] . ' ' . $participant['last_name'] . ' ' . $participant['extension_name']) ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($participant['deped_email']) ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($participant['phone_number']) ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($participant['district_name'] ?? '') ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($participant['school_name'] ?? '') ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($participant['position'] ?? '') ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                    <?= date('M d, Y H:i', strtotime($participant['created_at'])) ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm font-medium">
                                    <a href="edit_participant.php?id=<?= $participant['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                    <a href="delete_participant.php?id=<?= $participant['id'] ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this participant?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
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
</script>

<?php include '../footer.php'; ?>
