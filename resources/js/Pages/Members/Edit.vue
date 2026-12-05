<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    member: Object,
})

const form = useForm({
    nama: props.member.nama,
    nis_nim: props.member.nis_nim,
    no_hp: props.member.no_hp || '',
    alamat: props.member.alamat || '',
    foto: null,
})

function submit() {
    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(route('members.update', props.member.id), {
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Edit Anggota" />

    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Anggota</h1>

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
                    rows="3"
                    class="border rounded w-full p-2"
                ></textarea>
                <div v-if="form.errors.alamat" class="text-red-600">
                    {{ form.errors.alamat }}
                </div>
            </div>

            <div>
                <label class="block mb-2">Foto Saat Ini</label>

                <img
                    v-if="member.foto"
                    :src="'/storage/' + member.foto"
                    class="w-32 h-32 object-cover rounded mb-3"
                />

                <p v-else class="mb-3">Belum ada foto.</p>

                <label class="block mb-1">Ganti Foto</label>
                <input
                    type="file"
                    accept="image/*"
                    @input="form.foto = $event.target.files[0]"
                    class="border rounded w-full p-2"
                />

                <p class="text-sm text-gray-500 mt-1">
                    Kosongkan jika tidak ingin mengganti foto.
                    Maksimal 2 MB.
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
                    {{ form.processing ? 'Memperbarui...' : 'Update Anggota' }}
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
