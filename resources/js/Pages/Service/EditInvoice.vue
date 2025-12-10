<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import axios from 'axios'
import { ref, watch, computed } from 'vue'

const props = defineProps({
  invoice: Object
})

const form = useForm({
  invoice_date: props.invoice.invoice_date,
  payment_date: props.invoice.payment_date,

  company_id: props.invoice.company_id,
  company_name: props.invoice.company_name,
  company_address: props.invoice.company_address,
  company_bank: props.invoice.company_bank,

  client_id: props.invoice.client_id,
  client_name: props.invoice.client_name,
  client_address: props.invoice.client_address,
  client_bank: props.invoice.client_bank,

  items: props.invoice.items.map(i => ({
    name: i.item,
    description: i.description,
    quantity: i.quantity,
    price: i.price,
    pvn: i.pvn
  }))
})

const companyList = ref([])
const clientList = ref([])

const companyFocused = ref(false)
const clientFocused = ref(false)

let companyTimeout = null
let clientTimeout = null

// COMPANY SEARCH
watch(() => form.company_name, async (val) => {
  if (!companyFocused.value || val.length < 1) {
    companyList.value = []
    return
  }

  const res = await axios.get(route('clients.search'), { params: { q: val } })
  companyList.value = res.data
})

function selectCompany(c) {
  form.company_id = c.id
  form.company_name = c.business_name
  form.company_address = c.address || ''
  form.company_bank = c.bank_account || ''
  companyList.value = []
}

function companyFocus() {
  companyFocused.value = true
  clearTimeout(companyTimeout)
}

function companyBlur() {
  companyTimeout = setTimeout(() => {
    companyFocused.value = false
    companyList.value = []
  }, 100)
}

// CLIENT SEARCH
watch(() => form.client_name, async (val) => {
  if (!clientFocused.value || val.length < 1) {
    clientList.value = []
    return
  }

  const res = await axios.get(route('clients.search'), { params: { q: val } })
  clientList.value = res.data
})

function selectClient(c) {
  form.client_id = c.id
  form.client_name = c.business_name
  form.client_address = c.address || ''
  form.client_bank = c.bank_account || ''
  clientList.value = []
}

function clientFocus() {
  clientFocused.value = true
  clearTimeout(clientTimeout)
}

function clientBlur() {
  clientTimeout = setTimeout(() => {
    clientFocused.value = false
    clientList.value = []
  }, 100)
}

function addItem() {
  form.items.push({
    name: '',
    description: '',
    quantity: 1,
    price: 0,
    pvn: 21
  })
}

function removeItem(i) {
  form.items.splice(i, 1)
}

const totalWithoutTax = computed(() =>
    form.items.reduce((s, i) => s + i.price * i.quantity, 0)
)

const totalTax = computed(() =>
    form.items.reduce((s, i) => s + (i.price * i.quantity) * (i.pvn / 100), 0)
)

const totalWithTax = computed(() =>
    totalWithoutTax.value + totalTax.value
)

