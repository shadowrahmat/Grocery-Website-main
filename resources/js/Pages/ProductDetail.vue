<template>
  <MainLayout>
    <Head :title="product.name" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Breadcrumb -->
      <nav class="flex items-center gap-2 text-sm text-muted mb-8">
        <Link href="/" class="hover:text-primary transition-colors">Home</Link>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <Link href="/shop" class="hover:text-primary transition-colors">Shop</Link>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <Link :href="`/shop?category=${product.category?.slug}`" class="hover:text-primary transition-colors">{{ product.category?.name }}</Link>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-charcoal line-clamp-1">{{ product.name }}</span>
      </nav>

      <div class="grid lg:grid-cols-2 gap-12 mb-16">
        <!-- Images -->
        <div>
          <div class="aspect-square rounded-2xl overflow-hidden bg-mint/30 mb-4">
            <img :src="selectedImage || product.featured_image_url" :alt="product.name"
              class="w-full h-full object-cover transition-opacity duration-300" />
          </div>
          <!-- Gallery thumbnails -->
          <div v-if="product.images?.length" class="grid grid-cols-4 gap-3">
            <button
              @click="selectedImage = product.featured_image_url"
              class="aspect-square rounded-xl overflow-hidden border-2 transition-all"
              :class="selectedImage === product.featured_image_url || !selectedImage ? 'border-primary' : 'border-transparent hover:border-primary/50'"
            >
              <img :src="product.featured_image_url" :alt="product.name" class="w-full h-full object-cover" />
            </button>
            <button
              v-for="img in product.images"
              :key="img.id"
              @click="selectedImage = img.image_url"
              class="aspect-square rounded-xl overflow-hidden border-2 transition-all"
              :class="selectedImage === img.image_url ? 'border-primary' : 'border-transparent hover:border-primary/50'"
            >
              <img :src="img.image_url" :alt="product.name" class="w-full h-full object-cover" />
            </button>
          </div>
        </div>

        <!-- Info -->
        <div>
          <!-- Category & badges -->
          <div class="flex items-center gap-2 mb-3">
            <Link :href="`/shop?category=${product.category?.slug}`" class="text-sm font-medium text-primary bg-mint px-3 py-1 rounded-full">
              {{ product.category?.name }}
            </Link>
            <span v-if="product.is_new" class="text-xs font-semibold text-white bg-primary px-2.5 py-1 rounded-full">NEW</span>
            <span v-if="product.is_bestseller" class="text-xs font-semibold text-white bg-orange px-2.5 py-1 rounded-full">Popular</span>
          </div>

          <h1 class="text-3xl lg:text-4xl font-display font-bold text-charcoal mb-3">{{ product.name }}</h1>

          <!-- Rating -->
          <div v-if="product.rating > 0" class="flex items-center gap-2 mb-4">
            <div class="flex">
              <svg v-for="i in 5" :key="i" class="w-4 h-4" :class="i <= Math.round(product.rating) ? 'text-orange' : 'text-gray-200'" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
            </div>
            <span class="text-sm text-muted">{{ product.rating }} ({{ product.review_count }} reviews)</span>
          </div>

          <!-- Price -->
          <div class="flex items-center gap-3 mb-6">
            <span class="text-4xl font-bold text-charcoal">৳{{ product.sale_price || product.price }}</span>
            <span v-if="product.sale_price" class="text-xl text-muted line-through">৳{{ product.price }}</span>
            <span v-if="product.discount_percent > 0" class="text-sm font-semibold text-white bg-orange px-2.5 py-1 rounded-full">
              Save {{ product.discount_percent }}%
            </span>
          </div>

          <!-- Short Description -->
          <p v-if="product.short_description" class="text-muted leading-relaxed mb-6">{{ product.short_description }}</p>

          <!-- Details -->
          <div class="grid grid-cols-2 gap-3 mb-6 p-4 bg-light-bg rounded-2xl">
            <div v-if="product.weight" class="flex items-center gap-2 text-sm text-charcoal">
              <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
              <span class="text-muted">Weight:</span> {{ product.weight }}
            </div>
            <div class="flex items-center gap-2 text-sm text-charcoal">
              <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
              <span class="text-muted">Unit:</span> {{ product.unit }}
            </div>
            <div class="flex items-center gap-2 text-sm" :class="product.stock > 0 ? 'text-primary' : 'text-error'">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              {{ product.stock > 0 ? `${product.stock} in stock` : 'Out of stock' }}
            </div>
            <div v-if="product.sku" class="flex items-center gap-2 text-sm text-charcoal">
              <span class="text-muted">SKU:</span> {{ product.sku }}
            </div>
          </div>

          <!-- Quantity + Add to Cart -->
          <div class="flex items-center gap-4 mb-6">
            <div class="flex items-center gap-2 bg-light-bg rounded-2xl p-1.5">
              <button @click="qty > 1 && qty--" class="w-9 h-9 rounded-xl flex items-center justify-center hover:bg-white transition-colors">
                <svg class="w-4 h-4 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
              </button>
              <span class="w-10 text-center font-semibold text-charcoal text-lg">{{ qty }}</span>
              <button @click="qty++" class="w-9 h-9 rounded-xl flex items-center justify-center hover:bg-white transition-colors">
                <svg class="w-4 h-4 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
              </button>
            </div>
            <button
              @click="addToCart"
              :disabled="adding || product.stock === 0"
              class="flex-1 btn-primary py-3.5 text-base gap-2 justify-center disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg v-if="adding" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
              {{ adding ? 'Adding...' : product.stock === 0 ? 'Out of Stock' : 'Add to Cart' }}
            </button>
            <button
              v-if="$page.props.auth.user"
              @click="toggleWishlist"
              class="w-12 h-12 rounded-2xl border-2 flex items-center justify-center transition-all"
              :class="wishlisted ? 'border-red-400 text-red-400 bg-red-50' : 'border-border text-muted hover:border-red-400 hover:text-red-400'"
            >
              <svg class="w-5 h-5" :fill="wishlisted ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </button>
          </div>

          <!-- Description -->
          <div v-if="product.description" class="prose prose-sm text-muted max-w-none">
            <p>{{ product.description }}</p>
          </div>
        </div>
      </div>

      <!-- Related Products -->
      <div v-if="related.length">
        <h2 class="text-2xl font-display font-bold text-charcoal mb-6">Related Products</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
          <ProductCard v-for="p in related" :key="p.id" :product="p" />
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

const props = defineProps({ product: Object, related: Array, isWishlisted: Boolean });

const qty = ref(1);
const adding = ref(false);
const wishlisted = ref(props.isWishlisted);
const selectedImage = ref(null);

const addToCart = () => {
  adding.value = true;
  router.post('/cart/add', { product_id: props.product.id, quantity: qty.value }, {
    onFinish: () => { adding.value = false; },
    preserveScroll: true,
  });
};

const toggleWishlist = () => {
  router.post('/wishlist/toggle', { product_id: props.product.id }, {
    preserveScroll: true,
    onSuccess: () => { wishlisted.value = !wishlisted.value; },
  });
};
</script>

<style scoped>
.text-error { color: var(--color-error); }
.text-orange { color: var(--color-orange); }
</style>
