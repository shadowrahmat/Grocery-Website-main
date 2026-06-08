<template>
  <AdminLayout title="Categories">
    <Head title="Categories" />

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-2xl font-bold text-slate-900">Categories</h1>
        <p class="text-sm text-slate-400 mt-0.5">Organise your product catalog</p>
      </div>
      <button @click="showModal = true"
        class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Category
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg border border-stone-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100">
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Icon</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Name</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Slug</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Products</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Featured</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-50">
            <tr v-for="cat in categories" :key="cat.id"
              class="hover:bg-slate-50/60 transition-colors group border-l-2 border-transparent hover:border-emerald-400">
              <td class="px-5 py-4 text-2xl">{{ cat.icon }}</td>
              <td class="px-5 py-4 font-semibold text-slate-800">{{ cat.name }}</td>
              <td class="px-5 py-4">
                <span class="text-xs text-slate-500 font-mono bg-slate-100 px-2.5 py-1 rounded-lg">{{ cat.slug }}</span>
              </td>
              <td class="px-5 py-4">
                <span class="font-semibold text-slate-700">{{ cat.products_count }}</span>
                <span class="text-slate-400 text-xs ml-1">items</span>
              </td>
              <td class="px-5 py-4">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                  :class="cat.is_featured ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'">
                  {{ cat.is_featured ? 'Featured' : 'No' }}
                </span>
              </td>
              <td class="px-5 py-4">
                <div class="flex items-center gap-2 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                  <button @click="editCategory(cat)"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                  </button>
                  <button @click="deleteCategory(cat)"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-2.5 py-1.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Delete
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="!categories?.length">
              <td colspan="6" class="py-16 text-center text-slate-400 font-medium">No categories yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <Transition name="modal">
      <div v-if="showModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg w-full max-w-md shadow-2xl border border-stone-200 max-h-[92vh] overflow-y-auto">
          <!-- Modal Header -->
          <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
            <h2 class="font-heading text-lg font-bold text-slate-900">
              {{ editingId ? 'Edit Category' : 'Add Category' }}
            </h2>
            <button @click="closeModal" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
              <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <!-- Modal Body -->
          <form @submit.prevent="submitCategory" class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Category Name <span class="text-rose-500">*</span></label>
              <input v-model="form.name" type="text" required
                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 focus:bg-white transition-colors" />
              <p v-if="form.errors.name" class="text-rose-500 text-xs mt-1.5">{{ form.errors.name }}</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Icon (emoji)</label>
              <input v-model="form.icon" type="text"
                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 focus:bg-white transition-colors"
                placeholder="e.g. 🥬" />
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description</label>
              <textarea v-model="form.description" rows="2"
                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 focus:bg-white transition-colors resize-none" />
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sort Order</label>
              <input v-model="form.sort_order" type="number" min="0"
                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 focus:bg-white transition-colors" />
            </div>

            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors">
              <input v-model="form.is_featured" type="checkbox" class="w-4 h-4 accent-emerald-500 rounded" />
              <div>
                <p class="text-sm font-semibold text-slate-700">Featured category</p>
                <p class="text-xs text-slate-400">Show on homepage categories section</p>
              </div>
            </label>

            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors">
              <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-emerald-500 rounded" />
              <div>
                <p class="text-sm font-semibold text-slate-700">Active category</p>
                <p class="text-xs text-slate-400">Allow products from this category to show in the shop</p>
              </div>
            </label>

            <div class="flex gap-3 pt-2">
              <button type="submit"
                class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-colors disabled:opacity-60"
                :disabled="form.processing">
                {{ form.processing ? 'Saving...' : (editingId ? 'Save Changes' : 'Add Category') }}
              </button>
              <button type="button" @click="closeModal"
                class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm py-2.5 rounded-xl transition-colors">
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>
    </Transition>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useForm, router } from '@inertiajs/vue3';

const props = defineProps({ categories: Array });

const showModal = ref(false);
const editingId = ref(null);

const form = useForm({
  name: '',
  icon: '',
  description: '',
  sort_order: 0,
  is_active: true,
  is_featured: false,
});

function editCategory(cat) {
  editingId.value = cat.id;
  form.name = cat.name;
  form.icon = cat.icon || '';
  form.description = cat.description || '';
  form.sort_order = cat.sort_order;
  form.is_active = cat.is_active;
  form.is_featured = cat.is_featured;
  showModal.value = true;
}

function closeModal() {
  showModal.value = false;
  editingId.value = null;
  form.reset();
}

function submitCategory() {
  if (editingId.value) {
    form.patch(`/admin/categories/${editingId.value}`, { onSuccess: closeModal });
  } else {
    form.post('/admin/categories', { onSuccess: closeModal });
  }
}

function deleteCategory(category) {
  if (category.products_count > 0) {
    alert('Move or delete the products in this category before deleting it.');
    return;
  }

  if (confirm('Delete this category?')) {
    router.delete(`/admin/categories/${category.id}`);
  }
}
</script>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: opacity 0.2s; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
</style>
