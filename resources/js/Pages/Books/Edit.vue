<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    book: Object,
});

const form = useForm({
    kode_buku: props.book.kode_buku ?? '',
    judul: props.book.judul ?? '',
    pengarang: props.book.pengarang ?? '',
    penerbit: props.book.penerbit ?? '',
    tahun: props.book.tahun ?? '',
    stok: props.book.stok ?? 0,
});

// Status pengecekan kode buku
const pesanKode = ref('');
const statusKode = ref('');
const sedangMengecek = ref(false);

let timer = null;
let permintaan = null;

// Pengecekan kode buku secara realtime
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

// Membersihkan timer dan request
onBeforeUnmount(() => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
    }
});

function submit() {
    form.put(route('books.update', props.book.id));
}
</script>

<template>
    <AuthenticatedLayout>
        <h1>Edit Buku</h1>

        <form @submit.prevent="submit">
            <div>
                <label>Kode Buku</label>

                <input
                    v-model="form.kode_buku"
                    type="text"
                >

                <p v-if="sedangMengecek">
                    Sedang memeriksa kode buku...
                </p>

                <p
                    v-else-if="pesanKode"
                    :style="{
                        color: statusKode === 'tersedia'
                            ? 'green'
                            : 'red'
                    }"
                >
                    {{ pesanKode }}
                </p>

                <div v-if="form.errors.kode_buku">
                    {{ form.errors.kode_buku }}
                </div>
            </div>

            <div>
                <label>Judul</label>
                <input v-model="form.judul" type="text">
                <div v-if="form.errors.judul">
                    {{ form.errors.judul }}
                </div>
            </div>

            <div>
                <label>Pengarang</label>
                <input v-model="form.pengarang" type="text">
                <div v-if="form.errors.pengarang">
                    {{ form.errors.pengarang }}
                </div>
            </div>

            <div>
                <label>Penerbit</label>
                <input v-model="form.penerbit" type="text">
                <div v-if="form.errors.penerbit">
                    {{ form.errors.penerbit }}
                </div>
            </div>

            <div>
                <label>Tahun</label>
                <input v-model="form.tahun" type="text">
                <div v-if="form.errors.tahun">
                    {{ form.errors.tahun }}
                </div>
            </div>

            <div>
                <label>Stok</label>
                <input v-model="form.stok" type="number" min="0">
                <div v-if="form.errors.stok">
                    {{ form.errors.stok }}
                </div>
            </div>

            <button type="submit" :disabled="form.processing">
                Simpan Perubahan
            </button>
        </form>
    </AuthenticatedLayout>
</template>
