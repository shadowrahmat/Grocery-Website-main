<template>
  <div class="card group cursor-pointer" @click="goToProduct">
    <!-- Image -->
    <div class="relative overflow-hidden bg-mint/30 aspect-square">
      <img
        :src="product.featured_image_url || '/images/placeholder.jpg'"
        :alt="product.name"
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        loading="lazy"
      />

      <!-- Badges -->
      <div class="absolute top-3 left-3 flex flex-col gap-1.5">
        <span v-if="product.is_new" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-primary text-white shadow-sm">NEW</span>
        <span v-if="product.discount_percent > 0" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-orange text-white shadow-sm">-{{ product.discount_percent }}%</span>
        <span v-if="product.is_bestseller" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-charcoal text-white shadow-sm">Popular</span>
      </div>

      <!-- Wishlist button -->
      <button
        v-if="$page.props.auth.user"
        @click.stop="toggleWishlist"
        class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white shadow-md flex items-center justify-center transition-all duration-200 hover:scale-110"
        :class="isWishlisted ? 'text-red-500' : 'text-gray-400 hover:text-red-500'"
      >
        <svg class="w-4 h-4" :fill="isWishlisted ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
      </button>

      <!-- Quick add overlay -->
      <div class="absolute inset-x-0 bottom-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
        <button
          @click.stop="addToCart"
          :disabled="adding || product.stock === 0"
          class="w-full btn-primary text-sm py-2.5 rounded-xl disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="adding" class="flex items-center justify-center gap-2">
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            Adding...
          </span>
          <span v-else-if="product.stock === 0">Out of Stock</span>
          <span v-else>Add to Cart</span>
        </button>
      </div>
    </div>

    <!-- Content -->
    <div class="p-4">
      <!-- Category -->
      <span class="text-xs font-medium text-primary bg-mint px-2 py-0.5 rounded-full">{{ product.category?.name }}</span>

      <!-- Name -->
      <h3 class="mt-2 font-semibold text-charcoal text-sm leading-snug line-clamp-2 group-hover:text-primary transition-colors">
        {{ product.name }}
      </h3>

      <!-- Weight -->
      <p v-if="product.weight" class="text-xs text-muted mt-0.5">{{ product.weight }} · {{ product.unit }}</p>

      <!-- Rating -->
      <div v-if="product.rating > 0" class="flex items-center gap-1 mt-2">
        <div class="flex">
          <svg v-for="i in 5" :key="i" class="w-3 h-3" :class="i <= Math.round(product.rating) ? 'text-orange' : 'text-gray-200'" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
          </svg>
        </div>
        <span class="text-xs text-muted">({{ product.review_count }})</span>
      </div>

      <!-- Price -->
      <div class="flex items-center justify-between mt-3">
        <div class="flex items-center gap-2">
          <span class="text-lg font-bold text-charcoal">৳{{ product.sale_price || product.price }}</span>
          <span v-if="product.sale_price" class="text-sm text-muted line-through">৳{{ product.price }}</span>
        </div>
        <!-- Stock indicator -->
        <span v-if="product.stock <= 5 && product.stock > 0" class="text-xs text-orange font-medium">Only {{ product.stock }} left!</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const props = defineProps({
  product: { type: Object, required: true },
  wishlisted: { type: Boolean, default: false },
});

const page = usePage();
const adding = ref(false);
const isWishlisted = ref(props.wishlisted);

const goToProduct = () => {
  router.get(`/shop/${props.product.slug}`);
};

const addToCart = async () => {
  adding.value = true;
  router.post('/cart/add', { product_id: props.product.id, quantity: 1 }, {
    onFinish: () => { adding.value = false; },
    preserveScroll: true,
  });
};

const toggleWishlist = () => {
  router.post('/wishlist/toggle', { product_id: props.product.id }, {
    preserveScroll: true,
    onSuccess: () => { isWishlisted.value = !isWishlisted.value; },
  });
};
</script>
