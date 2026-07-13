<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Kebiasaan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700 p-8">
                <form action="{{ route('habits.update', $habit) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <x-input-label for="name" value="Nama Kebiasaan" />
                        <x-text-input id="name" name="name" type="text"
                            class="mt-1 block w-full"
                            value="{{ old('name', $habit->name) }}" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="icon" value="Icon (emoji)" />
                        <x-text-input id="icon" name="icon" type="text"
                            class="mt-1 block w-full"
                            value="{{ old('icon', $habit->icon) }}" placeholder="Contoh: 📚 💪 🏀" />
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kosongkan untuk icon default 📌</p>
                        <x-input-error :messages="$errors->get('icon')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="color" value="Warna" />
                        <select id="color" name="color"
                            class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Default</option>
                            <option value="red" {{ old('color', $habit->color) == 'red' ? 'selected' : '' }}>Merah</option>
                            <option value="orange" {{ old('color', $habit->color) == 'orange' ? 'selected' : '' }}>Oranye</option>
                            <option value="yellow" {{ old('color', $habit->color) == 'yellow' ? 'selected' : '' }}>Kuning</option>
                            <option value="green" {{ old('color', $habit->color) == 'green' ? 'selected' : '' }}>Hijau</option>
                            <option value="blue" {{ old('color', $habit->color) == 'blue' ? 'selected' : '' }}>Biru</option>
                            <option value="indigo" {{ old('color', $habit->color) == 'indigo' ? 'selected' : '' }}>Indigo</option>
                            <option value="purple" {{ old('color', $habit->color) == 'purple' ? 'selected' : '' }}>Ungu</option>
                            <option value="pink" {{ old('color', $habit->color) == 'pink' ? 'selected' : '' }}>Pink</option>
                        </select>
                        <x-input-error :messages="$errors->get('color')" class="mt-2" />
                    </div>

                    <div class="mb-8">
                        <label class="inline-flex items-center gap-3">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $habit->is_active) ? 'checked' : '' }}
                                class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Aktif</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('habits.index') }}"
                            class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 font-semibold px-6 py-3 rounded-lg transition">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
