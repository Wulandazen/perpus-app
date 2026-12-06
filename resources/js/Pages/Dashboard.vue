<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BarChart from '@/Components/BarChart.vue';
import { Head } from '@inertiajs/vue3';

// Data yang dikirim dari DashboardController
defineProps({
    statistik: Object,
    grafik: Object,
});

// Format angka menjadi Rupiah
function formatRupiah(angka) {
    return 'Rp' + Number(angka ?? 0).toLocaleString('id-ID');
}
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <!-- KARTU STATISTIK -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">

                    <!-- Kartu Total Buku -->
                    <div class="rounded-lg border-l-4 border-blue-500 bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">
                            Judul Buku
                        </div>

                        <div class="text-3xl font-bold text-gray-800">
                            {{ statistik.total_buku }}
                        </div>

                        <div class="text-xs text-gray-500">
                            Total stok: {{ statistik.total_stok }} eksemplar
                        </div>
                    </div>

                    <!-- Kartu Anggota -->
                    <div class="rounded-lg border-l-4 border-green-500 bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">
                            Anggota
                        </div>

                        <div class="text-3xl font-bold text-gray-800">
                            {{ statistik.total_anggota }}
                        </div>

                        <div class="text-xs text-gray-500">
                            Terdaftar di perpustakaan
                        </div>
                    </div>

                    <!-- Kartu Peminjaman Hari Ini -->
                    <div class="rounded-lg border-l-4 border-purple-500 bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">
                            Peminjaman Hari Ini
                        </div>

                        <div class="text-3xl font-bold text-gray-800">
                            {{ statistik.peminjaman_hari_ini }}
                        </div>

                        <div class="text-xs text-gray-500">
                            Total transaksi hari ini
                        </div>
                    </div>

                    <!-- Kartu Peminjaman -->
                    <div class="rounded-lg border-l-4 border-yellow-500 bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">
                            Sedang Dipinjam
                        </div>

                        <div class="text-3xl font-bold text-gray-800">
                            {{ statistik.sedang_dipinjam }}
                        </div>

                        <div
                            class="text-xs"
                            :class="statistik.terlambat > 0
                                ? 'text-red-600'
                                : 'text-gray-500'"
                        >
                            {{ statistik.terlambat }} terlambat
                        </div>
                    </div>

                    <!-- Kartu Denda -->
                    <div class="rounded-lg border-l-4 border-red-500 bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">
                            Total Denda
                        </div>

                        <div class="text-3xl font-bold text-gray-800">
                            {{ formatRupiah(statistik.total_denda) }}
                        </div>

                        <div class="text-xs text-gray-500">
                            Dari buku yang sudah dikembalikan
                        </div>
                    </div>

                </div>

                <!-- GRAFIK PEMINJAMAN -->
                <div class="mt-4 rounded-lg bg-white p-5 shadow-sm">
                    <h3 class="mb-3 font-semibold text-gray-800">
                        Peminjaman 12 Bulan Terakhir
                    </h3>

                    <BarChart
                        :label="grafik.label"
                        :jumlah="grafik.jumlah"
                        judul="Jumlah peminjaman"
                    />
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
