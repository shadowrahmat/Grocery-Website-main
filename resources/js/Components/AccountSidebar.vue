<template>
  <div class="hidden lg:block">
    <div class="card p-5 sticky top-24">
      <!-- User Info -->
      <div class="text-center mb-6 pb-6 border-b border-border">
        <img :src="$page.props.auth.user?.avatar_url" :alt="$page.props.auth.user?.name" class="w-16 h-16 rounded-full mx-auto mb-3 border-2 border-primary/20" />
        <p class="font-semibold text-charcoal">{{ $page.props.auth.user?.name }}</p>
        <p class="text-muted text-sm">{{ $page.props.auth.user?.email }}</p>
      </div>
      <nav class="space-y-1">
        <AccountNavItem href="/account" icon="dashboard" label="Dashboard" exact />
        <AccountNavItem href="/account/orders" icon="orders" label="My Orders" />
        <AccountNavItem href="/account/profile" icon="profile" label="Profile Settings" />
        <AccountNavItem href="/account/addresses" icon="address" label="Addresses" />
        <AccountNavItem href="/wishlist" icon="heart" label="Wishlist" />
        <div class="border-t border-border mt-2 pt-2">
          <Link href="/logout" method="post" as="button" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm font-medium text-error hover:bg-red-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Logout
          </Link>
        </div>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AccountNavItem from './AccountNavItem.vue';
</script>

<style scoped>
.text-error { color: var(--color-error); }
</style>
