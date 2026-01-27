<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    user: Object,
    data: Object
});
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Dashboard" />
    <template #header>
      <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div v-if="user.role.name === 'admin'" class="grid grid-cols-2 gap-6">
          <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-700">Users</h3>
            <p class="mt-2 text-2xl font-bold">{{ data.users_count }}</p>
          </div>
          <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-700">Classes</h3>
            <p class="mt-2 text-2xl font-bold">{{ data.classes_count }}</p>
          </div>
        </div>

        <div v-else-if="user.role.name === 'teacher'">
          <h3 class="text-lg font-medium text-gray-700 mb-4">My Classes</h3>
          <div class="space-y-4">
            <div v-for="c in data.my_classes" :key="c.id" class="bg-white shadow rounded-lg p-4">
              <h4 class="font-semibold">{{ c.name }}</h4>
              <p class="text-sm text-gray-600">Students: {{ c.students.length }}</p>
            </div>
          </div>
        </div>

        <div v-else>
          <h3 class="text-lg font-medium text-gray-700 mb-4">My Grades</h3>
          <div class="space-y-2">
            <div v-for="g in data.my_grades" :key="g.id" class="bg-white shadow rounded-lg p-4 flex justify-between">
              <span>{{ g.subject }}</span>
              <span class="font-semibold">{{ g.grade }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
