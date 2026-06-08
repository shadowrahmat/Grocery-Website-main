<template>
  <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 relative overflow-hidden group">
    <!-- Top accent line -->
    <div class="absolute top-0 left-0 right-0 h-[2px] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity" :class="accentColor"></div>

    <div class="flex items-start justify-between mb-4">
      <!-- Icon -->
      <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" :class="iconBg">
        <svg class="w-5 h-5" :class="iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="iconPath"/>
        </svg>
      </div>

      <!-- Trend -->
      <span v-if="trend !== null && trend !== undefined"
        class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-1 rounded-full"
        :class="trend >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
      >
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
            :d="trend >= 0 ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7'"/>
        </svg>
        {{ Math.abs(trend) }}%
      </span>
    </div>

    <!-- Sparkline -->
    <div class="mb-3">
      <svg viewBox="0 0 80 24" class="w-20 h-6" :class="sparkColor" preserveAspectRatio="none">
        <polyline :points="sparkPoints" fill="none" stroke="currentColor" stroke-width="1.5"
          stroke-linecap="round" stroke-linejoin="round" opacity="0.6"/>
      </svg>
    </div>

    <div class="text-2xl font-bold text-slate-900 tracking-tight leading-none mb-1">{{ value }}</div>
    <div class="text-xs font-semibold text-stone-400 uppercase tracking-wide">{{ label }}</div>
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

const colorSchemes = {
  indigo:  { accent: 'bg-indigo-500',  bg: 'bg-indigo-50',  ic: 'text-indigo-600',  spark: 'text-indigo-400'  },
  amber:   { accent: 'bg-amber-500',   bg: 'bg-amber-50',   ic: 'text-amber-600',   spark: 'text-amber-400'   },
  emerald: { accent: 'bg-emerald-500', bg: 'bg-emerald-50', ic: 'text-emerald-600', spark: 'text-emerald-400' },
  sky:     { accent: 'bg-sky-500',     bg: 'bg-sky-50',     ic: 'text-sky-600',     spark: 'text-sky-400'     },
  violet:  { accent: 'bg-violet-500',  bg: 'bg-violet-50',  ic: 'text-violet-600',  spark: 'text-violet-400'  },
  rose:    { accent: 'bg-rose-500',    bg: 'bg-rose-50',    ic: 'text-rose-600',    spark: 'text-rose-400'    },
};

const scheme = computed(() => colorSchemes[props.color] || colorSchemes.indigo);
const accentColor = computed(() => scheme.value.accent);
const iconBg = computed(() => scheme.value.bg);
const iconColor = computed(() => scheme.value.ic);
const sparkColor = computed(() => scheme.value.spark);

const iconPaths = {
  orders:    'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
  pending:   'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
  completed: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
  revenue:   'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
  customers: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
  products:  'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
};

const iconPath = computed(() => iconPaths[props.icon] || iconPaths.orders);

// Fake sparklines per icon type — just decorative curves
const sparkData = {
  orders:    [18,14,16,10,12,8,6,10,4,8],
  pending:   [4,8,12,6,14,10,8,12,16,12],
  completed: [16,12,8,12,6,4,8,4,2,4],
  revenue:   [20,16,18,12,14,10,8,6,4,2],
  customers: [8,10,6,12,8,14,10,12,8,6],
  products:  [10,8,12,8,10,6,8,10,6,4],
};

const sparkPoints = computed(() => {
  const data = sparkData[props.icon] || sparkData.orders;
  const max = Math.max(...data);
  return data.map((v, i) => `${(i / (data.length - 1)) * 80},${24 - (v / max) * 20}`).join(' ');
});
</script>
