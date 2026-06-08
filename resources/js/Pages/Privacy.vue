<template>
  <MainLayout title="Privacy Policy">
    <div class="bg-mint/30 py-14">
      <div class="container mx-auto px-4 text-center">
        <h1 class="font-heading text-4xl font-bold text-charcoal mb-3">Privacy Policy</h1>
        <p class="text-gray-500">Last updated: January 2025</p>
      </div>
    </div>

    <div class="container mx-auto px-4 py-14 max-w-3xl">
      <div class="prose prose-lg max-w-none space-y-10">

        <section>
          <h2 class="font-heading text-2xl font-bold text-charcoal mb-3">1. Information We Collect</h2>
          <p class="text-gray-600 leading-relaxed">
            We collect information you provide directly to us, such as when you create an account, place an order,
            or contact us for support. This includes your name, email address, phone number, delivery address,
            and payment details.
          </p>
          <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
            <li>Account registration information (name, email, password)</li>
            <li>Order and transaction data</li>
            <li>Delivery addresses</li>
            <li>Communication records when you contact us</li>
            <li>Usage data and browsing behavior on our platform</li>
          </ul>
        </section>

        <section>
          <h2 class="font-heading text-2xl font-bold text-charcoal mb-3">2. How We Use Your Information</h2>
          <p class="text-gray-600 leading-relaxed">
            We use the information we collect to provide, maintain, and improve our services:
          </p>
          <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
            <li>Process and fulfill your orders</li>
            <li>Send order confirmations and delivery updates</li>
            <li>Respond to your comments and questions</li>
            <li>Send promotional communications (with your consent)</li>
            <li>Monitor and analyze trends and usage</li>
            <li>Detect and prevent fraudulent transactions</li>
          </ul>
        </section>

        <section>
          <h2 class="font-heading text-2xl font-bold text-charcoal mb-3">3. Information Sharing</h2>
          <p class="text-gray-600 leading-relaxed">
            We do not sell, trade, or otherwise transfer your personally identifiable information to outside parties
            except in the following limited circumstances:
          </p>
          <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
            <li>With delivery partners to fulfill your orders</li>
            <li>With payment processors to complete transactions</li>
            <li>When required by law or legal process</li>
            <li>To protect the rights and safety of our users</li>
          </ul>
        </section>

        <section>
          <h2 class="font-heading text-2xl font-bold text-charcoal mb-3">4. Data Security</h2>
          <p class="text-gray-600 leading-relaxed">
            We implement appropriate technical and organizational measures to protect your personal information
            against unauthorized access, alteration, disclosure, or destruction. Your payment information is
            encrypted using SSL technology and we never store complete card details on our servers.
          </p>
        </section>

        <section>
          <h2 class="font-heading text-2xl font-bold text-charcoal mb-3">5. Cookies</h2>
          <p class="text-gray-600 leading-relaxed">
            We use cookies and similar tracking technologies to track activity on our service and hold certain
            information. You can instruct your browser to refuse all cookies or indicate when a cookie is being sent.
            However, if you do not accept cookies, you may not be able to use some portions of our service.
          </p>
        </section>

        <section>
          <h2 class="font-heading text-2xl font-bold text-charcoal mb-3">6. Your Rights</h2>
          <p class="text-gray-600 leading-relaxed">You have the right to:</p>
          <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
            <li>Access the personal information we hold about you</li>
            <li>Request correction of inaccurate data</li>
            <li>Request deletion of your data</li>
            <li>Opt-out of marketing communications</li>
            <li>Data portability</li>
          </ul>
        </section>

        <section>
          <h2 class="font-heading text-2xl font-bold text-charcoal mb-3">7. Contact Us</h2>
          <p class="text-gray-600 leading-relaxed">
            If you have any questions about this Privacy Policy, please contact us at:
          </p>
          <div class="mt-4 p-5 bg-mint/30 rounded-2xl">
            <p class="font-medium text-charcoal">FreshMart</p>
            <p class="text-gray-600">Email: privacy@freshmart.com</p>
            <p class="text-gray-600">Phone: +880 1700-000000</p>
            <p class="text-gray-600">Address: 123 Green Street, Dhaka, Bangladesh</p>
          </div>
        </section>

      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
</script>
