<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ➕ Tambah Tugas Baru
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl p-8">

                <form action="/tasks" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Judul Tugas
                        </label>

                        <input
                            type="text"
                            name="title"
                            placeholder="Masukkan judul tugas..."
                            class="w-full rounded-lg border p-3 text-black">
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            placeholder="Masukkan deskripsi tugas..."
                            class="w-full rounded-lg border p-3 text-black"></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Prioritas
                        </label>

                        <select
                            name="priority"
                            class="w-full rounded-lg border p-3 text-black">

                            <option value="rendah">🟢 Rendah</option>
                            <option value="sedang">🟡 Sedang</option>
                            <option value="tinggi">🔴 Tinggi</option>

                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 font-semibold">
                            Deadline
                        </label>

                        <input
                            type="date"
                            name="deadline"
                            class="w-full rounded-lg border p-3 text-black">
                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg">

                            Simpan Tugas

                        </button>

                        <a href="/tasks"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>