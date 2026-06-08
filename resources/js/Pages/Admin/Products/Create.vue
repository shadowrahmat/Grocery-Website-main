<template>
  <AdminLayout title="Add Product">
    <Head title="Add Product" />
    <div class="flex items-center gap-3 mb-6">
      <Link href="/admin/products" class="w-10 h-10 rounded-lg bg-white border border-stone-200 flex items-center justify-center text-gray-500 hover:text-primary hover:bg-stone-50 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </Link>
      <h1 class="font-heading text-xl sm:text-2xl font-bold text-charcoal">Add New Product</h1>
    </div>

    <form @submit.prevent="submit" enctype="multipart/form-data">
      <div class="grid lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-5">
          <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-6">
            <h2 class="font-semibold text-charcoal mb-4">Product Information</h2>
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Product Name *</label>
                <input v-model="form.name" type="text" required
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Short Description</label>
                <input v-model="form.short_description" type="text"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Description</label>
                <textarea v-model="form.description" rows="4"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary resize-none" />
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-6">
            <h2 class="font-semibold text-charcoal mb-4">Pricing & Stock</h2>
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Regular Price (৳) *</label>
                <input v-model="form.price" type="number" min="0" step="0.01" required
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                <p v-if="form.errors.price" class="text-red-500 text-xs mt-1">{{ form.errors.price }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Sale Price (৳)</label>
                <input v-model="form.sale_price" type="number" min="0" step="0.01"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Stock Quantity *</label>
                <input v-model="form.stock" type="number" min="0" required
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Unit *</label>
                <input v-model="form.unit" type="text" placeholder="e.g. kg, pcs, liter"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Weight</label>
                <input v-model="form.weight" type="text" placeholder="e.g. 1 kg"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">SKU</label>
                <input v-model="form.sku" type="text"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-5">
          <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
            <h2 class="font-semibold text-charcoal mb-4">Category & Status</h2>
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Category *</label>
                <select v-model="form.category_id" required
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                  <option value="">Select category</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                </select>
                <p v-if="form.errors.category_id" class="text-red-500 text-xs mt-1">{{ form.errors.category_id }}</p>
              </div>
              <div class="space-y-2">
                <label class="flex items-center gap-2">
                  <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-primary" />
                  <span class="text-sm text-gray-700">Active</span>
                </label>
                <label class="flex items-center gap-2">
                  <input v-model="form.is_featured" type="checkbox" class="w-4 h-4 accent-primary" />
                  <span class="text-sm text-gray-700">Featured</span>
                </label>
                <label class="flex items-center gap-2">
                  <input v-model="form.is_bestseller" type="checkbox" class="w-4 h-4 accent-primary" />
                  <span class="text-sm text-gray-700">Bestseller</span>
                </label>
                <label class="flex items-center gap-2">
                  <input v-model="form.is_new" type="checkbox" class="w-4 h-4 accent-primary" />
                  <span class="text-sm text-gray-700">New Arrival</span>
                </label>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
            <h2 class="font-semibold text-charcoal mb-4">Product Image</h2>
            <div
              class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center cursor-pointer hover:border-primary transition-colors"
              @click="$refs.imageInput.click()"
            >
              <img v-if="imagePreview" :src="imagePreview" class="w-full h-32 object-cover rounded-lg mb-3" />
              <svg v-else class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <p class="text-sm text-gray-500">Click to upload image</p>
              <input ref="imageInput" type="file" accept="image/*" class="hidden" @change="handleImage" />
            </div>
            <p v-if="form.errors.featured_image" class="text-red-500 text-xs mt-1">{{ form.errors.featured_image }}</p>
          </div>

          <button type="submit" class="btn-primary w-full" :disabled="form.processing">
            {{ form.processing ? 'Creating...' : 'Create Product' }}
          </button>
        </div>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  categories: Array,
});

const imagePreview = ref(null);

const form = useForm({
  name: '',
  short_description: '',
  description: '',
  price: '',
  sale_price: '',
  stock: '',
  unit: 'pcs',
  weight: '',
  sku: '',
  category_id: '',
  is_active: true,
  is_featured: false,
  is_bestseller: false,
  is_new: false,
  featured_image: null,
});

function handleImage(e) {
  const file = e.target.files[0];
  if (file) {
    form.featured_image = file;
    imagePreview.value = URL.createObjectURL(file);
  }
}

function submit() {
  form.post('/admin/products');
}
</script>
