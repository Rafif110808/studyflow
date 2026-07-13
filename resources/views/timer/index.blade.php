<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Timer Belajar
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700 p-8">

                {{-- Preset Duration --}}
                <div class="flex justify-center gap-3 mb-8">
                    <template x-for="preset in presets" :key="preset.label">
                        <button @click="setPreset(preset)"
                            :class="selectedPreset === preset.label
                                ? 'bg-indigo-600 text-white shadow'
                                : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                            class="px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                            <span x-text="preset.label"></span>
                            <input type="number" min="1" max="999"
                                :value="preset.minutes"
                                @input="preset.minutes = parseInt($event.target.value) || 1; saveCustomDurations()"
                                class="block w-16 mx-auto mt-1 text-center text-xs rounded border-gray-300 dark:border-gray-600 bg-transparent dark:text-gray-300"
                                @click.stop
                                @keydown.enter="$event.target.blur()">
                        </button>
                    </template>
                </div>

                {{-- Progress Ring --}}
                <div class="flex justify-center mb-8">
                    <div class="relative w-64 h-64">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="45"
                                class="fill-none stroke-gray-200 dark:stroke-gray-600"
                                stroke-width="6" />
                            <circle cx="50" cy="50" r="45"
                                class="fill-none stroke-indigo-500"
                                stroke-width="6"
                                stroke-linecap="round"
                                :stroke-dasharray="fullCircumference"
                                :stroke-dashoffset="fullProgressOffset" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-5xl font-bold text-gray-800 dark:text-white tabular-nums" x-text="displayTime"></span>
                            <span class="text-sm text-gray-500 dark:text-gray-400 mt-1" x-text="miniStatusLabel"></span>
                        </div>
                    </div>
                </div>

                {{-- Controls --}}
                <div class="flex justify-center gap-4 mb-8">
                    <template x-if="!isRunning && timeLeft > 0 && timeLeft < totalTime">
                        <button @click="resume()"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-semibold shadow transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            Lanjutkan
                        </button>
                    </template>
                    <template x-if="!isRunning && (timeLeft === totalTime || timeLeft === 0)">
                        <button @click="start()"
                            class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold shadow transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            Mulai
                        </button>
                    </template>
                    <template x-if="isRunning">
                        <button @click="pause()"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-xl font-semibold shadow transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                            </svg>
                            Jeda
                        </button>
                    </template>
                    <button @click="reset()"
                        class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 px-8 py-3 rounded-xl font-semibold transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset
                    </button>
                </div>

                {{-- Sesi Counter --}}
                <div class="text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Sesi selesai: <span class="font-semibold text-gray-800 dark:text-gray-200" x-text="completedSessions"></span>
                    </p>
                </div>

                {{-- Notification Controls --}}
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 text-center">
                    <template x-if="notificationPermission === 'default'">
                        <button @click="requestNotificationPermission()"
                            class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                            🔔 Aktifkan Notifikasi Browser
                        </button>
                    </template>
                    <template x-if="notificationPermission === 'granted'">
                        <span class="text-sm text-green-600 dark:text-green-400">
                            ✅ Notifikasi aktif
                        </span>
                    </template>
                    <template x-if="notificationPermission === 'denied'">
                        <span class="text-sm text-red-500">
                            ⛔ Notifikasi diblokir — buka pengaturan browser
                        </span>
                    </template>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>