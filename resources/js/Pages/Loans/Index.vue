<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';

// Data peminjaman dari LoanController@index
defineProps({
    loans: Object,
});

// Data flash dan error dari Laravel
const page = usePage();

// Status proses pengembalian
const memproses = ref(false);

// Format angka menjadi Rupiah
function formatRupiah(angka) {
    return 'Rp' + Number(angka ?? 0).toLocaleString('id-ID');
}

// Memproses pengembalian buku
function kembalikan(loan) {
    if (!confirm('Proses pengembalian buku "' + (loan.book?.judul ?? '-') + '"?')) {
        return;
    }

    router.patch(route('loans.kembalikan', loan.id), {}, {
        preserveScroll: true,

        onStart: () => {
            memproses.value = true;
        },

        onFinish: () => {
            memproses.value = false;
        },
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-4">

            <h1 class="text-xl font-bold">
                Data Peminjaman
            </h1>

            <!-- Pesan sukses -->
            <div
                v-if="page.props.flash?.success"
                class="my-2 text-green-700"
            >
                {{ page.props.flash.success }}
            </div>

            <!-- Pesan error -->
            <div
                v-if="page.props.errors.loan"
                class="my-2 text-red-600"
            >
                {{ page.props.errors.loan }}
            </div>

            <!-- Tombol Pinjam Buku -->
            <div class="my-3">
                <Link
                    href="/loans/create"
                    class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    + Pinjam Buku
                </Link>
            </div>

            <!-- Tabel Data Peminjaman -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">

                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-3 py-2">
                                Anggota
                            </th>

                            <th class="border px-3 py-2">
                                Buku
                            </th>

                            <th class="border px-3 py-2">
                                Tanggal Pinjam
                            </th>

                            <th class="border px-3 py-2 whitespace-nowrap">
                                Jatuh Tempo
                            </th>

                            <th class="border px-3 py-2 whitespace-nowrap">
                                Tanggal Kembali
                            </th>

                            <th class="border px-3 py-2">
                                Status
                            </th>

                            <th class="border px-3 py-2">
                                Denda
                            </th>

                            <th class="border px-3 py-2">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Daftar peminjaman -->
                        <tr
                            v-for="loan in loans.data"
                            :key="loan.id"
                            class="hover:bg-gray-50"
                        >

                            <!-- Nama Anggota -->
                            <td class="border px-3 py-2">
                                {{ loan.member?.nama ?? '-' }}
                            </td>

                            <!-- Judul Buku -->
                            <td class="border px-3 py-2">
                                {{ loan.book?.judul ?? '-' }}
                            </td>

                            <!-- Tanggal Pinjam -->
                            <td class="border px-3 py-2 whitespace-nowrap">
                                {{ loan.tanggal_pinjam }}
                            </td>

                            <!-- Jatuh Tempo -->
                            <td class="border px-3 py-2 whitespace-nowrap">
                                {{ loan.tanggal_kembali_rencana }}
                            </td>

                            <!-- Tanggal Kembali -->
                            <td class="border px-3 py-2 whitespace-nowrap">
                                {{ loan.tanggal_kembali || '-' }}
                            </td>

                            <!-- Status -->
                            <td class="border px-3 py-2">
                                <span
                                    :class="loan.status === 'dipinjam'
                                        ? 'text-yellow-700'
                                        : 'text-green-700'"
                                >
                                    {{ loan.status }}
                                </span>
                            </td>

                            <!-- Denda -->
                            <td class="border px-3 py-2 whitespace-nowrap">

                                <!-- Sudah dikembalikan -->
                                <span v-if="loan.status === 'dikembalikan'">
                                    {{ formatRupiah(loan.denda) }}
                                </span>

                                <!-- Masih dipinjam dan terlambat -->
                                <span
                                    v-else-if="loan.hari_terlambat > 0"
                                    class="text-red-600"
                                >
                                    Terlambat {{ loan.hari_terlambat }} hari
                                    ({{ formatRupiah(loan.perkiraan_denda) }})
                                </span>

                                <!-- Belum terlambat -->
                                <span v-else>
                                    -
                                </span>

                            </td>

                            <!-- Aksi -->
                            <td class="border px-3 py-2">

                                <!-- Tombol pengembalian -->
                                <button
                                    v-if="loan.status === 'dipinjam'"
                                    type="button"
                                    :disabled="memproses"
                                    class="text-blue-700 underline disabled:text-gray-400"
                                    @click="kembalikan(loan)"
                                >
                                    {{ memproses ? 'Memproses...' : 'Kembalikan' }}
                                </button>

                                <span v-else>
                                    -
                                </span>

                            </td>

                        </tr>

                        <!-- Jika belum ada data -->
                        <tr v-if="loans.data.length === 0">
                            <td
                                colspan="8"
                                class="border px-3 py-4 text-center text-gray-500"
                            >
                                Belum ada data peminjaman.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 flex flex-wrap gap-3">

                <template
                    v-for="(link, index) in loans.links"
                    :key="index"
                >

                    <Link
                        v-if="link.url"
                        :href="link.url"
                        preserve-scroll
                        v-html="link.label"
                        class="rounded border px-3 py-2"
                        :class="{
                            'bg-blue-600 text-white': link.active
                        }"
                    />

                    <span
                        v-else
                        v-html="link.label"
                        class="rounded border px-3 py-2 text-gray-400"
                    />

                </template>

            </div>

        </div>
    </AuthenticatedLayout>
</template>
