<template>
  <footer>

    <!-- ═══════════════════════════════════════════════
        NEWSLETTER SECTION (top of footer)
    ═══════════════════════════════════════════════ -->
    <div class="relative overflow-hidden py-16"
      style="background: linear-gradient(135deg, #1B5E3B 0%, #2E9D63 50%, #3DB876 100%)">
      <!-- Decorative blobs -->
      <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl opacity-20"
        style="background: radial-gradient(circle, #ffffff, transparent)"></div>
      <div class="absolute -bottom-20 -left-20 w-48 h-48 rounded-full blur-3xl opacity-15"
        style="background: radial-gradient(circle, #86efac, transparent)"></div>
      <!-- Dot pattern -->
      <div class="absolute inset-0 opacity-[0.06]"
        style="background-image: radial-gradient(circle, #ffffff 1px, transparent 1px); background-size: 24px 24px"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
          <!-- Content -->
          <div class="text-white text-center lg:text-left">
            <p class="text-sm font-semibold text-white/70 uppercase tracking-widest mb-2">Stay Updated</p>
            <h2 class="text-3xl lg:text-4xl font-display font-bold mb-3 leading-tight">
              Get Fresh Deals in<br>Your Inbox
            </h2>
            <p class="text-white/75 text-base">
              Subscribe for exclusive offers, new arrivals, seasonal picks, and weekly grocery deals.
            </p>
          </div>

          <!-- Newsletter form -->
          <div class="w-full max-w-md flex-shrink-0">
            <form @submit.prevent="subscribe" class="flex flex-col sm:flex-row gap-3">
              <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-white/50 pointer-events-none"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <input v-model="newsletterEmail" type="email" placeholder="Enter your email address"
                  required
                  class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white/15 border border-white/25 text-white placeholder-white/50 text-sm focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-white/50 transition-all backdrop-blur-sm" />
              </div>
              <button type="submit"
                class="px-7 py-3.5 rounded-2xl font-bold text-sm transition-all duration-200 hover:-translate-y-0.5 shadow-lg hover:shadow-xl whitespace-nowrap"
                style="background: white; color: var(--color-primary)">
                Subscribe
              </button>
            </form>
            <p v-if="subscribed" class="text-white/80 text-xs mt-3 flex items-center gap-1.5">
              <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              You're subscribed! Check your inbox for a welcome gift 🎁
            </p>
            <p v-else class="text-white/50 text-xs mt-3">
              No spam, ever. Unsubscribe at any time.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════════
        MAIN FOOTER COLUMNS
    ═══════════════════════════════════════════════ -->
    <div class="bg-charcoal text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

          <!-- Brand column -->
          <div class="lg:col-span-1">
            <Link href="/" class="inline-flex mb-5">
              <img src="/logo/logo.svg" alt="GroceryStore" class="h-9 w-auto brightness-0 invert" />
            </Link>
            <p class="text-gray-400 text-sm leading-relaxed mb-6">
              Fresh groceries, dairy, snacks, and daily essentials delivered fast and reliably to your doorstep. Quality you can trust.
            </p>
            <!-- Social Links -->
            <div class="flex items-center gap-2.5">
              <a href="#" aria-label="Facebook"
                class="w-9 h-9 rounded-xl bg-white/8 hover:bg-primary flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 border border-white/5">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
              </a>
              <a href="#" aria-label="Instagram"
                class="w-9 h-9 rounded-xl bg-white/8 hover:bg-primary flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 border border-white/5">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
              </a>
              <a href="#" aria-label="Twitter / X"
                class="w-9 h-9 rounded-xl bg-white/8 hover:bg-primary flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 border border-white/5">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                </svg>
              </a>
              <a href="#" aria-label="WhatsApp"
                class="w-9 h-9 rounded-xl bg-white/8 hover:bg-primary flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 border border-white/5">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
              </a>
            </div>
          </div>

          <!-- Quick Links -->
          <div>
            <h4 class="font-heading font-bold text-white mb-5 text-sm uppercase tracking-widest">Quick Links</h4>
            <ul class="space-y-2.5">
              <li v-for="link in quickLinks" :key="link.href">
                <Link :href="link.href"
                  class="text-gray-400 hover:text-primary text-sm transition-colors flex items-center gap-2.5 group">
                  <span class="w-1.5 h-1.5 rounded-full bg-gray-700 group-hover:bg-primary transition-colors shrink-0"></span>
                  {{ link.label }}
                </Link>
              </li>
            </ul>
          </div>

          <!-- Categories -->
          <div>
            <h4 class="font-heading font-bold text-white mb-5 text-sm uppercase tracking-widest">Categories</h4>
            <ul class="space-y-2.5">
              <li v-for="cat in categories" :key="cat.slug">
                <Link :href="`/shop?category=${cat.slug}`"
                  class="text-gray-400 hover:text-primary text-sm transition-colors flex items-center gap-2.5 group">
                  <span class="w-1.5 h-1.5 rounded-full bg-gray-700 group-hover:bg-primary transition-colors shrink-0"></span>
                  {{ cat.label }}
                </Link>
              </li>
            </ul>
          </div>

          <!-- Contact Info -->
          <div>
            <h4 class="font-heading font-bold text-white mb-5 text-sm uppercase tracking-widest">Contact Us</h4>
            <ul class="space-y-3.5 mb-5">
              <li class="flex items-start gap-3 text-sm text-gray-400">
                <svg class="w-4 h-4 text-primary mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                123 Green Market Lane, Dhaka 1200, Bangladesh
              </li>
              <li class="flex items-center gap-3 text-sm text-gray-400">
                <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                +880 1XXX-XXXXXX
              </li>
              <li class="flex items-center gap-3 text-sm text-gray-400">
                <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                hello@groceryshop.com
              </li>
              <li class="flex items-center gap-3 text-sm text-gray-400">
                <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Daily: 8:00 AM – 10:00 PM
              </li>
            </ul>

            <!-- Call CTA -->
            <a href="tel:+88001XXXXXXXXX"
              class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5"
              style="background: linear-gradient(135deg, #2E9D63, #1B5E3B); color: white">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              Call Us Now
            </a>
          </div>
        </div>
      </div>

      <!-- Bottom bar -->
      <div class="border-t border-white/8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500">
              © {{ new Date().getFullYear() }} GroceryShop. All rights reserved.
            </p>
            <!-- Trust badges -->
            <div class="flex items-center gap-2 flex-wrap justify-center">
              <span class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-gray-600 bg-white/5 border border-white/8 px-2.5 py-1 rounded-lg">
                <svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                SSL Secured
              </span>
              <span class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-gray-600 bg-white/5 border border-white/8 px-2.5 py-1 rounded-lg">
                <svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Safe Checkout
              </span>
              <span class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-gray-600 bg-white/5 border border-white/8 px-2.5 py-1 rounded-lg">
                <svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Quality Guaranteed
              </span>
            </div>
            <!-- Policy links -->
            <div class="flex items-center gap-4">
              <Link href="/privacy-policy" class="text-xs text-gray-600 hover:text-primary transition-colors">Privacy</Link>
              <Link href="/terms-conditions" class="text-xs text-gray-600 hover:text-primary transition-colors">Terms</Link>
              <Link href="/faq" class="text-xs text-gray-600 hover:text-primary transition-colors">FAQ</Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const newsletterEmail = ref('');
const subscribed = ref(false);

function subscribe() {
  if (newsletterEmail.value.trim()) {
    subscribed.value = true;
    newsletterEmail.value = '';
  }
}

const quickLinks = [
  { href: '/', label: 'Home' },
  { href: '/shop', label: 'Shop' },
  { href: '/about', label: 'About Us' },
  { href: '/bulk-order', label: 'Bulk Orders' },
  { href: '/contact', label: 'Contact' },
  { href: '/track-order', label: 'Track Order' },
  { href: '/faq', label: 'FAQ' },
];

const categories = [
  { slug: 'fresh-vegetables', label: 'Fresh Vegetables' },
  { slug: 'fresh-fruits', label: 'Fresh Fruits' },
  { slug: 'dairy-eggs', label: 'Dairy & Eggs' },
  { slug: 'snacks-beverages', label: 'Snacks & Beverages' },
  { slug: 'meat-fish', label: 'Meat & Fish' },
  { slug: 'household-essentials', label: 'Household Essentials' },
];
</script>
