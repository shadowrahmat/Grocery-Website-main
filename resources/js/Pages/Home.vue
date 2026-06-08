<template>
  <MainLayout>
    <Head title="Fresh Groceries Delivered to Your Doorstep" />

    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden">
      <!-- Background -->
      <div class="absolute inset-0 gradient-hero"></div>
      <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=60 height=60 viewBox=0 0 60 60 xmlns=http://www.w3.org/2000/svg%3E%3Cg fill=none fill-rule=evenodd%3E%3Cg fill=%23ffffff fill-opacity=0.4%3E%3Cpath d=M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>

      <!-- Decorative circles -->
      <div class="absolute top-20 right-20 w-64 h-64 rounded-full opacity-10 bg-white blur-3xl"></div>
      <div class="absolute bottom-20 left-10 w-48 h-48 rounded-full opacity-10 bg-white blur-3xl"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <!-- Content -->
          <div class="text-white">
            <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-medium mb-6 border border-white/30">
              <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
              Free delivery on orders above ৳500
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-display font-bold leading-tight mb-6">
              Fresh Groceries<br>
              <span class="text-green-300">Delivered to</span><br>
              Your Doorstep
            </h1>
            <p class="text-white/80 text-lg leading-relaxed mb-8 max-w-lg">
              Shop fresh fruits, vegetables, dairy, snacks, beverages, and daily essentials with fast and reliable delivery.
            </p>

            <!-- Trust Badges -->
            <div class="flex flex-wrap gap-3 mb-8">
              <span v-for="badge in trustBadges" :key="badge" class="flex items-center gap-1.5 text-white/80 text-sm bg-white/10 px-3 py-1.5 rounded-full border border-white/20">
                <svg class="w-3.5 h-3.5 text-green-300" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ badge }}
              </span>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
              <Link href="/shop" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-primary font-semibold rounded-2xl hover:bg-green-50 transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                Shop Now
              </Link>
              <Link href="/shop?category=fresh-vegetables" class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-white/60 text-white font-semibold rounded-2xl hover:bg-white/10 transition-all duration-200 text-lg">
                Order Fresh Produce
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
              </Link>
            </div>
          </div>

          <!-- Stats Cards -->
          <div class="hidden lg:grid grid-cols-2 gap-4">
            <div v-for="stat in heroStats" :key="stat.label"
              class="bg-white/15 backdrop-blur-md rounded-2xl p-5 border border-white/20 hover:-translate-y-1 transition-transform duration-300"
              :class="stat.span ? 'col-span-2' : ''"
            >
              <div class="text-4xl mb-2">{{ stat.emoji }}</div>
              <div class="text-2xl font-bold text-white font-heading">{{ stat.value }}</div>
              <div class="text-white/70 text-sm mt-1">{{ stat.label }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Wave -->
      <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0 60L48 50C96 40 192 20 288 15C384 10 480 20 576 25C672 30 768 30 864 25C960 20 1056 10 1152 10C1248 10 1344 20 1392 25L1440 30V60H0Z" fill="#F7FBF8"/>
        </svg>
      </div>
    </section>

    <!-- Featured Categories -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Categories"
          title="Explore Our Grocery Categories"
          description="From fresh produce to pantry essentials, discover everything you need for your home in one place."
        />
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mt-12">
          <CategoryCard v-for="cat in categories" :key="cat.id" :category="cat" />
        </div>
      </div>
    </section>

    <!-- Popular Products -->
    <section class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
          <SectionHeader
            label="Best Sellers"
            title="Popular Grocery Picks"
            description="A handpicked collection of customer favorite grocery items for everyday shopping."
            class="mb-0"
          />
          <Link href="/shop" class="hidden sm:flex items-center gap-2 text-sm font-medium text-primary hover:text-primary-dark transition-colors">
            View All
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </Link>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
          <ProductCard v-for="product in popularProducts" :key="product.id" :product="product" />
        </div>
      </div>
    </section>

    <!-- Quality Promise -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Our Promise"
          title="Freshness You Can Trust"
          description="Every grocery item is carefully selected, hygienically packed, and delivered fresh to ensure the best quality for your family."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-12">
          <div v-for="promise in qualityPromises" :key="promise.title"
            class="group text-center p-8 rounded-2xl bg-white border border-border hover:border-primary/20 transition-all duration-300 hover:-translate-y-1 shadow-card hover:shadow-card-hover"
          >
            <div class="w-14 h-14 rounded-2xl gradient-primary flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-md">
              <span class="text-2xl">{{ promise.emoji }}</span>
            </div>
            <h3 class="font-heading font-semibold text-charcoal mb-2">{{ promise.title }}</h3>
            <p class="text-muted text-sm leading-relaxed">{{ promise.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- New Products -->
    <section v-if="newProducts.length" class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
          <SectionHeader
            label="New Arrivals"
            title="Fresh Additions This Week"
            description="Discover our latest grocery additions sourced fresh for your family."
            class="mb-0"
          />
          <Link href="/shop?filter=new" class="hidden sm:flex items-center gap-2 text-sm font-medium text-primary hover:text-primary-dark transition-colors">
            View All
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </Link>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
          <ProductCard v-for="product in newProducts" :key="product.id" :product="product" />
        </div>
      </div>
    </section>

    <!-- Fast Delivery Section -->
    <section class="py-20 bg-charcoal text-white relative overflow-hidden">
      <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-primary/10 blur-3xl"></div>
      <div class="absolute bottom-0 left-0 w-64 h-64 rounded-full bg-primary/5 blur-3xl"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <span class="inline-block text-sm font-semibold text-green-400 bg-green-400/10 px-4 py-1.5 rounded-full mb-4 border border-green-400/20">Fast Delivery</span>
            <h2 class="text-4xl lg:text-5xl font-display font-bold leading-tight mb-6">
              Fast & Reliable<br><span class="text-green-400">Grocery Delivery</span>
            </h2>
            <p class="text-gray-400 text-lg leading-relaxed mb-8">
              Get your groceries delivered quickly and safely to your doorstep with smooth ordering and tracking support.
            </p>
            <div class="grid grid-cols-2 gap-4 mb-8">
              <div v-for="feat in deliveryFeatures" :key="feat" class="flex items-center gap-3 text-gray-300 text-sm">
                <svg class="w-5 h-5 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ feat }}
              </div>
            </div>
            <Link href="/shop" class="btn-primary text-lg px-8 py-4">Start Shopping</Link>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div v-for="(card, i) in deliveryCards" :key="i" class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/10 hover:-translate-y-1 transition-transform duration-300">
              <div class="text-3xl mb-3">{{ card.emoji }}</div>
              <div class="font-semibold text-white font-heading">{{ card.title }}</div>
              <div class="text-gray-400 text-sm mt-1">{{ card.desc }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Bulk Order Section -->
    <section class="py-20 bg-beige relative overflow-hidden">
      <div class="absolute inset-0 opacity-30" style="background: radial-gradient(circle at 30% 50%, rgba(46,157,99,0.1) 0%, transparent 60%)"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto text-center">
          <span class="inline-block text-sm font-semibold text-primary bg-primary/10 px-4 py-1.5 rounded-full mb-4 border border-primary/20">Bulk Orders</span>
          <h2 class="text-4xl font-display font-bold text-charcoal mb-4">
            Bulk Grocery Solutions for<br>Offices & Events
          </h2>
          <p class="text-muted text-lg leading-relaxed mb-8">
            Need grocery supplies, snacks, beverages, or essentials for offices, restaurants, events, or institutions? We support bulk and wholesale orders with reliable service.
          </p>
          <Link href="/bulk-order" class="btn-primary text-lg px-8 py-4 inline-flex">
            Request Bulk Order
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </Link>
        </div>
      </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Why Us"
          title="Why Customers Choose Our Grocery Shop"
          description="We deliver freshness, quality, and convenience right to your home."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">
          <div v-for="(reason, i) in whyUs" :key="i"
            class="flex gap-4 p-6 rounded-2xl bg-white border border-border hover:border-primary/20 transition-all duration-300 hover:-translate-y-0.5 shadow-card hover:shadow-card-hover"
          >
            <div class="w-12 h-12 rounded-xl gradient-primary flex items-center justify-center shrink-0 shadow-sm">
              <span class="text-xl">{{ reason.emoji }}</span>
            </div>
            <div>
              <h3 class="font-heading font-semibold text-charcoal mb-1">{{ reason.title }}</h3>
              <p class="text-muted text-sm leading-relaxed">{{ reason.desc }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section v-if="reviews.length" class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Reviews"
          title="What Our Customers Say"
          description="Real experiences from our valued grocery shoppers."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">
          <TestimonialCard v-for="review in reviews" :key="review.id" :review="review" />
        </div>
      </div>
    </section>

    <!-- Community Section -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <span class="inline-block text-sm font-semibold text-primary bg-primary/10 px-4 py-1.5 rounded-full mb-4 border border-primary/20">Community</span>
            <h2 class="text-4xl font-display font-bold text-charcoal mb-4">Supporting Local Communities</h2>
            <p class="text-muted text-lg leading-relaxed mb-6">
              We partner with local farmers and suppliers to ensure fresh products while supporting sustainable local businesses and communities.
            </p>
            <ul class="space-y-3 mb-8">
              <li v-for="point in communityPoints" :key="point" class="flex items-center gap-3 text-charcoal">
                <svg class="w-5 h-5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ point }}
              </li>
            </ul>
            <Link href="/about" class="btn-outline inline-flex">Learn More</Link>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl overflow-hidden aspect-[4/5] bg-gradient-to-br from-mint to-primary/20 flex items-center justify-center">
              <span class="text-7xl">🌿</span>
            </div>
            <div class="space-y-4 pt-8">
              <div class="rounded-2xl overflow-hidden aspect-square bg-gradient-to-br from-beige to-orange/20 flex items-center justify-center">
                <span class="text-5xl">🥬</span>
              </div>
              <div class="rounded-2xl overflow-hidden aspect-square bg-gradient-to-br from-charcoal to-primary-dark flex items-center justify-center">
                <span class="text-5xl">🤝</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Location Section -->
    <section class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Location"
          title="Visit Our Grocery Store"
          description="Visit our outlet or order online for fresh groceries and daily essentials."
        />
        <div class="grid lg:grid-cols-3 gap-8 mt-12">
          <div class="lg:col-span-2">
            <div class="rounded-2xl overflow-hidden bg-mint h-80 flex items-center justify-center shadow-card">
              <div class="text-center text-muted">
                <svg class="w-16 h-16 mx-auto mb-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <p class="font-semibold text-charcoal">123 Green Market Lane, Dhaka</p>
                <p class="text-sm mt-1">Google Maps integration available</p>
              </div>
            </div>
          </div>
          <div class="space-y-4">
            <div v-for="info in contactInfo" :key="info.label" class="flex gap-4 p-5 rounded-2xl bg-white border border-border shadow-card">
              <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center shrink-0">
                <span class="text-lg">{{ info.emoji }}</span>
              </div>
              <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-wide">{{ info.label }}</p>
                <p class="text-charcoal font-medium text-sm mt-0.5">{{ info.value }}</p>
              </div>
            </div>
            <a href="tel:+88001XXXXXXXXX" class="btn-primary w-full justify-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
              Call Us Now
            </a>
          </div>
        </div>
      </div>
    </section>

  </MainLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import CategoryCard from '@/Components/CategoryCard.vue';
import TestimonialCard from '@/Components/TestimonialCard.vue';
import SectionHeader from '@/Components/SectionHeader.vue';

defineProps({
  categories: Array,
  popularProducts: Array,
  featuredProducts: Array,
  newProducts: Array,
  reviews: Array,
  banners: Array,
});

const trustBadges = ['Fresh products', 'Fast delivery', 'Daily essentials', 'Trusted quality'];

const heroStats = [
  { emoji: '🛒', value: '5,000+', label: 'Happy Customers', span: false },
  { emoji: '🥬', value: '500+', label: 'Fresh Products', span: false },
  { emoji: '🚴', value: 'Same Day', label: 'Delivery Available', span: true },
];

const qualityPromises = [
  { emoji: '🌱', title: 'Fresh Daily Stock', desc: 'We restock daily with the freshest produce from local farms and suppliers.' },
  { emoji: '✅', title: 'Quality Checked', desc: 'Every product undergoes strict quality inspection before reaching your door.' },
  { emoji: '📦', title: 'Hygienic Packaging', desc: 'All products are packed hygienically to maintain freshness and safety.' },
  { emoji: '🚀', title: 'Fast Delivery', desc: 'Quick delivery to your doorstep so your groceries arrive fresh and on time.' },
];

const deliveryFeatures = [
  'Same-day delivery available',
  'Real-time order tracking',
  'Free delivery above ৳500',
  'Carefully packed orders',
  'Trained delivery team',
  'Safe & contactless delivery',
];

const deliveryCards = [
  { emoji: '⚡', title: 'Express Delivery', desc: 'Get your order within hours' },
  { emoji: '📍', title: 'Live Tracking', desc: 'Track your order in real-time' },
  { emoji: '💰', title: 'Free Delivery', desc: 'On orders above ৳500' },
  { emoji: '🔒', title: 'Safe & Secure', desc: 'Contactless delivery option' },
];

const whyUs = [
  { emoji: '🌿', title: 'Fresh Groceries Sourced Daily', desc: 'We source fresh produce every day to ensure maximum freshness and quality.' },
  { emoji: '🛍️', title: 'Wide Range of Products', desc: 'From fresh produce to household essentials, we have everything you need.' },
  { emoji: '💻', title: 'Easy Online Shopping', desc: 'Browse, select, and checkout with our smooth and intuitive shopping experience.' },
  { emoji: '🚀', title: 'Fast Delivery Support', desc: 'Quick and reliable delivery to get your groceries when you need them.' },
  { emoji: '📦', title: 'Bulk Order Services', desc: 'Special wholesale pricing and service for offices, restaurants, and events.' },
  { emoji: '⭐', title: 'Trusted Quality Assurance', desc: 'Every product is carefully inspected to meet our quality standards.' },
];

const communityPoints = [
  'Partnered with 50+ local farmers',
  'Supporting sustainable farming practices',
  'Fair trade pricing for producers',
  'Community food programs',
];

const contactInfo = [
  { emoji: '📍', label: 'Address', value: '123 Green Market Lane, Dhaka 1200' },
  { emoji: '📞', label: 'Phone', value: '+880 1XXX-XXXXXX' },
  { emoji: '🕐', label: 'Hours', value: 'Daily: 8:00 AM - 10:00 PM' },
];
</script>
