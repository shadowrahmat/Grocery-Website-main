<template>
  <MainLayout>
    <Head title="About Us" />

    <!-- Hero -->
    <section class="relative py-24 gradient-hero text-white overflow-hidden">
      <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.3) 0%, transparent 50%)"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block text-sm font-semibold text-green-300 bg-white/10 px-4 py-1.5 rounded-full mb-4 border border-white/20">About Us</span>
        <h1 class="text-4xl lg:text-6xl font-display font-bold mb-4">
          More Than a Grocery Store.<br>
          <span class="text-green-300">A Better Shopping Experience.</span>
        </h1>
        <p class="text-white/80 text-xl max-w-2xl mx-auto leading-relaxed">
          We bring together fresh products, convenient shopping, and trusted service to make daily grocery shopping easier for every family.
        </p>
      </div>
    </section>

    <!-- Our Story -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <span class="inline-block text-sm font-semibold text-primary bg-mint px-4 py-1.5 rounded-full mb-4">Our Story</span>
            <h2 class="text-4xl font-display font-bold text-charcoal mb-6">How We Started</h2>
            <p class="text-muted text-lg leading-relaxed mb-4">
              Our Grocery Shop was created to provide fresh, affordable, and high-quality grocery products for families, offices, and communities. From fruits and vegetables to dairy, snacks, beverages, and household essentials, we aim to make shopping convenient and reliable.
            </p>
            <p class="text-muted leading-relaxed mb-6">
              We believe grocery shopping should be simple, trustworthy, and enjoyable while supporting local suppliers and communities. Our journey began with a simple goal: to bring the freshest groceries directly to your doorstep.
            </p>
            <div class="grid grid-cols-3 gap-6">
              <div v-for="stat in storyStats" :key="stat.label" class="text-center p-4 rounded-2xl bg-white border border-border shadow-card">
                <div class="text-2xl font-bold text-primary font-heading">{{ stat.value }}</div>
                <div class="text-xs text-muted mt-1">{{ stat.label }}</div>
              </div>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="aspect-[4/5] rounded-2xl bg-gradient-to-br from-mint to-primary/30 flex items-center justify-center">
              <span class="text-8xl">🥬</span>
            </div>
            <div class="space-y-4 pt-8">
              <div class="aspect-square rounded-2xl bg-gradient-to-br from-beige to-orange/20 flex items-center justify-center">
                <span class="text-5xl">🍎</span>
              </div>
              <div class="aspect-square rounded-2xl bg-gradient-to-br from-charcoal/10 to-primary/20 flex items-center justify-center">
                <span class="text-5xl">🚴</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 gap-8">
          <div class="p-8 rounded-2xl gradient-hero text-white">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mb-4">
              <span class="text-2xl">🎯</span>
            </div>
            <h3 class="font-heading font-bold text-2xl mb-3">Our Mission</h3>
            <p class="text-white/80 leading-relaxed">To make grocery shopping easier, fresher, and more accessible for every household. We are committed to delivering quality products with convenience and reliability.</p>
          </div>
          <div class="p-8 rounded-2xl bg-white border border-border shadow-card">
            <div class="w-12 h-12 rounded-xl gradient-primary flex items-center justify-center mb-4 shadow-md">
              <span class="text-2xl">🔭</span>
            </div>
            <h3 class="font-heading font-bold text-2xl text-charcoal mb-3">Our Vision</h3>
            <p class="text-muted leading-relaxed">To become a trusted modern grocery ecommerce brand known for quality products, customer satisfaction, and reliable delivery. We envision a world where fresh groceries are accessible to all.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- What We Offer -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader label="What We Offer" title="Complete Grocery Solutions" description="From fresh produce to household essentials, we have everything your family needs." />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">
          <div v-for="offer in offers" :key="offer.title" class="card p-6 group hover:-translate-y-1">
            <div class="w-14 h-14 rounded-2xl gradient-primary flex items-center justify-center mb-4 shadow-md group-hover:scale-110 transition-transform">
              <span class="text-3xl">{{ offer.emoji }}</span>
            </div>
            <h3 class="font-heading font-semibold text-charcoal mb-2">{{ offer.title }}</h3>
            <p class="text-muted text-sm leading-relaxed">{{ offer.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-20 gradient-hero text-white text-center">
      <div class="max-w-2xl mx-auto px-4">
        <h2 class="text-4xl font-display font-bold mb-4">Ready to Start Shopping?</h2>
        <p class="text-white/80 text-lg mb-8">Experience the freshest groceries delivered to your doorstep.</p>
        <Link href="/shop" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-primary font-bold rounded-2xl hover:bg-green-50 transition-all shadow-lg hover:-translate-y-0.5 text-lg">
          Shop Now
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </Link>
      </div>
    </section>
  </MainLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import SectionHeader from '@/Components/SectionHeader.vue';

const storyStats = [
  { value: '5000+', label: 'Happy Customers' },
  { value: '500+', label: 'Products' },
  { value: '50+', label: 'Local Suppliers' },
];

const offers = [
  { emoji: '🥬', title: 'Fresh Fruits & Vegetables', desc: 'Farm-fresh produce sourced daily from local farms for maximum freshness.' },
  { emoji: '🥛', title: 'Dairy & Eggs', desc: 'Premium dairy products and farm-fresh eggs delivered fresh to your door.' },
  { emoji: '🍿', title: 'Snacks & Beverages', desc: 'Wide selection of snacks, drinks, and beverages for every taste.' },
  { emoji: '🏠', title: 'Household Essentials', desc: 'Everything you need to keep your home clean and running smoothly.' },
  { emoji: '🥩', title: 'Meat & Fish', desc: 'Fresh, high-quality meat and fish products sourced responsibly.' },
  { emoji: '📦', title: 'Bulk Orders', desc: 'Special pricing and service for offices, restaurants, and large-scale orders.' },
];
</script>
