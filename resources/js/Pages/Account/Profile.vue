<template>
  <MainLayout title="My Profile">
    <div class="container mx-auto px-4 py-10">
      <div class="flex gap-8">
        <AccountSidebar class="hidden lg:block w-60 shrink-0" />

        <div class="flex-1 min-w-0 space-y-6">
          <h1 class="font-heading text-2xl font-bold text-charcoal">My Profile</h1>

          <!-- Update Profile -->
          <div class="card p-6">
            <h2 class="font-semibold text-charcoal mb-5">Personal Information</h2>
            <form @submit.prevent="submitProfile">
              <div class="grid sm:grid-cols-2 gap-5">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                  <input
                    v-model="profileForm.name"
                    type="text"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"
                    required
                  />
                  <p v-if="profileForm.errors.name" class="text-red-500 text-xs mt-1">{{ profileForm.errors.name }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                  <input
                    v-model="profileForm.email"
                    type="email"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"
                    required
                  />
                  <p v-if="profileForm.errors.email" class="text-red-500 text-xs mt-1">{{ profileForm.errors.email }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                  <input
                    v-model="profileForm.phone"
                    type="tel"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"
                  />
                  <p v-if="profileForm.errors.phone" class="text-red-500 text-xs mt-1">{{ profileForm.errors.phone }}</p>
                </div>
              </div>
              <div class="mt-5">
                <button type="submit" class="btn-primary" :disabled="profileForm.processing">
                  {{ profileForm.processing ? 'Saving...' : 'Save Changes' }}
                </button>
              </div>
            </form>
          </div>

          <!-- Change Password -->
          <div class="card p-6">
            <h2 class="font-semibold text-charcoal mb-5">Change Password</h2>
            <form @submit.prevent="submitPassword">
              <div class="space-y-4 max-w-md">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Password</label>
                  <input
                    v-model="passwordForm.current_password"
                    type="password"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"
                    required
                  />
                  <p v-if="passwordForm.errors.current_password" class="text-red-500 text-xs mt-1">{{ passwordForm.errors.current_password }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                  <input
                    v-model="passwordForm.password"
                    type="password"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"
                    required
                  />
                  <p v-if="passwordForm.errors.password" class="text-red-500 text-xs mt-1">{{ passwordForm.errors.password }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password</label>
                  <input
                    v-model="passwordForm.password_confirmation"
                    type="password"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"
                    required
                  />
                </div>
              </div>
              <div class="mt-5">
                <button type="submit" class="btn-primary" :disabled="passwordForm.processing">
                  {{ passwordForm.processing ? 'Updating...' : 'Update Password' }}
                </button>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import AccountSidebar from '@/Components/AccountSidebar.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
  user: Object,
});

const profileForm = useForm({
  name: props.user.name,
  email: props.user.email,
  phone: props.user.phone || '',
});

const passwordForm = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

function submitProfile() {
  profileForm.patch('/account/profile');
}

function submitPassword() {
  passwordForm.patch('/account/password', {
    onSuccess: () => passwordForm.reset(),
  });
}
</script>
