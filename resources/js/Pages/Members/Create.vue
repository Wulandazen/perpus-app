<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    alamat: '',
    foto: null,
})

function submit() {
    form.post(route('members.store'), {
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Tambah Anggota" />

    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Tambah Anggota</h1>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label class="block mb-1">Nama Lengkap</label>
                <input
                    v-model="form.nama"
                    type="text"
                    class="border rounded w-full p-2"
                    required
                />
                <div v-if="form.errors.nama" class="text-red-600">
                    {{ form.errors.nama }}
                </div>
            </div>

            <div>
                <label class="block mb-1">NIS / NIM</label>
                <input
                    v-model="form.nis_nim"
                    type="text"
                    class="border rounded w-full p-2"
                    required
                />
                <div v-if="form.errors.nis_nim" class="text-red-600">
                    {{ form.errors.nis_nim }}
                </div>
            </div>

            <div>
                <label class="block mb-1">Nomor HP</label>
                <input
                    v-model="form.no_hp"
                    type="text"
                    class="border rounded w-full p-2"
                />
                <div v-if="form.errors.no_hp" class="text-red-600">
                    {{ form.errors.no_hp }}
                </div>
            </div>

            <div>
                <label class="block mb-1">Alamat</label>
                <textarea
                    v-model="form.alamat"
                    class="border rounded w-full p-2"
                    rows="3"
                ></textarea>
                <div v-if="form.errors.alamat" class="text-red-600">
                    {{ form.errors.alamat }}
                </div>
            </div>

            <div>
                <label class="block mb-1">Foto Anggota</label>
                <input
                    type="file"
                    accept="image/*"
                    @input="form.foto = $event.target.files[0]"
                    class="border rounded w-full p-2"
                />
                <p class="text-sm text-gray-500 mt-1">
                    Format gambar, maksimal 2 MB.
                </p>
                <div v-if="form.errors.foto" class="text-red-600">
                    {{ form.errors.foto }}
                </div>
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="bg-blue-600 text-white px-5 py-2 rounded"
                >
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Anggota' }}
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
</template>
