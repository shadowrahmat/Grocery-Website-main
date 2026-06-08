<template>
  <div class="card p-6 hover:-translate-y-1">
    <!-- Stars -->
    <div class="flex gap-1 mb-4">
      <svg v-for="i in 5" :key="i" class="w-4 h-4" :class="i <= review.rating ? 'text-orange' : 'text-gray-200'" fill="currentColor" viewBox="0 0 24 24">
        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
      </svg>
    </div>

    <!-- Title -->
    <h4 v-if="review.title" class="font-heading font-semibold text-charcoal mb-2">{{ review.title }}</h4>

    <!-- Body -->
    <p class="text-muted text-sm leading-relaxed mb-5">{{ review.body || 'Great product, highly recommended!' }}</p>

    <!-- User -->
    <div class="flex items-center gap-3">
      <img :src="review.user?.avatar_url || `https://ui-avatars.com/api/?name=${encodeURIComponent(review.user?.name || 'Customer')}&color=2E9D63&background=DFF5E8`"
        class="w-10 h-10 rounded-full"
        :alt="review.user?.name"
      />
      <div>
        <p class="font-semibold text-charcoal text-sm">{{ review.user?.name || 'Happy Customer' }}</p>
        <p class="text-xs text-muted">Verified Buyer</p>
      </div>
      <svg class="w-8 h-8 text-primary/20 ml-auto" fill="currentColor" viewBox="0 0 24 24">
        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
      </svg>
    </div>
  </div>
</template>

<script setup>
defineProps({ review: Object });
</script>

<style scoped>
.text-orange { color: var(--color-orange); }
</style>
