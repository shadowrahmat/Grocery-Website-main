<template>
  <MainLayout>
    <Head title="Fresh Groceries Delivered to Your Doorstep" />

    <!-- ═══════════════════════════════════════════════
        HERO — Liquid Glass Premium UI
    ═══════════════════════════════════════════════ -->
    <section class="relative overflow-hidden" style="min-height: 100vh; margin-top: -84px; display: flex; align-items: center; background: linear-gradient(150deg, #071a10 0%, #0c2b18 40%, #0a2214 75%, #061510 100%)">

      <!-- Logo-matched green ambient glows -->
      <div class="absolute pointer-events-none" style="top: -5%; right: 10%; width: 500px; height: 500px; border-radius: 50%; background: radial-gradient(circle, rgba(46,157,99,0.22), transparent); filter: blur(110px)"></div>
      <div class="absolute pointer-events-none" style="bottom: 10%; left: -5%; width: 380px; height: 380px; border-radius: 50%; background: radial-gradient(circle, rgba(29,100,58,0.2), transparent); filter: blur(90px)"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full" style="padding-top: 112px; padding-bottom: clamp(48px, 6vw, 80px)">
        <div class="grid lg:grid-cols-2 gap-12 xl:gap-20 items-center">

          <!-- LEFT CONTENT -->
          <div class="relative z-10 text-center lg:text-left">

            <!-- Badge -->
            <div class="hero-anim-1 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest mb-5 lg:mb-7"
              style="background: rgba(46,157,99,0.12); border: 1px solid rgba(46,157,99,0.3); color: #4ade80">
              <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
              Fresh · Premium · Daily
            </div>

            <!-- Headline -->
            <h1 class="hero-anim-2 font-heading font-bold text-white mb-4 lg:mb-5"
              style="font-size: clamp(2.1rem, 8vw, 4rem); line-height: 1.08; letter-spacing: -0.02em">
              Fresh Groceries<br>
              <span class="liquid-gradient-text">Delivered Daily</span>
            </h1>

            <!-- Subtitle -->
            <p class="hero-anim-3 mb-6 lg:mb-9 mx-auto lg:mx-0 max-w-sm lg:max-w-md"
              style="color: rgba(255,255,255,0.5); font-size: 0.9375rem; line-height: 1.7">
              Farm-fresh produce and daily essentials delivered to your door — fast, reliable, and always fresh.
            </p>

            <!-- CTA Buttons -->
            <div class="hero-anim-4 flex flex-row gap-2.5 mb-7 lg:mb-10 justify-center lg:justify-start">
              <Link href="/shop"
                class="flex items-center justify-center gap-2 px-5 py-3 text-white font-bold rounded-xl text-sm transition-all duration-200 hover:-translate-y-0.5 flex-1 sm:flex-none sm:px-7"
                style="background: #2E9D63; box-shadow: 0 4px 18px rgba(46,157,99,0.35); max-width: 180px">
                Shop Now
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
              </Link>
              <Link href="/shop"
                class="flex items-center justify-center gap-2 px-5 py-3 font-semibold rounded-xl text-sm text-white transition-all duration-200 hover:-translate-y-0.5 flex-1 sm:flex-none sm:px-7"
                style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.16); max-width: 180px">
                Explore
              </Link>
            </div>

            <!-- Trust row — 4 items, 2×2 on mobile, row on desktop -->
            <div class="hero-anim-5 grid grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-2.5 max-w-xs mx-auto lg:max-w-none lg:mx-0">
              <div v-for="t in heroTrust" :key="t.title" class="flex items-center gap-2 justify-center lg:justify-start">
                <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0" :class="t.bg">
                  <svg class="w-3 h-3" :class="t.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="t.icon"/>
                  </svg>
                </div>
                <span class="text-xs font-medium leading-tight" style="color: rgba(255,255,255,0.6)">{{ t.title }}</span>
              </div>
            </div>

            <!-- MOBILE: 2×2 product grid (inside left column, below trust row) -->
            <div v-if="popularProducts?.length" class="lg:hidden mt-8">
              <div class="flex items-center justify-between mb-3">
                <span class="text-[10px] font-bold uppercase tracking-[0.12em]" style="color: rgba(255,255,255,0.35)">Popular Now</span>
                <Link href="/shop" class="text-[10px] font-bold uppercase tracking-wider" style="color: rgba(46,157,99,0.85)">All Products →</Link>
              </div>
              <div class="grid grid-cols-2 gap-2.5">
                <div v-for="product in popularProducts.slice(0, 4)" :key="product.id"
                  class="cursor-pointer group rounded-2xl overflow-hidden relative"
                  style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.09); box-shadow: 0 4px 16px rgba(0,0,0,0.3)"
                  @click="router.get(`/shop/${product.slug}`)">
                  <!-- Image -->
                  <div class="relative w-full flex items-center justify-center" style="height: 110px; background: rgba(255,255,255,0.03)">
                    <img :src="product.featured_image_url || '/images/placeholder.jpg'"
                      :alt="product.name"
                      class="w-full h-full object-contain p-3 transition-transform duration-300 group-active:scale-95"/>
                    <div v-if="product.discount_percent > 0"
                      class="absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded-md text-[9px] font-bold text-white leading-none"
                      style="background: #ef4444">
                      -{{ product.discount_percent }}%
                    </div>
                  </div>
                  <!-- Info bar -->
                  <div class="px-2.5 py-2" style="background: rgba(3,12,7,0.7); border-top: 1px solid rgba(255,255,255,0.06)">
                    <p class="text-[11px] font-medium text-white/80 truncate mb-1.5 leading-tight">{{ product.name }}</p>
                    <div class="flex items-center justify-between gap-1">
                      <span class="text-xs font-bold" style="color: #86efac">৳{{ product.sale_price || product.price }}</span>
                      <button @click.stop="addToCart(product)" :disabled="adding === product.id"
                        class="w-6 h-6 rounded-md flex items-center justify-center text-white disabled:opacity-50 shrink-0 transition-all active:scale-90"
                        style="background: #2E9D63">
                        <svg v-if="adding !== product.id" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        <svg v-else class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- RIGHT: Modern Bento Product Grid (Desktop only) -->
          <div v-if="popularProducts?.length" class="hidden lg:grid gap-3" style="grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; height: 460px">

            <!-- Card 1 – spans full height (left column) -->
            <div v-if="popularProducts[0]"
              class="row-span-2 cursor-pointer group float-card-1 rounded-2xl overflow-hidden relative"
              style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.09); box-shadow: 0 4px 24px rgba(0,0,0,0.35); transition: transform 0.3s ease, box-shadow 0.3s ease"
              @mouseenter="$event.currentTarget.style.transform='translateY(-4px)'; $event.currentTarget.style.boxShadow='0 16px 40px rgba(0,0,0,0.45)'"
              @mouseleave="$event.currentTarget.style.transform=''; $event.currentTarget.style.boxShadow='0 4px 24px rgba(0,0,0,0.35)'"
              @click="router.get(`/shop/${popularProducts[0].slug}`)">
              <img :src="popularProducts[0].featured_image_url || '/images/placeholder.jpg'"
                :alt="popularProducts[0].name"
                class="w-full h-full object-contain p-8 transition-transform duration-500 group-hover:scale-105"/>
              <div class="absolute bottom-0 left-0 right-0 px-4 py-3" style="background: linear-gradient(to top, rgba(6,21,14,0.85), transparent)">
                <p class="text-white/80 text-xs font-medium truncate">{{ popularProducts[0].name }}</p>
                <p class="font-semibold text-sm" style="color: #4ade80">৳{{ popularProducts[0].sale_price || popularProducts[0].price }}</p>
              </div>
            </div>

            <!-- Card 2 – top right -->
            <div v-if="popularProducts[1]"
              class="cursor-pointer group float-card-2 rounded-2xl overflow-hidden relative"
              style="background: rgba(46,157,99,0.08); border: 1px solid rgba(46,157,99,0.2); box-shadow: 0 4px 24px rgba(0,0,0,0.3); transition: transform 0.3s ease, box-shadow 0.3s ease"
              @mouseenter="$event.currentTarget.style.transform='translateY(-4px)'; $event.currentTarget.style.boxShadow='0 16px 40px rgba(0,0,0,0.45)'"
              @mouseleave="$event.currentTarget.style.transform=''; $event.currentTarget.style.boxShadow='0 4px 24px rgba(0,0,0,0.3)'"
              @click="router.get(`/shop/${popularProducts[1].slug}`)">
              <img :src="popularProducts[1].featured_image_url || '/images/placeholder.jpg'"
                :alt="popularProducts[1].name"
                class="w-full h-full object-contain p-6 transition-transform duration-500 group-hover:scale-105"/>
              <div class="absolute bottom-0 left-0 right-0 px-3 py-2.5" style="background: linear-gradient(to top, rgba(6,21,14,0.85), transparent)">
                <p class="text-white/80 text-xs font-medium truncate">{{ popularProducts[1].name }}</p>
                <p class="font-semibold text-xs" style="color: #4ade80">৳{{ popularProducts[1].sale_price || popularProducts[1].price }}</p>
              </div>
            </div>

            <!-- Card 3 – bottom right -->
            <div v-if="popularProducts[2]"
              class="cursor-pointer group float-card-3 rounded-2xl overflow-hidden relative"
              style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 4px 24px rgba(0,0,0,0.28); transition: transform 0.3s ease, box-shadow 0.3s ease"
              @mouseenter="$event.currentTarget.style.transform='translateY(-4px)'; $event.currentTarget.style.boxShadow='0 16px 40px rgba(0,0,0,0.4)'"
              @mouseleave="$event.currentTarget.style.transform=''; $event.currentTarget.style.boxShadow='0 4px 24px rgba(0,0,0,0.28)'"
              @click="router.get(`/shop/${popularProducts[2].slug}`)">
              <img :src="popularProducts[2].featured_image_url || '/images/placeholder.jpg'"
                :alt="popularProducts[2].name"
                class="w-full h-full object-contain p-6 transition-transform duration-500 group-hover:scale-105"/>
              <div class="absolute bottom-0 left-0 right-0 px-3 py-2.5" style="background: linear-gradient(to top, rgba(6,21,14,0.85), transparent)">
                <p class="text-white/80 text-xs font-medium truncate">{{ popularProducts[2].name }}</p>
                <p class="font-semibold text-xs" style="color: #4ade80">৳{{ popularProducts[2].sale_price || popularProducts[2].price }}</p>
              </div>
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        POPULAR PRODUCTS — Image carousel
    ═══════════════════════════════════════════════ -->
    <section class="py-10 lg:py-14 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section header -->
        <div class="text-center mb-10">
          <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-primary mb-3">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 008 20C19 20 22 3 22 3c-1 2-8 2-8 2s4-3 8-4c0 0-4 0-6 2a4.5 4.5 0 010 4s2-3 5-3c0 0-4.5 3-6.5 7.5S9 20 9 20 12 11 17 8z"/>
            </svg>
            Popular Right Now
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 008 20C19 20 22 3 22 3c-1 2-8 2-8 2s4-3 8-4c0 0-4 0-6 2a4.5 4.5 0 010 4s2-3 5-3c0 0-4.5 3-6.5 7.5S9 20 9 20 12 11 17 8z"/>
            </svg>
          </div>
          <h2 class="font-heading text-3xl sm:text-4xl font-bold text-charcoal">Popular Products</h2>
        </div>

        <!-- Carousel wrapper -->
        <div class="relative">
          <!-- Prev button -->
          <button @click="prevSlide"
            :disabled="currentSlide === 0"
            class="absolute -left-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white rounded-full shadow-lg border border-border flex items-center justify-center transition-all hover:bg-mint hover:border-primary/20 disabled:opacity-40 disabled:cursor-not-allowed">
            <svg class="w-4 h-4 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
          </button>

          <!-- Overflow container -->
          <div class="overflow-hidden mx-2">
            <div class="flex gap-4 transition-transform duration-400 ease-out"
              :style="`transform: translateX(-${currentSlide * 180}px)`">
              <div v-for="(product, i) in popularProducts" :key="product.id"
                class="shrink-0 w-40 bg-[#f8fdf9] rounded-3xl p-4 relative group cursor-pointer hover:shadow-md hover:bg-white transition-all duration-200"
                @click="router.get(`/shop/${product.slug}`)">

                <!-- Product image -->
                <div class="w-full h-28 flex items-center justify-center mb-3">
                  <img :src="product.featured_image_url || '/images/placeholder.jpg'"
                    :alt="product.name"
                    class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-300"
                    style="filter: drop-shadow(0 4px 8px rgba(0,0,0,0.10))"
                  />
                </div>

                <!-- Product name -->
                <p class="text-xs font-semibold text-charcoal text-center line-clamp-2 leading-tight mb-1 px-1">{{ product.name }}</p>
                <p class="text-xs text-primary font-bold text-center">৳{{ product.sale_price || product.price }}</p>

                <!-- Add button -->
                <button @click.stop="addToCart(product)" :disabled="adding === product.id"
                  class="absolute bottom-3 right-3 w-7 h-7 bg-primary rounded-full flex items-center justify-center text-white shadow hover:bg-primary-dark transition-colors hover:scale-110 disabled:opacity-50">
                  <svg v-if="adding !== product.id" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                  </svg>
                  <svg v-else class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                  </svg>
                </button>

                <!-- Discount badge -->
                <span v-if="product.discount_percent > 0"
                  class="absolute top-2 left-2 text-[9px] font-bold text-white px-1.5 py-0.5 rounded-full"
                  style="background: var(--color-orange)">
                  -{{ product.discount_percent }}%
                </span>
              </div>
            </div>
          </div>

          <!-- Next button -->
          <button @click="nextSlide"
            :disabled="currentSlide >= maxSlide"
            class="absolute -right-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white rounded-full shadow-lg border border-border flex items-center justify-center transition-all hover:bg-mint hover:border-primary/20 disabled:opacity-40 disabled:cursor-not-allowed">
            <svg class="w-4 h-4 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
          </button>
        </div>

        <!-- Dots -->
        <div v-if="totalDots > 1" class="flex justify-center gap-2 mt-7">
          <button v-for="d in totalDots" :key="d"
            @click="currentSlide = (d - 1) * dotsStep"
            class="rounded-full transition-all duration-200"
            :class="activeDot === d - 1
              ? 'w-6 h-2.5 bg-primary'
              : 'w-2.5 h-2.5 bg-border hover:bg-primary/40'">
          </button>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        BOTTOM STATS BAR
    ═══════════════════════════════════════════════ -->
    <section class="py-8 lg:py-10 bg-light-bg border-y border-border">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
          <div v-for="stat in bottomStats" :key="stat.title"
            class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0" :class="stat.bg">
              <svg class="w-6 h-6" :class="stat.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="stat.icon"/>
              </svg>
            </div>
            <div>
              <p class="font-heading font-bold text-charcoal text-lg leading-tight">{{ stat.value }}</p>
              <p class="text-xs text-muted font-medium">{{ stat.title }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        TRUST FEATURES STRIP
    ═══════════════════════════════════════════════ -->
    <section class="bg-white border-b border-border">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-px" style="background-color: var(--color-border, #e5e7eb)">
          <div v-for="feat in trustFeatures" :key="feat.title"
            class="flex items-center gap-3.5 py-5 px-4 sm:px-5 xl:px-8 hover:bg-light-bg transition-colors group bg-white">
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
    <section class="py-12 lg:py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8 lg:mb-12">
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
        PROMO BANNER
    ═══════════════════════════════════════════════ -->
    <section class="relative overflow-hidden py-10 lg:py-16"
      style="background: linear-gradient(135deg, #1F1B24 0%, #0e2d1a 40%, #1B5E3B 100%)">
      <div class="absolute top-0 right-0 w-64 h-64 rounded-full blur-3xl opacity-20"
        style="background: radial-gradient(circle, #4ade80, transparent)"></div>
      <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full blur-3xl opacity-10"
        style="background: radial-gradient(circle, #86efac, transparent)"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
          <div class="text-center lg:text-left">
            <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 text-green-300 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-5">
              <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
              Limited Time Deals
            </div>
            <h2 class="text-3xl lg:text-4xl font-display font-bold text-white mb-3 leading-tight">
              This Week's Special<br class="hidden lg:block"> <span class="hero-gradient-text">Offers</span>
            </h2>
            <p class="text-white/65 text-base max-w-md">
              Handpicked deals on the freshest produce. Limited quantities — shop before they're gone!
            </p>
          </div>
          <div class="flex flex-col sm:flex-row items-center gap-4 w-full lg:w-auto">
            <div class="flex gap-3 w-full sm:w-auto justify-center">
              <div v-for="deal in weeklyDeals" :key="deal.label"
                class="flex flex-col items-center justify-center rounded-2xl border border-white/20 backdrop-blur-sm hover:-translate-y-1 transition-transform cursor-pointer flex-1 sm:flex-none"
                :style="`background: ${deal.bg}; min-width: 76px; height: 80px`">
                <span class="text-xl font-display font-bold text-white leading-none">{{ deal.pct }}</span>
                <span class="text-white/70 text-[10px] font-medium mt-0.5">OFF</span>
                <span class="text-white/60 text-[9px] mt-0.5">{{ deal.label }}</span>
              </div>
            </div>
            <Link href="/shop"
              class="flex items-center justify-center gap-2 w-full sm:w-auto px-7 py-3.5 bg-white font-bold rounded-2xl transition-all shadow-xl hover:shadow-2xl hover:-translate-y-0.5 text-sm whitespace-nowrap"
              style="color: var(--color-primary)">
              Shop Deals
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    <section class="py-12 lg:py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Our Promise"
          title="Freshness You Can Always Trust"
          description="Every item is carefully selected, quality-checked, hygienically packed, and delivered fresh."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-8 lg:mt-14">
          <div v-for="promise in qualityPromises" :key="promise.title"
            class="group text-center p-8 rounded-3xl bg-white border border-border hover:border-primary/20 transition-all duration-300 hover:-translate-y-2 shadow-card hover:shadow-card-hover relative overflow-hidden">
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
        NEW ARRIVALS
    ═══════════════════════════════════════════════ -->
    <section v-if="newProducts?.length" class="py-12 lg:py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8 lg:mb-12">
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
        DELIVERY CTA
    ═══════════════════════════════════════════════ -->
    <section class="py-12 lg:py-20 relative overflow-hidden"
      style="background: linear-gradient(135deg, #0e1f14 0%, #1F1B24 50%, #1a2d1e 100%)">
      <div class="absolute top-0 right-0 w-96 h-96 rounded-full blur-3xl opacity-[0.12]"
        style="background: radial-gradient(circle, #4ade80, transparent)"></div>
      <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full blur-3xl opacity-[0.08]"
        style="background: radial-gradient(circle, #2E9D63, transparent)"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
          <div>
            <span class="inline-flex items-center gap-2 text-sm font-semibold text-green-400 bg-green-400/10 border border-green-400/20 px-4 py-1.5 rounded-full mb-5">
              <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
              Fast Delivery
            </span>
            <h2 class="text-3xl lg:text-5xl font-display font-bold text-white leading-tight mb-5 lg:mb-6">
              Fast & Reliable<br>
              <span style="background: linear-gradient(135deg, #86efac, #4ade80); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Grocery Delivery
              </span>
            </h2>
            <p class="text-gray-400 text-lg leading-relaxed mb-8">
              Order before noon, receive by evening. Fresh, intact, and on time — every single order.
            </p>
            <div class="grid grid-cols-2 gap-3.5 mb-10">
              <div v-for="feat in deliveryFeatures" :key="feat" class="flex items-center gap-3 text-gray-300 text-sm">
                <div class="w-5 h-5 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
                  <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
                {{ feat }}
              </div>
            </div>
            <Link href="/shop" class="inline-flex items-center gap-2.5 px-8 py-4 font-bold rounded-2xl text-white transition-all text-base shadow-xl hover:shadow-2xl hover:-translate-y-0.5"
              style="background: linear-gradient(135deg, #2E9D63, #1B5E3B)">
              Start Shopping
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </Link>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div v-for="(card, i) in deliveryCards" :key="i"
              class="rounded-3xl p-5 border border-white/10 hover:-translate-y-1 transition-transform backdrop-blur-sm"
              style="background: rgba(255,255,255,0.05)">
              <div class="w-10 h-10 rounded-2xl flex items-center justify-center mb-4" :class="card.iconBg">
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
    <section class="py-12 lg:py-20 bg-beige relative overflow-hidden">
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
            Need supplies for your office, restaurant, event, or institution? We offer reliable bulk ordering with dedicated support.
          </p>
          <Link href="/bulk-order"
            class="inline-flex items-center gap-2.5 px-8 py-4 font-bold rounded-2xl text-white transition-all text-base shadow-lg hover:shadow-xl hover:-translate-y-0.5"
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
    <section class="py-12 lg:py-20 bg-light-bg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Why Us"
          title="Why Customers Choose Us"
          description="We deliver freshness, quality, and convenience right to your home — every single time."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-8 lg:mt-14">
          <div v-for="(reason, i) in whyUs" :key="i"
            class="flex gap-4 p-6 rounded-3xl bg-white border border-border hover:border-primary/20 transition-all duration-300 hover:-translate-y-1 shadow-card hover:shadow-card-hover group">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110" :class="reason.iconBg">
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
        TESTIMONIALS
    ═══════════════════════════════════════════════ -->
    <section v-if="reviews?.length" class="py-12 lg:py-20 bg-cream">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Reviews"
          title="What Our Customers Say"
          description="Real stories from real shoppers who trust us with their daily groceries."
        />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-8 lg:mt-14">
          <TestimonialCard v-for="review in reviews" :key="review.id" :review="review" />
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
        APP DOWNLOAD
    ═══════════════════════════════════════════════ -->
    <section class="py-12 lg:py-20 relative overflow-hidden"
      style="background: linear-gradient(145deg, #0d1f14 0%, #1F1B24 50%, #0d1f14 100%)">
      <div class="absolute top-0 left-1/4 w-96 h-96 rounded-full blur-3xl opacity-[0.12]"
        style="background: radial-gradient(circle, #4ade80, transparent)"></div>
      <div class="absolute bottom-0 right-1/4 w-72 h-72 rounded-full blur-3xl opacity-[0.10]"
        style="background: radial-gradient(circle, #2E9D63, transparent)"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-14 items-center">
          <div>
            <span class="inline-flex items-center gap-2 text-sm font-semibold text-green-400 bg-green-400/10 border border-green-400/20 px-4 py-1.5 rounded-full mb-5">
              📱 Mobile App
            </span>
            <h2 class="text-3xl lg:text-5xl font-display font-bold text-white leading-tight mb-4 lg:mb-5">
              Shop Smarter<br>
              <span style="background: linear-gradient(135deg, #86efac, #4ade80); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">On the Go</span>
            </h2>
            <p class="text-gray-400 text-lg leading-relaxed mb-8">
              Get exclusive app deals, track your orders in real-time, and enjoy a seamless grocery experience.
            </p>
            <ul class="space-y-3 mb-10">
              <li v-for="feat in appFeatures" :key="feat" class="flex items-center gap-3 text-gray-300 text-sm">
                <div class="w-5 h-5 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
                  <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
                {{ feat }}
              </li>
            </ul>
            <div class="flex flex-col sm:flex-row gap-3">
              <a href="#" class="flex items-center gap-3.5 px-5 py-3.5 rounded-2xl border border-white/20 hover:border-white/40 transition-all hover:-translate-y-0.5"
                style="background: rgba(255,255,255,0.07)">
                <svg class="w-7 h-7 text-white shrink-0" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                </svg>
                <div>
                  <p class="text-white/50 text-[10px] uppercase tracking-widest leading-tight">Download on the</p>
                  <p class="text-white font-bold text-sm leading-tight">App Store</p>
                </div>
              </a>
              <a href="#" class="flex items-center gap-3.5 px-5 py-3.5 rounded-2xl border border-white/20 hover:border-white/40 transition-all hover:-translate-y-0.5"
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
          <div class="flex items-center justify-center">
            <div class="relative">
              <div class="w-56 h-[440px] rounded-[3rem] border-[5px] border-white/15 relative overflow-hidden shadow-2xl"
                style="background: linear-gradient(180deg, #0f2318 0%, #1B5E3B 100%)">
                <div class="absolute top-3 left-1/2 -translate-x-1/2 w-24 h-5 bg-black/50 rounded-full z-10"></div>
                <div class="absolute inset-0 pt-10 px-3 pb-14">
                  <div class="h-7 rounded-xl bg-white/15 mb-3 flex items-center px-2.5 gap-1.5">
                    <div class="w-2.5 h-2.5 rounded-full bg-white/30"></div>
                    <div class="h-2 w-20 rounded bg-white/20"></div>
                  </div>
                  <div class="flex gap-1.5 mb-3">
                    <div class="h-5 w-14 rounded-full bg-primary/60"></div>
                    <div class="h-5 w-16 rounded-full bg-white/15"></div>
                    <div class="h-5 w-12 rounded-full bg-white/15"></div>
                  </div>
                  <div class="grid grid-cols-2 gap-2 mb-3">
                    <div class="h-20 rounded-2xl bg-white/10 flex items-end p-2"><div class="h-2 w-12 rounded bg-white/30"></div></div>
                    <div class="h-20 rounded-2xl bg-orange-900/40 flex items-end p-2"><div class="h-2 w-10 rounded bg-white/30"></div></div>
                    <div class="h-20 rounded-2xl bg-sky-900/40 flex items-end p-2"><div class="h-2 w-14 rounded bg-white/30"></div></div>
                    <div class="h-20 rounded-2xl bg-violet-900/40 flex items-end p-2"><div class="h-2 w-8 rounded bg-white/30"></div></div>
                  </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-12 flex items-center justify-around px-5"
                  style="background: rgba(0,0,0,0.4); backdrop-filter: blur(8px)">
                  <div class="w-4 h-4 rounded bg-white/20"></div>
                  <div class="w-4 h-4 rounded-full bg-primary"></div>
                  <div class="w-4 h-4 rounded bg-white/20"></div>
                  <div class="w-4 h-4 rounded bg-white/20"></div>
                </div>
              </div>
              <div class="hidden sm:flex absolute -right-5 top-20 bg-white rounded-2xl shadow-2xl px-3 py-2.5 items-center gap-2.5 w-44">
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
              <div class="hidden sm:block absolute -left-6 bottom-24 bg-white rounded-2xl shadow-2xl px-3 py-2.5">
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
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import CategoryCard from '@/Components/CategoryCard.vue';
import TestimonialCard from '@/Components/TestimonialCard.vue';
import SectionHeader from '@/Components/SectionHeader.vue';

const props = defineProps({
  categories: Array,
  popularProducts: Array,
  featuredProducts: Array,
  newProducts: Array,
  reviews: Array,
  banners: Array,
});

const adding = ref(null);
const currentSlide = ref(0);

const dotsStep = 3;
const totalDots = computed(() => Math.ceil((props.popularProducts?.length || 0) / dotsStep));
const maxSlide = computed(() => Math.max(0, (props.popularProducts?.length || 0) - 6));
const activeDot = computed(() => Math.floor(currentSlide.value / dotsStep));

function nextSlide() { if (currentSlide.value < maxSlide.value) currentSlide.value++; }
function prevSlide() { if (currentSlide.value > 0) currentSlide.value--; }

function addToCart(product) {
  adding.value = product.id;
  router.post('/cart/add', { product_id: product.id, quantity: 1 }, {
    preserveScroll: true,
    onFinish: () => { adding.value = null; },
  });
}


const heroTrust = [
  { title: 'Fast Delivery', sub: '30 min delivery', icon: 'M13 10V3L4 14h7v7l9-11h-7z', bg: 'bg-blue-50', color: 'text-blue-600' },
  { title: '100% Fresh', sub: 'Quality assured', icon: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', bg: 'bg-emerald-50', color: 'text-emerald-600' },
  { title: 'Best Prices', sub: 'Save more daily', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', bg: 'bg-amber-50', color: 'text-amber-600' },
  { title: 'Trusted Store', sub: '5000+ customers', icon: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', bg: 'bg-violet-50', color: 'text-violet-600' },
];

const bottomStats = [
  { value: '10,000+', title: 'Happy Customers', icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', bg: 'bg-blue-100', color: 'text-blue-600' },
  { value: '4.8/5', title: 'Customer Rating', icon: 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z', bg: 'bg-emerald-100', color: 'text-emerald-600' },
  { value: '100% Safe', title: 'Secure Payment', icon: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', bg: 'bg-teal-100', color: 'text-teal-600' },
  { value: '24/7', title: 'Support Always Here', icon: 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', bg: 'bg-green-100', color: 'text-green-600' },
];

const trustFeatures = [
  { title: 'Express Delivery', desc: 'Same-day delivery available', iconPath: 'M13 10V3L4 14h7v7l9-11h-7z', color: 'text-blue-600', bg: 'bg-blue-50' },
  { title: 'Farm Fresh Daily', desc: 'Straight from local farms', iconPath: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', color: 'text-emerald-600', bg: 'bg-emerald-50' },
  { title: 'Quality Assured', desc: 'Every item inspected & certified', iconPath: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', color: 'text-amber-600', bg: 'bg-amber-50' },
  { title: 'Secure Payment', desc: '100% safe & encrypted checkout', iconPath: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', color: 'text-violet-600', bg: 'bg-violet-50' },
];

const weeklyDeals = [
  { pct: '15%', label: 'Vegetables', bg: 'rgba(22,163,74,0.25)' },
  { pct: '25%', label: 'Fruits', bg: 'rgba(234,88,12,0.25)' },
  { pct: '30%', label: 'Dairy', bg: 'rgba(3,105,161,0.25)' },
];

const qualityPromises = [
  { title: 'Fresh Daily Stock', desc: 'We restock every morning with the freshest produce sourced directly from local farms.', iconPath: 'M4 16s1-1 2-1 3 2 4 2 3-2 4-2 2 1 2 1V4s-1 1-2 1-3-2-4-2-3 2-4 2-2-1-2-1z', iconBg: 'bg-emerald-100', iconColor: 'text-emerald-600', hoverBg: 'rgba(209,250,229,0.4)' },
  { title: 'Quality Checked', desc: 'Every product passes rigorous quality inspection before it reaches your cart.', iconPath: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', iconBg: 'bg-blue-100', iconColor: 'text-blue-600', hoverBg: 'rgba(219,234,254,0.4)' },
  { title: 'Hygienic Packaging', desc: 'All items are packed in food-safe packaging to maintain freshness and safety.', iconPath: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', iconBg: 'bg-amber-100', iconColor: 'text-amber-600', hoverBg: 'rgba(254,243,199,0.4)' },
  { title: 'Fast Delivery', desc: 'Express delivery ensures your groceries arrive fresh, on time, every order.', iconPath: 'M13 10V3L4 14h7v7l9-11h-7z', iconBg: 'bg-violet-100', iconColor: 'text-violet-600', hoverBg: 'rgba(237,233,254,0.4)' },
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
  { title: 'Express Delivery', desc: 'Get your order within hours of placing it', iconPath: 'M13 10V3L4 14h7v7l9-11h-7z', iconBg: 'bg-blue-500/20', iconColor: 'text-blue-300' },
  { title: 'Live Tracking', desc: 'Track your order in real-time from store to door', iconPath: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', iconBg: 'bg-emerald-500/20', iconColor: 'text-emerald-300' },
  { title: 'Free Delivery', desc: 'No delivery charges on orders above ৳500', iconPath: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', iconBg: 'bg-amber-500/20', iconColor: 'text-amber-300' },
  { title: 'Contactless Safe', desc: 'Contactless delivery available for your safety', iconPath: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', iconBg: 'bg-violet-500/20', iconColor: 'text-violet-300' },
];

const whyUs = [
  { title: 'Fresh Groceries Sourced Daily', desc: 'We source the freshest produce every day for maximum quality and nutrition.', iconPath: 'M4 16s1-1 2-1 3 2 4 2 3-2 4-2 2 1 2 1V4s-1 1-2 1-3-2-4-2-3 2-4 2-2-1-2-1z', iconBg: 'bg-emerald-100', iconColor: 'text-emerald-600' },
  { title: 'Wide Range of Products', desc: 'From fresh produce to household essentials — everything in one place.', iconPath: 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z', iconBg: 'bg-blue-100', iconColor: 'text-blue-600' },
  { title: 'Smooth Online Shopping', desc: 'Browse, pick, and checkout in minutes with our intuitive fast experience.', iconPath: 'M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122', iconBg: 'bg-violet-100', iconColor: 'text-violet-600' },
  { title: 'Fast Delivery Support', desc: 'Quick and reliable delivery — your groceries arrive when you need them.', iconPath: 'M13 10V3L4 14h7v7l9-11h-7z', iconBg: 'bg-amber-100', iconColor: 'text-amber-600' },
  { title: 'Bulk Order Services', desc: 'Special pricing and dedicated support for offices and restaurants.', iconPath: 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', iconBg: 'bg-rose-100', iconColor: 'text-rose-600' },
  { title: 'Trusted Quality Assurance', desc: 'Every product is inspected and certified to meet our freshness standards.', iconPath: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', iconBg: 'bg-teal-100', iconColor: 'text-teal-600' },
];

const appFeatures = [
  'Exclusive app-only deals & discounts',
  'Real-time order tracking notifications',
  'One-tap reorder of past purchases',
  'Personalised product recommendations',
];
</script>

<style scoped>
/* Keep for promo section usage */
.hero-gradient-text {
  background: linear-gradient(135deg, #16a34a, #2E9D63, #22c55e);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* Liquid glass hero gradient text */
.liquid-gradient-text {
  background: linear-gradient(135deg, #86efac 0%, #4ade80 35%, #2E9D63 65%, #22d3ee 100%);
  background-size: 200% 200%;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  animation: liquidGradientShift 4s ease-in-out infinite;
}
@keyframes liquidGradientShift {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

/* Hero staggered entrance */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(24px); }
  to   { opacity: 1; transform: translateY(0); }
}
.hero-anim-1 { animation: fadeInUp 0.65s cubic-bezier(0.22,1,0.36,1) forwards; }
.hero-anim-2 { animation: fadeInUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.12s forwards; opacity: 0; }
.hero-anim-3 { animation: fadeInUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.24s forwards; opacity: 0; }
.hero-anim-4 { animation: fadeInUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.36s forwards; opacity: 0; }
.hero-anim-5 { animation: fadeInUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.50s forwards; opacity: 0; }

/* Product card floating animations */
@keyframes floatCard1 {
  0%, 100% { transform: translateY(0px) rotate(-0.5deg); }
  50%       { transform: translateY(-14px) rotate(0.5deg); }
}
@keyframes floatCard2 {
  0%, 100% { transform: translateY(0px) rotate(0.8deg); }
  50%       { transform: translateY(-10px) rotate(-0.6deg); }
}
@keyframes floatCard3 {
  0%, 100% { transform: translateY(0px) rotate(-0.3deg); }
  50%       { transform: translateY(-12px) rotate(0.4deg); }
}
.float-card-1 { animation: floatCard1 4.5s ease-in-out infinite; }
.float-card-2 { animation: floatCard2 5.2s ease-in-out infinite 0.8s; }
.float-card-3 { animation: floatCard3 4.0s ease-in-out infinite 1.6s; }

/* Legacy float classes used in other sections */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50%       { transform: translateY(-10px); }
}
@keyframes sparkle {
  0%, 100% { opacity: 1; transform: scale(1) rotate(0deg); }
  50%       { opacity: 0.6; transform: scale(1.2) rotate(20deg); }
}
.float-1 { animation: float 3.8s ease-in-out infinite; }
.float-2 { animation: float 4.4s ease-in-out infinite 0.6s; }
.float-3 { animation: float 3.6s ease-in-out infinite 1.2s; }
.float-4 { animation: float 4.8s ease-in-out infinite 1.8s; }
.float-5 { animation: float 4.0s ease-in-out infinite 0.9s; }
.sparkle-1 { animation: sparkle 2.5s ease-in-out infinite; }
.sparkle-2 { animation: sparkle 2s ease-in-out infinite 0.5s; }
.sparkle-3 { animation: sparkle 3s ease-in-out infinite 1s; }

/* Mobile product carousel – hide scrollbar */
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

/* Mobile carousel image hover scale */
.group:hover .group-hover\:scale-108 { transform: scale(1.08); }

/* Improve touch targets on mobile */
@media (max-width: 1024px) {
  .group-hover\:scale-108 { transition: transform 0.4s ease; }
}

</style>
