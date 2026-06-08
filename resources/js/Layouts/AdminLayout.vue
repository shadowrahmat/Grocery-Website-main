<template>
  <div class="flex h-screen overflow-hidden" style="background:#f0ede8">

    <!-- Mobile Overlay -->
    <Transition name="overlay">
      <div
        v-if="mobileSidebarOpen"
        class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-[2px] lg:hidden"
        @click="mobileSidebarOpen = false"
      />
    </Transition>

    <!-- Sidebar -->
    <AdminSidebar
      :collapsed="sidebarCollapsed"
      :mobile-open="mobileSidebarOpen"
      :pending-orders="pendingOrdersCount"
      @close="mobileSidebarOpen = false"
    />

    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

      <!-- Header -->
      <header class="h-14 bg-white border-b border-stone-200 flex items-center justify-between px-4 sm:px-5 shrink-0 z-30 relative">
        <div class="flex items-center gap-2">
          <!-- Mobile toggle -->
          <button @click="mobileSidebarOpen = true"
            class="lg:hidden w-8 h-8 rounded-lg flex items-center justify-center text-stone-500 hover:bg-stone-100 transition-colors">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
          <!-- Desktop collapse toggle -->
          <button @click="toggleSidebar"
            class="hidden lg:flex w-8 h-8 rounded-lg items-center justify-center text-stone-400 hover:text-slate-600 hover:bg-stone-100 transition-colors">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8"/>
            </svg>
          </button>
          <!-- Breadcrumb -->
          <div class="hidden sm:flex items-center gap-1.5 text-sm">
            <span class="text-stone-400 font-medium">Admin</span>
            <svg class="w-2.5 h-2.5 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="font-semibold text-slate-800">{{ title || 'Dashboard' }}</span>
          </div>
        </div>

        <div class="flex items-center gap-1">
          <!-- Search trigger -->
          <button @click="openSearch"
            class="hidden sm:flex items-center gap-2 h-8 px-3 rounded-xl bg-stone-100 hover:bg-stone-200 transition-colors text-stone-500 text-xs font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <span>Search...</span>
            <span class="hidden lg:flex items-center gap-0.5 ml-1">
              <kbd class="bg-white border border-stone-200 rounded-md px-1 py-px text-[10px] font-mono text-stone-400">⌘K</kbd>
            </span>
          </button>

          <!-- Notifications -->
          <div class="relative" ref="notifRef">
            <button @click="notifOpen = !notifOpen"
              class="relative w-8 h-8 rounded-xl flex items-center justify-center text-stone-500 hover:bg-stone-100 hover:text-slate-700 transition-colors">
              <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
              </svg>
              <span v-if="totalAlerts > 0" class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-[1.5px] ring-white"></span>
            </button>

            <Transition name="dropdown">
              <div v-if="notifOpen" class="absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-xl border border-stone-200 z-50 overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-stone-100">
                  <h3 class="text-sm font-semibold text-slate-800">Notifications</h3>
                  <span v-if="totalAlerts > 0" class="text-xs bg-rose-50 text-rose-600 font-bold px-2 py-0.5 rounded-full">{{ totalAlerts }}</span>
                </div>
                <div v-if="totalAlerts === 0" class="py-10 text-center">
                  <div class="w-10 h-10 bg-stone-100 rounded-2xl mx-auto flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                  </div>
                  <p class="text-sm font-semibold text-slate-700">All caught up!</p>
                  <p class="text-xs text-stone-400 mt-0.5">No new notifications</p>
                </div>
                <div v-else class="divide-y divide-stone-50">
                  <a v-if="pendingOrdersCount > 0" href="/admin/orders?status=pending" @click="notifOpen = false"
                    class="flex items-start gap-3 px-4 py-3.5 hover:bg-stone-50 transition-colors">
                    <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center shrink-0 mt-0.5">
                      <svg class="w-4.5 h-4.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                      </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                      <p class="text-sm font-semibold text-slate-800">{{ pendingOrdersCount }} pending order{{ pendingOrdersCount > 1 ? 's' : '' }}</p>
                      <p class="text-xs text-stone-400 mt-0.5">Require your attention</p>
                    </div>
                    <svg class="w-4 h-4 text-stone-300 mt-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                  </a>
                </div>
              </div>
            </Transition>
          </div>

          <div class="hidden sm:block w-px h-5 bg-stone-200 mx-1"></div>

          <!-- User menu -->
          <div class="relative" ref="userRef">
            <button @click="userMenuOpen = !userMenuOpen"
              class="flex items-center gap-2 px-2 py-1.5 rounded-xl hover:bg-stone-100 transition-colors">
              <img
                :src="userAvatar"
                class="w-7 h-7 rounded-full object-cover ring-2 ring-stone-200 shrink-0"
                :alt="userName"
              />
              <div class="hidden sm:block text-left">
                <p class="text-xs font-semibold text-slate-700 leading-tight max-w-[88px] truncate">{{ userName }}</p>
                <p class="text-[10px] text-stone-400 leading-tight">Admin</p>
              </div>
              <svg class="hidden sm:block w-3 h-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <Transition name="dropdown">
              <div v-if="userMenuOpen" class="absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-xl border border-stone-200 z-50 overflow-hidden py-1">
                <div class="px-4 py-3 border-b border-stone-100 mb-1">
                  <p class="text-sm font-semibold text-slate-800 truncate">{{ userName }}</p>
                  <p class="text-xs text-stone-400 truncate mt-0.5">{{ userEmail }}</p>
                </div>
                <a href="/" target="_blank" @click="userMenuOpen = false"
                  class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-stone-50 transition-colors">
                  <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                  </svg>
                  View Website
                </a>
                <div class="border-t border-stone-100 my-1"></div>
                <Link href="/logout" method="post" as="button"
                  class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                  </svg>
                  Sign Out
                </Link>
              </div>
            </Transition>
          </div>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 overflow-y-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-5 py-5 sm:py-6">
          <slot />
        </div>
      </main>
    </div>

    <!-- Search Modal -->
    <Teleport to="body">
      <Transition name="search-modal">
        <div v-if="searchOpen" class="fixed inset-0 z-50 flex items-start justify-center pt-[12vh] px-4">
          <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="searchOpen = false"></div>
          <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden border border-stone-200" @click.stop>
            <div class="flex items-center gap-3 px-4 py-3.5 border-b border-stone-100">
              <svg class="w-4 h-4 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input
                ref="searchInput"
                v-model="searchQuery"
                type="text"
                placeholder="Search products, orders, pages..."
                class="flex-1 text-sm text-slate-800 placeholder-stone-400 outline-none bg-transparent"
                @keydown.escape="searchOpen = false"
              />
              <kbd class="text-xs bg-stone-100 border border-stone-200 rounded-lg px-1.5 py-1 text-stone-400 font-mono shrink-0">ESC</kbd>
            </div>
            <div class="p-3">
              <p class="text-[10px] font-bold text-stone-400 uppercase tracking-widest px-2 mb-2">Quick Access</p>
              <div class="space-y-0.5">
                <a v-for="item in quickLinks" :key="item.href" :href="item.href" @click="searchOpen = false"
                  class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-stone-100 transition-colors group">
                  <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0" :class="item.bg">
                    <svg class="w-4 h-4" :class="item.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="item.icon"/>
                    </svg>
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-700 group-hover:text-slate-900">{{ item.label }}</p>
                    <p class="text-xs text-stone-400">{{ item.description }}</p>
                  </div>
                  <svg class="w-4 h-4 text-stone-300 ml-auto shrink-0 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AdminSidebar from '@/Components/Admin/AdminSidebar.vue';

