<template>
  <div class="min-h-screen bg-light-bg flex items-center justify-center p-4">
    <Head title="Forgot Password" />
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <Link href="/" class="inline-flex items-center gap-2">
          <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center shadow-md">
            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/></svg>
          </div>
          <span class="text-xl font-bold font-heading text-charcoal">Grocery<span class="text-primary">Shop</span></span>
        </Link>
        <h1 class="text-2xl font-display font-bold text-charcoal mt-4 mb-1">Reset Password</h1>
        <p class="text-muted">Enter your email to receive reset instructions</p>
      </div>
      <div class="card p-8">
        <div class="w-16 h-16 rounded-2xl bg-mint flex items-center justify-center mx-auto mb-6">
          <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <div>
          <label class="block text-sm font-medium text-charcoal mb-1.5">Email Address</label>
          <input type="email" class="input-field mb-4" placeholder="you@example.com" />
          <button class="btn-primary w-full py-3.5 text-base justify-center">Send Reset Link</button>
        </div>
        <p class="text-center text-sm text-muted mt-4">
          <Link href="/login" class="text-primary hover:text-primary-dark transition-colors">Back to Login</Link>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>
<style>
@reference "../../../css/app.css";
.input-field { @apply w-full px-4 py-3 rounded-xl border border-border bg-white text-charcoal text-sm focus:outline-none focus:ring-2 transition-all; }
</style>
