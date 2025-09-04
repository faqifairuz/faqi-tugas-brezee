<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 dark:text-gray-100 leading-tight flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0l-2 2m2-2h-6m6 0l-2 2" />
            </svg>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Welcome Card -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    👋 Halo, {{ Auth::user()->name }}
                </h3>
                <p class="text-gray-600 dark:text-gray-300">
                    {{ __("You're logged in! Selamat datang di dashboard Anda.") }}
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-700 text-white rounded-2xl shadow p-5">
                    <p class="text-sm opacity-80">Users</p>
                    <h4 class="text-3xl font-bold">120</h4>
                </div>
                <div class="bg-gradient-to-r from-green-500 to-green-700 text-white rounded-2xl shadow p-5">
                    <p class="text-sm opacity-80">Recipes</p>
                    <h4 class="text-3xl font-bold">58</h4>
                </div>
                <div class="bg-gradient-to-r from-pink-500 to-pink-700 text-white rounded-2xl shadow p-5">
                    <p class="text-sm opacity-80">Visitors</p>
                    <h4 class="text-3xl font-bold">1,245</h4>
                </div>
            </div>

            <!-- Example Table -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-6">
                <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    📊 Data Terbaru
                </h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                            <tr>
                                <th class="px-4 py-2">#</th>
                                <th class="px-4 py-2">Judul</th>
                                <th class="px-4 py-2">Pembuat</th>
                                <th class="px-4 py-2">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="text-white">
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-2">1</td>
                                <td class="px-4 py-2">Resep Nasi Goreng</td>
                                <td class="px-4 py-2">Admin</td>
                                <td class="px-4 py-2">2025-09-01</td>
                            </tr>
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-2">2</td>
                                <td class="px-4 py-2">Resep Mie Ayam</td>
                                <td class="px-4 py-2">User01</td>
                                <td class="px-4 py-2">2025-09-02</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2">3</td>
                                <td class="px-4 py-2">Resep Soto Ayam</td>
                                <td class="px-4 py-2">User02</td>
                                <td class="px-4 py-2">2025-09-03</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Placeholder Chart -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-6">
                <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    📈 Statistik Kunjungan
                </h4>
                <div class="w-full h-48 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600 flex items-center justify-center rounded-lg">
                    <span class="text-gray-500 dark:text-gray-300">[ Chart Placeholder ]</span>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
