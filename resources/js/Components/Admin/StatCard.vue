<template>
  <div class="bg-white rounded-lg p-4 sm:p-5 border border-stone-200 shadow-sm hover:shadow-md transition-shadow duration-200 relative overflow-hidden">
    <!-- Colored top accent bar -->
    <div class="absolute top-0 left-0 right-0 h-0.5 rounded-t-2xl" :class="accentColor"></div>

    <div class="flex items-start justify-between mb-4">
      <!-- Icon box -->
      <div class="w-10 h-10 rounded-xl flex items-center justify-center" :class="iconBg">
        <svg class="w-5 h-5" :class="iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path v-if="icon === 'orders'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          <path v-else-if="icon === 'pending'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
          <path v-else-if="icon === 'completed'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          <path v-else-if="icon === 'revenue'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          <path v-else-if="icon === 'customers'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          <path v-else-if="icon === 'products'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
      </div>

      <!-- Trend badge -->
      <span v-if="trend !== null && trend !== undefined"
        class="text-xs font-semibold px-2 py-0.5 rounded-full"
        :class="trend >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'"
      >
        {{ trend >= 0 ? '↑' : '↓' }} {{ Math.abs(trend) }}%
      </span>
    </div>

    <div class="text-xl sm:text-2xl font-bold text-slate-900 font-heading tracking-tight break-words">{{ value }}</div>
    <div class="text-sm text-slate-500 mt-1 font-medium">{{ label }}</div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  value: [String, Number],
  label: String,
  icon: String,
  color: String,
  trend: Number,
});

const colorMap = {
  indigo:  { accent: 'bg-indigo-500',  iconBg: 'bg-indigo-50',  iconColor: 'text-indigo-500' },
  amber:   { accent: 'bg-amber-500',   iconBg: 'bg-amber-50',   iconColor: 'text-amber-500' },
  emerald: { accent: 'bg-emerald-500', iconBg: 'bg-emerald-50', iconColor: 'text-emerald-500' },
  sky:     { accent: 'bg-sky-500',     iconBg: 'bg-sky-50',     iconColor: 'text-sky-500' },
  violet:  { accent: 'bg-violet-500',  iconBg: 'bg-violet-50',  iconColor: 'text-violet-500' },
  rose:    { accent: 'bg-rose-500',    iconBg: 'bg-rose-50',    iconColor: 'text-rose-500' },
};

const scheme = computed(() => colorMap[props.color] || colorMap.indigo);
const accentColor = computed(() => scheme.value.accent);
const iconBg = computed(() => scheme.value.iconBg);
const iconColor = computed(() => scheme.value.iconColor);
</script>
