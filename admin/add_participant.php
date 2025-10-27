<?php
require_once '../config.php';

if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $middle_name = sanitize($_POST['middle_name']);
    $last_name = sanitize($_POST['last_name']);
    $extension_name = sanitize($_POST['extension_name']);
    $school_id = isset($_POST['school']) ? intval($_POST['school']) : null;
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
        // Check for duplicate deped_email
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM participants WHERE deped_email = ?");
        $stmt->execute([$deped_email]);
        if ($stmt->fetchColumn() > 0) {
            $error = "This DepEd email is already registered.";
        }
    }

    if (!isset($error)) {
        $stmt = $pdo->prepare("INSERT INTO participants (first_name, middle_name, last_name, extension_name, school_id, position, deped_email, phone_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$first_name, $middle_name, $last_name, $extension_name, $school_id, $position, $deped_email, $phone_number])) {
            header("Location: participants.php?success=Participant added successfully.");
            exit;
        } else {
            $error = "Failed to add participant. Please try again.";
        }
    }
}

// Fetch districts and schools for dropdowns
$districts = $pdo->query("SELECT id, district_name FROM districts ORDER BY district_name ASC")->fetchAll(PDO::FETCH_ASSOC);

include '../header.php';
?>

<div class="min-h-screen bg-blue-100">
    <div class="container mx-auto p-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Add New Participant</h1>
        <p class="text-gray-600">Manually add a new participant to the raffle system</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-xl shadow-lg">
        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- First Name -->
                <div class="relative">
                    <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="user" class="inline w-4 h-4 mr-1"></i> First Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="first_name" name="first_name" required
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                </div>

                <!-- Middle Name -->
                <div class="relative">
                    <label for="middle_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="user" class="inline w-4 h-4 mr-1"></i> Middle Name
                    </label>
                    <input type="text" id="middle_name" name="middle_name"
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                </div>

                <!-- Last Name -->
                <div class="relative">
                    <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="user" class="inline w-4 h-4 mr-1"></i> Last Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="last_name" name="last_name" required
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                </div>

                <!-- Extension Name -->
                <div class="relative">
                    <label for="extension_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="user" class="inline w-4 h-4 mr-1"></i> Extension Name
                    </label>
                    <input type="text" id="extension_name" name="extension_name" placeholder="Leave if none"
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                </div>

                <!-- District -->
                <div class="relative">
                    <label for="district" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="map-pin" class="inline w-4 h-4 mr-1"></i> District <span class="text-red-500">*</span>
                    </label>
                    <select id="district" name="district" required
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                        <option value="">Select District</option>
                        <?php foreach ($districts as $district): ?>
                            <option value="<?= $district['id'] ?>"><?= htmlspecialchars($district['district_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- School -->
                <div class="relative">
                    <label for="school" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="home" class="inline w-4 h-4 mr-1"></i> School <span class="text-red-500">*</span>
                    </label>
                    <select id="school" name="school" required disabled
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed">
                        <option value="">Select School</option>
                    </select>
                </div>
            </div>

            <!-- Position -->
            <div class="relative">
                <label for="position" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i data-feather="briefcase" class="inline w-4 h-4 mr-1"></i> Position
                </label>
                <input type="text" id="position" name="position"
                    placeholder="e.g., Teacher, Principal"
                    class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
            </div>

            <!-- DepEd Email -->
            <div class="relative">
                <label for="deped_email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i data-feather="mail" class="inline w-4 h-4 mr-1"></i> DepEd Email <span class="text-red-500">*</span>
                </label>
                <input type="email" id="deped_email" name="deped_email" required
                    placeholder="example@deped.gov.ph"
                    class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                <p class="mt-1 text-sm text-gray-500">Must be a valid DepEd email address</p>
            </div>

            <!-- Phone Number -->
            <div class="relative">
                <label for="phone_number" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i data-feather="phone" class="inline w-4 h-4 mr-1"></i> Phone Number <span class="text-red-500">*</span>
                </label>
                <input type="tel" id="phone_number" name="phone_number" required minlength="11" maxlength="11" pattern="[0-9]{11}"
                    placeholder="09123456789"
                    class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                <p class="text-xs text-gray-500 mt-1">Enter 11-digit phone number (numbers only)</p>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold py-4 px-6 rounded-lg hover:from-blue-600 hover:to-blue-700 transform hover:scale-105 transition duration-300 shadow-lg">
                    <i data-feather="user-plus" class="inline w-5 h-5 mr-2"></i> Add Participant
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <a href="participants.php" class="text-blue-600 hover:text-blue-800 underline">
                ← Back to Participants List
            </a>
        </div>
    </div>
    </div>
</div>

<script>
document.getElementById('district').addEventListener('change', function() {
    const districtId = this.value;
    const schoolSelect = document.getElementById('school');

    if (districtId) {
        // Enable school dropdown
        schoolSelect.disabled = false;
        schoolSelect.innerHTML = '<option value="">Loading schools...</option>';

        // Fetch schools for selected district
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
            .catch(error => {
                console.error('Error fetching schools:', error);
                schoolSelect.innerHTML = '<option value="">Error loading schools</option>';
            });
    } else {
        // Disable school dropdown if no district selected
        schoolSelect.disabled = true;
        schoolSelect.innerHTML = '<option value="">Select School</option>';
    }
});
</script>

<?php include '../footer.php'; ?>