defineProps({ title: String });

const page = usePage();

const sidebarCollapsed = ref(localStorage.getItem('admin-sidebar-collapsed') === 'true');
const mobileSidebarOpen = ref(false);
const notifOpen = ref(false);
const userMenuOpen = ref(false);
const searchOpen = ref(false);
const searchQuery = ref('');
const searchInput = ref(null);
const notifRef = ref(null);
const userRef = ref(null);

const userName = computed(() => page.props.auth?.user?.name || 'Admin');
const userEmail = computed(() => page.props.auth?.user?.email || '');
const userAvatar = computed(() => {
  const u = page.props.auth?.user;
  return u?.avatar_url || `https://ui-avatars.com/api/?name=${encodeURIComponent(u?.name || 'A')}&background=16a34a&color=fff&size=64`;
});

const pendingOrdersCount = computed(() => page.props.admin_alerts?.pending_orders || 0);
const totalAlerts = computed(() => {
  const a = page.props.admin_alerts || {};
  return (a.pending_orders || 0) + (a.unread_messages || 0) + (a.pending_inquiries || 0);
});

function toggleSidebar() {
  sidebarCollapsed.value = !sidebarCollapsed.value;
  localStorage.setItem('admin-sidebar-collapsed', String(sidebarCollapsed.value));
}

async function openSearch() {
  searchOpen.value = true;
  await nextTick();
  searchInput.value?.focus();
}

const quickLinks = [
  { href: '/admin/products/create', label: 'Add New Product', description: 'Create a new product listing', bg: 'bg-emerald-100', color: 'text-emerald-600', icon: 'M12 4v16m8-8H4' },
  { href: '/admin/orders', label: 'View All Orders', description: 'Manage customer orders', bg: 'bg-blue-100', color: 'text-blue-600', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
  { href: '/admin/media', label: 'Media Library', description: 'Upload and manage files', bg: 'bg-violet-100', color: 'text-violet-600', icon: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z' },
  { href: '/admin/categories', label: 'Manage Categories', description: 'Organise your product tree', bg: 'bg-amber-100', color: 'text-amber-600', icon: 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10' },
];

function handleKeyboard(e) {
  if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
    e.preventDefault();
    openSearch();
  }
}

function handleClickOutside(e) {
  if (notifRef.value && !notifRef.value.contains(e.target)) notifOpen.value = false;
  if (userRef.value && !userRef.value.contains(e.target)) userMenuOpen.value = false;
}

onMounted(() => {
  document.addEventListener('keydown', handleKeyboard);
  document.addEventListener('click', handleClickOutside);
});
onUnmounted(() => {
  document.removeEventListener('keydown', handleKeyboard);
  document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.overlay-enter-active, .overlay-leave-active { transition: opacity 0.2s ease; }
.overlay-enter-from, .overlay-leave-to { opacity: 0; }

.dropdown-enter-active, .dropdown-leave-active { transition: all 0.15s ease; }
.dropdown-enter-from, .dropdown-leave-to { opacity: 0; transform: translateY(-6px) scale(0.97); }

.search-modal-enter-active { transition: all 0.2s ease; }
.search-modal-leave-active { transition: all 0.15s ease; }
.search-modal-enter-from, .search-modal-leave-to { opacity: 0; }
.search-modal-enter-from :deep(.relative) { transform: scale(0.96) translateY(-12px); }
.search-modal-leave-to :deep(.relative) { transform: scale(0.96) translateY(-12px); }
</style>
