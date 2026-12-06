<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

// Data buku diterima dari BookController@edit
const props = defineProps({
    book: Object,
});

// Form edit buku diisi dengan data lama
const form = useForm({
    kode_buku: props.book.kode_buku,
    judul: props.book.judul,
    pengarang: props.book.pengarang,
    penerbit: props.book.penerbit,
    tahun: props.book.tahun,
    stok: props.book.stok,
});

// Status validasi realtime kode buku
const pesanKode = ref('');
const statusKode = ref('');
const sedangMengecek = ref(false);

let timer = null;
let permintaan = null;

// Validasi kode buku realtime
watch(() => form.kode_buku, (nilai) => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
        permintaan = null;
    }

    pesanKode.value = '';
    statusKode.value = '';
    sedangMengecek.value = false;

    if (!nilai.trim()) {
        return;
    }

    timer = setTimeout(async () => {
        const controller = new AbortController();
        permintaan = controller;

        sedangMengecek.value = true;

        try {
            const respons = await axios.get(
                route('books.cek-kode'),
                {
                    params: {
                        kode_buku: nilai.trim(),
                        abaikan: props.book.id,
                    },
                    signal: controller.signal,
                }
            );

            if (permintaan !== controller) return;

            if (respons.data.tersedia) {
                pesanKode.value = 'Kode buku tersedia.';
                statusKode.value = 'tersedia';
            } else {
                pesanKode.value = 'Kode buku sudah digunakan.';
                statusKode.value = 'tidak-tersedia';
            }

            sedangMengecek.value = false;

        } catch (error) {
            if (
                error.name === 'CanceledError' ||
                axios.isCancel(error)
            ) {
                return;
            }

            if (permintaan !== controller) return;

            sedangMengecek.value = false;
            pesanKode.value = 'Gagal memeriksa kode buku.';
            statusKode.value = 'error';
        }
    }, 500);
});

// Membersihkan timer dan request ketika halaman ditinggalkan
onBeforeUnmount(() => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
    }
});

// Submit update buku
function submit() {
    form.put(route('books.update', props.book.id));
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-4">
            <h1 class="text-xl font-bold">Edit Buku</h1>

            <form
                @submit.prevent="submit"
                class="mt-3 space-y-3"
            >
                <div>
                    <label class="block">Kode Buku</label>

                    <input
                        v-model="form.kode_buku"
                        type="text"
                    >

                    <!-- Status pengecekan realtime -->
                    <div
                        v-if="sedangMengecek"
                        class="text-gray-500"
                    >
                        Sedang memeriksa kode buku...
                    </div>

                    <div
                        v-else-if="pesanKode"
                        :class="statusKode === 'tersedia'
                            ? 'text-green-600'
                            : 'text-red-600'"
                    >
                        {{ pesanKode }}
                    </div>

                    <!-- Error validasi Laravel -->
                    <div
                        v-if="form.errors.kode_buku"
                        class="text-red-600"
                    >
                        {{ form.errors.kode_buku }}
                    </div>
                </div>

                <div>
                    <label class="block">Judul</label>
                    <input
                        v-model="form.judul"
                        type="text"
                    >

                    <div
                        v-if="form.errors.judul"
                        class="text-red-600"
                    >
                        {{ form.errors.judul }}
                    </div>
                </div>

                <div>
                    <label class="block">Pengarang</label>
                    <input
                        v-model="form.pengarang"
                        type="text"
                    >

                    <div
                        v-if="form.errors.pengarang"
                        class="text-red-600"
                    >
                        {{ form.errors.pengarang }}
                    </div>
                </div>

                <div>
                    <label class="block">Penerbit</label>
                    <input
                        v-model="form.penerbit"
                        type="text"
                    >

                    <div
                        v-if="form.errors.penerbit"
                        class="text-red-600"
                    >
                        {{ form.errors.penerbit }}
                    </div>
                </div>

                <div>
                    <label class="block">Tahun</label>
                    <input
                        v-model="form.tahun"
                        type="text"
                    >

                    <div
                        v-if="form.errors.tahun"
                        class="text-red-600"
                    >
                        {{ form.errors.tahun }}
                    </div>
                </div>

                <div>
                    <label class="block">Stok</label>
                    <input
                        v-model="form.stok"
                        type="number"
                    >

                    <div
                        v-if="form.errors.stok"
                        class="text-red-600"
                    >
                        {{ form.errors.stok }}
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                >
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
