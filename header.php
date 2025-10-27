<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Raffle System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-blue-100 min-h-screen flex flex-col">
<header class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center p-4">
        <div class="flex items-center space-x-3">
            <img src="../icons/DO_logo_REVISED_FINAL.png" alt="DO Logo" class="h-12 w-auto">
            <span class="text-2xl font-bold text-blue-600">Deped Raffle System</span>
        </div>
        <button id="hamburger" class="ml-auto md:hidden p-2 rounded-md hover:bg-gray-100 transition" onclick="toggleMenu()">
          <i data-feather="menu" class="w-6 h-6"></i>
        </button>
        <ul id="nav-menu" class="hidden md:flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-6 text-gray-700 font-semibold transition-all duration-300">
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            $is_login_page = ($current_page === 'login.php');

            if (isset($_SESSION['admin']) && $_SESSION['admin'] && !$is_login_page): ?>
                <li><a href="/raffle_system/admin/index.php" class="hover:text-blue-600 transition">Admin Dashboard</a></li>
                <li><a href="/raffle_system/admin/import.php" class="hover:text-blue-600 transition">Import</a></li>
                <li><a href="/raffle_system/admin/export.php" class="hover:text-blue-600 transition">Export</a></li>
                <li><a href="/raffle_system/admin/winners.php" class="hover:text-blue-600 transition">Winners</a></li>
                <li><a href="/raffle_system/admin/events.php" class="hover:text-blue-600 transition">Events</a></li>
                <li><a href="#" class="hover:text-blue-600 transition flex items-center space-x-1" onclick="showLogoutModal()">
                    <span>Logout</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </a></li>
            <?php elseif (!$is_login_page): ?>
                <li><a href="/raffle_system/admin/login.php" class="hover:text-blue-600 transition">Admin Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
<main class="flex-grow container mx-auto p-6">
</main>
<!-- Logout Modal -->
<div id="logoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="p-6">
            <div class="flex items-center justify-center mb-4">
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-bold text-center text-gray-900 mb-2">Confirm Logout</h3>
            <p class="text-gray-600 text-center mb-6">Are you sure you want to log out of the admin panel?</p>
            <div class="flex space-x-3">
                <button onclick="hideLogoutModal()" class="flex-1 bg-gray-200 text-gray-800 font-semibold py-3 px-4 rounded-lg hover:bg-gray-300 transition duration-200">
                    Cancel
                </button>
                <a href="/raffle_system/admin/logout.php" class="flex-1 bg-red-600 text-white font-semibold py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 text-center">
                    Logout
                </a>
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

    function showLogoutModal() {
        const modal = document.getElementById('logoutModal');
        const modalContent = document.getElementById('modalContent');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function hideLogoutModal() {
        const modal = document.getElementById('logoutModal');
        const modalContent = document.getElementById('modalContent');
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Close modal when clicking outside
    document.getElementById('logoutModal').addEventListener('click', function(e) {
        if (e.target === this) {
            hideLogoutModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('logoutModal').classList.contains('hidden')) {
            hideLogoutModal();
        }
    });

    function toggleMenu() {
        const menu = document.getElementById('navbarToggleExternalContent');
        const hamburger = document.getElementById('hamburger');
        if (menu.classList.contains('hidden')) {
            // Show menu
            menu.classList.remove('hidden');
            setTimeout(() => {
                menu.classList.remove('scale-95', 'opacity-0');
                menu.classList.add('scale-100', 'opacity-100');
            }, 10);
            hamburger.innerHTML = '<i data-feather="x" class="w-6 h-6"></i>';
        } else {
            // Hide menu
            menu.classList.remove('scale-100', 'opacity-100');
            menu.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 500);
            hamburger.innerHTML = '<i data-feather="menu" class="w-6 h-6"></i>';
        }
        feather.replace();
    }
</script>
<div class="hidden transition-all duration-500 ease-in-out transform scale-95 opacity-0" id="navbarToggleExternalContent">
  <div class="bg-white shadow-lg rounded-lg p-6 space-y-3 border border-gray-300">
    <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] && !$is_login_page): ?>
        <a href="/raffle_system/admin/index.php" class="block w-full text-left py-3 px-4 rounded-md border border-gray-300 hover:bg-blue-100 hover:text-blue-700 transition-colors duration-300">Admin Dashboard</a>
        <a href="/raffle_system/admin/import.php" class="block w-full text-left py-3 px-4 rounded-md border border-gray-300 hover:bg-blue-100 hover:text-blue-700 transition-colors duration-300">Import</a>
        <a href="/raffle_system/admin/export.php" class="block w-full text-left py-3 px-4 rounded-md border border-gray-300 hover:bg-blue-100 hover:text-blue-700 transition-colors duration-300">Export</a>
        <a href="/raffle_system/admin/winners.php" class="block w-full text-left py-3 px-4 rounded-md border border-gray-300 hover:bg-blue-100 hover:text-blue-700 transition-colors duration-300">Winners</a>
        <a href="/raffle_system/admin/events.php" class="block w-full text-left py-3 px-4 rounded-md border border-gray-300 hover:bg-blue-100 hover:text-blue-700 transition-colors duration-300">Events</a>
        <a href="#" class="block w-full text-left py-3 px-4 rounded-md hover:bg-blue-100 hover:text-blue-700 transition-colors duration-300" onclick="showLogoutModal()">Logout</a>
    <?php elseif (!$is_login_page): ?>
        <a href="/raffle_system/admin/login.php" class="block w-full text-left py-3 px-4 rounded-md border border-gray-300 hover:bg-blue-100 hover:text-blue-700 transition-colors duration-300">Admin Login</a>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
