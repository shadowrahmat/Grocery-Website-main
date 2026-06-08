<template>
  <MainLayout>
    <Head :title="selectedCategory ? selectedCategory.name : 'Shop'" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
        <div>
          <h1 class="text-3xl font-display font-bold text-charcoal">
            {{ selectedCategory ? selectedCategory.name : 'All Products' }}
          </h1>
          <p class="text-muted mt-1">{{ products.total }} products found</p>
        </div>

        <!-- Sort -->
        <select v-model="currentSort" @change="applyFilters" class="px-4 py-2.5 rounded-xl border border-border bg-white text-sm font-medium text-charcoal focus:outline-none focus:ring-2 focus:ring-primary/20">
          <option value="latest">Latest</option>
          <option value="price_asc">Price: Low to High</option>
          <option value="price_desc">Price: High to Low</option>
          <option value="rating">Top Rated</option>
          <option value="name">Name A-Z</option>
        </select>
      </div>

      <div class="flex gap-8">
        <!-- Sidebar Filters -->
        <aside class="hidden lg:block w-64 shrink-0">
          <!-- Categories -->
          <div class="card p-5 mb-4">
            <h3 class="font-heading font-semibold text-charcoal mb-4">Categories</h3>
            <div class="space-y-2">
              <Link
                href="/shop"
                class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-colors w-full"
                :class="!currentCategory ? 'bg-primary text-white font-medium' : 'text-charcoal hover:bg-mint hover:text-primary'"
              >
                <span>All Products</span>
                <span class="text-xs">{{ products.total }}</span>
              </Link>
              <Link
                v-for="cat in categories"
                :key="cat.id"
                :href="`/shop?category=${cat.slug}`"
                class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-colors w-full"
                :class="currentCategory === cat.slug ? 'bg-primary text-white font-medium' : 'text-charcoal hover:bg-mint hover:text-primary'"
              >
                <span>{{ cat.name }}</span>
                <span class="text-xs">{{ cat.products_count }}</span>
              </Link>
            </div>
          </div>

          <!-- Price Range -->
          <div class="card p-5">
            <h3 class="font-heading font-semibold text-charcoal mb-4">Price Range</h3>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="text-xs text-muted mb-1 block">Min ৳</label>
                <input v-model="minPrice" type="number" placeholder="0" class="w-full px-3 py-2 rounded-xl border border-border text-sm focus:outline-none focus:ring-2 focus:ring-primary/20" />
              </div>
              <div>
                <label class="text-xs text-muted mb-1 block">Max ৳</label>
                <input v-model="maxPrice" type="number" placeholder="1000" class="w-full px-3 py-2 rounded-xl border border-border text-sm focus:outline-none focus:ring-2 focus:ring-primary/20" />
              </div>
            </div>
            <button @click="applyFilters" class="btn-primary w-full mt-3 py-2 text-sm">Apply Filter</button>
          </div>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1">
          <!-- Empty State -->
          <div v-if="products.data.length === 0" class="text-center py-20">
            <div class="w-24 h-24 rounded-full bg-mint mx-auto flex items-center justify-center mb-4">
              <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
            <h3 class="font-heading font-semibold text-charcoal text-lg mb-2">No products found</h3>
            <p class="text-muted">Try adjusting your search or filters</p>
            <Link href="/shop" class="btn-primary mt-4 inline-flex">View All Products</Link>
          </div>

          <!-- Product Grid -->
          <div v-else class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-5">
            <ProductCard v-for="product in products.data" :key="product.id" :product="product" />
          </div>

          <!-- Pagination -->
          <div v-if="products.last_page > 1" class="flex justify-center gap-2 mt-10">
            <Link
              v-for="link in products.links"
              :key="link.label"
              :href="link.url || '#'"
              class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200"
              :class="[
                link.active ? 'bg-primary text-white shadow-md' : 'bg-white text-charcoal border border-border hover:border-primary/30',
                !link.url ? 'opacity-40 cursor-not-allowed' : 'hover:bg-mint'
              ]"
              v-html="link.label"
              :preserveScroll="false"
            />
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

const props = defineProps({
  products: Object,
  categories: Array,
  selectedCategory: Object,
});

const page = usePage();
const currentCategory = computed(() => new URLSearchParams(page.url.split('?')[1]).get('category'));
const currentSort = ref(new URLSearchParams(page.url.split('?')[1]).get('sort') || 'latest');
const minPrice = ref(new URLSearchParams(page.url.split('?')[1]).get('min_price') || '');
const maxPrice = ref(new URLSearchParams(page.url.split('?')[1]).get('max_price') || '');

const applyFilters = () => {
  const params = {};
  if (currentCategory.value) params.category = currentCategory.value;
  if (currentSort.value !== 'latest') params.sort = currentSort.value;
  if (minPrice.value) params.min_price = minPrice.value;
  if (maxPrice.value) params.max_price = maxPrice.value;
  router.get('/shop', params, { preserveScroll: true });
};
</script>
