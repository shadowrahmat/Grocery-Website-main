<template>
  <MainLayout>
    <Head title="FAQ" />
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="text-center mb-12">
        <span class="inline-block text-sm font-semibold text-primary bg-mint px-4 py-1.5 rounded-full mb-3">FAQ</span>
        <h1 class="text-4xl font-display font-bold text-charcoal mb-3">Frequently Asked Questions</h1>
        <p class="text-muted text-lg">Everything you need to know about our grocery service.</p>
      </div>

      <div class="space-y-4">
        <div v-for="(faq, i) in faqs" :key="i" class="card overflow-hidden">
          <button @click="open === i ? open = null : open = i"
            class="w-full flex items-center justify-between p-5 text-left hover:bg-light-bg transition-colors"
          >
            <span class="font-semibold text-charcoal">{{ faq.q }}</span>
            <svg class="w-5 h-5 text-primary shrink-0 transition-transform duration-300" :class="open === i ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <Transition name="accordion">
            <div v-if="open === i" class="px-5 pb-5">
              <p class="text-muted leading-relaxed">{{ faq.a }}</p>
            </div>
          </Transition>
        </div>
      </div>

      <div class="mt-12 text-center p-8 rounded-2xl bg-mint border border-primary/20">
        <h3 class="font-heading font-semibold text-charcoal text-lg mb-2">Still have questions?</h3>
        <p class="text-muted mb-4">Our team is here to help you with any queries.</p>
        <Link href="/contact" class="btn-primary">Contact Us</Link>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

const open = ref(null);

const faqs = [
  { q: 'What areas do you deliver to?', a: 'We currently deliver throughout Dhaka and surrounding areas. We are expanding our delivery zones regularly. Check our delivery area map or contact us to confirm your location.' },
  { q: 'How long does delivery take?', a: 'We offer same-day delivery for orders placed before 2 PM. Standard delivery takes 2-4 hours depending on your location and order volume.' },
  { q: 'Is there a minimum order amount?', a: 'There is no minimum order amount. However, orders above ৳500 qualify for free delivery. Orders below ৳500 have a ৳60 delivery charge.' },
  { q: 'How do I track my order?', a: 'Once your order is placed, you will receive an order confirmation. You can track your order using the order number on our Track Order page.' },
  { q: 'What payment methods do you accept?', a: 'We accept Cash on Delivery (COD), bKash, and Nagad. We are working on adding more payment options soon.' },
  { q: 'Can I return products?', a: 'Yes, if you receive damaged or incorrect products, contact us within 24 hours and we will arrange a replacement or refund.' },
  { q: 'Do you offer bulk discounts?', a: 'Yes! We offer special bulk pricing for offices, restaurants, and institutions. Please visit our Bulk Order page or contact us for pricing.' },
  { q: 'Are your products fresh?', a: 'Absolutely! We source our products daily from trusted local farmers and suppliers. Our quality team inspects all products before dispatch.' },
];
</script>

<style scoped>
.accordion-enter-active, .accordion-leave-active { transition: all 0.3s ease; max-height: 200px; overflow: hidden; }
.accordion-enter-from, .accordion-leave-to { max-height: 0; opacity: 0; }
</style>
