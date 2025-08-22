@extends('layouts.app')

@section('title', 'Lucky Draw Dashboard')

@section('content')
    {{-- =============================================================== --}}
    {{-- =================== MODIFIED: MAIN LAYOUT ===================== --}}
    {{-- =============================================================== --}}
    <div class="space-y-8">
        <div class="bg-white p-8 rounded-lg shadow-xl border-4 border-blue-500">
            <div class="text-center">
                <h1 class="text-4xl font-extrabold text-gray-800 mb-4">LUCKY DRAW</h1>
                <p class="text-lg text-gray-600 mb-6">Select a prize and click the button to draw a winner!</p>

                <div class="min-h-[200px] flex items-center justify-center bg-gray-100 rounded-lg p-6 mb-6 border-2 border-dashed">
                    <div id="winner-display" class="text-center transition-all duration-500">
                        <p class="text-2xl text-gray-500">The winner is...</p>
                    </div>
                </div>

                <div id="draw-controls" class="space-y-4">
                    <select id="prize-select" class="block w-full max-w-md mx-auto p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                        <option value="">-- Select a Prize --</option>
                        @foreach ($prizes as $prize)
                            <option value="{{ $prize->id }}">{{ $prize->name }} ({{ $prize->available_quantity }} available)</option>
                        @endforeach
                    </select>

                    <button id="draw-button" class="w-full max-w-md mx-auto bg-blue-600 text-white font-bold py-4 px-6 rounded-lg text-xl hover:bg-blue-700 transition duration-300 transform hover:scale-105 shadow-lg disabled:bg-gray-400 disabled:cursor-not-allowed">
                        DRAW WINNER
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Winners List</h2>
                <a href="{{ route('winners.export') }}" class="bg-green-600 text-white px-4 py-2 text-sm rounded-lg hover:bg-green-700 transition duration-300 font-semibold">
                    Export Winners
                </a>
            </div>
            <div id="winners-list" class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($winners as $winner)
                    <div id="winner-{{ $winner->id }}" class="p-3 bg-green-50 rounded-lg flex justify-between items-center">
                        <div>
                            <p class="font-bold">{{ $winner->participant->name }}</p>
                            <p class="text-sm text-gray-600">{{ $winner->prize->name }}</p>
                        </div>
                        <button onclick="resetWinner({{ $winner->id }})" class="text-red-500 hover:text-red-700 text-sm">Reset</button>
                    </div>
                @empty
                    <p id="no-winners-msg" class="text-gray-500">No winners yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-4">Admin Controls</h2>
            <form action="{{ route('dashboard') }}/../api/lucky-draw/reset-all" method="POST" onsubmit="return confirm('Are you sure you want to reset ALL winners? This cannot be undone.');">
                @csrf
                <button type="submit" class="w-full max-w-sm mx-auto flex justify-center bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 transition duration-300">
                    Reset All Winners
                </button>
            </form>
            <div class="mt-4 text-center">
                <p class="text-gray-700">Total Participants: <span class="font-bold">{{ $totalParticipants }}</span></p>
                <p class="text-gray-700">Eligible Participants: <span id="remaining-count" class="font-bold">{{ $remainingParticipants }}</span></p>
            </div>
        </div>
    </div>


    <div id="winner-modal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center hidden z-50 p-4">
        <div id="modal-content" class="bg-white rounded-2xl shadow-2xl p-8 max-w-lg w-full text-center transform transition-all scale-95 opacity-0 relative">
            <div class="text-yellow-400 mb-4">
                <svg class="w-24 h-24 mx-auto" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-extrabold text-gray-800 mb-2">Congratulations!</h2>
            <p class="text-lg text-gray-600 mb-6">A winner has been selected!</p>

            <div class="bg-gray-100 p-6 rounded-lg space-y-2">
                <p id="modal-winner-name" class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-green-500 py-1"></p>
                <p id="modal-winner-nip" class="text-xl text-gray-700"></p>
                <p id="modal-winner-department" class="text-lg text-gray-600"></p>
                <p id="modal-winner-position" class="text-md text-gray-500"></p>
            </div>

            <button id="close-modal-button" class="mt-8 w-full bg-blue-600 text-white font-bold py-3 px-6 rounded-lg text-lg hover:bg-blue-700 transition duration-300">
                Close
            </button>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- The JavaScript section remains exactly the same --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Main draw elements
            const drawButton = document.getElementById('draw-button');
            const prizeSelect = document.getElementById('prize-select');
            const winnerDisplay = document.getElementById('winner-display');
            const winnersList = document.getElementById('winners-list');
            const noWinnersMsg = document.getElementById('no-winners-msg');
            const remainingCountEl = document.getElementById('remaining-count');

            // Modal elements
            const winnerModal = document.getElementById('winner-modal');
            const modalContent = document.getElementById('modal-content');
            const closeModalButton = document.getElementById('close-modal-button');
            const modalWinnerName = document.getElementById('modal-winner-name');
            const modalWinnerNip = document.getElementById('modal-winner-nip');
            const modalWinnerDepartment = document.getElementById('modal-winner-department');
            const modalWinnerPosition = document.getElementById('modal-winner-position');

            let rollingInterval;
            let animationDuration = 3000; // 3 seconds

            drawButton.addEventListener('click', () => {
                const prizeId = prizeSelect.value;
                if (!prizeId) {
                    alert('Please select a prize first!');
                    return;
                }
                startRollingAnimation();
                setTimeout(() => {
                    clearInterval(rollingInterval);
                    drawFinalWinner(prizeId);
                }, animationDuration);
            });

            function startRollingAnimation() {
                drawButton.disabled = true;
                prizeSelect.disabled = true;
                winnerDisplay.innerHTML = `<div class="animate-pulse text-3xl font-bold text-gray-700">Drawing...</div>`;
                rollingInterval = setInterval(() => {
                    fetch('/api/lucky-draw/random-participant')
                        .then(response => response.json())
                        .then(data => {
                            if (data) {
                                winnerDisplay.innerHTML = `
                            <div class="text-xl text-gray-500">${data.nip}</div>
                            <div class="text-3xl font-bold text-blue-600">${data.name}</div>
                            <div class="text-lg text-gray-600">${data.department}</div>
                            <div class="text-md text-gray-500">${data.position}</div>`;
                            }
                        });
                }, 100);
            }

            function drawFinalWinner(prizeId) {
                fetch('/api/lucky-draw/draw', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            prize_id: prizeId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            winnerDisplay.innerHTML = `<p class="text-2xl text-red-500 font-bold">${data.error}</p>`;
                        } else {
                            showWinnerModal(data.participant);

                            addWinnerToList(data);
                            updatePrizeList(data.prize.id);
                            updateCounts();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        winnerDisplay.innerHTML = `<p class="text-2xl text-red-500 font-bold">An error occurred.</p>`;
                    })
                    .finally(() => {
                        drawButton.disabled = false;
                        prizeSelect.disabled = false;
                    });
            }

            function showWinnerModal(participant) {
                modalWinnerName.textContent = participant.name;
                modalWinnerNip.textContent = `NIP: ${participant.nip}`;
                modalWinnerDepartment.textContent = participant.department;
                modalWinnerPosition.textContent = participant.position;

                winnerModal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            }

            function hideWinnerModal() {
                modalContent.classList.add('scale-95', 'opacity-0');
                modalContent.classList.remove('scale-100', 'opacity-100');

                setTimeout(() => {
                    winnerModal.classList.add('hidden');
                    resetWinnerDisplay();
                }, 300);
            }

            function resetWinnerDisplay() {
                winnerDisplay.innerHTML = `<p class="text-2xl text-gray-500">The winner is...</p>`;
            }

            closeModalButton.addEventListener('click', hideWinnerModal);
            winnerModal.addEventListener('click', (e) => {
                if (e.target === winnerModal) {
                    hideWinnerModal();
                }
            });

            function addWinnerToList(winnerData) {
                if (noWinnersMsg) noWinnersMsg.remove();
                const winnerEl = document.createElement('div');
                winnerEl.id = `winner-${winnerData.id}`;
                winnerEl.className = 'p-3 bg-green-50 rounded-lg flex justify-between items-center';
                winnerEl.innerHTML = `
            <div>
                <p class="font-bold">${winnerData.participant.name}</p>
                <p class="text-sm text-gray-600">${winnerData.prize.name}</p>
            </div>
            <button onclick="resetWinner(${winnerData.id})" class="text-red-500 hover:text-red-700 text-sm">Reset</button>`;
                winnersList.prepend(winnerEl);
            }

            function updatePrizeList(prizeId) {
                const option = prizeSelect.querySelector(`option[value="${prizeId}"]`);
                if (option) {
                    const match = option.innerText.match(/\((\d+)/);
                    if (match) {
                        const newCount = parseInt(match[1]) - 1;
                        if (newCount > 0) {
                            option.innerText = option.innerText.replace(/\(\d+/, `(${newCount}`);
                        } else {
                            option.remove();
                        }
                    }
                }
            }

            function updateCounts() {
                let currentCount = parseInt(remainingCountEl.innerText);
                remainingCountEl.innerText = currentCount > 0 ? currentCount - 1 : 0;
            }

            window.resetWinner = function(winnerId) {
                if (!confirm('Are you sure you want to reset this winner?')) return;
                fetch(`/api/lucky-draw/reset-winner/${winnerId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                }).then(response => response.json()).then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert(data.error || 'Failed to reset winner.');
                    }
                });
            };
        });
    </script>
@endpush
