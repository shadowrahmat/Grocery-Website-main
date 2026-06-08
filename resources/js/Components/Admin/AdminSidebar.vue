<template>
  <Transition name="fade">
    <div v-if="open" class="fixed inset-0 bg-slate-950/50 z-40 lg:hidden backdrop-blur-sm" @click="$emit('close')" />
  </Transition>

  <aside
    class="fixed lg:sticky lg:top-0 inset-y-0 left-0 z-50 w-72 h-screen flex flex-col border-r border-stone-200 bg-white transition-transform duration-300"
    :class="open ? 'translate-x-0 shadow-xl shadow-slate-900/10' : 'max-lg:-translate-x-full'"
  >
    <!-- Logo -->
    <div class="flex items-center justify-between px-5 h-16 border-b border-stone-100 shrink-0">
      <img src="/logo/logo.svg" alt="GroceryStore" class="h-8 w-auto" />
      <button
        @click="$emit('close')"
        class="lg:hidden w-8 h-8 rounded-lg hover:bg-stone-100 flex items-center justify-center text-stone-400 hover:text-stone-700 transition-colors"
        aria-label="Close menu"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Nav -->
    <nav class="flex-1 overflow-y-auto px-3 py-5">
      <SidebarItem href="/admin" icon="dashboard" label="Dashboard" exact />

      <div class="mt-6 mb-2 px-2">
        <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Catalog</span>
      </div>
      <SidebarItem href="/admin/products" icon="products" label="Products" />
      <SidebarItem href="/admin/categories" icon="categories" label="Categories" />
      <SidebarItem href="/admin/media" icon="media" label="Media Library" />

      <div class="mt-6 mb-2 px-2">
        <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Sales</span>
      </div>
      <SidebarItem href="/admin/orders" icon="orders" label="Orders" />
      <SidebarItem href="/admin/payments" icon="payments" label="Payments" />
    </nav>

    <!-- User Footer -->
    <div class="p-4 border-t border-stone-100 shrink-0">
      <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-stone-50 border border-stone-200">
        <img
          :src="$page.props.auth.user?.avatar_url || `https://ui-avatars.com/api/?name=${encodeURIComponent($page.props.auth.user?.name || 'A')}&background=16a34a&color=fff&size=64`"
          class="w-8 h-8 rounded-full object-cover shrink-0"
          :alt="$page.props.auth.user?.name"
        />
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-slate-800 truncate leading-tight">{{ $page.props.auth.user?.name }}</p>
          <p class="text-xs text-stone-400 leading-tight">Administrator</p>
        </div>
        <Link href="/" class="text-stone-400 hover:text-emerald-600 transition-colors p-0.5" title="View Site">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
          </svg>
        </Link>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import SidebarItem from './SidebarItem.vue';

defineProps({ open: Boolean });
defineEmits(['close']);

const $page = usePage();
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
