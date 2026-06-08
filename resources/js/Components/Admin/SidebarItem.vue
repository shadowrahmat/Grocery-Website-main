<template>
  <div class="relative group/item">
    <Link
      :href="href"
      class="flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 relative"
      :class="isActive
        ? 'bg-emerald-600 text-white shadow-sm shadow-emerald-500/20'
        : 'text-slate-600 hover:bg-stone-100 hover:text-slate-900'"
    >
      <!-- Icon -->
      <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path v-if="icon === 'dashboard'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
          d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
        <path v-else-if="icon === 'products'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        <path v-else-if="icon === 'categories'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
          d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        <path v-else-if="icon === 'orders'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        <path v-else-if="icon === 'payments'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
          d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
        <path v-else-if="icon === 'media'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        <path v-else-if="icon === 'customers'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
      </svg>

      <!-- Label (hidden when sidebar collapsed on desktop) -->
      <span
        class="flex-1 truncate transition-all duration-200"
        :class="collapsed ? 'lg:hidden' : ''"
      >{{ label }}</span>

      <!-- Badge -->
      <span
        v-if="badge && badge > 0"
        class="text-[10px] font-bold px-1.5 py-0.5 rounded-full shrink-0 transition-all duration-200"
        :class="[
          collapsed ? 'lg:hidden' : '',
          isActive ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700',
        ]"
      >{{ badge > 99 ? '99+' : badge }}</span>

      <!-- Dot badge when collapsed + has badge -->
      <span
        v-if="badge && badge > 0 && collapsed"
        class="hidden lg:block absolute top-2 right-2 w-2 h-2 rounded-full shrink-0"
        :class="isActive ? 'bg-white/70' : 'bg-amber-400'"
      ></span>
    </Link>

    <!-- Tooltip (desktop collapsed only) -->
    <div
      v-if="collapsed"
      class="hidden lg:block absolute left-full top-1/2 -translate-y-1/2 ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 group-hover/item:opacity-100 transition-opacity pointer-events-none z-50 shadow-lg"
    >
      {{ label }}
      <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-slate-900"></div>
    </div>
  </div>
</template>

<script setup>
import { computed, inject } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
  href: String,
  icon: String,
  label: String,
  exact: Boolean,
  badge: Number,
});

const page = usePage();
const collapsed = inject('sidebarCollapsed', false);

const isActive = computed(() =>
  props.exact ? page.url === props.href : page.url.startsWith(props.href)
);
</script>
