<template>
  <MainLayout>
    <Head title="Contact Us" />
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="text-center mb-12">
        <span class="inline-block text-sm font-semibold text-primary bg-mint px-4 py-1.5 rounded-full mb-3">Contact</span>
        <h1 class="text-4xl font-display font-bold text-charcoal mb-3">Get in Touch</h1>
        <p class="text-muted text-lg">Have a question? We'd love to hear from you.</p>
      </div>

      <div class="grid lg:grid-cols-3 gap-8">
        <!-- Contact Info -->
        <div class="space-y-4">
          <div v-for="info in contactInfo" :key="info.label" class="card p-5">
            <div class="flex gap-4">
              <div class="w-12 h-12 rounded-xl gradient-primary flex items-center justify-center shrink-0 shadow-md">
                <span class="text-xl">{{ info.emoji }}</span>
              </div>
              <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-wide">{{ info.label }}</p>
                <p class="text-charcoal font-medium text-sm mt-0.5">{{ info.value }}</p>
                <p v-if="info.sub" class="text-muted text-xs mt-0.5">{{ info.sub }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-2">
          <div class="card p-8">
            <form @submit.prevent="submit" class="space-y-5">
              <div class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Your Name *</label>
                  <input v-model="form.name" type="text" required class="input-field" placeholder="Full name" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-charcoal mb-1.5">Email Address *</label>
                  <input v-model="form.email" type="email" required class="input-field" placeholder="you@example.com" />
                </div>
              </div>
              <div>
                <label class="block text-sm font-medium text-charcoal mb-1.5">Phone</label>
                <input v-model="form.phone" type="tel" class="input-field" placeholder="+880 1XXX-XXXXXX" />
              </div>
              <div>
                <label class="block text-sm font-medium text-charcoal mb-1.5">Subject *</label>
                <input v-model="form.subject" type="text" required class="input-field" placeholder="How can we help?" />
              </div>
              <div>
                <label class="block text-sm font-medium text-charcoal mb-1.5">Message *</label>
                <textarea v-model="form.message" required class="input-field" rows="5" placeholder="Tell us more..."></textarea>
              </div>
              <button type="submit" :disabled="form.processing" class="btn-primary w-full py-3.5 text-base justify-center gap-2">
                <svg v-if="form.processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                {{ form.processing ? 'Sending...' : 'Send Message' }}
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

const form = useForm({ name: '', email: '', phone: '', subject: '', message: '' });
const submit = () => form.post('/contact', { preserveScroll: true, onSuccess: () => form.reset() });

const contactInfo = [
  { emoji: '📍', label: 'Address', value: '123 Green Market Lane, Dhaka 1200', sub: 'Bangladesh' },
  { emoji: '📞', label: 'Phone', value: '+880 1XXX-XXXXXX', sub: 'Daily 8am - 10pm' },
  { emoji: '✉️', label: 'Email', value: 'hello@groceryshop.com', sub: 'We reply within 24 hours' },
  { emoji: '🕐', label: 'Working Hours', value: 'Daily: 8:00 AM - 10:00 PM', sub: 'Including weekends' },
];
</script>
<style>
@reference "../../css/app.css";
.input-field { @apply w-full px-4 py-3 rounded-xl border border-border bg-white text-charcoal text-sm focus:outline-none focus:ring-2 transition-all; }
.input-field:focus { border-color: var(--color-primary); }
</style>
