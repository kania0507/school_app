<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dodaj ocenę</h2>
    </template>

    <div class="py-6">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
          <form @submit.prevent="submitForm">
            <div class="mb-4">
              <label class="block font-medium text-sm text-gray-700">Uczeń</label>
              <select v-model="form.student_id" class="border-gray-300 rounded-md w-full">
                <option value="">Wybierz ucznia</option>
                <option v-for="s in students" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
              <span v-if="errors.student_id" class="text-red-600 text-sm">{{ errors.student_id }}</span>
            </div>

            <div class="mb-4">
              <label class="block font-medium text-sm text-gray-700">Przedmiot</label>
              <select v-model="form.subject_id" class="border-gray-300 rounded-md w-full">
                <option value="">Wybierz przedmiot</option>
                <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
              <span v-if="errors.subject_id" class="text-red-600 text-sm">{{ errors.subject_id }}</span>
            </div>

            <div class="mb-4">
              <label class="block font-medium text-sm text-gray-700">Klasa</label>
              <select v-model="form.class_id" class="border-gray-300 rounded-md w-full">
                <option value="">Wybierz klasę</option>
                <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
              <span v-if="errors.class_id" class="text-red-600 text-sm">{{ errors.class_id }}</span>
            </div>

            <div class="mb-4">
              <label class="block font-medium text-sm text-gray-700">Ocena</label>
              <input
                type="number"
                step="0.1"
                min="2"
                max="5"
                v-model="form.value"
                class="border-gray-300 rounded-md w-full"
              />
              <span v-if="errors.value" class="text-red-600 text-sm">{{ errors.value }}</span>
            </div>

            <div class="mb-4">
              <label class="block font-medium text-sm text-gray-700">Komentarz</label>
              <textarea v-model="form.comment" class="border-gray-300 rounded-md w-full"></textarea>
              <span v-if="errors.comment" class="text-red-600 text-sm">{{ errors.comment }}</span>
            </div>

            <button
              type="submit"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500"
            >
              Dodaj ocenę
            </button>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { reactive } from 'vue';
import { router } from '@inertiajs/vue3';
const props = defineProps({
  students: Array,
  subjects: Array,
  classes: Array,
});

const form = reactive({
  student_id: '',
  subject_id: '',
  class_id: '',
  value: '',
  comment: ''
});

const errors = reactive({});

const submitForm = () => {
  router.post('/grades', form, {
    onError: (e) => {
      Object.assign(errors, e);
    }
  });
};
</script>
