<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Oceny</h2>
      <Link
        href="/grades/create"
        class="ml-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition"
      >
        Dodaj ocenę
      </Link>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
          <table class="min-w-full divide-y divide-gray-200">
            <thead>
              <tr>
                <th>Uczeń</th>
                <th>Przedmiot</th>
                <th>Klasa</th>
                <th>Ocena</th>
                <th>Komentarz</th>
                <th>Akcje</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="grade in grades" :key="grade.id">
                <td>{{ grade.student.name }}</td>
                <td>{{ grade.subject.name }}</td>
                <td>{{ grade.class.name }}</td>
                <td>{{ grade.value }}</td>
                <td>{{ grade.comment }}</td>
                <td class="flex gap-2">
                  <Link
                    v-if="$page.props.auth.user.id === grade.teacher_id || $page.props.auth.user.role === 'admin'"
                    :href="`/grades/${grade.id}/edit`"
                    class="text-blue-600 hover:underline"
                  >
                    Edytuj
                  </Link>
                  <form
                    v-if="$page.props.auth.user.id === grade.teacher_id || $page.props.auth.user.role === 'admin'"
                    :action="`/grades/${grade.id}`"
                    method="POST"
                    @submit.prevent="destroyGrade($event, grade.id)"
                  >
                    <input type="hidden" name="_method" value="DELETE" />
                    <input type="hidden" :value="$page.props.csrf_token" name="_token" />
                    <button type="submit" class="text-red-600 hover:underline">Usuń</button>
                  </form>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';

const props = defineProps({
  grades: Array
});

const destroyGrade = (e, id) => {
  if (confirm('Na pewno chcesz usunąć tę ocenę?')) {
    router.delete(`/grades/${id}`);
  }
};
</script>
