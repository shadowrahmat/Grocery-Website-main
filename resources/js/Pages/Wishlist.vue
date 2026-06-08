<template>
  <MainLayout>
    <Head title="My Wishlist" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h1 class="text-3xl font-display font-bold text-charcoal mb-8">My Wishlist</h1>

      <div v-if="wishlistItems.length === 0" class="text-center py-24">
        <div class="w-24 h-24 rounded-full bg-mint mx-auto flex items-center justify-center mb-6">
          <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
        </div>
        <h2 class="font-heading font-semibold text-charcoal text-2xl mb-3">Your wishlist is empty</h2>
        <p class="text-muted mb-6">Save your favorite products to shop them later.</p>
        <Link href="/shop" class="btn-primary text-lg px-8 py-4">Browse Products</Link>
      </div>

      <div v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
        <div v-for="item in wishlistItems" :key="item.id" class="card group">
          <div class="relative overflow-hidden bg-mint/30 aspect-square">
            <img :src="item.product?.featured_image_url || '/images/placeholder.jpg'" :alt="item.product?.name"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            <Link :href="`/wishlist/${item.id}`" method="delete" as="button"
              class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white shadow-md flex items-center justify-center text-red-400 hover:bg-red-50 transition-colors">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </Link>
          </div>
          <div class="p-4">
            <span class="text-xs font-medium text-primary bg-mint px-2 py-0.5 rounded-full">{{ item.product?.category?.name }}</span>
            <h3 class="mt-2 font-semibold text-charcoal text-sm line-clamp-2">{{ item.product?.name }}</h3>
            <div class="flex items-center justify-between mt-3">
              <span class="font-bold text-charcoal">৳{{ item.product?.sale_price || item.product?.price }}</span>
              <button @click="addToCart(item.product)" class="btn-primary text-xs py-1.5 px-3 rounded-lg">Add to Cart</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

defineProps({ wishlistItems: Array });

const addToCart = (product) => {
  router.post('/cart/add', { product_id: product.id, quantity: 1 }, { preserveScroll: true });
};
</script>
