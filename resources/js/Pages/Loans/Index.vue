<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
    loans: Object,
});

const page = usePage();
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-4">

            <h1 class="text-xl font-bold">
                Data Peminjaman
            </h1>

            <!-- Flash message -->
            <div
                v-if="page.props.flash?.success"
                class="my-2 text-green-700"
            >
                {{ page.props.flash.success }}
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
                                Kode Buku
                            </th>

                            <th class="border px-3 py-2">
                                Buku
                            </th>

                            <th class="border px-3 py-2">
                                Tanggal Pinjam
                            </th>

                            <th class="border px-3 py-2">
                                Jatuh Tempo
                            </th>

                            <th class="border px-3 py-2">
                                Status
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

                            <!-- Kode Buku -->
                            <td class="border px-3 py-2">
                                {{ loan.book?.kode_buku ?? '-' }}
                            </td>

                            <!-- Judul Buku -->
                            <td class="border px-3 py-2">
                                {{ loan.book?.judul ?? '-' }}
                            </td>

                            <!-- Tanggal Pinjam -->
                            <td class="border px-3 py-2">
                                {{ loan.tanggal_pinjam }}
                            </td>

                            <!-- Jatuh Tempo -->
                            <td class="border px-3 py-2">
                                {{ loan.tanggal_kembali_rencana }}
                            </td>

                            <!-- Status Peminjaman -->
                            <td class="border px-3 py-2">
                                <span
                                    :class="loan.status === 'dipinjam'
                                        ? 'text-yellow-700'
                                        : 'text-green-700'"
                                >
                                    {{ loan.status }}
                                </span>
                            </td>

                        </tr>

                        <!-- Jika belum ada data peminjaman -->
                        <tr v-if="loans.data.length === 0">
                            <td
                                colspan="6"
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
