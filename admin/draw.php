<?php
require_once '../config.php';
include '../header.php';

// Check admin authentication
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit;
}

// Fetch raffle events for dropdown
$events = $pdo->query("SELECT id, event_name FROM raffle_events ORDER BY event_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="min-h-screen bg-blue-100 p-6">
    <div class="container mx-auto" id="draw-container">
    <h1 class="text-3xl font-bold mb-6 text-center"> </h1>

    <!-- Fullscreen Toggle Button -->
    <div class="mb-4 text-right">
        <button id="fullscreen-btn" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg transition duration-300">
            <i class="fas fa-expand mr-2"></i> Maximize Draw Area
        </button>
    </div>

    <!-- Modern Event Selection -->
    <div class="mb-8 bg-gradient-to-r from-blue-100 to-blue-200 p-6 rounded-xl shadow-lg border border-blue-100">
        <div class="flex items-center mb-4">
            <div class="flex items-center space-x-2">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <span class="text-blue-600 font-bold text-lg">🎯</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Select Raffle Event</h3>
            </div>
        </div>

        <div class="space-y-4">
            <!-- Event Dropdown -->
            <div>
                <label for="raffle_event" class="block text-sm font-medium text-gray-700 mb-2">
                    Choose Event
                </label>
                <select id="raffle_event" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white shadow-sm hover:shadow-md text-lg">
                    <option value="">-- Select Event --</option>
                    <?php foreach ($events as $event): ?>
                        <option value="<?= htmlspecialchars($event['id']) ?>"><?= htmlspecialchars($event['event_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                <div class="flex gap-3">
                    <button id="clear-participants-btn"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                        disabled>
                        🗑️ Clear Participants
                    </button>
                    <button id="import-all-btn"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                        disabled>
                        👥 Import All Participants
                    </button>
                    <a href="import.php"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        📤 Import CSV
                    </a>
                    <button id="export-eligible-btn"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white font-medium rounded-lg hover:from-purple-600 hover:to-purple-700 focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                        disabled>
                        📊 Export Eligible
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Participant Count Display -->
    <div id="participant-count" class="mb-6 text-center text-lg font-semibold hidden">
        <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full">
            <i class="fas fa-users mr-2"></i>
            <span id="count-number">0</span> eligible participants
        </span>
    </div>

    <!-- Main Draw Area -->
    <div id="main-draw-area" class="bg-gradient-to-r from-purple-500 to-pink-500 p-8 rounded-xl shadow-2xl text-center flex flex-col justify-center items-center min-h-[60vh]">
        <!-- Event Title -->
        <h2 id="event-title" class="text-8xl font-bold text-white mb-4 hidden"></h2>
        <!-- Prize Display -->
        <h3 id="event-prize" class="text-4xl font-semibold text-yellow-300 mb-8 hidden"></h3>

        <!-- Random Name Display -->
        <div id="name-display" class="mb-0">
            <div class="text-6xl font-bold text-white min-h-[80px] flex items-center justify-center">
                <span id="current-name" class="animate-pulse">Select an event to begin</span>
            </div>
            <div class="text-xl text-white opacity-80">
                <span id="current-email"></span>
            </div>
        </div>

        <!-- Draw Button -->
        <button id="draw-btn" class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-4 px-8 rounded-full text-xl transform hover:scale-105 transition duration-300 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed" disabled>
            <i class="fas fa-dice mr-2"></i> Start Drawing!
        </button>

        <!-- Winner Announcement -->
        <div id="winner-announcement" class="mt-8 hidden">
            <div class="bg-white bg-opacity-20 backdrop-blur-sm p-6 rounded-lg">
                <h2 class="text-3xl font-bold text-white mb-2">🎊 WINNER! 🎊</h2>
                <div class="text-4xl font-bold text-yellow-300" id="winner-name"></div>
                <div class="text-xl text-white mt-2" id="winner-position"></div>
                <div class="text-2xl font-semibold text-green-300 mt-2" id="winner-prize"></div>
            </div>
        </div>
    </div>

    <!-- Background Music -->
    <audio id="background-music" preload="auto">
        <source src="drum-roll.mp3" type="audio/mpeg">
        <!-- Fallback: Generate a simple beep sound using data URL -->
        <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IAAAAAEAAQARAAAAEAAAAAEACABkYXRhZ4YAQAB//8D" type="audio/wav">
    </audio>

    <!-- Modern Music Controls -->
    <div class="mb-12 mt-8 bg-gradient-to-r from-green-50 to-emerald-50 p-8 rounded-xl shadow-lg border border-green-100">
        <div class="flex items-center mb-4">
            <div class="flex items-center space-x-2">
                <div class="p-2 bg-green-100 rounded-lg">
                    <span class="text-green-600 font-bold text-lg">🎵</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Audio Controls</h3>
            </div>
        </div>

        <div class="space-y-4">
            <!-- Control Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                <div class="flex gap-3">
                    <button id="music-toggle-btn"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        🎵 Music: ON
                    </button>
                    <button id="test-sound-btn"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        ▶️ Test Sound
                    </button>
                </div>

                <!-- Volume Control -->
                <div class="flex items-center space-x-3 bg-white/50 rounded-lg p-3">
                    <span class="text-gray-600">🔉</span>
                    <input type="range" id="volume-slider" min="0" max="1" step="0.1" value="0.5"
                        class="w-32 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                    <span class="text-gray-600">🔊</span>
                </div>
            </div>

            <!-- Info Message -->
            <div class="flex items-center space-x-2 text-sm text-gray-600 bg-white/50 rounded-lg p-3">
                <span>ℹ️</span>
                <span>Click "Test Sound" first to enable audio playback</span>
            </div>
        </div>
    </div>

    <!-- Modern Participant List -->
    <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6 rounded-xl shadow-lg border border-purple-100">
        <button id="toggle-participants" class="w-full text-left mb-4 flex items-center justify-between group">
            <div class="flex items-center space-x-2">
                <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-colors duration-200">
                    <span class="text-purple-600 font-bold text-lg">👥</span>
                </div>
                <span class="text-lg font-semibold text-gray-800">View Participants</span>
            </div>
            <div class="p-2 bg-white/50 rounded-lg group-hover:bg-white/70 transition-colors duration-200">
                <svg class="w-5 h-5 text-gray-600 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </div>
        </button>
        <div id="participant-list" class="max-h-64 overflow-y-auto bg-white/50 rounded-lg p-4 hidden">
            <ul id="participants" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 text-gray-700"></ul>
        </div>
    </div>
</div>

<script>
    const raffleEventSelect = document.getElementById('raffle_event');
    const participantCount = document.getElementById('participant-count');
    const countNumber = document.getElementById('count-number');
    const participantList = document.getElementById('participant-list');
    const participantsUl = document.getElementById('participants');
    const drawBtn = document.getElementById('draw-btn');
    const currentName = document.getElementById('current-name');
    const currentEmail = document.getElementById('current-email');
    const winnerAnnouncement = document.getElementById('winner-announcement');
    const winnerName = document.getElementById('winner-name');
    const winnerEmail = document.getElementById('winner-email');
    const eventTitleElement = document.getElementById('event-title');
    const eventPrizeElement = document.getElementById('event-prize');
    const toggleParticipants = document.getElementById('toggle-participants');
    const toggleIcon = toggleParticipants.querySelector('svg');
    const clearParticipantsBtn = document.getElementById('clear-participants-btn');
    const importAllBtn = document.getElementById('import-all-btn');
    const exportEligibleBtn = document.getElementById('export-eligible-btn');
    const fullscreenBtn = document.getElementById('fullscreen-btn');
    const drawContainer = document.getElementById('draw-container');
    const mainDrawArea = document.getElementById('main-draw-area');
    const backgroundMusic = document.getElementById('background-music');
    const musicToggleBtn = document.getElementById('music-toggle-btn');
    const volumeSlider = document.getElementById('volume-slider');
    const testSoundBtn = document.getElementById('test-sound-btn');

    let participants = [];
    let animationInterval = null;
    let isDrawing = false;
    let musicEnabled = true;
    let audioEnabled = false;

    // Initialize volume
    backgroundMusic.volume = volumeSlider.value;

    // Music toggle button
    musicToggleBtn.addEventListener('click', () => {
        musicEnabled = !musicEnabled;
        musicToggleBtn.innerHTML = musicEnabled ?
            '<i class="fas fa-music mr-2"></i> Music: ON' :
            '<i class="fas fa-music mr-2"></i> Music: OFF';
        musicToggleBtn.className = musicEnabled ?
            'bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-300' :
            'bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-300';
    });

    // Test sound button
    testSoundBtn.addEventListener('click', () => {
        backgroundMusic.currentTime = 0;
        backgroundMusic.play().then(() => {
            audioEnabled = true;
            testSoundBtn.innerHTML = '✅ Sound Working!';
            testSoundBtn.className = 'inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5';
            setTimeout(() => {
                testSoundBtn.innerHTML = '▶️ Test Sound';
                testSoundBtn.className = 'inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5';
            }, 2000);
        }).catch(e => {
            console.log('Test sound failed:', e);
            audioEnabled = false;
            testSoundBtn.innerHTML = '❌ Sound Failed';
            testSoundBtn.className = 'inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5';
            setTimeout(() => {
                testSoundBtn.innerHTML = '▶️ Test Sound';
                testSoundBtn.className = 'inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5';
            }, 3000);
            alert('Audio playback blocked by browser. Please click "Allow" when prompted, or try refreshing the page and allowing autoplay.');
        });
    });

    // Volume slider
    volumeSlider.addEventListener('input', () => {
        backgroundMusic.volume = volumeSlider.value;
    });

    // Toggle participants list
    toggleParticipants.addEventListener('click', () => {
        participantList.classList.toggle('hidden');
        toggleIcon.classList.toggle('rotate-180');
    });

    // Fullscreen toggle
    fullscreenBtn.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            mainDrawArea.requestFullscreen().catch(err => {
                alert(`Error attempting to enable fullscreen mode: ${err.message} (${err.name})`);
            });
            fullscreenBtn.innerHTML = '<i class="fas fa-compress mr-2"></i> Exit Fullscreen';
        } else {
            document.exitFullscreen();
            fullscreenBtn.innerHTML = '<i class="fas fa-expand mr-2"></i> Maximize Draw Area';
        }
    });

    // Handle fullscreen change events (e.g., when user presses ESC)
    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement) {
            fullscreenBtn.innerHTML = '<i class="fas fa-expand mr-2"></i> Maximize Draw Area';
        }
    });

    // Event selection
    raffleEventSelect.addEventListener('change', () => {
        const eventId = raffleEventSelect.value;
        const selectedOption = raffleEventSelect.options[raffleEventSelect.selectedIndex];
        const eventName = selectedOption.text;

        // Update event title inside main draw area
        if (eventId && eventName !== '-- Select Event --') {
            eventTitleElement.textContent = eventName;
            eventTitleElement.classList.remove('hidden');

            // Fetch event prize
            fetch('draw_api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'get_event_prize', raffle_event_id: eventId})
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.prize) {
                    eventPrizeElement.textContent = data.prize;
                    eventPrizeElement.classList.remove('hidden');
                } else {
                    eventPrizeElement.textContent = '';
                    eventPrizeElement.classList.add('hidden');
                }
            })
            .catch(() => {
                eventPrizeElement.textContent = '';
                eventPrizeElement.classList.add('hidden');
            });
        } else {
            eventTitleElement.textContent = '';
            eventTitleElement.classList.add('hidden');
            eventPrizeElement.textContent = '';
            eventPrizeElement.classList.add('hidden');
        }

        resetDraw();
        participantsUl.innerHTML = '';
        drawBtn.disabled = true;
        participantCount.classList.add('hidden');
        clearParticipantsBtn.disabled = true;
        importAllBtn.disabled = true;

        // Enable importAllBtn and exportEligibleBtn only if an event is selected
        if (eventId) {
            importAllBtn.disabled = false;
            exportEligibleBtn.disabled = false;
        }

        if (!eventId) {
            participantList.classList.add('hidden');
            currentName.textContent = 'Select an event to begin';
            currentEmail.textContent = '';
            return;
        }

        fetch('draw_api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({action: 'get_participants', raffle_event_id: eventId})
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                participants = data.participants;
                if (participants.length === 0) {
                    participantsUl.innerHTML = '<li class="text-gray-500">No eligible participants found.</li>';
                    drawBtn.disabled = true;
                    currentName.textContent = 'No participants available';
                    currentEmail.textContent = '';
                } else {
                    // Update participant count
                    countNumber.textContent = participants.length;
                    participantCount.classList.remove('hidden');

                    // Display participants
                    participantsUl.innerHTML = '';
                    participants.forEach(p => {
                        const li = document.createElement('li');
                        li.textContent = `${p.first_name} ${p.last_name}`;
                        li.className = 'p-2 bg-white rounded shadow-sm';
                        participantsUl.appendChild(li);
                    });

                    drawBtn.disabled = false;
                    clearParticipantsBtn.disabled = false;
                    currentName.textContent = 'Ready to draw!';
                    currentEmail.textContent = `${participants.length} participants loaded`;
                }
                participantList.classList.remove('hidden');
            } else {
                participantsUl.innerHTML = '<li class="text-red-500">Error loading participants.</li>';
                participantList.classList.remove('hidden');
                drawBtn.disabled = true;
                currentName.textContent = 'Error loading participants';
                currentEmail.textContent = '';
            }
        })
        .catch(() => {
            participantsUl.innerHTML = '<li class="text-red-500">Error loading participants.</li>';
            participantList.classList.remove('hidden');
            drawBtn.disabled = true;
            currentName.textContent = 'Connection error';
            currentEmail.textContent = '';
        });
    });

    // Draw button click
    drawBtn.addEventListener('click', () => {
        if (participants.length === 0 || isDrawing) return;

        isDrawing = true;
        drawBtn.disabled = true;
        drawBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Drawing...';
        winnerAnnouncement.classList.add('hidden');

        // Start background music if enabled
        if (musicEnabled) {
            backgroundMusic.currentTime = 0;
            backgroundMusic.play().catch(e => {
                console.log('Audio play failed during draw:', e);
            });
        }

        // Start animated name cycling
        startNameAnimation();

        // Stop animation and get winner after random duration (10-13 seconds) to sync with drum roll
        const drawDuration = Math.random() * 3000 + 10000; // 10-13 seconds
        setTimeout(() => {
            stopNameAnimation();
            performDraw();
        }, drawDuration);
    });

    function startNameAnimation() {
        animationInterval = setInterval(() => {
            if (participants.length > 0) {
                // Pick a random participant index
                const randomIndex = Math.floor(Math.random() * participants.length);
                const participant = participants[randomIndex];
                currentName.textContent = `${participant.first_name} ${participant.last_name}`;
                currentEmail.textContent = participant.position || '';

                // Add flash effect
                currentName.classList.add('animate-bounce');
                setTimeout(() => {
                    currentName.classList.remove('animate-bounce');
                }, 200);
            }
        }, 100); // Change name every 100ms
    }

    function stopNameAnimation() {
        if (animationInterval) {
            clearInterval(animationInterval);
            animationInterval = null;
        }
    }

    function performDraw() {
        fetch('draw_api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                action: 'draw_winner',
                raffle_event_id: raffleEventSelect.value,
                // prize_category will be fetched from event-specific prize in draw_api.php
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const winner = data.winner;

                // Show winner announcement
                winnerName.textContent = `${winner.first_name} ${winner.last_name}`;
                document.getElementById('winner-position').textContent = winner.position || '';
                document.getElementById('winner-prize').textContent = `🏆 ${data.prize}`;
                winnerAnnouncement.classList.remove('hidden');

                // Stop music after winner announcement (after 2 seconds) if enabled
                if (musicEnabled) {
                    setTimeout(() => {
                        backgroundMusic.pause();
                        backgroundMusic.currentTime = 0;
                    }, 2000);
                }

                // Update current display
                currentName.textContent = `${winner.first_name} ${winner.last_name}`;
                currentEmail.textContent = winner.position || '';

                // Remove winner from participants list
                participants = participants.filter(p => p.id !== winner.id);

                // Update participant count
                countNumber.textContent = participants.length;

                // Update participants display
                participantsUl.innerHTML = '';
                participants.forEach(p => {
                    const li = document.createElement('li');
                    li.textContent = `${p.first_name} ${p.last_name}`;
                    li.className = 'p-2 bg-white rounded shadow-sm';
                    participantsUl.appendChild(li);
                });

                // Reset draw button
                if (participants.length === 0) {
                    drawBtn.disabled = true;
                    drawBtn.innerHTML = '<i class="fas fa-dice mr-2"></i> No More Participants';
                    currentName.textContent = 'All participants have won!';
                    currentEmail.textContent = '';
                } else {
                    drawBtn.disabled = false;
                    drawBtn.innerHTML = '<i class="fas fa-dice mr-2"></i> Draw Again!';
                }

                isDrawing = false;
            } else {
                currentName.textContent = 'Error during draw';
                currentEmail.textContent = data.message || 'Please try again';
                drawBtn.disabled = false;
                drawBtn.innerHTML = '<i class="fas fa-dice mr-2"></i> Try Again';
                isDrawing = false;
            }
        })
        .catch(() => {
            currentName.textContent = 'Connection error';
            currentEmail.textContent = 'Please try again';
            drawBtn.disabled = false;
            drawBtn.innerHTML = '<i class="fas fa-dice mr-2"></i> Try Again';
            isDrawing = false;
        });
    }

    // Clear participants button click
    clearParticipantsBtn.addEventListener('click', () => {
        if (!raffleEventSelect.value) return;

        if (!confirm('Are you sure you want to clear all participants from this event? This action cannot be undone.')) {
            return;
        }

        clearParticipantsBtn.disabled = true;
        clearParticipantsBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Clearing...';

        fetch('draw_api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                action: 'clear_participants',
                raffle_event_id: raffleEventSelect.value
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Clear local participants array
                participants = [];

                // Update UI
                participantsUl.innerHTML = '<li class="text-gray-500">No eligible participants found.</li>';
                countNumber.textContent = '0';
                participantCount.classList.add('hidden');
                drawBtn.disabled = true;
                clearParticipantsBtn.disabled = true;
                currentName.textContent = 'No participants available';
                currentEmail.textContent = '';
                winnerAnnouncement.classList.add('hidden');

                clearParticipantsBtn.innerHTML = '<i class="fas fa-trash mr-2"></i> Clear Participants';
                alert('All participants have been cleared from this event.');
            } else {
                alert('Error clearing participants: ' + (data.message || 'Please try again'));
                clearParticipantsBtn.disabled = false;
                clearParticipantsBtn.innerHTML = '<i class="fas fa-trash mr-2"></i> Clear Participants';
            }
        })
        .catch(() => {
            alert('Connection error. Please try again.');
            clearParticipantsBtn.disabled = false;
            clearParticipantsBtn.innerHTML = '<i class="fas fa-trash mr-2"></i> Clear Participants';
        });
    });

    // Import all participants button click
    importAllBtn.addEventListener('click', () => {
        if (!raffleEventSelect.value) return;

        if (!confirm('Are you sure you want to import all participants from the database to this event? This will add all existing participants to the current event.')) {
            return;
        }

        importAllBtn.disabled = true;
        importAllBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Importing...';

        fetch('draw_api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                action: 'import_all_participants',
                raffle_event_id: raffleEventSelect.value
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Reload participants for the event
                fetch('draw_api.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'get_participants', raffle_event_id: raffleEventSelect.value})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        participants = data.participants;
                        if (participants.length === 0) {
                            participantsUl.innerHTML = '<li class="text-gray-500">No eligible participants found.</li>';
                            drawBtn.disabled = true;
                            currentName.textContent = 'No participants available';
                            currentEmail.textContent = '';
                        } else {
                            // Update participant count
                            countNumber.textContent = participants.length;
                            participantCount.classList.remove('hidden');

                            // Display participants
                            participantsUl.innerHTML = '';
                            participants.forEach(p => {
                                const li = document.createElement('li');
                                li.textContent = `${p.first_name} ${p.last_name}`;
                                li.className = 'p-2 bg-white rounded shadow-sm';
                                participantsUl.appendChild(li);
                            });

                            drawBtn.disabled = false;
                            clearParticipantsBtn.disabled = false;
                            currentName.textContent = 'Ready to draw!';
                            currentEmail.textContent = `${participants.length} participants loaded`;
                        }
                        participantList.classList.remove('hidden');
                    }
                });

                importAllBtn.innerHTML = '<i class="fas fa-users mr-2"></i> Import All Participants';
                importAllBtn.disabled = false;
                alert('All participants have been imported to this event.');
            } else {
                alert('Error importing participants: ' + (data.message || 'Please try again'));
                importAllBtn.disabled = false;
                importAllBtn.innerHTML = '<i class="fas fa-users mr-2"></i> Import All Participants';
            }
        })
        .catch(() => {
            alert('Connection error. Please try again.');
            importAllBtn.disabled = false;
            importAllBtn.innerHTML = '<i class="fas fa-users mr-2"></i> Import All Participants';
        });
    });

    // Export eligible participants button click
    exportEligibleBtn.addEventListener('click', () => {
        if (!raffleEventSelect.value) return;

        exportEligibleBtn.disabled = true;
        exportEligibleBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Exporting...';

        fetch('draw_api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                action: 'export_eligible_participants',
                raffle_event_id: raffleEventSelect.value
            })
        })
        .then(res => res.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'eligible_participants.csv';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);

            exportEligibleBtn.disabled = false;
            exportEligibleBtn.innerHTML = '<i class="fas fa-download mr-2"></i> Export Eligible';
        })
        .catch(() => {
            alert('Connection error. Please try again.');
            exportEligibleBtn.disabled = false;
            exportEligibleBtn.innerHTML = '<i class="fas fa-download mr-2"></i> Export Eligible';
        });
    });

    function resetDraw() {
        stopNameAnimation();
        winnerAnnouncement.classList.add('hidden');
        isDrawing = false;
        drawBtn.innerHTML = '<i class="fas fa-dice mr-2"></i> Start Drawing!';
    }
</script>

<?php include '../footer.php'; ?>
