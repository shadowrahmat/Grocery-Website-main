<template>
  <div class="min-h-screen bg-light-bg flex items-center justify-center p-4">
    <Head title="Create Account" />
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <Link href="/" class="inline-flex items-center gap-2">
          <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center shadow-md">
            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/></svg>
          </div>
          <span class="text-xl font-bold font-heading text-charcoal">Grocery<span class="text-primary">Shop</span></span>
        </Link>
        <h1 class="text-2xl font-display font-bold text-charcoal mt-4 mb-1">Create your account</h1>
        <p class="text-muted">Join us for the freshest grocery experience</p>
      </div>

      <div class="card p-8">
        <form @submit.prevent="submit" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-charcoal mb-1.5">Full Name</label>
            <input v-model="form.name" type="text" required autofocus class="input-field" placeholder="Your full name" />
            <span v-if="form.errors.name" class="text-xs text-error mt-1 block">{{ form.errors.name }}</span>
          </div>

          <div>
            <label class="block text-sm font-medium text-charcoal mb-1.5">Email Address</label>
            <input v-model="form.email" type="email" required class="input-field" placeholder="you@example.com" />
            <span v-if="form.errors.email" class="text-xs text-error mt-1 block">{{ form.errors.email }}</span>
          </div>

          <div>
            <label class="block text-sm font-medium text-charcoal mb-1.5">Phone Number (Optional)</label>
            <input v-model="form.phone" type="tel" class="input-field" placeholder="+880 1XXX-XXXXXX" />
          </div>

          <div>
            <label class="block text-sm font-medium text-charcoal mb-1.5">Password</label>
            <input v-model="form.password" type="password" required class="input-field" placeholder="Min. 8 characters" autocomplete="new-password" />
            <span v-if="form.errors.password" class="text-xs text-error mt-1 block">{{ form.errors.password }}</span>
          </div>

          <div>
            <label class="block text-sm font-medium text-charcoal mb-1.5">Confirm Password</label>
            <input v-model="form.password_confirmation" type="password" required class="input-field" placeholder="Repeat password" autocomplete="new-password" />
          </div>

          <button type="submit" :disabled="form.processing" class="btn-primary w-full py-3.5 text-base justify-center gap-2">
            <svg v-if="form.processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            {{ form.processing ? 'Creating Account...' : 'Create Account' }}
          </button>
        </form>

        <p class="text-center text-sm text-muted mt-6">
          Already have an account?
          <Link href="/login" class="text-primary font-semibold hover:text-primary-dark transition-colors ml-1">Sign in</Link>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '', email: '', phone: '', password: '', password_confirmation: '',
});

const submit = () => form.post('/register');
</script>

<style>
@reference "../../../css/app.css";
.input-field { @apply w-full px-4 py-3 rounded-xl border border-border bg-white text-charcoal text-sm focus:outline-none focus:ring-2 transition-all; --tw-ring-color: rgba(46,157,99,0.2); }
.input-field:focus { border-color: var(--color-primary); }
.text-error { color: var(--color-error); }
</style>
