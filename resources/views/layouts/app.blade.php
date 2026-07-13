<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    {{-- Reminder Watcher Data --}}
    @auth
    @php
    $reminderData = [
    'reminders' => $studyReminders ?? [],
    'incompleteHabits' => $incompleteHabits ?? 0,
    'activeHabits' => $activeHabits ?? 0,
    'upcomingTasks' => $upcomingTasks ?? 0,
    ];
    @endphp
    <script>
        window.studyFlowData = @json($reminderData);
    </script>
    @endauth

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800"
        x-data="timerManager()">

        @include('layouts.navigation')

        {{-- Reminder Watcher --}}
        <div x-data="reminderWatcher()" x-init="init()"></div>

        <!-- Page Heading -->
        @isset($header)
        <header class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        {{-- Mini Timer Player --}}
        <template x-if="showMiniPlayer">
            <div class="fixed bottom-5 right-5 z-50">
                <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-4 hover:shadow-xl transition-all duration-200"
                    style="min-width: 230px">
                    <button @click="hideMiniPlayer()"
                        class="absolute -top-2 -right-2 w-6 h-6 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 rounded-full flex items-center justify-center text-gray-500 dark:text-gray-300 text-xs font-bold transition">
                        &times;
                    </button>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('timer.index') }}" class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="relative shrink-0">
                                <svg class="w-12 h-12 -rotate-90" viewBox="0 0 36 36">
                                    <circle cx="18" cy="18" r="15.5"
                                        class="fill-none stroke-gray-200 dark:stroke-gray-600" stroke-width="3" />
                                    <circle cx="18" cy="18" r="15.5"
                                        class="fill-none stroke-indigo-500" stroke-width="3"
                                        stroke-linecap="round"
                                        :stroke-dasharray="miniCircumference"
                                        :stroke-dashoffset="miniProgressOffset" />
                                </svg>
                                <span class="absolute inset-0 flex items-center justify-center text-xs font-bold text-gray-800 dark:text-white tabular-nums"
                                    x-text="displayTime"></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate" x-text="miniStatusLabel"></p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="w-2 h-2 rounded-full"
                                        :class="isRunning ? 'bg-green-500 animate-pulse' : 'bg-yellow-500'"></span>
                                    <span class="text-sm font-semibold text-gray-800 dark:text-white tabular-nums"
                                        x-text="displayTime"></span>
                                </div>
                            </div>
                        </a>
                        <button @click="togglePause()"
                            class="shrink-0 p-2 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-200 dark:hover:bg-indigo-800/50 transition">
                            <svg x-show="isRunning" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
                            </svg>
                            <svg x-show="!isRunning" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </template>

    </div>

    <script>
        function timerManager() {
            return {
                totalTime: 25 * 60,
                timeLeft: 25 * 60,
                isRunning: false,
                completedSessions: 0,
                selectedPreset: 'Fokus',
                interval: null,
                lastTick: null,
                notificationPermission: 'default',

                presets: [{
                        label: 'Fokus',
                        minutes: 25
                    },
                    {
                        label: 'Istirahat',
                        minutes: 5
                    },
                    {
                        label: 'Panjang',
                        minutes: 15
                    },
                ],

                init() {
                    this.loadState();
                    this.notificationPermission = 'Notification' in window ? Notification.permission : 'unsupported';
                    if (this.isRunning && this.timeLeft > 0) {
                        this.resumeAfterReload();
                    }
                },

                requestNotificationPermission() {
                    if (!('Notification' in window)) return;
                    this.notificationPermission = Notification.permission;
                    if (Notification.permission === 'default') {
                        Notification.requestPermission().then(result => {
                            this.notificationPermission = result;
                        });
                    }
                },

                get showMiniPlayer() {
                    const hasBeenStarted = localStorage.getItem('timerStarted') === '1';
                    return hasBeenStarted && this.timeLeft > 0 && this.timeLeft < this.totalTime;
                },

                get displayTime() {
                    const m = Math.floor(this.timeLeft / 60);
                    const s = this.timeLeft % 60;
                    return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                },

                get miniCircumference() {
                    return 2 * Math.PI * 15.5;
                },

                get miniProgressOffset() {
                    const progress = this.totalTime > 0 ? this.timeLeft / this.totalTime : 0;
                    return this.miniCircumference * (1 - progress);
                },

                get fullCircumference() {
                    return 2 * Math.PI * 45;
                },

                get fullProgressOffset() {
                    const progress = this.totalTime > 0 ? this.timeLeft / this.totalTime : 0;
                    return this.fullCircumference * (1 - progress);
                },

                get miniStatusLabel() {
                    if (this.timeLeft === 0) return 'Selesai';
                    if (this.isRunning) return 'Sedang berjalan';
                    return 'Menunggu';
                },

                loadState() {
                    try {
                        const saved = localStorage.getItem('timerState');
                        if (saved) {
                            const state = JSON.parse(saved);
                            this.totalTime = state.totalTime || 25 * 60;
                            this.timeLeft = state.timeLeft ?? this.totalTime;
                            this.isRunning = state.isRunning || false;
                            this.completedSessions = state.completedSessions || 0;
                            this.selectedPreset = state.selectedPreset || 'Fokus';
                            this.lastTick = state.lastTick || null;
                        }
                    } catch (e) {}
                    this.loadCustomDurations();
                },

                loadCustomDurations() {
                    try {
                        const custom = JSON.parse(localStorage.getItem('timerCustomDurations'));
                        if (custom && Array.isArray(custom)) {
                            custom.forEach((minutes, index) => {
                                if (this.presets[index] && minutes > 0) {
                                    this.presets[index].minutes = minutes;
                                }
                            });
                        }
                    } catch (e) {}
                },

                saveCustomDurations() {
                    try {
                        const durations = this.presets.map(p => p.minutes);
                        localStorage.setItem('timerCustomDurations', JSON.stringify(durations));
                    } catch (e) {}
                },

                saveState() {
                    try {
                        localStorage.setItem('timerState', JSON.stringify({
                            totalTime: this.totalTime,
                            timeLeft: this.timeLeft,
                            isRunning: this.isRunning,
                            completedSessions: this.completedSessions,
                            selectedPreset: this.selectedPreset,
                            lastTick: Date.now(),
                        }));
                    } catch (e) {}
                },

                resumeAfterReload() {
                    if (this.lastTick) {
                        const elapsed = Math.floor((Date.now() - this.lastTick) / 1000);
                        if (elapsed > 0) {
                            this.timeLeft = Math.max(0, this.timeLeft - elapsed);
                        }
                    }
                    if (this.timeLeft > 0) {
                        this.startTicking();
                    } else {
                        this.finish();
                    }
                },

                startTicking() {
                    if (this.interval) return;
                    this.isRunning = true;
                    this.interval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        }
                        if (this.timeLeft === 0) {
                            this.finish();
                        }
                        this.saveState();
                    }, 1000);
                    this.saveState();
                },

                setPreset(preset) {
                    if (this.isRunning) return;
                    this.selectedPreset = preset.label;
                    this.totalTime = preset.minutes * 60;
                    this.timeLeft = preset.minutes * 60;
                    this.saveState();
                },

                start() {
                    if (this.isRunning) return;
                    this.requestNotificationPermission();
                    localStorage.setItem('timerStarted', '1');
                    this.startTicking();
                },

                pause() {
                    this.isRunning = false;
                    if (this.interval) {
                        clearInterval(this.interval);
                        this.interval = null;
                    }
                    this.saveState();
                },

                togglePause() {
                    if (this.isRunning) {
                        this.pause();
                    } else {
                        this.startTicking();
                    }
                },

                resume() {
                    this.startTicking();
                },

                hideMiniPlayer() {
                    localStorage.removeItem('timerStarted');
                    this.saveState();
                },

                reset() {
                    this.pause();
                    const preset = this.presets.find(p => p.label === this.selectedPreset);
                    this.totalTime = preset.minutes * 60;
                    this.timeLeft = this.totalTime;
                    localStorage.removeItem('timerStarted');
                    this.saveState();
                },

                finish() {
                    this.pause();
                    this.completedSessions++;
                    this.playBeep();
                    this.sendNotification();
                    this.saveState();
                },

                sendNotification() {
                    if (!('Notification' in window)) return;
                    this.notificationPermission = Notification.permission;
                    if (Notification.permission !== 'granted') return;

                    try {
                        if (this.selectedPreset === 'Fokus') {
                            new Notification('⏰ Waktu Fokus Selesai', {
                                body: 'Saatnya istirahat sejenak.',
                            });
                        } else {
                            new Notification('🎉 Istirahat Selesai', {
                                body: 'Yuk lanjut belajar lagi!',
                            });
                        }
                    } catch (e) {
                        console.error('Notification error:', e);
                    }
                },

                playBeep() {
                    try {
                        const ctx = new(window.AudioContext || window.webkitAudioContext)();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.frequency.value = 800;
                        gain.gain.setValueAtTime(0.5, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.5);
                        osc.start(ctx.currentTime);
                        osc.stop(ctx.currentTime + 0.5);
                        setTimeout(() => {
                            const osc2 = ctx.createOscillator();
                            const gain2 = ctx.createGain();
                            osc2.connect(gain2);
                            gain2.connect(ctx.destination);
                            osc2.frequency.value = 1000;
                            gain2.gain.setValueAtTime(0.5, ctx.currentTime);
                            gain2.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.5);
                            osc2.start(ctx.currentTime);
                            osc2.stop(ctx.currentTime + 0.5);
                        }, 600);
                    } catch (e) {}
                },
            }
        }

        function reminderWatcher() {
            return {
                init() {
                    this.checkReminders();
                    setInterval(() => this.checkReminders(), 30000);
                },

                checkReminders() {
                    if (!('Notification' in window) || Notification.permission !== 'granted') return;
                    if (!window.studyFlowData || !window.studyFlowData.reminders) return;

                    const now = new Date();
                    const currentTime = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
                    const dayNames = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
                    const today = dayNames[now.getDay()];

                    window.studyFlowData.reminders.forEach(r => {
                        const shownKey = 'reminder_shown_' + r.id + '_' + now.toDateString();
                        if (localStorage.getItem(shownKey)) return;

                        if (!r.days.includes(today)) return;
                        if (currentTime < r.time) return;

                        let body = 'Saatnya memulai sesi belajar.\nSemangat mencapai target hari ini!';

                        if (window.studyFlowData.incompleteHabits > 0) {
                            body += '\n\nMasih ada ' + window.studyFlowData.incompleteHabits + ' habit yang belum kamu selesaikan hari ini.';
                        } else if (window.studyFlowData.activeHabits > 0) {
                            body += '\n\n🎉 Semua habit hari ini sudah selesai.\nPertahankan konsistensimu!';
                        }

                        if (window.studyFlowData.upcomingTasks > 0) {
                            body += '\n\n⚠ Kamu memiliki ' + window.studyFlowData.upcomingTasks + ' tugas yang akan segera deadline.';
                        }

                        try {
                            new Notification('📚 Waktunya Belajar', {
                                body
                            });
                            localStorage.setItem(shownKey, '1');
                        } catch (e) {
                            console.error('Reminder notification error:', e);
                        }
                    });
                },
            }
        }
    </script>
</body>

</html>