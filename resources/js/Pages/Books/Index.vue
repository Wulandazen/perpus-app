<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    books: Object,
    search: {
        type: String,
        default: '',
    },
    flash: Object,
});

// Isi kotak pencarian
const keyword = ref(props.search ?? '');

// Hasil pencarian AJAX
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');

// Timer debounce dan pembatal request
let timer = null;
let permintaan = null;

// Data yang ditampilkan pada tabel
const daftarBuku = computed(() => {
    return hasilCari.value ?? props.books.data;
});

// Mengambil hasil pencarian dari server
async function ambilHasil() {
    // Batalkan request sebelumnya
    if (permintaan) {
        permintaan.abort();
    }

    const controller = new AbortController();
    permintaan = controller;

    sedangMencari.value = true;
    pesanError.value = '';

    try {
        const respons = await axios.get(route('books.search'), {
            params: {
                q: keyword.value.trim(),
            },
            signal: controller.signal,
        });

        // Abaikan hasil request lama
        if (permintaan !== controller) return;

        hasilCari.value = respons.data;
        sedangMencari.value = false;
    } catch (error) {
        // Request yang dibatalkan bukan error pencarian
        if (
            error.name === 'CanceledError' ||
            axios.isCancel(error)
        ) {
            return;
        }

        if (permintaan !== controller) return;

        sedangMencari.value = false;
        pesanError.value =
            'Pencarian gagal. Muat ulang halaman, lalu coba lagi.';
    }
}

// Pencarian otomatis ketika keyword berubah
watch(keyword, (nilai) => {
    clearTimeout(timer);

    if (nilai.trim() === '') {
        if (permintaan) {
            permintaan.abort();
            permintaan = null;
        }

        hasilCari.value = null;
        sedangMencari.value = false;
        pesanError.value = '';

        return;
    }

    // Debounce 800 milidetik
    timer = setTimeout(ambilHasil, 800);
});

// Menghapus buku
function hapus(id) {
    if (confirm('Yakin ingin menghapus buku ini?')) {
        router.delete(route('books.destroy', id), {
            onSuccess: () => {
                if (keyword.value.trim() !== '') {
                    ambilHasil();
                }
            },
        });
    }
}

// Membersihkan timer dan request saat halaman ditinggalkan
onBeforeUnmount(() => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
        permintaan = null;
    }
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-6">
            <h1 class="mb-4 text-2xl font-bold">
                Data Buku
            </h1>

            <!-- Flash message -->
            <div
                v-if="$page.props.flash?.success"
                class="mb-4 rounded bg-green-100 p-3 text-green-700"
            >
                {{ $page.props.flash.success }}
            </div>

            <div
                v-if="$page.props.flash?.error"
                class="mb-4 rounded bg-red-100 p-3 text-red-700"
            >
                {{ $page.props.flash.error }}
            </div>

            <!-- Tombol tambah buku -->
            <div class="mb-4">
                <Link
                    href="/books/create"
                    class="rounded bg-blue-600 px-4 py-2 text-white"
                >
                    + Tambah Buku
                </Link>
            </div>

            <!-- Pencarian AJAX otomatis -->
            <div class="mb-4">
                <input
                    v-model="keyword"
                    type="text"
                    placeholder="Cari judul, pengarang, atau penerbit..."
                    class="rounded border p-2"
                />

                <!-- Indikator pencarian -->
                <span
                    v-if="sedangMencari"
                    class="ml-3 text-gray-600"
                >
                    Mencari...
                </span>

                <!-- Pesan error -->
                <p
                    v-if="pesanError"
                    class="mt-2 text-red-600"
                >
                    {{ pesanError }}
                </p>
            </div>

            <!-- Tabel buku -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Kode Buku</th>
                            <th class="border p-2">Judul</th>
                            <th class="border p-2">Pengarang</th>
                            <th class="border p-2">Penerbit</th>
                            <th class="border p-2">Tahun</th>
                            <th class="border p-2">Stok</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="book in daftarBuku"
                            :key="book.id"
                        >
                            <td class="border p-2">
                                {{ book.kode_buku }}
                            </td>

                            <td class="border p-2">
                                {{ book.judul }}
                            </td>

                            <td class="border p-2">
                                {{ book.pengarang }}
                            </td>

                            <td class="border p-2">
                                {{ book.penerbit ?? '-' }}
                            </td>

                            <td class="border p-2">
                                {{ book.tahun ?? '-' }}
                            </td>

                            <td class="border p-2">
                                {{ book.stok }}
                            </td>

                            <td class="border p-2">
                                <div class="flex gap-2">
                                    <Link
                                        :href="`/books/${book.id}/edit`"
                                        class="rounded bg-yellow-500 px-3 py-1 text-white"
                                    >
                                        Edit
                                    </Link>

                                    <button
                                        @click="hapus(book.id)"
                                        type="button"
                                        class="rounded bg-red-600 px-3 py-1 text-white"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Jika data kosong -->
                        <tr v-if="daftarBuku.length === 0">
                            <td
                                colspan="7"
                                class="border p-4 text-center"
                            >
                                Tidak ada buku yang ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
