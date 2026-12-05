<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch, onBeforeUnmount } from 'vue'

const props = defineProps({
    members: Object,
    filters: Object,
})

const search = ref(props.filters?.search ?? '')

let searchTimeout = null

watch(search, (value) => {
    clearTimeout(searchTimeout)

    searchTimeout = setTimeout(() => {
        router.get(route('members.index'), {
            search: value,
        }, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        })
    }, 300)
})

onBeforeUnmount(() => {
    clearTimeout(searchTimeout)
})

function deleteMember(id) {
    if (confirm('Yakin ingin menghapus anggota ini?')) {
        router.delete(route('members.destroy', id), {
            preserveScroll: true,
        })
    }
}
</script>

<template>
    <Head title="Data Anggota" />

    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Data Anggota</h1>

            <Link
                :href="route('members.create')"
                class="bg-blue-600 text-white px-4 py-2 rounded"
            >
                + Tambah Anggota
            </Link>
        </div>

        <input
            v-model="search"
            type="text"
            placeholder="Cari nama atau NIS/NIM..."
            class="border rounded px-4 py-2 mb-4 w-full"
        />

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3">No</th>
                        <th class="border p-3">Foto</th>
                        <th class="border p-3">Nama</th>
                        <th class="border p-3">NIS/NIM</th>
                        <th class="border p-3">No HP</th>
                        <th class="border p-3">Alamat</th>
                        <th class="border p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="(member, index) in members.data"
                        :key="member.id"
                    >
                        <td class="border p-3">
                            {{ (members.from ?? 1) + index }}
                        </td>

                        <td class="border p-3">
                            <img
                                v-if="member.foto"
                                :src="'/storage/' + member.foto"
                                :alt="'Foto ' + member.nama"
                                class="w-12 h-12 object-cover rounded"
                            />
                            <span v-else>-</span>
                        </td>

                        <td class="border p-3">{{ member.nama }}</td>
                        <td class="border p-3">{{ member.nis_nim }}</td>
                        <td class="border p-3">{{ member.no_hp || '-' }}</td>
                        <td class="border p-3">{{ member.alamat || '-' }}</td>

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
                                @click="deleteMember(member.id)"
                                class="text-red-600"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr v-if="members.data.length === 0">
                        <td colspan="7" class="text-center p-5">
                            Data anggota belum tersedia.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap gap-2 mt-5">
            <Link
                v-for="link in members.links"
                :key="link.label"
                :href="link.url || '#'"
                v-html="link.label"
                class="border px-3 py-2 rounded"
                :class="{
                    'bg-blue-600 text-white': link.active,
                    'opacity-50 pointer-events-none': !link.url
                }"
            />
        </div>
    </div>
</template>
