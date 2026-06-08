<template>
  <AdminLayout title="Products">
    <Head title="Products" />

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-xl sm:text-2xl font-bold text-slate-900">Products</h1>
        <p class="text-sm text-stone-400 mt-0.5">
          {{ products.total ?? products.data?.length ?? 0 }} products in catalogue
        </p>
      </div>
      <Link href="/admin/products/create"
        class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Product
      </Link>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3 mb-5">
      <div class="relative flex-1 sm:max-w-xs">
        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input v-model="search" type="search" placeholder="Search products..."
          class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors"
          @keyup.enter="applyFilters" />
      </div>
      <select v-model="categoryFilter" @change="applyFilters"
        class="px-4 py-2.5 text-sm bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors">
        <option value="">All Categories</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
      </select>
      <button v-if="search || categoryFilter" @click="clearFilters"
        class="px-4 py-2.5 text-sm bg-white border border-stone-200 rounded-xl text-stone-500 hover:bg-stone-50 hover:text-slate-700 transition-colors flex items-center gap-2">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        Clear
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-stone-100">
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5">Product</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5 hidden sm:table-cell">Category</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5">Price</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5 hidden md:table-cell">Stock</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5 hidden lg:table-cell">Status</th>
              <th class="px-5 py-3.5 w-10"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-50">
            <tr v-for="product in products.data" :key="product.id"
              class="hover:bg-stone-50/80 transition-colors group">
              <td class="px-5 py-3.5">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl border border-stone-100 bg-stone-50 overflow-hidden shrink-0">
                    <img
                      :src="product.featured_image_url || '/images/placeholder.jpg'"
                      :alt="product.name"
                      class="w-full h-full object-cover"
                    />
                  </div>
                  <div class="min-w-0">
                    <p class="font-semibold text-slate-800 truncate max-w-[180px]">{{ product.name }}</p>
                    <p v-if="product.sku" class="text-xs text-stone-400 font-mono mt-0.5">{{ product.sku }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-3.5 hidden sm:table-cell">
                <span class="text-xs font-medium bg-stone-100 text-slate-600 px-2.5 py-1 rounded-lg">
                  {{ product.category?.name || '—' }}
                </span>
              </td>
              <td class="px-5 py-3.5">
                <p class="font-bold text-slate-900">৳{{ Number(product.current_price).toLocaleString() }}</p>
                <p v-if="product.sale_price" class="text-xs text-stone-400 line-through mt-0.5">৳{{ Number(product.price).toLocaleString() }}</p>
              </td>
              <td class="px-5 py-3.5 hidden md:table-cell">
                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full"
                  :class="product.stock <= 5
                    ? 'bg-rose-100 text-rose-700'
                    : product.stock <= 15
                      ? 'bg-amber-100 text-amber-700'
                      : 'bg-stone-100 text-slate-600'">
                  <span v-if="product.stock <= 5" class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                  {{ product.stock }}
                </span>
              </td>
              <td class="px-5 py-3.5 hidden lg:table-cell">
                <div class="flex items-center gap-1.5">
                  <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full"
                    :class="product.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-500'">
                    <span class="w-1.5 h-1.5 rounded-full" :class="product.is_active ? 'bg-emerald-500' : 'bg-stone-400'"></span>
                    {{ product.is_active ? 'Active' : 'Draft' }}
                  </span>
                  <span v-if="product.is_featured" class="text-xs font-semibold bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full">★</span>
                </div>
              </td>
              <td class="px-5 py-3.5">
                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity justify-end">
                  <Link :href="`/admin/products/${product.id}/edit`"
                    class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-emerald-100 text-stone-400 hover:text-emerald-600 flex items-center justify-center transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </Link>
                  <button @click="confirmDelete(product)"
                    class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-100 text-stone-400 hover:text-rose-600 flex items-center justify-center transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-if="products.data?.length === 0" class="py-20 text-center">
        <div class="w-14 h-14 bg-stone-100 rounded-2xl mx-auto flex items-center justify-center mb-4">
          <svg class="w-7 h-7 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
        </div>
        <p class="font-semibold text-slate-700 mb-1">No products found</p>
        <p class="text-sm text-stone-400 mb-4">{{ search || categoryFilter ? 'Try adjusting your filters' : 'Add your first product to get started' }}</p>
        <Link v-if="!search && !categoryFilter" href="/admin/products/create"
          class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Add Product
        </Link>
      </div>

      <!-- Pagination -->
      <div v-if="products.last_page > 1" class="flex items-center justify-between px-5 py-3.5 border-t border-stone-100">
        <p class="text-xs text-stone-400">
          Showing {{ products.from }}–{{ products.to }} of {{ products.total }}
        </p>
        <div class="flex gap-1">
          <Link v-for="link in products.links" :key="link.label"
            :href="link.url || '#'"
            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors"
            :class="[
              link.active ? 'bg-emerald-600 text-white' : 'bg-stone-100 text-slate-600 hover:bg-stone-200',
              !link.url ? 'opacity-40 pointer-events-none' : '',
            ]"
            v-html="link.label"
          />
        </div>
      </div>
    </div>

    <!-- Delete Confirm Modal -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="deleteTarget" class="fixed inset-0 z-50 flex items-center justify-center p-4">
          <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="deleteTarget = null"></div>
          <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
            <div class="w-12 h-12 bg-rose-100 rounded-2xl mx-auto flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 text-center">Delete Product?</h3>
            <p class="text-sm text-stone-500 text-center mt-1 mb-6">
              "<span class="font-semibold text-slate-700">{{ deleteTarget?.name }}</span>" will be permanently removed.
            </p>
            <div class="flex gap-3">
              <button @click="deleteTarget = null"
                class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-sm font-semibold text-slate-700 hover:bg-stone-50 transition-colors">
                Cancel
              </button>
              <button @click="doDelete"
                class="flex-1 px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold transition-colors">
                Delete
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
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
const deleteTarget = ref(null);

function applyFilters() {
  router.get('/admin/products', { search: search.value, category_id: categoryFilter.value }, { preserveState: true });
}

function clearFilters() {
  search.value = '';
  categoryFilter.value = '';
  applyFilters();
}

function confirmDelete(product) {
  deleteTarget.value = product;
}

function doDelete() {
  if (!deleteTarget.value) return;
  router.delete(`/admin/products/${deleteTarget.value.id}`, {
    onSuccess: () => { deleteTarget.value = null; },
  });
}
</script>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: opacity 0.2s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
</style>
