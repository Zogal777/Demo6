<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'

const props = defineProps({
  invoices: Array
})

function destroyInvoice(id) {
  if (confirm('Delete invoice?')) {
    router.delete(route('invoices.destroy', id), {
      onSuccess: () => router.reload()
    })
  }
}

function downloadPdf(id) {
  window.open(route('invoices.pdf', id), '_blank')
}

function editInvoice(id) {
  router.get(route('invoices.edit', id))
}

function totalWithout(invoice) {
  return invoice.items?.reduce((sum, i) => sum + (i.price * i.quantity), 0) || 0
}

function totalPvn(invoice) {
  return invoice.items?.reduce((sum, i) => sum + (i.price * i.quantity) * (i.pvn / 100), 0) || 0
}

function totalWith(invoice) {
  return totalWithout(invoice) + totalPvn(invoice)
}
</script>



<template>
  <AuthenticatedLayout>
    <Head title="Invoices" />

    <template #header>
      <h2 class="text-xl font-semibold text-gray-800">Invoices</h2>
    </template>

    <div class="py-8">
      <div class="mx-auto max-w-6xl bg-white p-6 shadow rounded">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Invoices List</h3>

          <a
              :href="route('services.create-invoice')"
              class="bg-gray-800 hover:bg-gray-700 text-white px-3 py-1.5 rounded"
          >
            + Create Invoice
          </a>
        </div>

        <table class="w-full text-sm border-collapse text-center">

        <thead class="bg-gray-100">
          <tr>
            <th class="border px-2 py-1 text-center">ID</th>
            <th class="border px-2 py-1 text-center">Company</th>
            <th class="border px-2 py-1 text-center">Client</th>
            <th class="border px-2 py-1 text-center">Invoice Date</th>
            <th class="border px-2 py-1 text-center">Payment Date</th>
            <th class="border px-2 py-1 text-center">Sum</th>
            <th class="border px-2 py-1 text-center">PVN</th>
            <th class="border px-2 py-1 text-center">Total</th>
            <th class="border px-2 py-1 w-24">Actions</th>
          </tr>
          </thead>

          <tbody>
          <tr
              v-for="inv in invoices"
              :key="inv.id"
              class="hover:bg-gray-50"
          >
            <td class="border px-2 py-1">{{ inv.id }}</td>
            <td class="border px-2 py-1">{{ inv.company_name }}</td>
            <td class="border px-2 py-1">{{ inv.client_name }}</td>
            <td class="border px-2 py-1">{{ inv.invoice_date }}</td>
            <td class="border px-2 py-1">{{ inv.payment_date }}</td>


            <td class="border px-2 py-1 text-center">
              {{ totalWithout(inv).toFixed(2) }} €
            </td>

            <td class="border px-2 py-1 text-center">
              {{ totalPvn(inv).toFixed(2) }} €
            </td>

            <td class="border px-2 py-1 text-center font-semibold">
              {{ totalWith(inv).toFixed(2) }} €
            </td>

            <td class="border px-2 py-1 text-center space-x-2">
              <button
                  @click="downloadPdf(inv.id)"
                  class="text-blue-600 hover:text-blue-800"
              >
                PDF
              </button>

              <button
                  @click="editInvoice(inv.id)"
                  class="text-gray-800 hover:text-gray-700"
              >
                Edit
              </button>

              <button
                  @click="destroyInvoice(inv.id)"
                  class="text-red-600 hover:text-red-800"
              >
                Delete
              </button>
            </td>

          </tr>

          <tr v-if="!invoices.length">
            <td colspan="8" class="text-center py-4 text-gray-400">
              No invoices found
            </td>
          </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
