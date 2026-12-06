<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, computed, watch, onBeforeUnmount } from 'vue'
import axios from 'axios'

const props = defineProps({
    members: Object,
    search: String,
})

const keyword = ref(props.search ?? '')

const hasilCari = ref(null)
const sedangMencari = ref(false)
const pesanError = ref('')

let timer = null
let permintaan = null

const daftarAnggota = computed(() => {
    return hasilCari.value ?? props.members.data
})

async function ambilHasil() {
    if (permintaan) {
        permintaan.abort()
    }

    permintaan = new AbortController()

    sedangMencari.value = true
    pesanError.value = ''

    try {
        const respons = await axios.get(route('members.search'), {
            params: {
                q: keyword.value.trim(),
            },
            signal: permintaan.signal,
        })

        hasilCari.value = respons.data
        sedangMencari.value = false
    } catch (error) {
        if (
            error.name === 'CanceledError' ||
            axios.isCancel(error)
        ) {
            return
        }

        sedangMencari.value = false
        pesanError.value =
            'Pencarian gagal. Muat ulang halaman, lalu coba lagi.'
    }
}

watch(keyword, (nilai) => {
    clearTimeout(timer)

    if (nilai.trim() === '') {
        if (permintaan) {
            permintaan.abort()
        }

        hasilCari.value = null
        sedangMencari.value = false
        pesanError.value = ''

        return
    }

    timer = setTimeout(ambilHasil, 300)
})

function hapus(id) {
    if (confirm('Yakin ingin menghapus anggota ini?')) {
        router.delete(route('members.destroy', id), {
            preserveScroll: true,
            onSuccess: () => {
                if (keyword.value.trim() !== '') {
                    ambilHasil()
                }
            },
        })
    }
}

onBeforeUnmount(() => {
    clearTimeout(timer)

    if (permintaan) {
        permintaan.abort()
    }
})
</script>

<template>
    <Head title="Data Anggota" />

    <AuthenticatedLayout>
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Data Anggota</h1>

                <Link
                    href="/members/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded"
                >
                    + Tambah Anggota
                </Link>
            </div>

            <!-- Flash message -->
            <div
                v-if="$page.props.flash?.success"
                class="my-3 rounded bg-green-100 p-3 text-green-700"
            >
                {{ $page.props.flash.success }}
            </div>

            <!-- Pencarian AJAX -->
            <div class="mb-4">
                <input
                    v-model="keyword"
                    type="text"
                    placeholder="Ketik nama atau NIS/NIM..."
                    class="border rounded px-4 py-2 w-full"
                />

                <span
                    v-if="sedangMencari"
                    class="text-gray-500 text-sm mt-2 block"
                >
                    Mencari...
                </span>

                <div
                    v-if="pesanError"
                    class="my-2 text-red-600"
                >
                    {{ pesanError }}
                </div>
            </div>

            <!-- Tabel anggota -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-3">No</th>
                            <th class="border p-3">Foto</th>
                            <th class="border p-3">NIS/NIM</th>
                            <th class="border p-3">Nama</th>
                            <th class="border p-3">No. HP</th>
                            <th class="border p-3">Alamat</th>
                            <th class="border p-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="(member, index) in daftarAnggota"
                            :key="member.id"
                        >
                            <td class="border p-3">
                                {{ index + 1 }}
                            </td>

                            <td class="border p-3">
                                <img
                                    v-if="member.foto"
                                    :src="`/storage/${member.foto}`"
                                    :alt="`Foto ${member.nama}`"
                                    class="h-16 w-16 object-cover rounded"
                                />

                                <span v-else>-</span>
                            </td>

                            <td class="border p-3">
                                {{ member.nis_nim }}
                            </td>

                            <td class="border p-3">
                                {{ member.nama }}
                            </td>

                            <td class="border p-3">
                                {{ member.no_hp || '-' }}
                            </td>

                            <td class="border p-3">
                                {{ member.alamat || '-' }}
                            </td>

                            <td class="border p-3 whitespace-nowrap">
                                <Link
                                    :href="route('members.show', member.id)"
                                    class="text-blue-600 mr-2"
                                >
                                    Detail
                                </Link>

                                <Link
                                    :href="route('members.edit', member.id)"
                                    class="text-green-600 mr-2"
                                >
                                    Edit
                                </Link>

                                <button
                                    type="button"
                                    @click="hapus(member.id)"
                                    class="text-red-600"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>

                        <tr v-if="daftarAnggota.length === 0">
                            <td
                                colspan="7"
                                class="border p-5 text-center"
                            >
                                {{
                                    keyword.trim() !== ''
                                        ? 'Tidak ada anggota yang ditemukan.'
                                        : 'Belum ada data anggota.'
                                }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination hanya muncul pada daftar bawaan -->
            <div
                v-if="hasilCari === null"
                class="flex flex-wrap gap-2 mt-5"
            >
                <template
                    v-for="link in members.links"
                    :key="link.label"
                >
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        class="border px-3 py-2 rounded"
                        :class="{
                            'bg-blue-600 text-white': link.active
                        }"
                    />

                    <span
                        v-else
                        v-html="link.label"
                        class="border px-3 py-2 rounded text-gray-400"
                    />
                </template>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
