<template>
  <MainLayout title="My Addresses">
    <div class="container mx-auto px-4 py-10">
      <div class="flex gap-8">
        <AccountSidebar class="hidden lg:block w-60 shrink-0" />

        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between mb-6">
            <h1 class="font-heading text-2xl font-bold text-charcoal">Saved Addresses</h1>
            <button @click="showForm = !showForm" class="btn-primary text-sm">
              {{ showForm ? 'Cancel' : '+ Add Address' }}
            </button>
          </div>

          <!-- Add Address Form -->
          <div v-if="showForm" class="card p-6 mb-6">
            <h2 class="font-semibold text-charcoal mb-5">{{ editingId ? 'Edit Address' : 'New Address' }}</h2>
            <form @submit.prevent="submitAddress">
              <div class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                  <input v-model="form.name" type="text" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                  <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
                  <input v-model="form.phone" type="tel" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                  <p v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</p>
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Address Line</label>
                  <input v-model="form.address_line_1" type="text" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                  <input v-model="form.city" type="text" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Postal Code</label>
                  <input v-model="form.postal_code" type="text"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                </div>
                <div class="sm:col-span-2 flex items-center gap-2">
                  <input v-model="form.is_default" type="checkbox" id="is_default" class="w-4 h-4 accent-primary" />
                  <label for="is_default" class="text-sm text-gray-700">Set as default address</label>
                </div>
              </div>
              <div class="mt-5 flex gap-3">
                <button type="submit" class="btn-primary" :disabled="form.processing">
                  {{ form.processing ? 'Saving...' : (editingId ? 'Update Address' : 'Save Address') }}
                </button>
                <button type="button" @click="cancelForm" class="btn-outline">Cancel</button>
              </div>
            </form>
          </div>

          <!-- Address List -->
          <div v-if="addresses.length === 0 && !showForm" class="card p-12 text-center">
            <div class="w-16 h-16 bg-mint rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              </svg>
            </div>
            <p class="text-gray-500">No saved addresses yet. Add one to speed up checkout!</p>
          </div>

          <div class="grid sm:grid-cols-2 gap-4">
            <div
              v-for="address in addresses"
              :key="address.id"
              :class="['card p-5 relative', address.is_default ? 'ring-2 ring-primary' : '']"
            >
              <div v-if="address.is_default" class="absolute top-3 right-3">
                <span class="bg-primary text-white text-xs px-2 py-0.5 rounded-full">Default</span>
              </div>
              <p class="font-semibold text-charcoal">{{ address.name }}</p>
              <p class="text-sm text-gray-500">{{ address.phone }}</p>
              <p class="text-sm text-gray-600 mt-1">{{ address.address_line_1 }}</p>
              <p class="text-sm text-gray-600">{{ address.city }}{{ address.postal_code ? ', ' + address.postal_code : '' }}</p>
              <div class="flex gap-3 mt-4">
                <button @click="editAddress(address)" class="text-primary text-sm font-medium hover:underline">Edit</button>
                <button @click="deleteAddress(address.id)" class="text-red-500 text-sm font-medium hover:underline">Delete</button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import AccountSidebar from '@/Components/AccountSidebar.vue';
import { useForm, router } from '@inertiajs/vue3';

const props = defineProps({
  addresses: Array,
});

const showForm = ref(false);
const editingId = ref(null);

const form = useForm({
  name: '',
  phone: '',
  address_line_1: '',
  city: '',
  postal_code: '',
  is_default: false,
});

function editAddress(address) {
  editingId.value = address.id;
  form.name = address.name;
  form.phone = address.phone;
  form.address_line_1 = address.address_line_1;
  form.city = address.city;
  form.postal_code = address.postal_code || '';
  form.is_default = address.is_default;
  showForm.value = true;
}

function cancelForm() {
  showForm.value = false;
  editingId.value = null;
  form.reset();
}

function submitAddress() {
  if (editingId.value) {
    form.patch(`/account/addresses/${editingId.value}`, {
      onSuccess: () => cancelForm(),
    });
  } else {
    form.post('/account/addresses', {
      onSuccess: () => cancelForm(),
    });
  }
}

function deleteAddress(id) {
  if (confirm('Delete this address?')) {
    router.delete(`/account/addresses/${id}`);
  }
}
</script>
