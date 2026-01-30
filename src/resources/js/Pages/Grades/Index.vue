<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { router, usePage } from '@inertiajs/vue3'
import { reactive } from 'vue'

const props = defineProps({
    grades: Array,
    filters: Object,
})

const user = usePage().props.auth.user

const filters = reactive({
    class_id: props.filters?.class_id ?? '',
    subject_id: props.filters?.subject_id ?? '',
})

const applyFilters = () => {
    router.get(route('grades.index'), filters, {
        preserveState: true,
        replace: true,
    })
}
</script>

<template>
<AuthenticatedLayout>
    <template #header>
        <h2 class="text-xl font-semibold">Oceny</h2>
    </template>

    <!-- FILTRY -->
    <div class="flex gap-4 mb-6">
        <input
            v-model="filters.class_id"
            placeholder="Class ID"
            class="border rounded px-2"
        />
        <input
            v-model="filters.subject_id"
            placeholder="Subject ID"
            class="border rounded px-2"
        />
        <button
            @click="applyFilters"
            class="bg-gray-800 text-white px-3 rounded"
        >
            Filtruj
        </button>
    </div>

    <!-- LISTA -->
    <div class="bg-white shadow rounded">
        <div
            v-for="g in grades"
            :key="g.id"
            class="grid grid-cols-5 gap-4 p-3 border-b"
        >
            <div>{{ g.class.name }}</div>

            <div v-if="user.role === 'teacher'">
                {{ g.student.name }}
            </div>

            <div>{{ g.subject.name }}</div>
            <div class="font-bold">{{ g.grade }}</div>

            <div class="flex gap-2">
                <a
                    :href="route('grades.edit', g.id)"
                    class="text-blue-600"
                >
                    Edytuj
                </a>

                <button
                    v-if="user.role !== 'student'"
                    @click="router.delete(route('grades.destroy', g.id))"
                    class="text-red-600"
                >
                    Usuń
                </button>
            </div>
        </div>
    </div>
</AuthenticatedLayout>
</template>
