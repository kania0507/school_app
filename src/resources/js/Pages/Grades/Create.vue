<script setup>
import { ref, watch } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import axios from 'axios'

const props = defineProps({
    classes: Array,
    students: {
        type: Array,
        default: () => [],
    },
})

const availableStudents = ref([])
const availableSubjects = ref([])

const form = useForm({
    class_id: '',
    student_id: '',
    subject_id: '',
    value: '',
    comment: '',
})

/**
 * Reakcja na zmianę klasy
 */
watch(() => form.class_id, async (classId) => {
    form.student_id = ''
    form.subject_id = ''
    availableStudents.value = []
    availableSubjects.value = []

    if (!classId) return

    try {
        const [studentsRes, subjectsRes] = await Promise.all([
            axios.get(`/classes/${classId}/students`),
            axios.get(`/classes/${classId}/subjects`),
        ])

        availableStudents.value = studentsRes.data
        availableSubjects.value = subjectsRes.data
    } catch (e) {
        console.error('Błąd ładowania danych klasy', e)
    }
})

const submit = () => {
    form.post(route('grades.store'))
}
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dodaj ocenę
            </h2>
        </template>

        <div class="py-8 max-w-3xl mx-auto">
            <form @submit.prevent="submit" class="space-y-6 bg-white p-6 rounded shadow">

                <!-- Klasa -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Klasa
                    </label>
                    <select v-model="form.class_id" class="mt-1 w-full border rounded px-3 py-2">
                        <option value="">— wybierz klasę —</option>
                        <option v-for="c in classes" :key="c.id" :value="c.id">
                            {{ c.name }}
                        </option>
                    </select>
                    <div v-if="form.errors.class_id" class="text-red-600 text-sm">
                        {{ form.errors.class_id }}
                    </div>
                </div>

                <!-- Uczeń -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Uczeń
                    </label>
                    <select
                        v-model="form.student_id"
                        :disabled="!availableStudents.length"
                        class="mt-1 w-full border rounded px-3 py-2 disabled:bg-gray-100"
                    >
                        <option value="">— wybierz ucznia —</option>
                        <option
                            v-for="s in availableStudents"
                            :key="s.id"
                            :value="s.id"
                        >
                            {{ s.name }}
                        </option>
                    </select>
                    <div v-if="form.errors.student_id" class="text-red-600 text-sm">
                        {{ form.errors.student_id }}
                    </div>
                </div>

                <!-- Przedmiot -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Przedmiot
                    </label>
                    <select
                        v-model="form.subject_id"
                        :disabled="!availableSubjects.length"
                        class="mt-1 w-full border rounded px-3 py-2 disabled:bg-gray-100"
                    >
                        <option value="">— wybierz przedmiot —</option>
                        <option
                            v-for="s in availableSubjects"
                            :key="s.id"
                            :value="s.id"
                        >
                            {{ s.name }}
                        </option>
                    </select>
                    <div v-if="form.errors.subject_id" class="text-red-600 text-sm">
                        {{ form.errors.subject_id }}
                    </div>
                </div>

                <!-- Ocena -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Ocena
                    </label>
                    <input
                        type="number"
                        step="0.5"
                        v-model="form.value"
                        class="mt-1 w-full border rounded px-3 py-2"
                    />
                    <div v-if="form.errors.value" class="text-red-600 text-sm">
                        {{ form.errors.value }}
                    </div>
                </div>

                <!-- Komentarz -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Komentarz
                    </label>
                    <textarea
                        v-model="form.comment"
                        class="mt-1 w-full border rounded px-3 py-2"
                        rows="3"
                    />
                    <div v-if="form.errors.comment" class="text-red-600 text-sm">
                        {{ form.errors.comment }}
                    </div>
                </div>

                <!-- Akcje -->
                <div class="flex justify-between">
                    <Link
                        :href="route('grades.index')"
                        class="text-gray-600 hover:underline"
                    >
                        ← Powrót
                    </Link>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50"
                    >
                        Zapisz
                    </button>
                </div>

            </form>
        </div>
    </AuthenticatedLayout>
</template>

