<template>
  <MainLayout>
    <Head title="Checkout" />
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex items-center gap-3 mb-8">
        <Link href="/cart" class="p-2 rounded-xl hover:bg-mint transition-colors text-muted hover:text-primary">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </Link>
        <h1 class="text-3xl font-display font-bold text-charcoal">Checkout</h1>
      </div>

      <form @submit.prevent="placeOrder">
        <div class="grid lg:grid-cols-3 gap-8">
          <!-- Left: Delivery + Payment -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Delivery Information -->
            <div class="card p-6">
              <h2 class="font-heading font-semibold text-charcoal text-xl mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-white text-sm font-bold">1</span>
                Delivery Information
              </h2>
              <div class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Full Name *</label>
                  <input v-model="form.name" type="text" required class="input-field" placeholder="Your full name" />
                  <span v-if="errors.name" class="text-xs text-error mt-1 block">{{ errors.name }}</span>
                </div>
                <div>
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Phone Number *</label>
                  <input v-model="form.phone" type="tel" required class="input-field" placeholder="+880 1XXX-XXXXXX" />
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Email Address *</label>
                  <input v-model="form.email" type="email" required class="input-field" placeholder="you@example.com" />
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Delivery Address *</label>
                  <textarea v-model="form.address" required class="input-field" rows="2" placeholder="Street address, apartment, etc."></textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-charcoal mb-1.5">City *</label>
                  <input v-model="form.city" type="text" required class="input-field" placeholder="Dhaka" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Postal Code</label>
                  <input v-model="form.postal_code" type="text" class="input-field" placeholder="1200" />
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Order Notes (Optional)</label>
                  <textarea v-model="form.notes" class="input-field" rows="2" placeholder="Any special instructions for delivery..."></textarea>
                </div>
              </div>
            </div>

            <!-- Payment Method -->
            <div class="card p-6">
              <h2 class="font-heading font-semibold text-charcoal text-xl mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-white text-sm font-bold">2</span>
                Payment Method
              </h2>
              <div class="grid sm:grid-cols-3 gap-4">
                <label v-for="method in paymentMethods" :key="method.value"
                  class="flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer transition-all duration-200"
                  :class="form.payment_method === method.value ? 'border-primary bg-mint/30' : 'border-border hover:border-primary/30'"
                >
                  <input type="radio" v-model="form.payment_method" :value="method.value" class="sr-only" />
                  <div class="w-10 h-10 rounded-xl flex items-center justify-center" :class="method.bg">
                    <span class="text-xl">{{ method.icon }}</span>
                  </div>
                  <div>
                    <p class="font-medium text-charcoal text-sm">{{ method.label }}</p>
                    <p class="text-xs text-muted">{{ method.desc }}</p>
                  </div>
                  <div class="ml-auto w-5 h-5 rounded-full border-2 flex items-center justify-center"
                    :class="form.payment_method === method.value ? 'border-primary bg-primary' : 'border-border'"
                  >
                    <svg v-if="form.payment_method === method.value" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/></svg>
                  </div>
                </label>
              </div>
            </div>
          </div>

          <!-- Order Summary -->
          <div>
            <div class="card p-6 sticky top-24">
              <h3 class="font-heading font-semibold text-charcoal text-lg mb-4">Order Summary</h3>

              <!-- Items -->
              <div class="space-y-3 mb-4 max-h-56 overflow-y-auto">
                <div v-for="item in cartItems" :key="item.id" class="flex gap-3">
                  <img :src="item.product?.featured_image_url || '/images/placeholder.jpg'" class="w-12 h-12 rounded-xl object-cover bg-mint/30" />
                  <div class="flex-1">
                    <p class="text-sm font-medium text-charcoal line-clamp-1">{{ item.product?.name }}</p>
                    <p class="text-xs text-muted">x{{ item.quantity }}</p>
                  </div>
                  <span class="text-sm font-semibold text-charcoal">৳{{ (item.price * item.quantity).toFixed(2) }}</span>
                </div>
              </div>

              <div class="border-t border-border pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-muted">
                  <span>Subtotal</span>
                  <span class="text-charcoal">৳{{ subtotal.toFixed(2) }}</span>
                </div>
                <div v-if="discount > 0" class="flex justify-between text-green-600">
                  <span>Discount</span>
                  <span>-৳{{ discount.toFixed(2) }}</span>
                </div>
                <div class="flex justify-between text-muted">
                  <span>Delivery</span>
                  <span :class="deliveryCharge === 0 ? 'text-primary font-medium' : 'text-charcoal'">
                    {{ deliveryCharge === 0 ? 'FREE' : '৳' + deliveryCharge }}
                  </span>
                </div>
                <div class="border-t border-border pt-2 flex justify-between font-bold text-charcoal text-base">
                  <span>Total</span>
                  <span>৳{{ total.toFixed(2) }}</span>
                </div>
              </div>

              <button type="submit" :disabled="processing" class="btn-primary w-full py-4 mt-4 text-base justify-center gap-2">
                <svg v-if="processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ processing ? 'Placing Order...' : 'Place Order' }}
              </button>

              <p class="text-xs text-center text-muted mt-3">
                🔒 Secure checkout. Your data is protected.
              </p>
            </div>
          </div>
        </div>
      </form>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

const props = defineProps({
  cartItems: Array,
  subtotal: Number,
  deliveryCharge: Number,
  discount: Number,
  total: Number,
  couponCode: String,
  addresses: Array,
});

const page = usePage();
const processing = ref(false);
const errors = ref({});

const form = ref({
  name: page.props.auth.user?.name || '',
  email: page.props.auth.user?.email || '',
  phone: '',
  address: '',
  city: '',
  postal_code: '',
  state: '',
  notes: '',
  payment_method: 'cod',
});

const paymentMethods = [
  { value: 'cod', icon: '💵', label: 'Cash on Delivery', desc: 'Pay when delivered', bg: 'bg-green-100' },
  { value: 'bkash', icon: '📱', label: 'bKash', desc: 'Mobile banking', bg: 'bg-pink-100' },
  { value: 'nagad', icon: '📲', label: 'Nagad', desc: 'Mobile banking', bg: 'bg-orange-100' },
];

const placeOrder = () => {
  processing.value = true;
  errors.value = {};
  router.post('/checkout', form.value, {
    onFinish: () => { processing.value = false; },
    onError: (errs) => { errors.value = errs; },
  });
};
</script>

<style>
@reference "../../css/app.css";
.input-field {
  @apply w-full px-4 py-3 rounded-xl border border-border bg-white text-charcoal text-sm focus:outline-none focus:ring-2 transition-all;
  --tw-ring-color: rgba(46, 157, 99, 0.2);
}
.input-field:focus { border-color: var(--color-primary); }
.text-error { color: var(--color-error); }
</style>
