<template>
  <div class="h-screen overflow-hidden bg-stone-50 flex text-slate-900">
    <AdminSidebar :open="sidebarOpen" @close="sidebarOpen = false" />

    <div class="flex-1 flex flex-col min-w-0">
      <!-- Header -->
      <header class="h-16 bg-white border-b border-stone-200 px-4 sm:px-6 flex items-center justify-between shrink-0 z-30 sticky top-0">
        <div class="flex items-center gap-3">
          <button
            @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden w-9 h-9 rounded-xl border border-stone-200 hover:bg-stone-50 transition-colors flex items-center justify-center"
            aria-label="Open navigation"
          >
            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
          <nav class="flex items-center gap-1.5 text-sm">
            <span class="text-stone-400 hidden sm:block">Admin</span>
            <svg class="w-3 h-3 text-stone-300 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="font-semibold text-slate-800">{{ title || 'Dashboard' }}</span>
          </nav>
        </div>

        <div class="flex items-center gap-1 sm:gap-2">
          <!-- Notifications -->
          <button class="relative w-9 h-9 rounded-xl hover:bg-stone-100 transition-colors flex items-center justify-center" aria-label="Notifications">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span v-if="totalAlerts > 0" class="absolute top-2 right-2 w-1.5 h-1.5 bg-rose-500 rounded-full ring-2 ring-white"></span>
          </button>

          <div class="hidden sm:block w-px h-5 bg-stone-200 mx-0.5"></div>

          <!-- View Site -->
          <Link href="/" target="_blank" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-sm font-medium text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            View Site
          </Link>

          <!-- Avatar -->
          <div class="flex items-center gap-2.5 pl-1">
            <img
              :src="$page.props.auth.user?.avatar_url || `https://ui-avatars.com/api/?name=${encodeURIComponent($page.props.auth.user?.name || 'A')}&background=16a34a&color=fff&size=64`"
              class="w-8 h-8 rounded-full object-cover ring-2 ring-stone-200"
              :alt="$page.props.auth.user?.name"
            />
            <div class="hidden sm:block">
              <p class="text-sm font-semibold text-slate-800 leading-tight">{{ $page.props.auth.user?.name }}</p>
              <p class="text-xs text-stone-400 leading-tight">Admin</p>
            </div>
          </div>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 overflow-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AdminSidebar from '@/Components/Admin/AdminSidebar.vue';

defineProps({ title: String });
const sidebarOpen = ref(false);
const page = usePage();
const totalAlerts = computed(() => {
  const alerts = page.props.admin_alerts || {};
  return (alerts.pending_orders || 0) + (alerts.unread_messages || 0) + (alerts.pending_inquiries || 0);
});
</script>
