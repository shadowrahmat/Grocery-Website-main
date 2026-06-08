<template>
  <!-- Fixed header wrapper -->
  <div class="fixed top-0 left-0 right-0 z-50">

    <!-- Announcement Bar -->
    <div v-if="showAnnouncement"
      class="relative bg-primary text-white text-sm py-2.5 px-4 text-center">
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
          class="hidden sm:inline-flex items-center gap-1 text-xs font-bold bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded-full transition-colors shrink-0">
          Shop Now
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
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
    <div class="px-4 sm:px-6 lg:px-8 pt-3 pb-2">
      <nav class="max-w-7xl mx-auto bg-white rounded-2xl transition-all duration-300"
        :class="scrolled
          ? 'shadow-[0_8px_32px_rgba(0,0,0,0.12)] border border-gray-100'
          : 'shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-100/80'">

        <div class="flex items-center gap-3 px-4 lg:px-5 h-16">

          <!-- Logo -->
          <Link href="/" class="flex items-center shrink-0">
            <img src="/logo/logo.svg" alt="GroceryStore" class="h-9 w-auto"/>
          </Link>

          <!-- Location selector (lg+) -->
          <button class="hidden lg:flex items-center gap-1.5 text-sm text-muted hover:text-charcoal transition-colors border-r border-border pr-4 shrink-0">
            <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="font-medium text-charcoal text-sm whitespace-nowrap">Dhaka, Bangladesh</span>
            <svg class="w-3.5 h-3.5 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>

          <!-- Search bar -->
          <div class="flex-1 relative hidden md:block max-w-xs lg:max-w-sm xl:max-w-md">
            <input
              v-model="searchQuery"
              @keyup.enter="doSearch"
              type="text"
              placeholder="Search for products..."
              class="w-full pl-4 pr-11 py-2.5 rounded-xl border border-border bg-light-bg text-sm placeholder-muted focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all duration-200"
            />
            <button @click="doSearch"
              class="absolute right-2 top-1/2 -translate-y-1/2 w-7 h-7 bg-primary rounded-lg flex items-center justify-center hover:bg-primary-dark transition-colors shrink-0">
              <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </button>
          </div>

          <!-- Nav links (xl+) -->
          <div class="hidden xl:flex items-center gap-0 mx-auto">
            <NavLink href="/">Home</NavLink>
            <NavLink href="/shop">Categories</NavLink>
            <NavLink href="/shop?filter=deals">Deals</NavLink>
            <NavLink href="/about">About Us</NavLink>
            <NavLink href="/contact">Contact</NavLink>
          </div>

          <!-- Right actions -->
          <div class="flex items-center gap-1 ml-auto xl:ml-0">

            <!-- Mobile search toggle -->
            <button @click="searchOpen = !searchOpen"
              class="md:hidden p-2 rounded-xl hover:bg-mint transition-colors text-charcoal"
              :class="searchOpen ? 'bg-mint text-primary' : ''">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </button>

            <!-- Wishlist (logged in) -->
            <Link v-if="$page.props.auth.user" href="/wishlist"
              class="relative p-2 rounded-xl hover:bg-mint transition-colors text-charcoal group hidden sm:flex">
              <svg class="w-5 h-5 group-hover:text-primary transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
              <span v-if="$page.props.wishlist_count > 0"
                class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-orange text-white text-[10px] rounded-full flex items-center justify-center font-bold">
                {{ $page.props.wishlist_count }}
              </span>
            </Link>

            <!-- Wishlist for guests (decorative) -->
            <Link v-else href="/login"
              class="relative p-2 rounded-xl hover:bg-mint transition-colors text-charcoal group hidden sm:flex">
              <svg class="w-5 h-5 group-hover:text-primary transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </Link>

            <!-- Cart -->
            <button @click="cartStore.toggleDrawer()"
              class="relative p-2 rounded-xl hover:bg-mint transition-colors text-charcoal group">
              <svg class="w-5 h-5 group-hover:text-primary transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
              <span v-if="$page.props.cart_count > 0"
                class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-primary text-white text-[10px] rounded-full flex items-center justify-center font-bold">
                {{ $page.props.cart_count }}
              </span>
            </button>

            <!-- Logged-in user menu -->
            <div class="relative" v-if="$page.props.auth.user">
              <button @click="userMenuOpen = !userMenuOpen"
                class="flex items-center gap-2 px-2 py-1.5 rounded-xl hover:bg-mint transition-colors">
                <img :src="$page.props.auth.user.avatar_url"
                  class="w-7 h-7 rounded-full border-2 border-mint object-cover"
                  :alt="$page.props.auth.user.name"/>
                <span class="hidden lg:block text-sm font-semibold text-charcoal">
                  {{ $page.props.auth.user.name.split(' ')[0] }}
                </span>
                <svg class="hidden lg:block w-3.5 h-3.5 text-muted transition-transform duration-200"
                  :class="userMenuOpen ? 'rotate-180' : ''"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>

              <Transition name="dropdown">
                <div v-if="userMenuOpen"
                  class="absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-card-hover border border-border py-2 z-50 overflow-hidden">
                  <div class="px-4 py-3 border-b border-border mb-1 bg-mint/30">
                    <p class="font-semibold text-charcoal text-sm truncate">{{ $page.props.auth.user.name }}</p>
                    <p class="text-xs text-muted truncate">{{ $page.props.auth.user.email }}</p>
                  </div>
                  <Link href="/account" class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    My Account
                  </Link>
                  <Link href="/account/orders" class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    My Orders
                  </Link>
                  <Link href="/wishlist" class="flex items-center gap-3 px-4 py-2.5 text-sm text-charcoal hover:bg-mint hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Wishlist
                  </Link>
                  <div v-if="$page.props.auth.user?.role === 'admin'" class="border-t border-border mt-1 pt-1">
                    <Link href="/admin" class="flex items-center gap-3 px-4 py-2.5 text-sm text-primary font-medium hover:bg-mint transition-colors">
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
                      class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-error hover:bg-red-50 transition-colors">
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

            <!-- Guest: Login button -->
            <div v-else class="flex items-center gap-1.5 ml-1">
              <Link href="/login" class="btn-primary text-sm py-2 px-5 rounded-xl whitespace-nowrap">Login</Link>
            </div>

          </div>
        </div>

        <!-- Mobile Search Panel -->
        <Transition name="search-drop">
          <div v-if="searchOpen"
            class="md:hidden border-t border-border py-3 px-4">
            <div class="relative">
              <input v-model="searchQuery"
                @keyup.enter="doSearch"
                type="text"
                placeholder="Search groceries, fruits, vegetables..."
                class="w-full pl-4 pr-11 py-3 rounded-xl border border-border bg-light-bg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              />
              <button @click="doSearch"
                class="absolute right-2 top-1/2 -translate-y-1/2 w-7 h-7 bg-primary rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </button>
            </div>
          </div>
        </Transition>
      </nav>
    </div>
  </div>

  <!-- Spacer -->
  <div :class="showAnnouncement ? 'h-[134px]' : 'h-[90px]'"></div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cartStore';
