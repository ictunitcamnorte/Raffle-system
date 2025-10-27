<?php
require_once '../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Raffle System - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="min-h-screen flex flex-col" style="background-image: url('../icons/regis_pic.png'); background-size: cover; background-position: center; background-repeat: no-repeat;">
<main class="flex-grow container mx-auto p-6">

<div class="max-w-4xl mx-auto">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-white mb-2">Join the Raffle</h1>
        <p class="text-white">Register now and stand a chance to win exciting prizes!</p>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i data-feather="check-circle" class="text-green-400 mr-2"></i>
                <p class="text-green-700">You have been registered successfully!</p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i data-feather="alert-circle" class="text-red-400 mr-2"></i>
                <p class="text-red-700"><?= htmlspecialchars($_GET['error']) ?></p>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-xl shadow-2xl transform hover:scale-105 transition duration-300">
        <form action="register_process.php" method="POST" class="space-y-6">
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
                        <?php
                        $districts = $pdo->query("SELECT id, district_name FROM districts ORDER BY district_name ASC")->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($districts as $district) {
                            echo "<option value=\"{$district['id']}\">" . htmlspecialchars($district['district_name']) . "</option>";
                        }
                        ?>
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

            <!-- Terms and Conditions -->
            <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-400">
                <label class="flex items-start cursor-pointer">
                    <input type="checkbox" name="terms" required class="mt-1 mr-3 w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                    <span class="text-sm text-gray-700 leading-relaxed">
                        <i data-feather="info" class="inline w-4 h-4 mr-1 text-blue-500"></i>
                        I understand that I can only win once in this raffle system and that my DepEd email must be valid for participation.
                        <span class="text-red-500">*</span>
                    </span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold py-4 px-6 rounded-lg hover:from-blue-600 hover:to-blue-700 transform hover:scale-105 transition duration-300 shadow-lg">
                    <i data-feather="send" class="inline w-5 h-5 mr-2"></i> Register for Raffle
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <div class="bg-gray-50 p-4 rounded-lg">
                <i data-feather="users" class="inline w-6 h-6 text-gray-400 mb-2"></i>
                <p class="text-sm text-gray-600">Already registered? Only one registration per DepEd email is allowed.</p>
            </div>
        </div>
    </div>
</div>

<div class="h-24"></div>

<!-- <?php include '../footer.php'; ?> -->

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
