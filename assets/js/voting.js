// Voting page logic
let timer;
let timeLeft = 5 * 60; // 5 minutes in seconds
const timerDisplay = document.getElementById('timeRemaining');
const extendBtn = document.getElementById('extendTimeBtn');
function updateTimer() {
    if (!timerDisplay) return;
    let min = Math.floor(timeLeft / 60);
    let sec = timeLeft % 60;
    timerDisplay.textContent = `${min.toString().padStart(2, '0')}:${sec.toString().padStart(2, '0')}`;
    if (timeLeft <= 0) {
        clearInterval(timer);
        alert('Time expired! Your voting session has ended.');
        window.location.href = '/login.php?timeout=1';
    }
    timeLeft--;
}
if (timerDisplay) {
    timer = setInterval(updateTimer, 1000);
    updateTimer();
}
// Candidate preference selection logic
const prefs = {1: null, 2: null, 3: null};
const selectedPrefsDisplay = document.getElementById('selectedPrefsDisplay');
function updatePrefsDisplay() {
    if (!selectedPrefsDisplay) return;
    let html = '';
    for (let i = 1; i <= 3; i++) {
        html += `<div>${i}st Preference: ${prefs[i] ? 'Candidate #' + prefs[i] : '-'}</div>`;
    }
    selectedPrefsDisplay.innerHTML = html;
}
function clearPrefs() {
    prefs[1] = prefs[2] = prefs[3] = null;
    document.getElementById('firstPref').value = '';
    document.getElementById('secondPref').value = '';
    document.getElementById('thirdPref').value = '';
    updatePrefsDisplay();
}
const clearBtn = document.getElementById('clearVotesBtn');
if (clearBtn) clearBtn.onclick = clearPrefs;
// Preference button click
const candidateCards = document.querySelectorAll('.candidate-card');
candidateCards.forEach(card => {
    const cid = card.getAttribute('data-candidate-id');
    card.querySelectorAll('.preference-btn').forEach(btn => {
        btn.onclick = function() {
            const pref = parseInt(btn.getAttribute('data-pref'));
            // Remove this candidate from other prefs
            for (let i = 1; i <= 3; i++) {
                if (prefs[i] == cid) prefs[i] = null;
            }
            prefs[pref] = cid;
            document.getElementById('firstPref').value = prefs[1] || '';
            document.getElementById('secondPref').value = prefs[2] || '';
            document.getElementById('thirdPref').value = prefs[3] || '';
            updatePrefsDisplay();
        };
    });
});
updatePrefsDisplay(); 