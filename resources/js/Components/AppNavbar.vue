<template>
  <div ref="navContainerRef" class="fixed top-0 left-0 right-0 z-50">

    <!-- Announcement Bar -->
    <div v-if="showAnnouncement" class="relative bg-primary text-white text-sm py-2 px-4 text-center">
      <div class="max-w-7xl mx-auto flex items-center justify-center gap-x-3">
        <p class="font-medium leading-snug">
          🚚 Free delivery on orders above ৳500
          <span class="hidden sm:inline">
            &nbsp;·&nbsp; Use code
            <span class="font-bold bg-white/25 px-1.5 py-0.5 rounded text-xs mx-1">FRESH10</span>
            for 10% off your first order
          </span>
        </p>
        <Link href="/shop"
          class="hidden sm:inline-flex items-center gap-1 text-xs font-bold bg-white/20 hover:bg-white/30 px-3 py-1 rounded-full transition-colors shrink-0">
          Shop Now →
        </Link>
      </div>
      <button @click="dismissAnnouncement"
        class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 text-white/60 hover:text-white transition-colors p-1">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Floating Nav Card -->
    <div class="px-3 sm:px-5 lg:px-8 pt-2.5 pb-2">
      <nav class="max-w-7xl mx-auto rounded-2xl transition-all duration-500"
        :class="scrolled
          ? 'backdrop-blur-2xl shadow-[0_8px_40px_rgba(0,0,0,0.13)]'
          : 'backdrop-blur-xl shadow-[0_4px_24px_rgba(0,0,0,0.07)]'"
        :style="scrolled
          ? 'background: rgba(255,255,255,0.90); border: 1px solid rgba(255,255,255,0.55); box-shadow: 0 8px 40px rgba(0,0,0,0.12), inset 0 1px 0 rgba(255,255,255,0.95)'
          : 'background: rgba(255,255,255,0.75); border: 1px solid rgba(255,255,255,0.35); box-shadow: 0 4px 24px rgba(0,0,0,0.07), inset 0 1px 0 rgba(255,255,255,0.85)'">

        <div class="flex items-center gap-3 px-4 lg:px-5 h-[60px]">

          <!-- Logo -->
          <Link href="/" class="flex items-center shrink-0 mr-1">
            <img src="/logo/logo.svg" alt="FreshMart" class="h-8 w-auto logo-animated"/>
          </Link>

          <!-- Search bar (md+) with live dropdown -->
          <div class="flex-1 relative hidden md:block max-w-sm xl:max-w-md" ref="searchWrap">
            <div class="relative">
              <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input
                v-model="searchQuery"
                @input="onSearchInput"
                @keyup.enter="goToShop"
                @focus="searchFocused = true"
                type="text"
                placeholder="Search fresh products..."
                class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-border bg-[#f8fdf9] text-sm placeholder-muted focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40 transition-all"
              />
              <button v-if="searchQuery" @click="clearSearch"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-muted hover:text-charcoal transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>

            <!-- Search Dropdown -->
            <Transition name="search-drop">
              <div v-if="searchFocused && (searchResults.length || searchLoading || (searchQuery.length >= 2 && !searchLoading))"
                class="absolute top-full left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-[0_12px_40px_rgba(0,0,0,0.12)] border border-border overflow-hidden z-50">

                <!-- Loading -->
                <div v-if="searchLoading" class="flex items-center gap-3 px-4 py-3 text-sm text-muted">
                  <svg class="w-4 h-4 animate-spin text-primary" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                  </svg>
                  Searching...
                </div>

                <!-- Results -->
                <template v-else-if="searchResults.length">
                  <Link v-for="item in searchResults" :key="item.id"
                    :href="`/shop/${item.slug}`"
                    @click="clearSearch"
                    class="flex items-center gap-3 px-4 py-2.5 hover:bg-[#f8fdf9] transition-colors group">
                    <div class="w-10 h-10 rounded-xl overflow-hidden bg-mint/40 shrink-0 flex items-center justify-center">
                      <img v-if="item.image" :src="item.image" :alt="item.name"
                        class="w-full h-full object-contain"/>
                      <svg v-else class="w-5 h-5 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                      </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                      <p class="text-sm font-medium text-charcoal truncate group-hover:text-primary transition-colors">
                        {{ item.name }}
                      </p>
                      <p class="text-xs text-primary font-semibold">৳{{ item.price }}</p>
                    </div>
                    <svg class="w-3.5 h-3.5 text-muted opacity-0 group-hover:opacity-100 transition-opacity shrink-0"
                      fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                  </Link>
                  <div class="border-t border-border">
                    <button @click="goToShop"
                      class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-xs font-semibold text-primary hover:bg-mint transition-colors">
                      View all results for "{{ searchQuery }}"
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                      </svg>
                    </button>
                  </div>
                </template>

                <!-- No results -->
                <div v-else-if="searchQuery.length >= 2 && !searchLoading"
                  class="px-4 py-4 text-center">
                  <p class="text-sm text-muted">No products found for "<strong class="text-charcoal">{{ searchQuery }}</strong>"</p>
                  <button @click="goToShop" class="text-xs text-primary font-semibold mt-1 hover:underline">
                    Search in shop →
                  </button>
                </div>
              </div>
            </Transition>
          </div>

          <!-- Nav links (xl+) -->
          <div class="hidden xl:flex items-center gap-0.5 ml-auto">
            <Link href="/" class="glass-nav-link px-3.5 py-2 rounded-xl text-sm font-semibold text-charcoal hover:text-primary transition-all duration-200 hover:bg-primary/5">Home</Link>
            <Link href="/shop" class="glass-nav-link px-3.5 py-2 rounded-xl text-sm font-semibold text-charcoal hover:text-primary transition-all duration-200 hover:bg-primary/5">Shop</Link>
            <Link href="/contact" class="glass-nav-link px-3.5 py-2 rounded-xl text-sm font-semibold text-charcoal hover:text-primary transition-all duration-200 hover:bg-primary/5">Contact</Link>
          </div>

          <!-- Right actions -->
          <div class="flex items-center gap-0.5 ml-auto xl:ml-3">

            <!-- Mobile search toggle -->
            <button @click="mobileSearchOpen = !mobileSearchOpen"
              class="md:hidden p-2 rounded-xl hover:bg-mint transition-colors"
              :class="mobileSearchOpen ? 'text-primary bg-mint' : 'text-charcoal'">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </button>

            <!-- Wishlist -->
            <Link :href="$page.props.auth.user ? '/wishlist' : '/login'"
              class="relative p-2 rounded-xl hover:bg-mint transition-colors text-charcoal group hidden sm:flex">
              <svg class="w-5 h-5 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
              <span v-if="$page.props.wishlist_count > 0"
                class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-orange text-white text-[9px] rounded-full flex items-center justify-center font-bold">
                {{ $page.props.wishlist_count }}
              </span>
            </Link>

            <!-- Cart button -->
            <button @click="cartStore.toggleDrawer()"
              class="relative p-2 rounded-xl hover:bg-mint transition-colors text-charcoal group">
              <svg class="w-5 h-5 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
              <span v-if="$page.props.cart_count > 0"
                class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] bg-primary text-white text-[9px] rounded-full flex items-center justify-center font-bold px-0.5">
                {{ $page.props.cart_count }}
              </span>
            </button>

            <!-- Hamburger menu (xl and below — nav links hidden) -->
            <button @click="mobileMenuOpen = !mobileMenuOpen"
              class="xl:hidden p-2 rounded-xl hover:bg-mint transition-all ml-1"
              :class="mobileMenuOpen ? 'text-primary bg-mint' : 'text-charcoal'">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>

            <!-- Logged-in user menu -->
            <div class="relative" v-if="$page.props.auth.user" ref="userMenuRef">
              <button @click="userMenuOpen = !userMenuOpen"
                class="flex items-center gap-2 px-2 py-1.5 rounded-xl hover:bg-mint transition-colors ml-1">
                <img :src="$page.props.auth.user.avatar_url"
                  class="w-7 h-7 rounded-full border-2 border-mint object-cover"
                  :alt="$page.props.auth.user.name"/>
                <span class="hidden lg:block text-sm font-semibold text-charcoal">
                  {{ $page.props.auth.user.name.split(' ')[0] }}
                </span>
                <svg class="hidden lg:block w-3 h-3 text-muted transition-transform duration-200"
                  :class="userMenuOpen ? 'rotate-180' : ''"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
              <Transition name="dropdown">
                <div v-if="userMenuOpen"
                  class="absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-[0_12px_40px_rgba(0,0,0,0.12)] border border-border py-1.5 z-50">
                  <div class="px-4 py-3 border-b border-border mb-1 bg-[#f8fdf9] rounded-t-2xl">
                    <p class="font-semibold text-charcoal text-sm truncate">{{ $page.props.auth.user.name }}</p>
                    <p class="text-xs text-muted truncate">{{ $page.props.auth.user.email }}</p>
                  </div>
                  <Link href="/account" @click="userMenuOpen=false"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    My Account
                  </Link>
                  <Link href="/account/orders" @click="userMenuOpen=false"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    My Orders
                  </Link>
                  <Link href="/wishlist" @click="userMenuOpen=false"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Wishlist
                  </Link>
                  <div v-if="$page.props.auth.user?.role === 'admin'" class="border-t border-border mt-1 pt-1">
                    <Link href="/admin" @click="userMenuOpen=false"
                      class="flex items-center gap-3 px-4 py-2.5 text-sm text-primary font-medium hover:bg-mint transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      </svg>
                      Admin Panel
                    </Link>
                  </div>
                  <div class="border-t border-border mt-1 pt-1">
                    <Link href="/logout" method="post" as="button"
                      class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors rounded-b-2xl">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                      </svg>
                      Logout
                    </Link>
                  </div>
                </div>
              </Transition>
            </div>

            <!-- Guest: Login -->
            <div v-else class="ml-1">
              <Link href="/login"
                class="inline-flex items-center gap-1.5 text-sm font-semibold px-4 py-2 rounded-xl border border-primary/30 text-primary hover:bg-mint transition-colors">
                Login
              </Link>
            </div>

          </div>
        </div>

        <!-- Mobile Search Panel -->
        <Transition name="search-drop">
          <div v-if="mobileSearchOpen" class="md:hidden border-t border-border px-4 py-3">
            <div class="relative">
              <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input v-model="searchQuery"
                @keyup.enter="goToShop"
                type="text"
                placeholder="Search fresh products..."
                autofocus
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-border bg-[#f8fdf9] text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40"
              />
            </div>
          </div>
        </Transition>

      </nav>

      <!-- ── Mobile Navigation Menu ── -->
      <Transition name="mobile-menu">
        <div v-if="mobileMenuOpen" class="xl:hidden mt-2 rounded-2xl overflow-hidden"
          style="background: rgba(255,255,255,0.97); backdrop-filter: blur(24px); border: 1px solid rgba(255,255,255,0.55); box-shadow: 0 16px 50px rgba(0,0,0,0.15)">
          <div class="p-3 space-y-0.5">
            <Link href="/" @click="mobileMenuOpen=false"
              class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl text-[15px] font-semibold text-charcoal hover:text-primary hover:bg-primary/5 transition-all">
              <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
              </div>
              Home
            </Link>
            <Link href="/shop" @click="mobileMenuOpen=false"
              class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl text-[15px] font-semibold text-charcoal hover:text-primary hover:bg-primary/5 transition-all">
              <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
              </div>
              Shop
            </Link>
            <Link href="/contact" @click="mobileMenuOpen=false"
              class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl text-[15px] font-semibold text-charcoal hover:text-primary hover:bg-primary/5 transition-all">
              <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              Contact
            </Link>
          </div>
          <div class="border-t border-border mx-3 py-3">
            <Link href="/shop" @click="mobileMenuOpen=false"
              class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-sm font-bold text-white transition-all"
              style="background: linear-gradient(135deg, #2E9D63, #1B5E3B)">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
              </svg>
              Shop Now — Fresh Groceries
            </Link>
          </div>
        </div>
      </Transition>

    </div>
  </div>

  <!-- Spacer -->
  <div :class="showAnnouncement ? 'h-[126px]' : 'h-[84px]'"></div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cartStore';

const cartStore = useCartStore();
const scrolled = ref(false);
const searchQuery = ref('');
const searchFocused = ref(false);
const searchResults = ref([]);
const searchLoading = ref(false);
const searchWrap = ref(null);
const mobileSearchOpen = ref(false);
const mobileMenuOpen = ref(false);
const navContainerRef = ref(null);
const userMenuOpen = ref(false);
const userMenuRef = ref(null);
const showAnnouncement = ref(true);
let searchTimer = null;

onMounted(() => {
  if (localStorage.getItem('announcement-dismissed') === 'true') {
    showAnnouncement.value = false;
  }
  window.addEventListener('scroll', handleScroll);
  document.addEventListener('click', onDocClick);
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
  document.removeEventListener('click', onDocClick);
  clearTimeout(searchTimer);
});

const handleScroll = () => {
  scrolled.value = window.scrollY > 10;
  if (mobileMenuOpen.value) mobileMenuOpen.value = false;
};

const onDocClick = (e) => {
  if (searchWrap.value && !searchWrap.value.contains(e.target)) {
    searchFocused.value = false;
  }
  if (userMenuRef.value && !userMenuRef.value.contains(e.target)) {
    userMenuOpen.value = false;
  }
  if (navContainerRef.value && !navContainerRef.value.contains(e.target)) {
    mobileMenuOpen.value = false;
  }
};

const onSearchInput = () => {
  clearTimeout(searchTimer);
  if (searchQuery.value.length < 2) {
    searchResults.value = [];
    searchLoading.value = false;
    return;
  }
  searchLoading.value = true;
  searchTimer = setTimeout(async () => {
    try {
      const res = await fetch(`/search?q=${encodeURIComponent(searchQuery.value)}`);
      searchResults.value = await res.json();
    } catch {
      searchResults.value = [];
    } finally {
      searchLoading.value = false;
    }
  }, 280);
};

const goToShop = () => {
  if (searchQuery.value.trim()) {
    searchFocused.value = false;
    mobileSearchOpen.value = false;
    router.get('/shop', { search: searchQuery.value });
  }
};

const clearSearch = () => {
  searchQuery.value = '';
  searchResults.value = [];
  searchFocused.value = false;
};

const dismissAnnouncement = () => {
  showAnnouncement.value = false;
  localStorage.setItem('announcement-dismissed', 'true');
};
</script>

<style scoped>
.dropdown-enter-active, .dropdown-leave-active { transition: all 0.15s ease; }
.dropdown-enter-from, .dropdown-leave-to { opacity: 0; transform: translateY(-6px) scale(0.97); }

.mobile-menu-enter-active, .mobile-menu-leave-active {
  transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
  transform-origin: top center;
}
.mobile-menu-enter-from, .mobile-menu-leave-to {
  opacity: 0;
  transform: scaleY(0.9) translateY(-6px);
}

.search-drop-enter-active, .search-drop-leave-active { transition: all 0.18s ease; }
.search-drop-enter-from, .search-drop-leave-to { opacity: 0; transform: translateY(-4px); }

.text-orange { color: var(--color-orange); }

@keyframes logoGlow {
  0%, 100% { filter: drop-shadow(0 0 4px rgba(46,157,99,0.22)) brightness(1); }
  50% { filter: drop-shadow(0 0 12px rgba(61,184,118,0.48)) brightness(1.05) saturate(1.12); }
}
.logo-animated { animation: logoGlow 4.5s ease-in-out infinite; }

.glass-nav-link { position: relative; }
.glass-nav-link::after {
  content: '';
  position: absolute;
  bottom: 4px;
  left: 14px;
  right: 14px;
  height: 1.5px;
  background: linear-gradient(90deg, #2E9D63, #3DB876);
  border-radius: 2px;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.glass-nav-link:hover::after { transform: scaleX(1); }
</style>
