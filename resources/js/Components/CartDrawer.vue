<template>
  <!-- Backdrop -->
  <Transition name="fade">
    <div v-if="cartStore.drawerOpen"
      class="fixed inset-0 bg-black/30 z-[60] backdrop-blur-[2px]"
      @click="cartStore.closeDrawer()"/>
  </Transition>

  <!-- Drawer -->
  <Transition name="slide-right">
    <div v-if="cartStore.drawerOpen"
      class="fixed right-0 top-0 bottom-0 w-full max-w-[400px] bg-white z-[60] flex flex-col"
      style="box-shadow: -8px 0 40px rgba(0,0,0,0.12)">

      <!-- Header -->
      <div class="flex items-center justify-between px-5 py-4 border-b border-border">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center">
            <svg class="w-4.5 h-4.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
          <div>
            <h2 class="font-heading font-bold text-charcoal text-base leading-tight">My Cart</h2>
            <p class="text-xs text-muted">{{ $page.props.cart_count }} item{{ $page.props.cart_count !== 1 ? 's' : '' }}</p>
          </div>
        </div>
        <button @click="cartStore.closeDrawer()"
          class="w-8 h-8 rounded-xl hover:bg-gray-100 flex items-center justify-center transition-colors text-muted hover:text-charcoal">
          <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Empty State -->
      <div v-if="!$page.props.cart_items?.length"
        class="flex-1 flex flex-col items-center justify-center gap-4 px-6 py-12">
        <div class="w-20 h-20 rounded-2xl bg-[#f8fdf9] flex items-center justify-center">
          <svg class="w-10 h-10 text-primary/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </div>
        <div class="text-center">
          <p class="font-heading font-semibold text-charcoal mb-1">Your cart is empty</p>
          <p class="text-muted text-sm">Add fresh groceries and start shopping</p>
        </div>
        <Link href="/shop" @click="cartStore.closeDrawer()"
          class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white rounded-xl transition-all hover:-translate-y-0.5"
          style="background: linear-gradient(135deg, #2E9D63, #1B5E3B); box-shadow: 0 6px 20px rgba(46,157,99,0.25)">
          Browse Products
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </Link>
      </div>

      <!-- Cart Items -->
      <div v-else class="flex-1 overflow-y-auto">
        <!-- Free delivery progress bar -->
        <div class="px-5 py-3 bg-[#f8fdf9] border-b border-border">
          <div v-if="subtotal >= 500" class="flex items-center gap-2 text-xs font-semibold text-primary">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            You qualify for free delivery!
          </div>
          <div v-else class="space-y-1.5">
            <div class="flex justify-between text-xs text-muted">
              <span>Add <strong class="text-charcoal">৳{{ (500 - subtotal).toFixed(0) }}</strong> more for free delivery</span>
              <span class="font-medium text-charcoal">৳{{ subtotal.toFixed(0) }}/৳500</span>
            </div>
            <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full bg-primary rounded-full transition-all duration-500"
                :style="`width: ${Math.min(100, (subtotal / 500) * 100)}%`"></div>
            </div>
          </div>
        </div>

        <!-- Items list -->
        <div class="divide-y divide-border">
          <div v-for="item in $page.props.cart_items" :key="item.id"
            class="flex gap-3.5 px-5 py-4 hover:bg-[#fafffe] transition-colors">
            <!-- Image -->
            <Link :href="`/shop/${item.product?.slug}`" @click="cartStore.closeDrawer()"
              class="w-[68px] h-[68px] rounded-xl overflow-hidden bg-[#f5fbf7] flex items-center justify-center shrink-0 border border-border">
              <img v-if="item.product?.image"
                :src="item.product.image"
                :alt="item.product.name"
                class="w-full h-full object-contain p-1"/>
              <svg v-else class="w-8 h-8 text-muted/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </Link>

            <!-- Info -->
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <p class="text-sm font-semibold text-charcoal leading-snug line-clamp-2">
                    {{ item.product?.name }}
                  </p>
                  <p v-if="item.product?.unit" class="text-xs text-muted mt-0.5">{{ item.product.unit }}</p>
                </div>
                <!-- Delete -->
                <Link :href="`/cart/${item.id}`" method="delete" as="button"
                  :onStart="() => removing = item.id"
                  :onFinish="() => removing = null"
                  class="shrink-0 w-6 h-6 rounded-lg flex items-center justify-center text-muted hover:text-red-500 hover:bg-red-50 transition-colors"
                  :class="removing === item.id ? 'opacity-50 pointer-events-none' : ''">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </Link>
              </div>

              <!-- Price + Qty -->
              <div class="flex items-center justify-between mt-2.5">
                <div class="flex items-center gap-1 bg-gray-50 rounded-xl border border-border p-0.5">
                  <Link :href="`/cart/${item.id}`" method="patch"
                    :data="{ quantity: item.quantity - 1 }"
                    as="button"
                    :disabled="item.quantity <= 1"
                    class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors hover:bg-white disabled:opacity-40 text-charcoal">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                    </svg>
                  </Link>
                  <span class="w-7 text-center text-sm font-bold text-charcoal">{{ item.quantity }}</span>
                  <Link :href="`/cart/${item.id}`" method="patch"
                    :data="{ quantity: item.quantity + 1 }"
                    as="button"
                    class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors hover:bg-white text-charcoal">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                  </Link>
                </div>
                <span class="font-bold text-charcoal text-sm">৳{{ (item.price * item.quantity).toFixed(2) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer (checkout panel) -->
      <div v-if="$page.props.cart_items?.length" class="border-t border-border bg-white px-5 py-4 space-y-3">
        <!-- Subtotal rows -->
        <div class="space-y-1.5">
          <div class="flex justify-between text-sm">
            <span class="text-muted">Subtotal</span>
            <span class="font-semibold text-charcoal">৳{{ subtotal.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-muted">Delivery</span>
            <span v-if="subtotal >= 500" class="text-primary font-semibold text-xs">FREE</span>
            <span v-else class="font-semibold text-charcoal">৳60</span>
          </div>
          <div class="flex justify-between font-bold text-base border-t border-border pt-2 mt-1">
            <span class="text-charcoal">Total</span>
            <span class="text-primary">৳{{ (subtotal + (subtotal >= 500 ? 0 : 60)).toFixed(2) }}</span>
          </div>
        </div>

        <!-- Buttons -->
        <div class="grid grid-cols-2 gap-2.5">
          <Link href="/cart" @click="cartStore.closeDrawer()"
            class="flex items-center justify-center py-2.5 rounded-xl border border-primary/30 text-primary text-sm font-semibold hover:bg-mint transition-colors">
            View Cart
          </Link>
          <Link href="/checkout" @click="cartStore.closeDrawer()"
            class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl text-white text-sm font-semibold transition-all hover:-translate-y-0.5"
            style="background: linear-gradient(135deg, #2E9D63, #1B5E3B); box-shadow: 0 4px 16px rgba(46,157,99,0.3)">
            Checkout
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </Link>
        </div>
      </div>

    </div>
  </Transition>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cartStore';

const cartStore = useCartStore();
const page = usePage();
const removing = ref(null);

const subtotal = computed(() => {
  return (page.props.cart_items || []).reduce(
    (sum, item) => sum + item.price * item.quantity, 0
  );
});
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.25s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
.slide-right-enter-active, .slide-right-leave-active { transition: transform 0.32s cubic-bezier(0.4,0,0.2,1); }
.slide-right-enter-from, .slide-right-leave-to { transform: translateX(100%); }
</style>
