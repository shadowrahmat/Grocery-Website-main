<template>
  <Link
    :href="href"
    class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200"
    :class="isActive
      ? 'text-primary bg-mint font-semibold'
      : 'text-charcoal hover:text-primary hover:bg-mint/50'"
  >
    <slot />
  </Link>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({ href: String });
const page = usePage();
const isActive = computed(() => page.url === props.href || (props.href !== '/' && page.url.startsWith(props.href)));
</script>
