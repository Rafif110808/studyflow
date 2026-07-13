<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                Kebiasaan Saya
            </h2>
            <a href="{{ route('habits.create') }}"
                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kebiasaan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Aktif</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $totalActive }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Selesai Hari Ini</p>
                    <p class="text-2xl font-bold text-green-600">{{ $completedToday }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Streak Terpanjang</p>
                    <p class="text-2xl font-bold text-orange-500">🔥 {{ $longestStreak }} hari</p>
                </div>
            </div>

            {{-- Daftar Habit --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="p-6">
                    @forelse ($habits as $habit)
                    <div class="flex items-center justify-between py-4 {{ !$loop->first ? 'border-t border-gray-100 dark:border-gray-700' : '' }}">
                        <div class="flex items-center gap-4">
                            {{-- Checkbox --}}
                            <form action="{{ route('habits.toggle-check', $habit) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-7 h-7 rounded-full border-2 flex items-center justify-center transition
                                    {{ $habit->is_completed_today
                                        ? 'bg-green-500 border-green-500 text-white'
                                        : 'border-gray-300 dark:border-gray-500 hover:border-indigo-400' }}">
                                    @if($habit->is_completed_today)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    @endif
                                </button>
                            </form>

                            {{-- Icon + Nama --}}
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xl">{{ $habit->icon ?? '📌' }}</span>
                                    <span class="font-semibold text-gray-800 dark:text-gray-200 {{ !$habit->is_active ? 'line-through opacity-50' : '' }}">
                                        {{ $habit->name }}
                                    </span>
                                    @if($habit->streak > 0)
                                    <span class="text-sm text-orange-500 font-medium">🔥 {{ $habit->streak }} hari</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2">
                            <form action="{{ route('habits.toggle-active', $habit) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="p-2 rounded-lg text-sm transition
                                    {{ $habit->is_active
                                        ? 'text-gray-400 hover:text-yellow-500 hover:bg-gray-100 dark:hover:bg-gray-700'
                                        : 'text-green-500 hover:text-green-600 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                                    {{ $habit->is_active ? '🙈' : '👁️' }}
                                </button>
                            </form>
                            <a href="{{ route('habits.edit', $habit) }}"
                                class="p-2 rounded-lg text-gray-400 hover:text-indigo-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form action="{{ route('habits.destroy', $habit) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kebiasaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 rounded-lg text-gray-400 hover:text-red-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <span class="text-5xl">📋</span>
                        <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400 mt-4 mb-2">
                            Belum Ada Kebiasaan
                        </h3>
                        <p class="text-gray-400 dark:text-gray-500 mb-6">
                            Klik "Tambah Kebiasaan" untuk memulai.
                        </p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
