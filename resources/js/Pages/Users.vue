<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  users: Array,
});
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Users" />
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Users</h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-6xl bg-white p-6 shadow rounded">
        <h3 class="text-lg font-semibold mb-4">Users List</h3>

        <div class="overflow-y-auto max-h-[500px] border rounded">
          <table class="w-full text-sm border-collapse text-center">
          <thead class="bg-gray-100 sticky top-0 z-10 border-b">
            <tr>
              <th class="border px-3 py-2">ID</th>
              <th class="border px-3 py-2">Name</th>
              <th class="border px-3 py-2">Email</th>
              <th class="border px-3 py-2">Date of Birth</th>
              <th class="border px-3 py-2">Actions</th>
            </tr>
            </thead>

            <tbody>
            <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">
              <td class="border px-3 py-2">{{ user.id }}</td>
              <td class="border px-3 py-2">{{ user.name }}</td>
              <td class="border px-3 py-2">{{ user.email }}</td>
              <td class="border px-3 py-2">{{ user.date_of_birth }}</td>

              <td class="border px-3 py-2">
                <Link
                    :href="route('users.edit', user.id)"
                    class="px-3 py-1.5 bg-gray-800 text-white rounded hover:bg-gray-700"
                >
                  Edit
                </Link>
              </td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </AuthenticatedLayout>
</template>
