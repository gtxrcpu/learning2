
        const tryoutData = document.getElementById('tryoutData');
        const tryoutSiswaId = Number(tryoutData?.dataset.tryoutSiswaId || 0);
        const currentNumber = Number(tryoutData?.dataset.currentNumber || 0);
        let sisaWaktu = Number(tryoutData?.dataset.sisaWaktu || 0);
        let currentSoalId = Number(tryoutData?.dataset.currentSoalId || 0);
        const sessionToken = String(tryoutData?.dataset.sessionToken || '');
        const tryoutType = String(tryoutData?.dataset.tryoutType || '');
        const totalSoal = Number(tryoutData?.dataset.totalSoal || 0);
        let answeredCount = Number(tryoutData?.dataset.answeredCount || 0);
        const prevUrl = String(tryoutData?.dataset.prevUrl || '');
        const nextUrl = String(tryoutData?.dataset.nextUrl || '');
        let timerInterval;
        let isInternalNav = false;
        let heartbeatInterval;
        let quizPoints = 0;
        let quizStreak = 0;
        const answeredSet = new Set();
        const pointsKey = 'quiz_points_' + tryoutSiswaId;
        const streakKey = 'quiz_streak_' + tryoutSiswaId;
        document.querySelectorAll('.question-num.answered').forEach((item) => {
            const soalId = Number(item.dataset.soalId || 0);
            if (soalId) answeredSet.add(soalId);
        });

        if (tryoutType === 'quiz') {
            quizPoints = Number(localStorage.getItem(pointsKey) || 0);
            quizStreak = Number(localStorage.getItem(streakKey) || 0);
            updateQuizUI();
        }

        function updateProgressUI() {
            const remaining = Math.max(0, totalSoal - answeredCount);
            const percent = totalSoal > 0 ? Math.round((answeredCount / totalSoal) * 100) : 0;
            const answeredEl = document.getElementById('answeredCount');
            const remainingEl = document.getElementById('remainingCount');
            const metaEl = document.getElementById('progressMeta');
            const fillEl = document.getElementById('progressFill');
            const percentEl = document.getElementById('progressPercent');
            const mobileAns = document.getElementById('mobileAnsweredCount');

            if (answeredEl) answeredEl.textContent = answeredCount;
            if (remainingEl) remainingEl.textContent = remaining;
            if (metaEl) metaEl.textContent = `${answeredCount}/${totalSoal}`;
            if (fillEl) fillEl.style.width = `${percent}%`;
            if (percentEl) percentEl.textContent = `${percent}%`;
            if (mobileAns) mobileAns.textContent = answeredCount;
        }

        function updateQuizUI() {
            const pointsEl = document.getElementById('quizPoints');
            const streakEl = document.getElementById('quizStreak');
            const streakLabel = document.getElementById('quizStreakLabel');
            if (pointsEl) pointsEl.textContent = quizPoints;
            if (streakEl) streakEl.textContent = quizStreak;
            if (streakLabel) streakLabel.textContent = `Streak ${quizStreak}`;

            const badgesEl = document.getElementById('quizBadges');
            if (!badgesEl) return;
            badgesEl.innerHTML = '';
            const badgeDefs = [
                { min: 3, label: 'Pemanasan' },
                { min: 7, label: 'Konsisten' },
                { min: 12, label: 'Jagoan' },
            ];
            badgeDefs.forEach((badge) => {
                if (answeredSet.size >= badge.min) {
                    const span = document.createElement('span');
                    span.className = 'quiz-badge';
                    span.textContent = badge.label;
                    badgesEl.appendChild(span);
                }
            });
        }

        function showQuizToast(message) {
            const toast = document.getElementById('quiz-toast');
            if (!toast) return;
            toast.textContent = message;
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 1200);
        }

        function getActiveFilter() {
            const activeChip = document.querySelector('#filterChips .chip.active');
            return activeChip ? activeChip.dataset.filter : 'all';
        }

        function setAnsweredState(soalId, isAnswered) {
            if (!soalId) return;
            const navItem = document.getElementById('nav-' + soalId);
            const scrollNavItem = document.getElementById('scroll-nav-' + soalId);
            const mobileNavItem = document.getElementById('mobile-nav-' + soalId);

            if (isAnswered && !answeredSet.has(soalId)) {
                answeredSet.add(soalId);
                answeredCount = Math.min(totalSoal, answeredCount + 1);
                if (navItem) navItem.classList.add('answered');
                if (scrollNavItem) scrollNavItem.classList.add('answered');
                if (mobileNavItem) mobileNavItem.classList.add('answered');

                updateProgressUI();
                if (tryoutType === 'quiz') {
                    quizPoints += 10;
                    quizStreak += 1;
                    localStorage.setItem(pointsKey, String(quizPoints));
                    localStorage.setItem(streakKey, String(quizStreak));
                    updateQuizUI();
                    showQuizToast('Mantap! +10 poin');
                }
                if (tryoutType === 'latihan') {
                    applyQuestionFilter(getActiveFilter());
                }
                return;
            }

            if (!isAnswered && answeredSet.has(soalId)) {
                answeredSet.delete(soalId);
                answeredCount = Math.max(0, answeredCount - 1);
                if (navItem) navItem.classList.remove('answered');
                if (scrollNavItem) scrollNavItem.classList.remove('answered');
                if (mobileNavItem) mobileNavItem.classList.remove('answered');

                updateProgressUI();
                if (tryoutType === 'latihan') {
                    applyQuestionFilter(getActiveFilter());
                }
            }
        }

        // ==========================================
        // SECURITY LAYER 1: PREVENT BROWSER NAVIGATION
        // ==========================================

        // Prevent back button (push fake state)
        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.go(1); // Move forward again
            alert('⚠️ Navigasi browser tidak diizinkan selama ujian!\nGunakan navigasi soal di dalam halaman.');
        };

        // ==========================================
        // SECURITY LAYER 2: HEARTBEAT & ACTIVITY TRACKER
        // ==========================================

        // Send heartbeat every 30 seconds to update last_activity
        function sendHeartbeat() {
            fetch('{{ route("tryout.heartbeat", $tryoutSiswa->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    current_question: currentNumber,
                    session_token: sessionToken,
                    timestamp: Date.now()
                })
            }).catch(error => {
                console.error('Heartbeat failed:', error);
            });
        }

        // Start heartbeat
        heartbeatInterval = setInterval(sendHeartbeat, 30000); // Every 30 seconds

        // ==========================================
        // TIMER: Use ONLY SERVER value as source of truth
        // ==========================================

        // CRITICAL: Do NOT read from sessionStorage - it causes bugs
        // Always use server-provided sisaWaktu value
        console.log('🕐 Timer initialized from SERVER:', sisaWaktu, 'seconds');

        const isSecureExam = tryoutType === 'ujian';
        let violationCount = 0;
        const maxViolations = isSecureExam ? 1 : 0;
        let isExamActive = false;

        // Global listener to detect internal navigation - PREVENT "Leave Site" ALERT
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a');
            const button = e.target.closest('button[type="submit"]');

            // If clicking internal link (question nav, prev/next)
            if (link && link.href && link.href.includes('/tryout/')) {
                isInternalNav = true;
                isExamActive = false; // Disable warnings for this navigation
            }

            const saveEssayButton = e.target.closest('[data-action="save-essay"]');
            if (saveEssayButton) {
                const soalId = Number(saveEssayButton.dataset.soalId || 0);
                saveEssay(soalId);
            }

            // If clicking finish button
            if (button && button.closest('#finishForm')) {
                isInternalNav = true;
                isExamActive = false;
            }
        });

        // Update display immediately on load
        updateTimerDisplay();

        // Timer countdown
        function startTimer() {
            // Clear any existing timer first to prevent multiple timers
            if (timerInterval) {
                clearInterval(timerInterval);
            }

            timerInterval = setInterval(() => {
                sisaWaktu--;

                if (sisaWaktu <= 0) {
                    clearInterval(timerInterval);
                    autoSubmit();
                    return;
                }

                // Add warning class when < 5 minutes
                if (sisaWaktu <= 300) {
                    document.getElementById('timerBox')?.classList.add('timer-warning');
                }

                updateTimerDisplay();

                // Save to database every 5 seconds
                if (sisaWaktu % 5 === 0) {
                    saveTimeToDatabase();
                }
            }, 1000);

            console.log('✅ Timer started successfully');
        }

        function updateTimerDisplay() {
            const minutes = Math.floor(sisaWaktu / 60);
            const seconds = sisaWaktu % 60;
            const display = document.getElementById('timerDisplay');
            if (display) {
                display.textContent = minutes + ':' + String(seconds).padStart(2, '0');
            }
        }

        function autoSubmit() {
            clearInterval(timerInterval);
            document.getElementById('finishForm').submit();
        }

        // Save time to database
        function saveTimeToDatabase() {
            return fetch(`/tryout/${tryoutSiswaId}/answer`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    sisa_waktu: sisaWaktu,
                    session_token: sessionToken
                })
            })
                .then(response => response.json())
                .then(data => {
                    console.log('Time saved:', sisaWaktu);
                })
                .catch(error => console.error('Error saving time:', error));
        }

        // Force finish with reason
        function forceFinish(reason) {
            alert(reason);
            const flagInput = document.getElementById('violationFlag');
            if (flagInput) flagInput.value = '1';
            sessionStorage.removeItem(timerKey);
            document.getElementById('finishForm').submit();
        }

        // Select answer and auto-save
        function selectAnswer(element, soalId, jawabanId) {
            // Remove selected class from all options
            document.querySelectorAll('.answer-option').forEach(item => {
                item.classList.remove('selected');
            });

            // Add selected class to clicked option
            element.classList.add('selected');

            // Check the radio button
            element.querySelector('input[type="radio"]').checked = true;

            // Save answer
            saveAnswer(soalId, jawabanId);
            setAnsweredState(Number(soalId), true);
            if (tryoutType === 'quiz' && nextUrl) {
                isInternalNav = true;
                setTimeout(() => {
                    window.location.href = nextUrl;
                }, 350);
            }
        }

        // Select multiple answer (checkbox)
        function selectMultipleAnswer(checkbox, soalId) {
            const label = checkbox.closest('.answer-option');

            // Toggle selected class
            if (checkbox.checked) {
                label.classList.add('selected');
                label.style.borderColor = 'var(--primary-purple)';
                label.style.background = 'linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%)';
            } else {
                label.classList.remove('selected');
                label.style.borderColor = '#e2e8f0';
                label.style.background = '#f8fafc';
            }

            // Get all checked answers
            const checkboxes = document.querySelectorAll(`input[name="jawaban_${soalId}[]"]:checked`);
            const jawabanIds = Array.from(checkboxes).map(cb => parseInt(cb.value));

            // Save multiple answers
            saveMultipleAnswers(soalId, jawabanIds);
            setAnsweredState(Number(soalId), jawabanIds.length > 0);
        }

        // Save answer to database
        function saveAnswer(soalId, jawabanId) {
            fetch(`/tryout/${tryoutSiswaId}/answer`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    soal_id: soalId,
                    jawaban_id: jawabanId,
                    sisa_waktu: sisaWaktu,
                    session_token: sessionToken
                })
            })
                .then(response => response.json())
                .then(data => {
                    console.log('Jawaban tersimpan');
                })
                .catch(error => console.error('Error:', error));
        }

        // Save multiple answers to database
        function saveMultipleAnswers(soalId, jawabanIds) {
            fetch(`/tryout/${tryoutSiswaId}/answer`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    soal_id: soalId,
                    jawaban_ids: jawabanIds, // Array of answer IDs
                    sisa_waktu: sisaWaktu,
                    session_token: sessionToken
                })
            })
                .then(response => response.json())
                .then(data => {
                    console.log('Multiple answers tersimpan');
                })
                .catch(error => console.error('Error:', error));
        }

        // Save essay answer
        function saveEssay(soalId, silent = false) {
            const essayText = document.getElementById('essayAnswer').value;

            fetch(`/tryout/${tryoutSiswaId}/answer`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    soal_id: soalId,
                    jawaban_essay: essayText,
                    sisa_waktu: sisaWaktu,
                    session_token: sessionToken
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (!silent) {
                        alert('Jawaban berhasil disimpan!');
                    }
                    setAnsweredState(Number(soalId), essayText.trim().length > 0);
                })
                .catch(error => console.error('Error:', error));
        }

        // Security System
        function startExamSecurity() {
            if (!isSecureExam) {
                return;
            }
            const elem = document.documentElement;
            if (elem.requestFullscreen) {
                elem.requestFullscreen().catch(() => { });
            }

            const blocker = document.getElementById('security-blocker');
            if (blocker) blocker.style.display = 'none';
            sessionStorage.setItem('exam_active_' + tryoutSiswaId, 'true');

            if (!isExamActive) {
                isExamActive = true;
                startTimer();

                // Prevent Back Button
                history.pushState(null, null, location.href);
                window.onpopstate = function () {
                    history.go(1);
                };
            }
        }

        function recordViolation(message) {
            if (!isSecureExam || !isExamActive) return;

            violationCount++;

            // Show toast
            const toast = document.getElementById('violation-toast');
            document.getElementById('violation-message').textContent =
                `${message} (Peringatan ${violationCount}/${maxViolations})`;
            toast.style.display = 'block';

            setTimeout(() => {
                toast.style.display = 'none';
            }, 4000);

            if (violationCount >= maxViolations) {
                isExamActive = false;
                sessionStorage.removeItem('exam_active_' + tryoutSiswaId);
                setTimeout(() => {
                    forceFinish(`Anda telah melakukan ${maxViolations} pelanggaran. Ujian dihentikan otomatis.`);
                }, 1000);
            }
        }

        function applyQuestionFilter(filter) {
            document.querySelectorAll('.question-num').forEach((item) => {
                if (filter === 'all') {
                    item.style.display = '';
                    return;
                }
                if (filter === 'unanswered') {
                    item.style.display = item.classList.contains('answered') ? 'none' : '';
                    return;
                }
                if (filter === 'marked') {
                    item.style.display = item.classList.contains('marked') ? '' : 'none';
                }
            });
        }

        function initFilterChips() {
            const chips = document.querySelectorAll('#filterChips .chip');
            if (!chips.length) return;
            chips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    chips.forEach(btn => btn.classList.remove('active'));
                    chip.classList.add('active');
                    applyQuestionFilter(chip.dataset.filter);
                });
            });
        }

        function initSwipeNavigation() {
            if (tryoutType !== 'quiz') return;
            const card = document.querySelector('.question-card');
            if (!card) return;
            let startX = 0;
            let startY = 0;
            card.addEventListener('touchstart', (event) => {
                const touch = event.changedTouches[0];
                startX = touch.clientX;
                startY = touch.clientY;
            }, { passive: true });
            card.addEventListener('touchend', (event) => {
                const touch = event.changedTouches[0];
                const deltaX = touch.clientX - startX;
                const deltaY = touch.clientY - startY;
                if (Math.abs(deltaX) <= Math.abs(deltaY) || Math.abs(deltaX) < 60) {
                    return;
                }
                if (deltaX < 0 && nextUrl) {
                    isInternalNav = true;
                    window.location.href = nextUrl;
                    return;
                }
                if (deltaX > 0 && prevUrl) {
                    isInternalNav = true;
                    window.location.href = prevUrl;
                }
            }, { passive: true });
        }

        if (isSecureExam) {
            document.addEventListener('visibilitychange', function () {
                if (isInternalNav) return;
                if (document.hidden && isExamActive) {
                    recordViolation('Dilarang berpindah tab/aplikasi!');
                }
            });
            window.addEventListener('blur', function () {
                if (isInternalNav) return;
                if (isExamActive) {
                    recordViolation('Dilarang berpindah tab/aplikasi!');
                }
            });
            document.addEventListener('contextmenu', event => event.preventDefault());
            document.addEventListener('keydown', function (e) {
                const key = String(e.key || '').toUpperCase();
                if (key === 'F12' || (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(key)) || (e.metaKey && e.altKey && ['I', 'J', 'C'].includes(key))) {
                    e.preventDefault();
                    recordViolation('Developer tools tidak diizinkan!');
                }
                if (e.ctrlKey && ['C', 'V', 'X'].includes(key)) {
                    e.preventDefault();
                    recordViolation('Copy-Paste dimatikan!');
                }
            });
        }

        // Check if exam was already active
        document.addEventListener('DOMContentLoaded', function () {
            updateProgressUI();

            // Scroll the mobile slider to center active bubble
            const activeBubble = document.querySelector('.mobile-q-bubble.active');
            if (activeBubble) {
                activeBubble.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }

            // Start timer for ALL types
            if (tryoutType === 'ujian') {
                if (sessionStorage.getItem('exam_active_' + tryoutSiswaId) === 'true') {
                    startExamSecurity();
                } else {
                    const blocker = document.getElementById('security-blocker');
                    if (blocker) blocker.style.display = 'flex';
                }
            } else {
                // For quiz and latihan, start timer immediately
                startTimer();
            }
            if (tryoutType === 'latihan') {
                initFilterChips();
                if (document.getElementById('essayAnswer')) {
                    setInterval(() => saveEssay(currentSoalId, true), 30000);
                }
            }
            initSwipeNavigation();

            const finishForm = document.getElementById('finishForm');
            if (finishForm) {
                finishForm.addEventListener('submit', function () {
                    clearInterval(timerInterval);
                    clearInterval(heartbeatInterval);
                });
            }
        });

        // Save time before unload - CRITICAL FOR TIMER PERSISTENCE
        window.addEventListener('pagehide', function (e) {
            // Save to database using sendBeacon (works even when page is unloading)
            const data = new Blob([JSON.stringify({ sisa_waktu: sisaWaktu, session_token: sessionToken })], {
                type: 'application/json'
            });
            navigator.sendBeacon(`/tryout/${tryoutSiswaId}/answer`, data);
        });

        // REMOVED: beforeunload alert - causes issues with internal navigation
        // Timer is auto-saved every second and on pagehide, so no data loss

        // =============== MARK QUESTION FUNCTIONALITY ===============
        let markedQuestions = new Set();
        // Initialize mark button state
        document.addEventListener('DOMContentLoaded', function () {
            if (markedQuestions.has(currentSoalId)) {
                const btn = document.getElementById('markBtn');
                const text = document.getElementById('markText');
                if (btn) {
                    btn.classList.add('marked');
                    text.textContent = 'Ditandai Ragu';
                }
            }
        });

        // Toggle mark question
        function toggleMark(soalId) {
            soalId = Number(soalId);
            const btn = document.getElementById('markBtn');
            const text = document.getElementById('markText');
            const navItem = document.getElementById('nav-' + soalId);
            const scrollNavItem = document.getElementById('scroll-nav-' + soalId);
            const mobileNavItem = document.getElementById('mobile-nav-' + soalId);

            if (markedQuestions.has(soalId)) {
                markedQuestions.delete(soalId);
                if (btn) btn.classList.remove('marked');
                if (text) text.textContent = 'Tandai Ragu';
                if (navItem) navItem.classList.remove('marked');
                if (scrollNavItem) scrollNavItem.classList.remove('marked');
                if (mobileNavItem) mobileNavItem.classList.remove('marked');
            } else {
                markedQuestions.add(soalId);
                if (btn) btn.classList.add('marked');
                if (text) text.textContent = 'Ditandai Ragu';
                if (navItem) navItem.classList.add('marked');
                if (scrollNavItem) scrollNavItem.classList.add('marked');
                if (mobileNavItem) mobileNavItem.classList.add('marked');
            }

            // Save to localStorage for persistence
            localStorage.setItem('marked_' + tryoutSiswaId, JSON.stringify(Array.from(markedQuestions)));
            console.log('Marked questions:', Array.from(markedQuestions));
            if (tryoutType === 'latihan') {
                applyQuestionFilter(getActiveFilter());
            }
        }

        // Load marked questions from localStorage
        (function () {
            const stored = localStorage.getItem('marked_' + tryoutSiswaId);
            if (stored) {
                markedQuestions = new Set(JSON.parse(stored));
                // Apply marked class to nav items
                markedQuestions.forEach(soalId => {
                    const navItem = document.getElementById('nav-' + soalId);
                    const scrollNavItem = document.getElementById('scroll-nav-' + soalId);
                    const mobileNavItem = document.getElementById('mobile-nav-' + soalId);

                    if (navItem) navItem.classList.add('marked');
                    if (scrollNavItem) scrollNavItem.classList.add('marked');
                    if (mobileNavItem) mobileNavItem.classList.add('marked');
                });
            }
        })();

        // =============== AUTOSAVE INDICATOR ===============
        function showSaving() {
            const indicator = document.getElementById('autosave-indicator');
            const spinner = document.getElementById('saveSpinner');
            const check = document.getElementById('saveCheck');
            const text = document.getElementById('saveText');

            indicator.className = 'autosave-indicator saving';
            spinner.style.display = 'block';
            check.style.display = 'none';
            text.textContent = 'Menyimpan...';
        }

        function showSaved() {
            const indicator = document.getElementById('autosave-indicator');
            const spinner = document.getElementById('saveSpinner');
            const check = document.getElementById('saveCheck');
            const text = document.getElementById('saveText');

            indicator.className = 'autosave-indicator saved';
            spinner.style.display = 'none';
            check.style.display = 'block';
            text.textContent = 'Tersimpan';

            setTimeout(() => {
                indicator.style.display = 'none';
            }, 2000);
        }

        // Override existing saveAnswer to add indicator
        const originalSelectAnswer = window.selectAnswer;
        window.selectAnswer = function (element, soalId, jawabanId) {
            showSaving();
            originalSelectAnswer.call(this, element, soalId, jawabanId);
            setTimeout(showSaved, 500);
        };
        // =============== EXAM SECURITY MODE ===============
        window.startExamSecurity = function () {
            const blocker = document.getElementById('security-blocker');
            if (blocker) {
                blocker.style.display = 'none';
            }

            // Mark exam as active
            isExamActive = true;
            sessionStorage.setItem('exam_active_' + tryoutSiswaId, 'true');

            // Start timer for exam
            startTimer();

            console.log('✅ Exam security mode activated, timer started');
        };
@endpush