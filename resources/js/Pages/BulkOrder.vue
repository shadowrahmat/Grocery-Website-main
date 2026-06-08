<template>
  <MainLayout>
    <Head title="Bulk Order" />
    <section class="relative py-24 gradient-hero text-white text-center overflow-hidden mb-0">
      <div class="max-w-3xl mx-auto px-4">
        <span class="inline-block text-sm font-semibold text-green-300 bg-white/10 px-4 py-1.5 rounded-full mb-4 border border-white/20">Bulk Orders</span>
        <h1 class="text-4xl lg:text-5xl font-display font-bold mb-4">Bulk Grocery Solutions<br>for Offices & Events</h1>
        <p class="text-white/80 text-xl leading-relaxed">
          Need grocery supplies, snacks, beverages, or essentials for offices, restaurants, events, or institutions? We support bulk and wholesale orders with reliable service.
        </p>
      </div>
    </section>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid lg:grid-cols-3 gap-8">
        <div class="space-y-4">
          <div v-for="benefit in benefits" :key="benefit.title" class="card p-5">
            <div class="text-3xl mb-2">{{ benefit.emoji }}</div>
            <h3 class="font-heading font-semibold text-charcoal mb-1">{{ benefit.title }}</h3>
            <p class="text-muted text-sm">{{ benefit.desc }}</p>
          </div>
        </div>

        <div class="lg:col-span-2 card p-8">
          <h2 class="font-heading font-semibold text-charcoal text-2xl mb-6">Submit Bulk Inquiry</h2>
          <form @submit.prevent="submit" class="space-y-4">
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-medium text-charcoal mb-1.5 block">Full Name *</label>
                <input v-model="form.name" type="text" required class="input-field" placeholder="Your name" />
              </div>
              <div>
                <label class="text-sm font-medium text-charcoal mb-1.5 block">Company/Organization</label>
                <input v-model="form.company" type="text" class="input-field" placeholder="Company name" />
              </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-medium text-charcoal mb-1.5 block">Email *</label>
                <input v-model="form.email" type="email" required class="input-field" placeholder="you@company.com" />
              </div>
              <div>
                <label class="text-sm font-medium text-charcoal mb-1.5 block">Phone *</label>
                <input v-model="form.phone" type="tel" required class="input-field" placeholder="+880 1XXX-XXXXXX" />
              </div>
            </div>
            <div>
              <label class="text-sm font-medium text-charcoal mb-1.5 block">Inquiry Type</label>
              <select v-model="form.inquiry_type" class="input-field">
                <option value="office">Office Supplies</option>
                <option value="restaurant">Restaurant/Cafeteria</option>
                <option value="event">Events/Functions</option>
                <option value="institution">Institution/School</option>
              </select>
            </div>
            <div>
              <label class="text-sm font-medium text-charcoal mb-1.5 block">Products Needed *</label>
              <textarea v-model="form.products_needed" required class="input-field" rows="3" placeholder="List the products you need..."></textarea>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-medium text-charcoal mb-1.5 block">Estimated Quantity</label>
                <input v-model="form.estimated_quantity" type="text" class="input-field" placeholder="e.g. 100kg, 500 units" />
              </div>
              <div>
                <label class="text-sm font-medium text-charcoal mb-1.5 block">Delivery Location</label>
                <input v-model="form.delivery_location" type="text" class="input-field" placeholder="City/Area" />
              </div>
            </div>
            <div>
              <label class="text-sm font-medium text-charcoal mb-1.5 block">Additional Notes</label>
              <textarea v-model="form.message" class="input-field" rows="2" placeholder="Any specific requirements..."></textarea>
            </div>
            <button type="submit" :disabled="form.processing" class="btn-primary w-full py-4 text-base justify-center gap-2">
              <svg v-if="form.processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
              {{ form.processing ? 'Submitting...' : 'Submit Bulk Inquiry' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

const form = useForm({
  name: '', email: '', phone: '', company: '',
  inquiry_type: 'office', products_needed: '',
  estimated_quantity: '', delivery_location: '', message: '',
});

const submit = () => form.post('/bulk-order', { preserveScroll: true, onSuccess: () => form.reset() });

const benefits = [
  { emoji: '💰', title: 'Wholesale Pricing', desc: 'Special discounts for bulk orders saving you money.' },
  { emoji: '🚚', title: 'Bulk Delivery', desc: 'Scheduled delivery for large orders to your location.' },
  { emoji: '📞', title: 'Dedicated Support', desc: 'Dedicated account manager for your bulk needs.' },
];
</script>

<style>
@reference "../../css/app.css";
.input-field { @apply w-full px-4 py-3 rounded-xl border border-border bg-white text-charcoal text-sm focus:outline-none focus:ring-2 transition-all; }
.input-field:focus { border-color: var(--color-primary); }
</style>
