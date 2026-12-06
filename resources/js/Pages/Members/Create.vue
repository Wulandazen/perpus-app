<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, watch, onBeforeUnmount } from 'vue'
import axios from 'axios'

const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    alamat: '',
    foto: null,
})

// Preview foto sebelum disimpan
const pratinjau = ref(null)

function pilihFoto(event) {
    const berkas = event.target.files[0]

    form.foto = berkas ?? null

    if (pratinjau.value) {
        URL.revokeObjectURL(pratinjau.value)
    }

    pratinjau.value = berkas
        ? URL.createObjectURL(berkas)
        : null
}

// Status validasi realtime NIS/NIM
const statusNis = ref('')

let timerNis = null
let permintaanNis = null

// Memeriksa NIS/NIM ke server
async function periksaNis() {
    if (permintaanNis) {
        permintaanNis.abort()
    }

    permintaanNis = new AbortController()

    statusNis.value = 'memeriksa'

    try {
        const respons = await axios.get(route('members.cek-nis'), {
            params: {
                nis_nim: form.nis_nim.trim(),
            },
            signal: permintaanNis.signal,
        })

        statusNis.value = respons.data.tersedia
            ? 'tersedia'
            : 'terpakai'
    } catch (error) {
        if (
            error.name === 'CanceledError' ||
            axios.isCancel(error)
        ) {
            return
        }

        statusNis.value = 'gagal'
    }
}

// Memantau perubahan NIS/NIM
watch(() => form.nis_nim, (nilai) => {
    clearTimeout(timerNis)

    if (permintaanNis) {
        permintaanNis.abort()
    }

    if (!nilai || nilai.trim() === '') {
        statusNis.value = ''
        return
    }

    statusNis.value = ''

    timerNis = setTimeout(periksaNis, 500)
})

// Membersihkan timer dan request saat halaman ditinggalkan
onBeforeUnmount(() => {
    clearTimeout(timerNis)

    if (permintaanNis) {
        permintaanNis.abort()
    }

    if (pratinjau.value) {
        URL.revokeObjectURL(pratinjau.value)
    }
})

// Submit form
function submit() {
    form.post(route('members.store'), {
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Tambah Anggota" />

    <AuthenticatedLayout>
        <div class="p-6 max-w-3xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">
                Tambah Anggota
            </h1>

            <form
                @submit.prevent="submit"
                class="space-y-5"
            >
                <!-- Nama -->
                <div>
                    <label class="block mb-1">
                        Nama Lengkap
                    </label>

                    <input
                        v-model="form.nama"
                        type="text"
                        class="border rounded w-full p-2"
                        required
                    />

                    <div
                        v-if="form.errors.nama"
                        class="text-red-600"
                    >
                        {{ form.errors.nama }}
                    </div>
                </div>

                <!-- NIS/NIM -->
                <div>
                    <label class="block mb-1">
                        NIS / NIM
                    </label>

                    <input
                        v-model="form.nis_nim"
                        type="text"
                        class="border rounded w-full p-2"
                        required
                    />

                    <div
                        v-if="statusNis === 'memeriksa'"
                        class="text-gray-500 mt-1"
                    >
                        Memeriksa NIS/NIM...
                    </div>

                    <div
                        v-else-if="statusNis === 'tersedia'"
                        class="text-green-700 mt-1"
                    >
                        NIS/NIM ini tersedia.
                    </div>

                    <div
                        v-else-if="statusNis === 'terpakai'"
                        class="text-red-600 mt-1"
                    >
                        NIS/NIM ini sudah terdaftar.
                        Gunakan nomor lain.
                    </div>

                    <div
                        v-else-if="statusNis === 'gagal'"
                        class="text-yellow-700 mt-1"
                    >
                        Pemeriksaan otomatis gagal.
                        Server akan memeriksa ulang saat menyimpan.
                    </div>

                    <div
                        v-if="form.errors.nis_nim"
                        class="text-red-600"
                    >
                        {{ form.errors.nis_nim }}
                    </div>
                </div>

                <!-- Nomor HP -->
                <div>
                    <label class="block mb-1">
                        Nomor HP
                    </label>

                    <input
                        v-model="form.no_hp"
                        type="text"
                        class="border rounded w-full p-2"
                    />

                    <div
                        v-if="form.errors.no_hp"
                        class="text-red-600"
                    >
                        {{ form.errors.no_hp }}
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <label class="block mb-1">
                        Alamat
                    </label>

                    <textarea
                        v-model="form.alamat"
                        class="border rounded w-full p-2"
                        rows="3"
                    ></textarea>

                    <div
                        v-if="form.errors.alamat"
                        class="text-red-600"
                    >
                        {{ form.errors.alamat }}
                    </div>
                </div>

                <!-- Foto -->
                <div>
                    <label class="block mb-1">
                        Foto Anggota
                    </label>

                    <input
                        type="file"
                        accept="image/png, image/jpeg"
                        @change="pilihFoto"
                        class="border rounded w-full p-2"
                    />

                    <p class="text-sm text-gray-500 mt-1">
                        Format JPG/PNG, maksimal 1 MB.
                    </p>

                    <div
                        v-if="form.errors.foto"
                        class="text-red-600"
                    >
                        {{ form.errors.foto }}
                    </div>

                    <!-- Preview foto -->
                    <img
                        v-if="pratinjau"
                        :src="pratinjau"
                        alt="Pratinjau foto anggota"
                        class="mt-3 h-32 w-32 object-cover rounded"
                    />
                </div>

                <!-- Tombol -->
                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="
                            form.processing ||
                            statusNis === 'terpakai' ||
                            statusNis === 'memeriksa'
                        "
                        class="bg-blue-600 text-white px-5 py-2 rounded disabled:opacity-50"
                    >
                        {{
                            form.processing
                                ? 'Menyimpan...'
                                : 'Simpan Anggota'
                        }}
                    </button>

                    <Link
                        :href="route('members.index')"
                        class="bg-gray-200 px-5 py-2 rounded"
                    >
                        Kembali
                    </Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
