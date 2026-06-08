<template>
  <MainLayout>
    <Head title="Fresh Groceries Delivered to Your Doorstep" />

    <!-- ═══════════════════════════════════════════════
        HERO SECTION — Premium full-viewport
    ═══════════════════════════════════════════════ -->
    <section class="relative min-h-[92vh] flex items-center overflow-hidden"
      style="background: linear-gradient(145deg, #071a0e 0%, #0e2d1a 25%, #1B5E3B 60%, #237a4a 85%, #2E9D63 100%)">

      <!-- Decorative background elements -->
      <div class="absolute -top-40 -right-40 w-[700px] h-[700px] rounded-full opacity-[0.15] blur-3xl pointer-events-none"
        style="background: radial-gradient(circle, #4ade80 0%, transparent 65%)"></div>
      <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] rounded-full opacity-[0.12] blur-3xl pointer-events-none"
        style="background: radial-gradient(circle, #86efac 0%, transparent 65%)"></div>
      <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] rounded-full opacity-[0.04] blur-3xl pointer-events-none"
        style="background: radial-gradient(circle, #ffffff 0%, transparent 60%)"></div>

      <!-- Dot pattern overlay -->
      <div class="absolute inset-0 opacity-[0.04] pointer-events-none"
        style="background-image: radial-gradient(circle, #ffffff 1px, transparent 1px); background-size: 28px 28px">
      </div>

      <!-- Hero content -->
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="grid lg:grid-cols-2 gap-12 xl:gap-16 items-center">

          <!-- LEFT: Content -->
          <div class="text-white">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-sm font-medium mb-8">
              <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
              Now delivering across Dhaka
            </div>

            <!-- Headline -->
            <h1 class="font-display font-bold leading-[1.05] mb-6"
              style="font-size: clamp(2.5rem, 5vw, 4.25rem)">
              Farm Fresh<br>
              <span class="hero-gradient-text">Groceries</span><br>
              Delivered Daily
            </h1>

            <!-- Sub description -->
            <p class="text-white/75 text-lg leading-relaxed mb-8 max-w-xl">
              Shop fresh fruits, vegetables, dairy, and daily essentials.
              We source directly from local farms and deliver right to your doorstep — fast and fresh.
            </p>

            <!-- Trust pills -->
            <div class="flex flex-wrap gap-2.5 mb-9">
              <span v-for="badge in trustBadges" :key="badge"
                class="flex items-center gap-1.5 text-white/80 text-sm bg-white/10 border border-white/15 px-3.5 py-1.5 rounded-full backdrop-blur-sm">
                <svg class="w-3.5 h-3.5 text-green-300 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ badge }}
              </span>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-3.5 mb-10">
              <Link href="/shop"
                class="inline-flex items-center justify-center gap-2.5 px-8 py-4 bg-white font-bold rounded-2xl transition-all duration-200 text-base shadow-xl shadow-black/20 hover:shadow-2xl hover:-translate-y-0.5 hover:bg-green-50"
                style="color: var(--color-primary)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Shop Now
              </Link>
              <Link href="/shop?category=fresh-vegetables"
                class="inline-flex items-center justify-center gap-2.5 px-8 py-4 border-2 border-white/50 text-white font-bold rounded-2xl hover:bg-white/10 transition-all duration-200 text-base backdrop-blur-sm">
                Browse Categories
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
              </Link>
            </div>

            <!-- Social proof -->
            <div class="flex flex-wrap items-center gap-5 pt-8 border-t border-white/10">
              <div class="flex items-center gap-3">
                <div class="flex -space-x-2.5">
                  <div class="w-9 h-9 rounded-full border-2 border-white/60 flex items-center justify-center text-sm font-bold"
                    style="background: linear-gradient(135deg, #34d399, #059669)">R</div>
                  <div class="w-9 h-9 rounded-full border-2 border-white/60 flex items-center justify-center text-sm font-bold"
                    style="background: linear-gradient(135deg, #fb923c, #dc2626)">K</div>
                  <div class="w-9 h-9 rounded-full border-2 border-white/60 flex items-center justify-center text-sm font-bold"
                    style="background: linear-gradient(135deg, #60a5fa, #7c3aed)">N</div>
                  <div class="w-9 h-9 rounded-full border-2 border-white/60 bg-white/20 flex items-center justify-center text-xs font-bold text-white">+</div>
                </div>
                <div>
                  <div class="flex text-yellow-300 mb-0.5">
                    <svg v-for="i in 5" :key="i" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                  </div>
                  <p class="text-white/65 text-xs">Trusted by <strong class="text-white">5,000+</strong> happy customers</p>
                </div>
              </div>
              <div class="hidden md:flex items-center gap-5 text-white/55 text-xs font-medium">
                <span class="flex items-center gap-1.5 text-white/75">
                  <span class="text-green-400 text-base">✓</span> 500+ Products
                </span>
                <span class="w-px h-4 bg-white/20"></span>
                <span class="flex items-center gap-1.5 text-white/75">
                  <span class="text-green-400 text-base">✓</span> Same Day Delivery
                </span>
                <span class="w-px h-4 bg-white/20"></span>
                <span class="flex items-center gap-1.5 text-white/75">
                  <span class="text-green-400 text-base">✓</span> Quality Guaranteed
                </span>
              </div>
            </div>
          </div>

          <!-- RIGHT: Category showcase cards -->
          <div class="hidden lg:grid grid-cols-2 gap-4">
            <!-- Card 1: Fresh Vegetables -->
            <Link href="/shop?category=fresh-vegetables"
              class="relative overflow-hidden rounded-3xl p-6 cursor-pointer group hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl"
              style="background: linear-gradient(145deg, #14532d 0%, #166534 60%, #16a34a 100%); min-height: 240px">
              <span class="absolute -bottom-6 -right-4 text-[8rem] opacity-20 group-hover:opacity-30 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-500 select-none leading-none">🥬</span>
              <div class="relative">
                <span class="text-5xl">🥬</span>
                <h3 class="mt-3 font-heading font-bold text-white text-lg leading-tight">Fresh Vegetables</h3>
                <p class="text-green-200/80 text-sm mt-1">Sourced daily from farms</p>
                <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-green-100 bg-white/15 px-3 py-1.5 rounded-full">
                  <span class="w-1.5 h-1.5 bg-green-300 rounded-full animate-pulse"></span>
                  200+ varieties
                </div>
              </div>
            </Link>

            <!-- Card 2: Fresh Fruits (offset) -->
            <Link href="/shop?category=fresh-fruits"
              class="relative overflow-hidden rounded-3xl p-6 cursor-pointer group hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl mt-8"
              style="background: linear-gradient(145deg, #7c2d12 0%, #9a3412 60%, #c2410c 100%); min-height: 200px">
              <span class="absolute -bottom-6 -right-4 text-[8rem] opacity-20 group-hover:opacity-30 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-500 select-none leading-none">🍎</span>
              <div class="relative">
                <span class="text-5xl">🍎</span>
                <h3 class="mt-3 font-heading font-bold text-white text-lg leading-tight">Fresh Fruits</h3>
                <p class="text-orange-200/80 text-sm mt-1">Seasonal & sweet picks</p>
                <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-orange-100 bg-white/15 px-3 py-1.5 rounded-full">
                  <span class="w-1.5 h-1.5 bg-orange-300 rounded-full animate-pulse"></span>
                  150+ varieties
                </div>
              </div>
            </Link>

            <!-- Card 3: Dairy -->
            <Link href="/shop?category=dairy-eggs"
              class="relative overflow-hidden rounded-3xl p-6 cursor-pointer group hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl"
              style="background: linear-gradient(145deg, #0c4a6e 0%, #0369a1 60%, #0ea5e9 100%); min-height: 190px">
              <span class="absolute -bottom-6 -right-4 text-[8rem] opacity-20 group-hover:opacity-30 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-500 select-none leading-none">🥛</span>
              <div class="relative">
                <span class="text-5xl">🥛</span>
                <h3 class="mt-3 font-heading font-bold text-white text-base leading-tight">Dairy & Eggs</h3>
                <p class="text-sky-200/80 text-xs mt-1">Farm fresh daily</p>
              </div>
            </Link>

            <!-- Card 4: Shop All CTA -->
            <Link href="/shop"
              class="relative overflow-hidden rounded-3xl p-6 cursor-pointer group hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl mt-5"
              style="background: linear-gradient(145deg, #1F1B24 0%, #2d2638 60%, #3b3052 100%)">
              <span class="absolute -bottom-6 -right-4 text-[8rem] opacity-10 group-hover:opacity-20 transition-all duration-500 select-none leading-none">🛒</span>
              <div class="relative">
                <div class="w-12 h-12 rounded-2xl bg-primary/25 flex items-center justify-center mb-3">
                  <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                </div>
                <h3 class="font-heading font-bold text-white text-base leading-tight">Shop All Products</h3>
                <p class="text-gray-400 text-xs mt-1">500+ products in store</p>
                <div class="mt-4 flex items-center gap-2 font-semibold text-sm group-hover:gap-3 transition-all duration-200"
                  style="color: var(--color-primary)">
                  Browse All
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                  </svg>
                </div>
              </div>
            </Link>
          </div>
        </div>
      </div>

      <!-- Bottom wave -->
      <div class="absolute bottom-0 left-0 right-0 pointer-events-none">
        <svg viewBox="0 0 1440 72" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full">
          <path d="M0 72L60 60C120 48 240 24 360 18C480 12 600 24 720 30C840 36 960 36 1080 30C1200 24 1320 12 1380 6L1440 0V72H0Z" fill="#F7FBF8"/>
        </svg>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        TRUST FEATURES STRIP
    ═══════════════════════════════════════════════ -->
    <section class="bg-light-bg border-b border-border py-0">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-border">
          <div v-for="feat in trustFeatures" :key="feat.title"
            class="flex items-center gap-3.5 py-5 px-5 xl:px-8 hover:bg-mint/30 transition-colors group">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110"
              :class="feat.bg">
              <svg class="w-5 h-5" :class="feat.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="feat.iconPath"/>
              </svg>
            </div>
            <div class="min-w-0">
              <p class="font-heading font-semibold text-charcoal text-sm">{{ feat.title }}</p>
              <p class="text-xs text-muted truncate">{{ feat.desc }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        CATEGORIES
    ═══════════════════════════════════════════════ -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
          <SectionHeader
            label="Categories"
            title="Explore Our Fresh Categories"
            description="From farm-fresh produce to pantry staples — everything your home needs."
            class="mb-0 text-left"
          />
          <Link href="/shop" class="hidden sm:flex items-center gap-2 text-sm font-semibold text-primary hover:text-primary-dark transition-colors shrink-0">
            View All
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </Link>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
          <CategoryCard v-for="cat in categories" :key="cat.id" :category="cat" />
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        POPULAR PRODUCTS
    ═══════════════════════════════════════════════ -->
    <section class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
          <SectionHeader
            label="Best Sellers"
            title="Popular Grocery Picks"
            description="Customer favorites — handpicked fresh products for everyday shopping."
            class="mb-0 text-left"
          />
          <Link href="/shop" class="hidden sm:flex items-center gap-2 text-sm font-semibold text-primary hover:text-primary-dark transition-colors shrink-0">
            View All
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </Link>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
          <ProductCard v-for="product in popularProducts" :key="product.id" :product="product" />
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        PROMO BANNER — Flash Deals
    ═══════════════════════════════════════════════ -->
    <section class="relative overflow-hidden py-16"
      style="background: linear-gradient(135deg, #1F1B24 0%, #0e2d1a 40%, #1B5E3B 100%)">
      <!-- Decorative blobs -->
      <div class="absolute top-0 right-0 w-64 h-64 rounded-full blur-3xl opacity-20"
        style="background: radial-gradient(circle, #4ade80, transparent)"></div>
      <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full blur-3xl opacity-10"
        style="background: radial-gradient(circle, #86efac, transparent)"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
          <!-- Content -->
          <div class="text-center lg:text-left">
            <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 text-green-300 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-5">
              <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
              Limited Time Deals
            </div>
            <h2 class="text-3xl lg:text-4xl font-display font-bold text-white mb-3 leading-tight">
              This Week's<br class="hidden lg:block"> <span class="hero-gradient-text">Special Offers</span>
            </h2>
            <p class="text-white/65 text-base max-w-md">
              Handpicked deals on the freshest produce. Limited quantities — shop before they're gone!
            </p>
          </div>

          <!-- Discount badges + CTA -->
          <div class="flex items-center gap-5">
            <div class="flex gap-4">
              <div v-for="deal in weeklyDeals" :key="deal.label"
                class="flex flex-col items-center justify-center rounded-3xl border border-white/20 backdrop-blur-sm hover:-translate-y-1 transition-transform duration-200 cursor-pointer"
                :style="`background: ${deal.bg}; width: 90px; height: 90px`">
                <span class="text-2xl font-display font-bold text-white leading-none">{{ deal.pct }}</span>
                <span class="text-white/70 text-xs font-medium mt-0.5">OFF</span>
                <span class="text-white/60 text-[10px] mt-1">{{ deal.label }}</span>
              </div>
            </div>
            <Link href="/shop"
              class="inline-flex items-center gap-2 px-7 py-4 bg-white font-bold rounded-2xl transition-all duration-200 shadow-xl hover:shadow-2xl hover:-translate-y-0.5 text-base whitespace-nowrap"
              style="color: var(--color-primary)">
              Shop Deals
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </Link>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        QUALITY PROMISE
    ═══════════════════════════════════════════════ -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Our Promise"
          title="Freshness You Can Always Trust"
          description="Every item is carefully selected, quality-checked, hygienically packed, and delivered fresh — because your family deserves the best."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-14">
          <div v-for="promise in qualityPromises" :key="promise.title"
            class="group text-center p-8 rounded-3xl bg-white border border-border hover:border-primary/20 transition-all duration-300 hover:-translate-y-2 shadow-card hover:shadow-card-hover relative overflow-hidden">
            <!-- Subtle bg gradient on hover -->
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-3xl"
              :style="`background: linear-gradient(180deg, ${promise.hoverBg} 0%, transparent 100%)`"></div>
            <div class="relative">
              <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform duration-300 shadow-md"
                :class="promise.iconBg">
                <svg class="w-7 h-7" :class="promise.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="promise.iconPath"/>
                </svg>
              </div>
              <h3 class="font-heading font-bold text-charcoal mb-2.5 text-base">{{ promise.title }}</h3>
              <p class="text-muted text-sm leading-relaxed">{{ promise.desc }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        NEW ARRIVALS (conditional)
    ═══════════════════════════════════════════════ -->
    <section v-if="newProducts?.length" class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
          <SectionHeader
            label="New Arrivals"
            title="Fresh Additions This Week"
            description="Discover our latest grocery additions — sourced fresh for your family."
            class="mb-0 text-left"
          />
          <Link href="/shop?filter=new" class="hidden sm:flex items-center gap-2 text-sm font-semibold text-primary hover:text-primary-dark transition-colors shrink-0">
            View All
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </Link>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
          <ProductCard v-for="product in newProducts" :key="product.id" :product="product" />
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        DELIVERY CTA SECTION
    ═══════════════════════════════════════════════ -->
    <section class="py-20 relative overflow-hidden"
      style="background: linear-gradient(135deg, #0e1f14 0%, #1F1B24 50%, #1a2d1e 100%)">
      <div class="absolute top-0 right-0 w-96 h-96 rounded-full blur-3xl opacity-[0.12]"
        style="background: radial-gradient(circle, #4ade80, transparent)"></div>
      <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full blur-3xl opacity-[0.08]"
        style="background: radial-gradient(circle, #2E9D63, transparent)"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-14 items-center">
          <!-- Content -->
          <div>
            <span class="inline-flex items-center gap-2 text-sm font-semibold text-green-400 bg-green-400/10 border border-green-400/20 px-4 py-1.5 rounded-full mb-6">
              <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
              Fast Delivery
            </span>
            <h2 class="text-4xl lg:text-5xl font-display font-bold text-white leading-tight mb-6">
              Fast & Reliable<br>
              <span style="background: linear-gradient(135deg, #86efac, #4ade80); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Grocery Delivery
              </span>
            </h2>
            <p class="text-gray-400 text-lg leading-relaxed mb-8">
              Order before noon, receive by evening. Our trained delivery team ensures your groceries arrive fresh, intact, and on time — every single order.
            </p>
            <div class="grid grid-cols-2 gap-3.5 mb-10">
              <div v-for="feat in deliveryFeatures" :key="feat"
                class="flex items-center gap-3 text-gray-300 text-sm">
                <div class="w-5 h-5 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
                  <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
                {{ feat }}
              </div>
            </div>
            <Link href="/shop" class="inline-flex items-center gap-2.5 px-8 py-4 font-bold rounded-2xl transition-all duration-200 text-base shadow-xl hover:shadow-2xl hover:-translate-y-0.5 text-white"
              style="background: linear-gradient(135deg, #2E9D63, #1B5E3B)">
              Start Shopping
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </Link>
          </div>

          <!-- Delivery cards grid -->
          <div class="grid grid-cols-2 gap-4">
            <div v-for="(card, i) in deliveryCards" :key="i"
              class="rounded-3xl p-5 border border-white/10 hover:-translate-y-1 transition-transform duration-300 backdrop-blur-sm"
              style="background: rgba(255,255,255,0.05)">
              <div class="w-10 h-10 rounded-2xl flex items-center justify-center mb-4"
                :class="card.iconBg">
                <svg class="w-5 h-5" :class="card.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="card.iconPath"/>
                </svg>
              </div>
              <div class="font-heading font-bold text-white text-sm mb-1">{{ card.title }}</div>
              <div class="text-gray-400 text-xs leading-relaxed">{{ card.desc }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        BULK ORDER
    ═══════════════════════════════════════════════ -->
    <section class="py-20 bg-beige relative overflow-hidden">
      <div class="absolute inset-0 opacity-20 pointer-events-none"
        style="background: radial-gradient(ellipse at 25% 50%, rgba(46,157,99,0.15) 0%, transparent 60%)"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto text-center">
          <span class="inline-flex items-center gap-2 text-sm font-semibold text-primary bg-primary/10 border border-primary/20 px-4 py-1.5 rounded-full mb-6">
            🏢 Bulk Orders
          </span>
          <h2 class="text-4xl font-display font-bold text-charcoal mb-4 leading-tight">
            Grocery Solutions for<br>Offices & Events
          </h2>
          <p class="text-muted text-lg leading-relaxed mb-9">
            Need grocery supplies, snacks, or essentials for your office, restaurant, event, or institution? We offer reliable bulk and wholesale ordering with dedicated support.
          </p>
          <Link href="/bulk-order"
            class="inline-flex items-center gap-2.5 px-8 py-4 font-bold rounded-2xl transition-all duration-200 text-base shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-white"
            style="background: linear-gradient(135deg, #2E9D63, #1B5E3B)">
            Request Bulk Order
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </Link>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        WHY CHOOSE US
    ═══════════════════════════════════════════════ -->
    <section class="py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Why Us"
          title="Why Customers Choose Us"
          description="We deliver freshness, quality, and convenience right to your home — every single time."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-14">
          <div v-for="(reason, i) in whyUs" :key="i"
            class="flex gap-4 p-6 rounded-3xl bg-white border border-border hover:border-primary/20 transition-all duration-300 hover:-translate-y-1 shadow-card hover:shadow-card-hover group">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110"
              :class="reason.iconBg">
              <svg class="w-5 h-5" :class="reason.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="reason.iconPath"/>
              </svg>
            </div>
            <div>
              <h3 class="font-heading font-bold text-charcoal mb-1.5 text-base">{{ reason.title }}</h3>
              <p class="text-muted text-sm leading-relaxed">{{ reason.desc }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        TESTIMONIALS (conditional)
    ═══════════════════════════════════════════════ -->
    <section v-if="reviews?.length" class="py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Reviews"
          title="What Our Customers Say"
          description="Real stories from real shoppers who trust us with their daily groceries."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-14">
          <TestimonialCard v-for="review in reviews" :key="review.id" :review="review" />
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        APP DOWNLOAD SECTION (NEW)
    ═══════════════════════════════════════════════ -->
    <section class="py-20 relative overflow-hidden"
      style="background: linear-gradient(145deg, #0d1f14 0%, #1F1B24 50%, #0d1f14 100%)">
      <div class="absolute top-0 left-1/4 w-96 h-96 rounded-full blur-3xl opacity-[0.12]"
        style="background: radial-gradient(circle, #4ade80, transparent)"></div>
      <div class="absolute bottom-0 right-1/4 w-72 h-72 rounded-full blur-3xl opacity-[0.10]"
        style="background: radial-gradient(circle, #2E9D63, transparent)"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-14 items-center">
          <!-- Content -->
          <div>
            <span class="inline-flex items-center gap-2 text-sm font-semibold text-green-400 bg-green-400/10 border border-green-400/20 px-4 py-1.5 rounded-full mb-6">
              📱 Mobile App
            </span>
            <h2 class="text-4xl lg:text-5xl font-display font-bold text-white leading-tight mb-5">
              Shop Smarter<br>
              <span style="background: linear-gradient(135deg, #86efac, #4ade80); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                On the Go
              </span>
            </h2>
            <p class="text-gray-400 text-lg leading-relaxed mb-8">
              Get exclusive app deals, track your orders in real-time, and enjoy a seamless grocery shopping experience — right from your pocket.
            </p>

            <!-- App features -->
            <ul class="space-y-3 mb-10">
              <li v-for="feat in appFeatures" :key="feat"
                class="flex items-center gap-3 text-gray-300 text-sm">
                <div class="w-5 h-5 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
                  <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
                {{ feat }}
              </li>
            </ul>

            <!-- Store badges -->
            <div class="flex flex-col sm:flex-row gap-3.5">
              <a href="#" class="flex items-center gap-3.5 px-5 py-3.5 rounded-2xl border border-white/20 hover:border-white/40 transition-all duration-200 hover:-translate-y-0.5 group"
                style="background: rgba(255,255,255,0.07)">
                <svg class="w-7 h-7 text-white shrink-0" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                </svg>
                <div>
                  <p class="text-white/50 text-[10px] uppercase tracking-widest leading-tight">Download on the</p>
                  <p class="text-white font-bold text-sm leading-tight">App Store</p>
                </div>
              </a>
              <a href="#" class="flex items-center gap-3.5 px-5 py-3.5 rounded-2xl border border-white/20 hover:border-white/40 transition-all duration-200 hover:-translate-y-0.5 group"
                style="background: rgba(255,255,255,0.07)">
                <svg class="w-7 h-7 text-white shrink-0" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M3.18 23.26c.26.14.56.22.88.22.39 0 .76-.1 1.09-.29L16.4 16.6l-2.95-2.95-10.27 9.61zm-1.43-1.19c-.1-.26-.16-.54-.16-.82V2.75c0-.3.06-.58.17-.84L12.9 12 1.75 22.07zm20.02-12.03l-2.63-1.51-3.24 3.24 3.18 3.18 2.7-1.55c.77-.44 1.2-1.16 1.2-1.89 0-.72-.43-1.42-1.21-1.47zm-17.99-7.8L16.41 7.4l-2.96 2.95-10.67-6.11z"/>
                </svg>
                <div>
                  <p class="text-white/50 text-[10px] uppercase tracking-widest leading-tight">Get it on</p>
                  <p class="text-white font-bold text-sm leading-tight">Google Play</p>
                </div>
              </a>
            </div>
          </div>

          <!-- Phone mockup (CSS art) -->
          <div class="flex items-center justify-center">
            <div class="relative">
              <!-- Phone frame -->
              <div class="w-56 h-[440px] rounded-[3rem] border-[5px] border-white/15 relative overflow-hidden shadow-2xl"
                style="background: linear-gradient(180deg, #0f2318 0%, #1B5E3B 100%)">
                <!-- Notch -->
                <div class="absolute top-3 left-1/2 -translate-x-1/2 w-24 h-5 bg-black/50 rounded-full z-10"></div>
                <!-- Status bar -->
                <div class="absolute top-0 left-0 right-0 h-8 bg-black/20"></div>
                <!-- App content sketch -->
                <div class="absolute inset-0 pt-10 px-3 pb-14">
                  <!-- Search bar -->
                  <div class="h-7 rounded-xl bg-white/15 mb-3 flex items-center px-2.5 gap-1.5">
                    <div class="w-2.5 h-2.5 rounded-full bg-white/30"></div>
                    <div class="h-2 w-20 rounded bg-white/20"></div>
                  </div>
                  <!-- Category pills -->
                  <div class="flex gap-1.5 mb-3 overflow-hidden">
                    <div class="h-5 w-14 rounded-full bg-primary/60"></div>
                    <div class="h-5 w-16 rounded-full bg-white/15"></div>
                    <div class="h-5 w-12 rounded-full bg-white/15"></div>
                  </div>
                  <!-- Product grid -->
                  <div class="grid grid-cols-2 gap-2 mb-3">
                    <div class="h-20 rounded-2xl bg-white/10 flex items-end p-2">
                      <div class="h-2 w-12 rounded bg-white/30"></div>
                    </div>
                    <div class="h-20 rounded-2xl bg-orange-900/40 flex items-end p-2">
                      <div class="h-2 w-10 rounded bg-white/30"></div>
                    </div>
                    <div class="h-20 rounded-2xl bg-sky-900/40 flex items-end p-2">
                      <div class="h-2 w-14 rounded bg-white/30"></div>
                    </div>
                    <div class="h-20 rounded-2xl bg-violet-900/40 flex items-end p-2">
                      <div class="h-2 w-8 rounded bg-white/30"></div>
                    </div>
                  </div>
                  <!-- List items -->
                  <div class="space-y-2">
                    <div class="h-3 w-full rounded bg-white/10"></div>
                    <div class="h-3 w-4/5 rounded bg-white/10"></div>
                    <div class="h-3 w-3/5 rounded bg-white/10"></div>
                  </div>
                </div>
                <!-- Bottom nav bar -->
                <div class="absolute bottom-0 left-0 right-0 h-12 flex items-center justify-around px-5"
                  style="background: rgba(0,0,0,0.4); backdrop-filter: blur(8px)">
                  <div class="w-4 h-4 rounded bg-white/20"></div>
                  <div class="w-4 h-4 rounded-full bg-primary"></div>
                  <div class="w-4 h-4 rounded bg-white/20"></div>
                  <div class="w-4 h-4 rounded bg-white/20"></div>
                </div>
              </div>

              <!-- Floating notification badge -->
              <div class="absolute -right-5 top-20 bg-white rounded-2xl shadow-2xl px-3 py-2.5 flex items-center gap-2.5 w-44">
                <div class="w-7 h-7 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                  <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
                <div>
                  <p class="text-[10px] font-bold text-charcoal leading-tight">Order Placed!</p>
                  <p class="text-[9px] text-muted">Delivery in 45 min</p>
                </div>
              </div>

              <!-- Floating rating badge -->
              <div class="absolute -left-6 bottom-24 bg-white rounded-2xl shadow-2xl px-3 py-2.5">
                <p class="text-xs font-bold text-charcoal">4.9 ⭐</p>
                <p class="text-[9px] text-muted">App Rating</p>
              </div>
            </div>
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

const trustBadges = [
  'Fresh products',
  'Same-day delivery',
  'Quality guaranteed',
  'Trusted by 5000+',
];

const trustFeatures = [
  {
    title: 'Express Delivery',
    desc: 'Same-day delivery available',
    iconPath: 'M13 10V3L4 14h7v7l9-11h-7z',
    iconColor: 'text-blue-600',
    bg: 'bg-blue-50',
  },
  {
    title: 'Farm Fresh Daily',
    desc: 'Straight from local farms',
    iconPath: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
    iconColor: 'text-emerald-600',
    bg: 'bg-emerald-50',
  },
  {
    title: 'Quality Assured',
    desc: 'Every item inspected & certified',
    iconPath: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
    iconColor: 'text-amber-600',
    bg: 'bg-amber-50',
  },
  {
    title: 'Secure Payment',
    desc: '100% safe & encrypted checkout',
    iconPath: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
    iconColor: 'text-violet-600',
    bg: 'bg-violet-50',
  },
];

const weeklyDeals = [
  { pct: '15%', label: 'Vegetables', bg: 'rgba(22,163,74,0.25)' },
  { pct: '25%', label: 'Fruits', bg: 'rgba(234,88,12,0.25)' },
  { pct: '30%', label: 'Dairy', bg: 'rgba(3,105,161,0.25)' },
];

const qualityPromises = [
  {
    title: 'Fresh Daily Stock',
    desc: 'We restock every morning with the freshest produce sourced directly from local farms and trusted suppliers.',
    iconPath: 'M4 16s1-1 2-1 3 2 4 2 3-2 4-2 2 1 2 1V4s-1 1-2 1-3-2-4-2-3 2-4 2-2-1-2-1z',
    iconBg: 'bg-emerald-100',
    iconColor: 'text-emerald-600',
    hoverBg: 'rgba(209,250,229,0.4)',
  },
  {
    title: 'Quality Checked',
    desc: 'Every product passes rigorous quality inspection before it reaches your cart — no compromises on freshness.',
    iconPath: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
    iconBg: 'bg-blue-100',
    iconColor: 'text-blue-600',
    hoverBg: 'rgba(219,234,254,0.4)',
  },
  {
    title: 'Hygienic Packaging',
    desc: 'All items are packed in food-safe, hygienic packaging to maintain freshness and safety from store to door.',
    iconPath: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    iconBg: 'bg-amber-100',
    iconColor: 'text-amber-600',
    hoverBg: 'rgba(254,243,199,0.4)',
  },
  {
    title: 'Fast Delivery',
    desc: 'Express delivery ensures your groceries arrive fresh, on time, and in perfect condition — every order.',
    iconPath: 'M13 10V3L4 14h7v7l9-11h-7z',
    iconBg: 'bg-violet-100',
    iconColor: 'text-violet-600',
    hoverBg: 'rgba(237,233,254,0.4)',
  },
];

const deliveryFeatures = [
  'Same-day delivery available',
  'Real-time order tracking',
  'Free delivery above ৳500',
  'Carefully packed orders',
  'Trained delivery team',
  'Safe & contactless option',
];

const deliveryCards = [
  {
    title: 'Express Delivery',
    desc: 'Get your order delivered within hours of placing it',
    iconPath: 'M13 10V3L4 14h7v7l9-11h-7z',
    iconBg: 'bg-blue-500/20',
    iconColor: 'text-blue-300',
  },
  {
    title: 'Live Tracking',
    desc: 'Track your order in real-time from store to door',
    iconPath: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
    iconBg: 'bg-emerald-500/20',
    iconColor: 'text-emerald-300',
  },
  {
    title: 'Free Delivery',
    desc: 'No delivery charges on all orders above ৳500',
    iconPath: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    iconBg: 'bg-amber-500/20',
    iconColor: 'text-amber-300',
  },
  {
    title: 'Contactless Safe',
    desc: 'Contactless delivery available for your safety',
    iconPath: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
    iconBg: 'bg-violet-500/20',
    iconColor: 'text-violet-300',
  },
];

const whyUs = [
  {
    title: 'Fresh Groceries Sourced Daily',
    desc: 'We source the freshest produce every day to guarantee maximum quality and nutrition.',
    iconPath: 'M4 16s1-1 2-1 3 2 4 2 3-2 4-2 2 1 2 1V4s-1 1-2 1-3-2-4-2-3 2-4 2-2-1-2-1z',
    iconBg: 'bg-emerald-100',
    iconColor: 'text-emerald-600',
  },
  {
    title: 'Wide Range of Products',
    desc: 'From fresh produce to household essentials — everything your home needs in one place.',
    iconPath: 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
    iconBg: 'bg-blue-100',
    iconColor: 'text-blue-600',
  },
  {
    title: 'Smooth Online Shopping',
    desc: 'Browse, pick, and checkout in minutes with our intuitive and fast shopping experience.',
    iconPath: 'M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122',
    iconBg: 'bg-violet-100',
    iconColor: 'text-violet-600',
  },
  {
    title: 'Fast Delivery Support',
    desc: 'Quick and reliable delivery — your groceries arrive when and where you need them.',
    iconPath: 'M13 10V3L4 14h7v7l9-11h-7z',
    iconBg: 'bg-amber-100',
    iconColor: 'text-amber-600',
  },
  {
    title: 'Bulk Order Services',
    desc: 'Special wholesale pricing and dedicated support for offices, restaurants, and events.',
    iconPath: 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
    iconBg: 'bg-rose-100',
    iconColor: 'text-rose-600',
  },
  {
    title: 'Trusted Quality Assurance',
    desc: 'Every product is inspected and certified to meet our strict quality and freshness standards.',
    iconPath: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
    iconBg: 'bg-teal-100',
    iconColor: 'text-teal-600',
  },
];

const appFeatures = [
  'Exclusive app-only deals & discounts',
  'Real-time order tracking notifications',
  'One-tap reorder of past purchases',
  'Personalised product recommendations',
];
</script>

<style scoped>
.hero-gradient-text {
  background: linear-gradient(135deg, #86efac, #4ade80);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
</style>
