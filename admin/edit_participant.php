<?php
require_once '../config.php';

if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

$participant_id = intval($_GET['id'] ?? 0);

if ($participant_id <= 0) {
    header("Location: participants.php?error=Invalid participant ID.");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $middle_name = sanitize($_POST['middle_name']);
    $last_name = sanitize($_POST['last_name']);
    $extension_name = sanitize($_POST['extension_name']);
    $school_id = intval($_POST['school']);
    $position = sanitize($_POST['position']);
    $deped_email = sanitize($_POST['deped_email']);
    $phone_number = sanitize($_POST['phone_number']);

    // Validate DepEd email domain (case insensitive)
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@deped\.gov\.ph$/i', $deped_email)) {
        $error = "Invalid DepEd email address.";
    }

    // Validate phone number (exactly 11 digits, numbers only)
    if (!preg_match('/^[0-9]{11}$/', $phone_number)) {
        $error = "Phone number must be exactly 11 digits and contain only numbers.";
    }

    if (!isset($error)) {
        // Check for duplicate deped_email excluding current participant
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM participants WHERE deped_email = ? AND id != ?");
        $stmt->execute([$deped_email, $participant_id]);
        if ($stmt->fetchColumn() > 0) {
            $error = "This DepEd email is already registered by another participant.";
        }
    }

    if (!isset($error)) {
        $stmt = $pdo->prepare("UPDATE participants SET first_name = ?, middle_name = ?, last_name = ?, extension_name = ?, school_id = ?, position = ?, deped_email = ?, phone_number = ? WHERE id = ?");
        if ($stmt->execute([$first_name, $middle_name, $last_name, $extension_name, $school_id, $position, $deped_email, $phone_number, $participant_id])) {
            header("Location: participants.php?success=Participant updated successfully.");
            exit;
        } else {
            $error = "Failed to update participant. Please try again.";
        }
    }
} else {
    // Fetch participant data
    $stmt = $pdo->prepare("SELECT * FROM participants WHERE id = ?");
    $stmt->execute([$participant_id]);
    $participant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$participant) {
        header("Location: participants.php?error=Participant not found.");
        exit;
    }
}

// Fetch districts and schools for dropdowns
$districts = $pdo->query("SELECT id, district_name FROM districts ORDER BY district_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$schools = [];
if (!empty($participant['school_id'])) {
    $stmt = $pdo->prepare("SELECT s.id, s.school_name, s.district_id FROM schools s WHERE s.id = ?");
    $stmt->execute([$participant['school_id']]);
    $school = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($school) {
        $schools = $pdo->prepare("SELECT id, school_name FROM schools WHERE district_id = ? ORDER BY school_name ASC");
        $schools->execute([$school['district_id']]);
        $schools = $schools->fetchAll(PDO::FETCH_ASSOC);
        $selected_district_id = $school['district_id'];
    }
} else {
    $selected_district_id = null;
}

include '../header.php';
?>

<div class="max-w-5xl mx-auto p-8 bg-white rounded-xl shadow-lg">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-800">Edit Participant</h1>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6 text-center font-medium">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label for="first_name" class="block text-lg font-semibold mb-3 text-gray-700">First Name <span class="text-red-600">*</span></label>
                <input type="text" id="first_name" name="first_name" required value="<?= htmlspecialchars($participant['first_name'] ?? '') ?>"
                    class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
            </div>
            <div>
                <label for="middle_name" class="block text-lg font-semibold mb-3 text-gray-700">Middle Name</label>
                <input type="text" id="middle_name" name="middle_name" value="<?= htmlspecialchars($participant['middle_name'] ?? '') ?>"
                    class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
            </div>
            <div>
                <label for="last_name" class="block text-lg font-semibold mb-3 text-gray-700">Last Name <span class="text-red-600">*</span></label>
                <input type="text" id="last_name" name="last_name" required value="<?= htmlspecialchars($participant['last_name'] ?? '') ?>"
                    class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
            </div>
            <div>
                <label for="extension_name" class="block text-lg font-semibold mb-3 text-gray-700">Extension Name</label>
                <input type="text" id="extension_name" name="extension_name" value="<?= htmlspecialchars($participant['extension_name'] ?? '') ?>"
                    class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
            </div>
            <div>
                <label for="district" class="block text-lg font-semibold mb-3 text-gray-700">District</label>
                <select id="district" name="district" class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
                    <option value="">Select District</option>
                    <?php foreach ($districts as $district): ?>
                        <option value="<?= $district['id'] ?>" <?= (isset($selected_district_id) && $selected_district_id == $district['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($district['district_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="school" class="block text-lg font-semibold mb-3 text-gray-700">School</label>
                <select id="school" name="school" class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg" <?= empty($schools) ? 'disabled' : '' ?>>
                    <option value="">Select School</option>
                    <?php foreach ($schools as $school_option): ?>
                        <option value="<?= $school_option['id'] ?>" <?= ($participant['school_id'] == $school_option['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($school_option['school_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="deped_email" class="block text-lg font-semibold mb-3 text-gray-700">DepEd Email <span class="text-red-600">*</span></label>
                <input type="email" id="deped_email" name="deped_email" required value="<?= htmlspecialchars($participant['deped_email'] ?? '') ?>"
                    class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
            </div>
            <div>
                <label for="phone_number" class="block text-lg font-semibold mb-3 text-gray-700">Phone Number <span class="text-red-600">*</span></label>
                <input type="tel" id="phone_number" name="phone_number" required minlength="11" maxlength="11" pattern="[0-9]{11}"
                    value="<?= htmlspecialchars($participant['phone_number'] ?? '') ?>"
                    class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
            </div>
            <div>
                <label for="position" class="block text-lg font-semibold mb-3 text-gray-700">Position</label>
                <input type="text" id="position" name="position" value="<?= htmlspecialchars($participant['position'] ?? '') ?>"
                    class="w-full rounded-lg border border-gray-300 p-4 focus:outline-none focus:ring-4 focus:ring-blue-400 focus:border-blue-500 transition duration-200 text-lg">
            </div>
        </div>

        <div class="pt-8 flex justify-end space-x-6">
            <a href="participants.php" class="px-8 py-4 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 hover:border-gray-400 transition duration-300 font-medium text-lg">
                Cancel
            </a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-400 transition duration-300 font-medium text-lg">
                Save Changes
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('district').addEventListener('change', function() {
    const districtId = this.value;
    const schoolSelect = document.getElementById('school');

    if (districtId) {
        schoolSelect.disabled = false;
        schoolSelect.innerHTML = '<option>Loading...</option>';

        fetch(`../admin/api_get_schools.php?district_id=${districtId}`)
            .then(response => response.json())
            .then(data => {
                schoolSelect.innerHTML = '<option value="">Select School</option>';
                data.forEach(school => {
                    const option = document.createElement('option');
                    option.value = school.id;
                    option.textContent = school.name;
                    schoolSelect.appendChild(option);
                });
            })
            .catch(() => {
                schoolSelect.innerHTML = '<option value="">Error loading schools</option>';
            });
    } else {
        schoolSelect.disabled = true;
        schoolSelect.innerHTML = '<option value="">Select School</option>';
    }
});
</script>

<?php include '../footer.php'; ?>
