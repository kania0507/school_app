<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()

const props = defineProps({
  data: Object
})

// AUTH (GLOBAL, SAFE)
const user = computed(() => page.props.auth?.user)
const role = computed(() => user.value?.role)

// DATA FROM CONTROLLER
const grades = computed(() => props.data?.grades ?? [])
const classes = computed(() => props.data?.classes ?? [])
const teachingClasses = computed(() => props.data?.teaching_classes ?? [])
</script>


<template>
  <AuthenticatedLayout>
    <Head title="Dashboard" />

    <template #header>
      <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- ADMIN -->
        <div v-if="role === 'admin'">
          <h3 class="text-lg font-medium">Admin panel</h3>
        </div>

        <!-- TEACHER -->
        <div v-else-if="role === 'teacher'">
          <h3 class="text-lg font-medium mb-4">Teaching classes</h3>

          <div v-if="teachingClasses.length">
            <div
              v-for="c in teachingClasses"
              :key="c.id"
              class="bg-white shadow rounded-lg p-4 mb-2"
            >
              {{ c.name }}
            </div>
          </div>

          <div v-else class="text-gray-500">No classes</div>
        </div>

        <!-- STUDENT -->
        <div v-else-if="role === 'student'">
          <h3 class="text-lg font-medium mb-4">My grades</h3>

          <div v-if="grades.length">
            <div
              v-for="g in grades"
              :key="g.id"
              class="bg-white shadow rounded-lg p-4 flex justify-between mb-2"
            >
              <span>{{ g.subject.name }}</span>
              <span class="font-semibold">{{ g.grade }}</span>
            </div>
          </div>

          <div v-else class="text-gray-500">No grades</div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
