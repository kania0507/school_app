<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    grade: Object,
})

const form = useForm({
    value: props.grade.value,
    comment: props.grade.comment,
})

const submit = () => {
    form.put(route('grades.update', props.grade.id))
}
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">
                Edytuj ocenę
            </h2>
        </template>

        <div class="py-8 max-w-2xl mx-auto">
            <div class="bg-white p-6 rounded shadow space-y-6">

                <!-- Informacje readonly -->
                <div class="text-sm text-gray-600 space-y-1">
                    <div><strong>Uczeń:</strong> {{ grade.student.name }}</div>
                    <div><strong>Klasa:</strong> {{ grade.class.name }}</div>
                    <div><strong>Przedmiot:</strong> {{ grade.subject.name }}</div>
                </div>

                <form @submit.prevent="submit" class="space-y-4">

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

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Komentarz
                        </label>
                        <textarea
                            v-model="form.comment"
                            rows="3"
                            class="mt-1 w-full border rounded px-3 py-2"
                        />
                        <div v-if="form.errors.comment" class="text-red-600 text-sm">
                            {{ form.errors.comment }}
                        </div>
                    </div>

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
                            Zapisz zmiany
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
