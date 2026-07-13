<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                Pengaturan Reminder Belajar
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Form Tambah Reminder --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Tambah Jadwal Baru</h3>
                <form action="{{ route('reminders.store') }}" method="POST">
                    @csrf

                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="time" value="Jam Belajar" />
                            <x-text-input id="time" name="time" type="time"
                                class="mt-1 block w-full"
                                value="{{ old('time') }}" required />
                            <x-input-error :messages="$errors->get('time')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label value="Hari Aktif" />
                        <div class="mt-2 grid grid-cols-4 md:grid-cols-7 gap-2">
                            @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $day)
                            <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-200 dark:border-gray-600 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700">
                                <input type="checkbox" name="days[]" value="{{ $day }}"
                                    {{ in_array($day, old('days', [])) ? 'checked' : '' }}
                                    class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm text-gray-700 dark:text-gray-300 capitalize">{{ $day }}</span>
                            </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('days')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Reminder --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Jadwal Tersimpan</h3>

                @forelse ($reminders as $reminder)
                <div class="flex items-center justify-between py-4 {{ !$loop->first ? 'border-t border-gray-100 dark:border-gray-700' : '' }}">
                    <div class="flex items-center gap-4">
                        <span class="text-2xl">⏰</span>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $reminder->time }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                @foreach($reminder->days as $day)
                                <span class="inline-block capitalize">{{ $day }}</span>{{ !$loop->last ? ',' : '' }}
                                @endforeach
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('reminders.toggle-active', $reminder) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="px-3 py-1.5 rounded-lg text-sm font-medium transition
                                {{ $reminder->is_active
                                    ? 'bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300'
                                    : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400' }}">
                                {{ $reminder->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                        <form action="{{ route('reminders.destroy', $reminder) }}" method="POST"
                            onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-2 rounded-lg text-gray-400 hover:text-red-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <span class="text-4xl">⏰</span>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">Belum ada jadwal reminder.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>