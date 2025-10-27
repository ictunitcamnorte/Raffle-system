                                            <?php include '../header.php'; ?>

<div class="min-h-screen bg-gradient-to-r from-blue-100 to-blue-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Error Message -->
        <?php if (isset($_GET['error'])): ?>
            <div id="error-message" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i data-feather="alert-circle" class="w-5 h-5 text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">
                            <strong class="font-bold">Login Failed!</strong>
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
                }, 5000);
            </script>
        <?php endif; ?>

        <div class="bg-white p-8 rounded-xl shadow-lg">
            <div class="text-center mb-8">
                <div class="mx-auto h-16 w-16 flex items-center justify-center">
                    <img src="../icons/DO_logo_REVISED_FINAL.png" alt="DO Logo" class="w-16 h-16 object-contain">
                </div>
                <h2 class="mt-4 text-3xl font-bold text-gray-900">Admin Login</h2>
                <p class="mt-2 text-sm text-gray-600">Sign in to access the admin panel</p>
            </div>

            <form action="auth.php" method="post" class="space-y-6">
                <div class="relative">
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="user" class="inline w-4 h-4 mr-1"></i> Username
                    </label>
                    <input type="text" name="username" id="username" required
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-100 focus:ring-2 focus:ring-blue-200 transition duration-200"
                        placeholder="Enter your username">
                </div>

                <div class="relative">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i data-feather="lock" class="inline w-4 h-4 mr-1"></i> Password
                    </label>
                    <input type="password" name="password" id="password" required
                        class="w-full pl-4 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                        placeholder="Enter your password">
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold py-4 px-6 rounded-lg hover:from-blue-600 hover:to-blue-700 transform hover:scale-105 transition duration-300 shadow-lg">
                        <i data-feather="log-in" class="inline w-5 h-5 mr-2"></i> Sign In
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    <i data-feather="info" class="inline w-4 h-4 mr-1"></i>
                    Authorized ICT DepEd Officer Only
                </p>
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
