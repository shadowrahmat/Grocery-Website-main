<template>
  <nav
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
    :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm border-b border-border' : 'bg-transparent'"
  >
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 lg:h-20">
        <!-- Logo -->
        <Link href="/" class="flex items-center gap-2 group">
          <div class="w-9 h-9 rounded-xl gradient-primary flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow">
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
              <path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/>
            </svg>
          </div>
          <div class="hidden sm:block">
            <span class="text-lg font-bold font-heading text-charcoal group-hover:text-primary transition-colors">
              Grocery<span class="text-primary">Shop</span>
            </span>
          </div>
        </Link>

        <!-- Desktop Nav Links -->
        <div class="hidden lg:flex items-center gap-1">
          <NavLink href="/">Home</NavLink>
          <NavLink href="/shop">Shop</NavLink>
          <NavLink href="/about">About</NavLink>
          <NavLink href="/bulk-order">Bulk Order</NavLink>
          <NavLink href="/contact">Contact</NavLink>
        </div>

        <!-- Search Bar (Desktop) -->
        <div class="hidden md:flex items-center relative">
          <input
            v-model="searchQuery"
            @keyup.enter="doSearch"
            type="text"
            placeholder="Search groceries..."
            class="w-64 pl-4 pr-10 py-2.5 rounded-xl border border-border bg-light-bg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
          />
          <button @click="doSearch" class="absolute right-3 text-muted hover:text-primary transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </button>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2 lg:gap-3">
          <!-- Search (Mobile) -->
          <button class="md:hidden p-2 rounded-xl hover:bg-mint transition-colors text-charcoal">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </button>

          <!-- Wishlist -->
          <Link v-if="$page.props.auth.user" href="/wishlist" class="relative p-2 rounded-xl hover:bg-mint transition-colors text-charcoal group">
            <svg class="w-5 h-5 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <span v-if="$page.props.wishlist_count > 0" class="absolute -top-1 -right-1 w-4 h-4 bg-orange text-white text-xs rounded-full flex items-center justify-center font-bold">
              {{ $page.props.wishlist_count }}
            </span>
          </Link>

          <!-- Cart -->
          <button @click="cartStore.toggleDrawer()" class="relative p-2 rounded-xl hover:bg-mint transition-colors text-charcoal group">
            <svg class="w-5 h-5 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span v-if="$page.props.cart_count > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-primary text-white text-xs rounded-full flex items-center justify-center font-bold">
              {{ $page.props.cart_count }}
            </span>
          </button>

          <!-- User -->
          <div class="relative" v-if="$page.props.auth.user">
            <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-2 p-1 rounded-xl hover:bg-mint transition-colors">
              <img :src="$page.props.auth.user.avatar_url" class="w-8 h-8 rounded-full border-2 border-mint" :alt="$page.props.auth.user.name">
              <span class="hidden sm:block text-sm font-medium text-charcoal">{{ $page.props.auth.user.name.split(' ')[0] }}</span>
            </button>
            <Transition name="dropdown">
              <div v-if="userMenuOpen" class="absolute right-0 top-full mt-2 w-48 bg-white rounded-2xl shadow-card-hover border border-border py-2 z-50">
                <Link href="/account" class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                  My Account
                </Link>
                <Link href="/account/orders" class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                  My Orders
                </Link>
                <Link href="/wishlist" class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                  Wishlist
                </Link>
                <div v-if="$page.props.auth.user?.role === 'admin'" class="border-t border-border mt-1 pt-1">
                  <Link href="/admin" class="flex items-center gap-3 px-4 py-2.5 text-sm text-primary font-medium hover:bg-mint transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Admin Panel
                  </Link>
                </div>
                <div class="border-t border-border mt-1 pt-1">
                  <Link href="/logout" method="post" as="button" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-error hover:bg-red-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                  </Link>
                </div>
              </div>
            </Transition>
          </div>
          <div v-else class="flex items-center gap-2">
            <Link href="/login" class="hidden sm:inline-flex btn-outline text-sm py-2 px-4">Login</Link>
            <Link href="/register" class="btn-primary text-sm py-2 px-4">Sign Up</Link>
          </div>
        </div>
      </div>
    </div>
  </nav>
  <!-- Spacer for fixed nav -->
  <div class="h-16 lg:h-20"></div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cartStore';
import NavLink from '@/Components/NavLink.vue';

const cartStore = useCartStore();
const scrolled = ref(false);
const searchQuery = ref('');
const userMenuOpen = ref(false);

const handleScroll = () => { scrolled.value = window.scrollY > 20; };

const doSearch = () => {
  if (searchQuery.value.trim()) {
    router.get('/shop', { search: searchQuery.value });
  }
};

const closeUserMenu = (e) => {
  if (!e.target.closest('.relative')) userMenuOpen.value = false;
};

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
  document.addEventListener('click', closeUserMenu);
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
  document.removeEventListener('click', closeUserMenu);
});
</script>

<style scoped>
.dropdown-enter-active, .dropdown-leave-active { transition: all 0.15s ease; }
.dropdown-enter-from, .dropdown-leave-to { opacity: 0; transform: translateY(-8px) scale(0.95); }

.text-error { color: var(--color-error); }
.text-orange { color: var(--color-orange); }
</style>
