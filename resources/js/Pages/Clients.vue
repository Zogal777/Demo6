<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  clients: Array,
});
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Clients" />

    <template #header>
      <h2 class="text-xl font-semibold text-gray-800">Clients</h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-6xl bg-white p-6 shadow rounded">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Clients List</h3>

          <Link
              :href="route('clients.create')"
              class="px-4 py-1.5 bg-gray-800 text-white rounded hover:bg-gray-700"
          >
            + Add Client
          </Link>
        </div>

        <div class="overflow-y-auto max-h-[500px] border rounded">
          <table class="w-full text-sm border-collapse text-center">
          <thead class="bg-gray-100 sticky top-0 z-10 border-b">
            <tr>
              <th class="border px-3 py-2">ID</th>
              <th class="border px-3 py-2">Business Name</th>
              <th class="border px-3 py-2">Registration No.</th>
              <th class="border px-3 py-2">PVN</th>
              <th class="border px-3 py-2">Address</th>
              <th class="border px-3 py-2">Bank Account</th>
              <th class="border px-3 py-2">Actions</th>
            </tr>
            </thead>

            <tbody>
            <tr v-for="client in clients" :key="client.id" class="hover:bg-gray-50">
              <td class="border px-3 py-2">{{ client.id }}</td>
              <td class="border px-3 py-2">{{ client.business_name }}</td>
              <td class="border px-3 py-2">{{ client.registration_num }}</td>
              <td class="border px-3 py-2">{{ client.tax_num }}</td>
              <td class="border px-3 py-2">{{ client.address }}</td>
              <td class="border px-3 py-2">{{ client.bank_account }}</td>

              <td class="border px-3 py-2">
                <Link
                    :href="route('clients.edit', client.id)"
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
