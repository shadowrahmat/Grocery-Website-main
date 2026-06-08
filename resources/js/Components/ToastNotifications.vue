<template>
  <div class="fixed top-4 right-4 z-[100] flex flex-col gap-3 max-w-sm w-full pointer-events-none">
    <TransitionGroup name="toast">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="pointer-events-auto flex items-start gap-3 p-4 rounded-2xl shadow-card-hover bg-white border"
        :class="{
          'border-l-4 border-l-primary': toast.type === 'success',
          'border-l-4 border-l-red-500': toast.type === 'error',
          'border-l-4 border-l-blue-500': toast.type === 'info',
        }"
      >
        <!-- Icon -->
        <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
          :class="{
            'bg-mint text-primary': toast.type === 'success',
            'bg-red-50 text-red-500': toast.type === 'error',
            'bg-blue-50 text-blue-500': toast.type === 'info',
          }"
        >
          <svg v-if="toast.type === 'success'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          <svg v-else-if="toast.type === 'error'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>

        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-charcoal">{{ toast.message }}</p>
        </div>

        <button @click="dismiss(toast.id)" class="text-muted hover:text-charcoal transition-colors shrink-0">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </TransitionGroup>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const toasts = ref([]);
let counter = 0;

const addToast = (message, type = 'success') => {
  const id = ++counter;
  toasts.value.push({ id, message, type });
  setTimeout(() => dismiss(id), 4000);
};

const dismiss = (id) => {
  toasts.value = toasts.value.filter(t => t.id !== id);
};

watch(() => page.props.flash, (flash) => {
  if (flash?.success) addToast(flash.success, 'success');
  if (flash?.error) addToast(flash.error, 'error');
  if (flash?.info) addToast(flash.info, 'info');
}, { deep: true });

onMounted(() => {
  const flash = page.props.flash;
  if (flash?.success) addToast(flash.success, 'success');
  if (flash?.error) addToast(flash.error, 'error');
  if (flash?.info) addToast(flash.info, 'info');
});
</script>

<style scoped>
.toast-enter-active, .toast-leave-active { transition: all 0.35s cubic-bezier(0.4,0,0.2,1); }
.toast-enter-from { opacity: 0; transform: translateX(100%) scale(0.9); }
.toast-leave-to { opacity: 0; transform: translateX(100%) scale(0.9); }
.toast-move { transition: transform 0.35s cubic-bezier(0.4,0,0.2,1); }
</style>
