<?php
require_once '../config.php';
include '../header.php';

// Check admin authentication
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}
?>

<div class="container mx-auto p-6">
    <!-- Success/Error Messages -->
    <?php if (isset($_GET['success'])): ?>
        <div id="success-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i data-feather="check-circle" class="w-5 h-5 text-green-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">
                        <strong class="font-bold">Import Successful!</strong>
                        <span class="block sm:inline ml-1"> <?= htmlspecialchars($_GET['success']) ?></span>
                    </p>
                </div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const successMessage = document.getElementById('success-message');
                if (successMessage) {
                    successMessage.style.display = 'none';
                }
            }, 10000);
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div id="error-message" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i data-feather="alert-circle" class="w-5 h-5 text-red-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">
                        <strong class="font-bold">Import Failed!</strong>
                        <span class="block sm:inline ml-1"> <?= htmlspecialchars($_GET['error']) ?></span>
                    </p>
                </div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const errorMessage = document.getElementById('error-message');
                if (errorMessage) {
                    errorMessage.style.display = 'none';
                }
            }, 10000);
        </script>
    <?php endif; ?>

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Import Participants</h1>
        <p class="text-gray-600">Upload a CSV file to bulk import participants for a raffle event</p>
    </div>

    <div class="bg-white p-8 rounded-xl shadow-lg">
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">CSV File Requirements</h2>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i data-feather="info" class="w-5 h-5 text-blue-500 mt-0.5"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Required CSV Format:</h3>
                        <ul class="mt-2 text-sm text-blue-700 list-disc list-inside space-y-1">
                            <li><strong>Header Row:</strong> First Name, Middle Name, Last Name, Extension Name, District, School, DepEd Email, Phone Number</li>
                            <li><strong>DepEd Email:</strong> Required field (must be valid @deped.gov.ph email)</li>
                            <li><strong>First Name & Last Name:</strong> Required fields</li>
                            <li><strong>Phone Number:</strong> Must be exactly 11 digits</li>
                            <li><strong>District & School:</strong> Optional but recommended for proper organization. If not found in the database, they will be created automatically.</li>
                            <li><strong>Note:</strong> If the CSV has more than 8 columns, the system assumes the first column is extra (e.g., timestamp) and uses columns 2-9 as the required data. Extra columns at the end are ignored.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <form action="import_process.php" method="post" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="relative">
                    <label for="raffle_event" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="calendar" class="inline w-4 h-4 mr-1"></i> Select Raffle Event <span class="text-red-500">*</span>
                    </label>
                    <select id="raffle_event" name="raffle_event_id" required
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                        <option value="">-- Select Event --</option>
                        <?php
                        $events = $pdo->query("SELECT id, event_name, event_date FROM raffle_events ORDER BY event_date DESC")->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($events as $event) {
                            $formattedDate = date('M d, Y', strtotime($event['event_date']));
                            echo '<option value="' . htmlspecialchars($event['id']) . '">' . htmlspecialchars($event['event_name']) . ' (' . $formattedDate . ')</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="relative">
                    <label for="csv_file" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="upload" class="inline w-4 h-4 mr-1"></i> CSV File <span class="text-red-500">*</span>
                    </label>
                    <input type="file" id="csv_file" name="csv_file" accept=".csv" required
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="mt-1 text-sm text-gray-500">Select a CSV file with participant data</p>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white font-bold py-4 px-6 rounded-lg hover:from-green-600 hover:to-green-700 transform hover:scale-105 transition duration-300 shadow-lg">
                    <i data-feather="upload-cloud" class="inline w-5 h-5 mr-2"></i> Import Participants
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

<script>
    // Initialize Feather icons
    feather.replace();
</script>

<?php include '../footer.php'; ?>