function updateInvoice() {
  const payload = {
    invoice_date: form.invoice_date,
    payment_date: form.payment_date,

    company_id: form.company_id,
    company_name: form.company_name,
    company_address: form.company_address,
    company_bank: form.company_bank,

    client_id: form.client_id,
    client_name: form.client_name,
    client_address: form.client_address,
    client_bank: form.client_bank,

    items: form.items.map(i => ({
      name: i.name,
      description: i.description,
      quantity: Number(i.quantity),
      price: Number(i.price),
      pvn: Number(i.pvn)
    })),

    total_without_pvn: totalWithoutTax.value,
    total_pvn: totalTax.value,
    total_sum: totalWithTax.value
  }

  form.patch(route('invoices.update', props.invoice.id), { data: payload })
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Edit Invoice" />

    <template #header>
      <h2 class="text-xl font-semibold text-gray-800">
        Edit Invoice — {{ props.invoice.invoice_number }}
      </h2>
    </template>

    <div class="py-8">
      <div class="mx-auto max-w-6xl space-y-6">

        <!-- Invoice Info -->
        <div class="bg-white shadow p-6 rounded">
          <h3 class="font-semibold mb-4">Invoice Info</h3>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label>Invoice Date</label>
              <input type="date" v-model="form.invoice_date" class="input w-full" />
            </div>

            <div>
              <label>Payment Date</label>
              <input type="date" v-model="form.payment_date" class="input w-full" />
            </div>
          </div>
        </div>

        <!-- Company / Client -->
        <div class="grid grid-cols-2 gap-6">

          <!-- Company -->
          <div class="bg-white shadow p-6 rounded relative">
            <h3 class="font-semibold mb-4">Company Info</h3>

            <label>Company</label>
            <input
                v-model="form.company_name"
                @focus="companyFocus"
                @blur="companyBlur"
                class="input w-full"
                placeholder="Search company..."
            />

            <transition name="fade">
              <ul
                  v-if="companyList.length && companyFocused"
                  class="absolute left-0 right-0 mt-1 bg-white border rounded-lg shadow-lg w-full max-h-56 overflow-y-auto z-20"
              >
                <li
                    v-for="c in companyList"
                    :key="c.id"
                    @mousedown.prevent="selectCompany(c)"
                    class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm"
                >
                  <div class="font-medium">{{ c.business_name }}</div>
                  <div class="text-xs text-gray-500">{{ c.address }}</div>
                </li>
              </ul>
            </transition>

            <label class="mt-2">Address</label>
            <input v-model="form.company_address" class="input w-full" />

            <label class="mt-2">Bank Account</label>
            <input v-model="form.company_bank" class="input w-full" />
          </div>

          <!-- Client -->
          <div class="bg-white shadow p-6 rounded relative">
            <h3 class="font-semibold mb-4">Client Info</h3>

            <label>Client</label>
            <input
                v-model="form.client_name"
                @focus="clientFocus"
                @blur="clientBlur"
                class="input w-full"
                placeholder="Search client..."
            />

            <transition name="fade">
              <ul
                  v-if="clientList.length && clientFocused"
                  class="absolute left-0 right-0 mt-1 bg-white border rounded-lg shadow-lg w-full max-h-56 overflow-y-auto z-20"
              >
                <li
                    v-for="c in clientList"
                    :key="c.id"
                    @mousedown.prevent="selectClient(c)"
                    class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm"
                >
                  <div class="font-medium">{{ c.business_name }}</div>
                  <div class="text-xs text-gray-500">{{ c.address }}</div>
                </li>
              </ul>
            </transition>

            <label class="mt-2">Address</label>
            <input v-model="form.client_address" class="input w-full" />

            <label class="mt-2">Bank Account</label>
            <input v-model="form.client_bank" class="input w-full" />
          </div>

        </div>

        <!-- Items -->
        <div class="bg-white shadow p-6 rounded">
          <h3 class="font-semibold mb-2">Items</h3>

          <table class="table-auto w-full border text-sm">
            <thead class="bg-gray-100">
            <tr>
              <th class="border px-2 py-1">Title</th>
              <th class="border px-2 py-1">Description</th>
              <th class="border px-2 py-1">Qty</th>
              <th class="border px-2 py-1">Price</th>
              <th class="border px-2 py-1">PVN</th>
              <th class="border px-2 py-1">Total</th>
              <th class="border px-2 py-1"></th>
            </tr>
            </thead>

            <tbody>
            <tr v-for="(item, index) in form.items" :key="index">
              <td class="border p-1 text-center">
                <input v-model="item.name" class="input w-full" />
              </td>
              <td class="border p-1 text-center">
                <input v-model="item.description" class="input w-full" />
              </td>
              <td class="border p-1 text-center">
                <input type="number" v-model="item.quantity" class="input w-full" />
              </td>
              <td class="border p-1 text-center">
                <input type="number" v-model="item.price" class="input w-full" />
              </td>
              <td class="border p-1 text-center">
                {{ item.pvn }} %
              </td>
              <td class="border p-1 text-center">
                {{
                  (
                      item.price * item.quantity +
                      (item.price * item.quantity) * (item.pvn / 100)
                  ).toFixed(2)
                }} €
              </td>
              <td class="border p-1 text-center">
                <button class="text-red-600" @click="removeItem(index)">🗑</button>
              </td>
            </tr>
            </tbody>
          </table>

          <button @click="addItem" class="mt-3 px-3 py-1.5 bg-gray-800 text-white rounded hover:bg-gray-700">
            + Add item
          </button>

          <div class="mt-6 text-right space-y-1 text-sm">
            <div>Total without PVN: <b>{{ totalWithoutTax.toFixed(2) }} €</b></div>
            <div>PVN: <b>{{ totalTax.toFixed(2) }} €</b></div>
            <div class="text-lg">Total: <b>{{ totalWithTax.toFixed(2) }} €</b></div>
          </div>
        </div>

        <!-- Save -->
        <div class="bg-white shadow p-6 rounded">
          <button
              @click="updateInvoice"
              class="w-full bg-gray-800 hover:bg-gray-700 text-white py-2 rounded"
          >
            Update Invoice
          </button>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.input {
  border: 1px solid #ccc;
  padding: 6px;
  border-radius: 6px;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s ease-out;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
