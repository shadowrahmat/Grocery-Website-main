<template>
  <Link :href="href" class="flex flex-col items-center justify-center gap-1 px-2 py-1 group">
    <svg class="w-5 h-5 transition-colors" :class="isActive ? 'text-primary' : 'text-muted group-hover:text-primary'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <!-- Home -->
      <path v-if="icon === 'home'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
      <!-- Shop -->
      <path v-if="icon === 'shop'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
      <!-- Heart -->
      <path v-if="icon === 'heart'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
      <!-- User -->
      <path v-if="icon === 'user'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
    </svg>
    <span class="text-xs font-medium transition-colors" :class="isActive ? 'text-primary' : 'text-muted group-hover:text-primary'">{{ label }}</span>
  </Link>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({ href: String, icon: String, label: String });
const page = usePage();
const isActive = computed(() => page.url === props.href || (props.href !== '/' && page.url.startsWith(props.href)));
</script>