import NavLink from '@/Components/NavLink.vue';

const cartStore = useCartStore();
const scrolled = ref(false);
const searchQuery = ref('');
const searchOpen = ref(false);
const userMenuOpen = ref(false);
const showAnnouncement = ref(true);

onMounted(() => {
  if (localStorage.getItem('announcement-dismissed') === 'true') {
    showAnnouncement.value = false;
  }
  window.addEventListener('scroll', handleScroll);
  document.addEventListener('click', closeUserMenu);
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
  document.removeEventListener('click', closeUserMenu);
});

const handleScroll = () => { scrolled.value = window.scrollY > 10; };

const doSearch = () => {
  if (searchQuery.value.trim()) {
    searchOpen.value = false;
    router.get('/shop', { search: searchQuery.value });
  }
};

const dismissAnnouncement = () => {
  showAnnouncement.value = false;
  localStorage.setItem('announcement-dismissed', 'true');
};

const closeUserMenu = (e) => {
  if (!e.target.closest('.relative')) userMenuOpen.value = false;
};
</script>

<style scoped>
.dropdown-enter-active, .dropdown-leave-active { transition: all 0.15s ease; }
.dropdown-enter-from, .dropdown-leave-to { opacity: 0; transform: translateY(-8px) scale(0.97); }

.search-drop-enter-active, .search-drop-leave-active { transition: all 0.2s ease; }
.search-drop-enter-from, .search-drop-leave-to { opacity: 0; transform: translateY(-6px); }

.text-error { color: var(--color-error); }
.text-orange { color: var(--color-orange); }
</style>
