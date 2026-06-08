<template>
  <AdminLayout title="Products">
    <Head title="Products" />

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-2xl font-bold text-slate-900">Products</h1>
        <p class="text-sm text-slate-400 mt-0.5">Manage your product catalog</p>
      </div>
      <Link href="/admin/products/create"
        class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Product
      </Link>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3 mb-5">
      <div class="relative w-full sm:w-auto">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input
          v-model="search"
          type="search"
          placeholder="Search products..."
          class="border border-stone-200 rounded-lg pl-9 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 w-full sm:w-64 bg-white"
          @keyup.enter="applyFilters"
        />
      </div>
      <select v-model="categoryFilter" @change="applyFilters"
        class="border border-stone-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 bg-white w-full sm:w-auto">
        <option value="">All Categories</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
      </select>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg border border-stone-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100">
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Product</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Category</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Price</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Stock</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-50">
            <tr v-for="product in products.data" :key="product.id"
              class="hover:bg-slate-50/60 transition-colors group border-l-2 border-transparent hover:border-emerald-400">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <img
                    :src="product.featured_image_url || '/images/placeholder.jpg'"
                    :alt="product.name"
                    class="w-11 h-11 object-cover rounded-xl border border-slate-100 shrink-0"
                  />
                  <div>
                    <p class="font-semibold text-slate-800">{{ product.name }}</p>
                    <p class="text-xs text-slate-400 font-mono mt-0.5">{{ product.sku }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4">
                <span class="text-sm text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-lg font-medium">
                  {{ product.category?.name }}
                </span>
              </td>
              <td class="px-5 py-4">
                <p class="font-bold text-slate-900">৳{{ product.current_price }}</p>
                <p v-if="product.sale_price" class="text-xs text-slate-400 line-through">৳{{ product.price }}</p>
              </td>
              <td class="px-5 py-4">
                <span class="text-sm font-semibold px-2.5 py-0.5 rounded-full"
                  :class="product.stock <= 5
                    ? 'bg-rose-100 text-rose-700'
                    : product.stock <= 10
                      ? 'bg-amber-100 text-amber-700'
                      : 'bg-slate-100 text-slate-600'">
                  {{ product.stock }}
                </span>
              </td>
              <td class="px-5 py-4">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                  :class="product.is_active
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-slate-100 text-slate-500'">
                  {{ product.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-5 py-4">
                <div class="flex items-center gap-2 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                  <Link :href="`/admin/products/${product.id}/edit`"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                  </Link>
                  <button @click="deleteProduct(product.id)"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-2.5 py-1.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="products.data.length === 0" class="py-16 text-center">
        <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <p class="text-slate-400 font-medium">No products found</p>
      </div>

      <!-- Pagination -->
      <div v-if="products.last_page > 1" class="flex justify-center gap-1.5 p-4 border-t border-slate-100">
        <Link
          v-for="link in products.links"
          :key="link.label"
          :href="link.url || '#'"
          class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors"
          :class="[
            link.active ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200',
            !link.url ? 'opacity-40 pointer-events-none' : ''
          ]"
          v-html="link.label"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  products: Object,
  categories: Array,
  filters: Object,
});

const search = ref(props.filters?.search || '');
const categoryFilter = ref(props.filters?.category_id || '');

function applyFilters() {
  router.get('/admin/products', {
    search: search.value,
    category_id: categoryFilter.value,
  }, { preserveState: true });
}

function deleteProduct(id) {
  if (confirm('Delete this product? This cannot be undone.')) {
    router.delete(`/admin/products/${id}`);
  }
}
</script>
