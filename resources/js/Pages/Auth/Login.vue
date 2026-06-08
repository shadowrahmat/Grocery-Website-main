<template>
  <div class="min-h-screen bg-light-bg flex items-center justify-center p-4">
    <Head title="Login" />
    <div class="w-full max-w-md">
      <!-- Logo -->
      <div class="text-center mb-8">
        <Link href="/" class="inline-flex items-center gap-2">
          <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center shadow-md">
            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/></svg>
          </div>
          <span class="text-xl font-bold font-heading text-charcoal">Grocery<span class="text-primary">Shop</span></span>
        </Link>
        <h1 class="text-2xl font-display font-bold text-charcoal mt-4 mb-1">Welcome back!</h1>
        <p class="text-muted">Sign in to your account to continue shopping</p>
      </div>

      <div class="card p-8">
        <form @submit.prevent="submit" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-charcoal mb-1.5">Email Address</label>
            <input v-model="form.email" type="email" required autofocus autocomplete="username"
              class="input-field" placeholder="you@example.com" />
            <span v-if="form.errors.email" class="text-xs text-error mt-1 block">{{ form.errors.email }}</span>
          </div>

          <div>
            <div class="flex justify-between mb-1.5">
              <label class="text-sm font-medium text-charcoal">Password</label>
              <Link href="/forgot-password" class="text-sm text-primary hover:text-primary-dark transition-colors">Forgot password?</Link>
            </div>
            <div class="relative">
              <input v-model="form.password" :type="showPassword ? 'text' : 'password'" required
                class="input-field pr-10" placeholder="Your password" autocomplete="current-password" />
              <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-charcoal transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path v-if="!showPassword" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <input v-model="form.remember" type="checkbox" id="remember" class="w-4 h-4 rounded text-primary border-border" />
            <label for="remember" class="text-sm text-charcoal">Remember me</label>
          </div>

          <button type="submit" :disabled="form.processing" class="btn-primary w-full py-3.5 text-base justify-center gap-2">
            <svg v-if="form.processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            {{ form.processing ? 'Signing In...' : 'Sign In' }}
          </button>
        </form>

        <p class="text-center text-sm text-muted mt-6">
          Don't have an account?
          <Link href="/register" class="text-primary font-semibold hover:text-primary-dark transition-colors ml-1">Create one</Link>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const showPassword = ref(false);
const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => form.post('/login');
</script>

<style>
@reference "../../../css/app.css";
.input-field {
  @apply w-full px-4 py-3 rounded-xl border border-border bg-white text-charcoal text-sm focus:outline-none focus:ring-2 transition-all;
  --tw-ring-color: rgba(46, 157, 99, 0.2);
}
.input-field:focus { border-color: var(--color-primary); }
.text-error { color: var(--color-error); }
</style>
