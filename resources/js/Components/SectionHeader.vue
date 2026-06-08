<template>
  <div :class="['text-center', $attrs.class]">
    <span v-if="label" class="inline-block text-sm font-semibold text-primary bg-mint px-4 py-1.5 rounded-full mb-3 border border-primary/20">
      {{ label }}
    </span>
    <h2 class="text-3xl lg:text-4xl font-display font-bold text-charcoal mb-3">{{ title }}</h2>
    <p v-if="description" class="text-muted text-lg max-w-2xl mx-auto leading-relaxed">{{ description }}</p>
  </div>
</template>

<script setup>
defineProps({ label: String, title: String, description: String });
</script>
