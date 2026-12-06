<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    books: Object,
    search: {
        type: String,
        default: '',
    },
});

const page = usePage();

const keyword = ref(props.search ?? '');
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');

const daftarBuku = computed(() => {
    if (hasilCari.value !== null) {
        return hasilCari.value;
    }

    return props.books?.data ?? [];
});

let timer = null;
let permintaan = null;

watch(keyword, (nilai) => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
        permintaan = null;
    }

    pesanError.value = '';
    sedangMencari.value = false;

    // Jika kolom pencarian kosong,
    // tampilkan kembali data pagination.
    if (!nilai.trim()) {
        hasilCari.value = null;
        return;
    }

    timer = setTimeout(async () => {
        const controller = new AbortController();

        permintaan = controller;
        sedangMencari.value = true;

        try {
            const response = await axios.get(
                route('books.search'),
                {
                    params: {
                        q: nilai.trim(),
                    },
                    signal: controller.signal,
                }
            );

            // Abaikan respons dari request lama.
            if (permintaan !== controller) {
                return;
            }

            const data = response.data;

            hasilCari.value = Array.isArray(data)
                ? data
                : [];

            sedangMencari.value = false;

        } catch (error) {
            if (
                error.name === 'CanceledError' ||
                axios.isCancel(error)
            ) {
                return;
            }

            if (permintaan !== controller) {
                return;
            }

            sedangMencari.value = false;
            hasilCari.value = [];
            pesanError.value =
                'Gagal mengambil data buku. Silakan coba lagi.';
        }
    }, 500);
});

function hapus(id) {
    if (!confirm('Apakah kamu yakin ingin menghapus buku ini?')) {
        return;
    }

    router.delete(route('books.destroy', id), {
        preserveScroll: true,
    });
}

onBeforeUnmount(() => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
    }
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-4">

            <h1 class="text-xl font-bold mb-4">
                Data Buku
            </h1>

            <!-- Flash Success -->
            <div
                v-if="page.props.flash?.success"
                class="my-2 rounded bg-green-100 p-3 text-green-700"
            >
                {{ page.props.flash.success }}
            </div>

            <!-- Flash Error -->
            <div
                v-if="page.props.flash?.error"
                class="my-2 rounded bg-red-100 p-3 text-red-600"
            >
                {{ page.props.flash.error }}
            </div>

            <!-- Tombol Tambah dan Pencarian -->
            <div class="my-4 flex flex-wrap items-center gap-3">

                <Link
                    :href="route('books.create')"
                    class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    + Tambah Buku
                </Link>

                <input
                    v-model="keyword"
                    type="text"
                    placeholder="Cari judul, pengarang, penerbit, kode..."
                    class="w-full max-w-md rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                />

                <span
                    v-if="sedangMencari"
                    class="text-sm text-gray-500"
                >
                    Sedang mencari...
                </span>

            </div>

            <!-- Error Pencarian -->
            <div
                v-if="pesanError"
                class="my-3 rounded bg-red-100 p-3 text-red-600"
            >
                {{ pesanError }}
            </div>

            <!-- Info hasil pencarian -->
            <div
                v-if="keyword.trim() && !sedangMencari && !pesanError"
                class="mb-3 text-sm text-gray-600"
            >
                Ditemukan {{ daftarBuku.length }} buku.
            </div>

            <!-- Tabel -->
            <div class="overflow-x-auto">

                <table class="w-full border-collapse border">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-3 py-2">Kode</th>
                            <th class="border px-3 py-2">Judul</th>
                            <th class="border px-3 py-2">Pengarang</th>
                            <th class="border px-3 py-2">Penerbit</th>
                            <th class="border px-3 py-2">Tahun</th>
                            <th class="border px-3 py-2">Stok</th>
                            <th class="border px-3 py-2">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr
                            v-for="book in daftarBuku"
                            :key="book.id"
                            class="hover:bg-gray-50"
                        >

                            <td class="border px-3 py-2">
                                {{ book.kode_buku }}
                            </td>

                            <td class="border px-3 py-2">
                                {{ book.judul }}
                            </td>

                            <td class="border px-3 py-2">
                                {{ book.pengarang }}
                            </td>

                            <td class="border px-3 py-2">
                                {{ book.penerbit ?? '-' }}
                            </td>

                            <td class="border px-3 py-2">
                                {{ book.tahun ?? '-' }}
                            </td>

                            <td class="border px-3 py-2">
                                {{ book.stok }}
                            </td>

                            <td class="border px-3 py-2 whitespace-nowrap">

                                <Link
                                    :href="route('books.edit', book.id)"
                                    class="mr-3 text-blue-600 hover:underline"
                                >
                                    Edit
                                </Link>

                                <button
                                    type="button"
                                    @click="hapus(book.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Hapus
                                </button>

                            </td>

                        </tr>

                        <!-- Jika tidak ada hasil -->
                        <tr v-if="daftarBuku.length === 0 && !sedangMencari">

                            <td
                                colspan="7"
                                class="border px-3 py-6 text-center text-gray-500"
                            >
                                {{
                                    keyword.trim()
                                        ? 'Tidak ada buku yang ditemukan.'
                                        : 'Belum ada data buku.'
                                }}
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- Pagination hanya saat pencarian kosong -->
            <div
                v-if="hasilCari === null && props.books?.links"
                class="mt-4 flex flex-wrap gap-2"
            >

                <template
                    v-for="(link, index) in props.books.links"
                    :key="index"
                >

                    <Link
                        v-if="link.url"
                        :href="link.url"
                        preserve-scroll
                        class="rounded border px-3 py-2"
                        :class="{
                            'bg-blue-600 text-white': link.active
                        }"
                        v-html="link.label"
                    />

                    <span
                        v-else
                        class="rounded border px-3 py-2 text-gray-400"
                        v-html="link.label"
                    />

                </template>

            </div>

        </div>
    </AuthenticatedLayout>
</template>
