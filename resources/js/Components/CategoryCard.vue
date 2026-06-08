<template>
  <Link :href="`/shop?category=${category.slug}`" class="group">
    <div class="card p-5 text-center hover:border-primary/30 hover:bg-mint/20 cursor-pointer">
      <!-- Image/Icon -->
      <div class="w-16 h-16 rounded-2xl mx-auto mb-3 flex items-center justify-center transition-all duration-300 group-hover:scale-110"
        :style="{ background: bgGradient }"
      >
        <span v-if="category.icon" class="text-3xl">{{ category.icon }}</span>
        <img v-else-if="category.image_url" :src="category.image_url" :alt="category.name" class="w-12 h-12 object-cover rounded-xl" />
        <svg v-else class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
          <path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7z"/>
        </svg>
      </div>
      <h3 class="font-heading font-semibold text-charcoal text-sm leading-snug group-hover:text-primary transition-colors">
        {{ category.name }}
      </h3>
      <p v-if="category.products_count !== undefined" class="text-xs text-muted mt-1">{{ category.products_count }} items</p>
    </div>
  </Link>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({ category: Object });

const gradients = [
  'linear-gradient(135deg, #2E9D63, #1B5E3B)',
  'linear-gradient(135deg, #F29F3B, #E8862A)',
  'linear-gradient(135deg, #3B82F6, #1D4ED8)',
  'linear-gradient(135deg, #EC4899, #BE185D)',
  'linear-gradient(135deg, #8B5CF6, #6D28D9)',
  'linear-gradient(135deg, #14B8A6, #0F766E)',
];

const bgGradient = computed(() => {
  const index = props.category.id % gradients.length;
  return gradients[index];
});
</script>
