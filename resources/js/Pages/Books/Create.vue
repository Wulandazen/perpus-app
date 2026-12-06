<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const form = useForm({
    kode_buku: '',
    judul: '',
    pengarang: '',
    penerbit: '',
    tahun: '',
    stok: 0,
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

function submit() {
    form.post(route('books.store'));
}
</script>

<template>
    <AuthenticatedLayout>
        <h1>Tambah Buku</h1>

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

                <span>{{ form.errors.kode_buku }}</span>
            </div>

            <div>
                <label>Judul</label>
                <input v-model="form.judul" type="text">
                <span>{{ form.errors.judul }}</span>
            </div>

            <div>
                <label>Pengarang</label>
                <input v-model="form.pengarang" type="text">
                <span>{{ form.errors.pengarang }}</span>
            </div>

            <div>
                <label>Penerbit</label>
                <input v-model="form.penerbit" type="text">
            </div>

            <div>
                <label>Tahun</label>
                <input v-model="form.tahun" type="text">
            </div>

            <div>
                <label>Stok</label>
                <input v-model="form.stok" type="number">
                <span>{{ form.errors.stok }}</span>
            </div>

            <button type="submit">Simpan</button>
        </form>
    </AuthenticatedLayout>
</template>
