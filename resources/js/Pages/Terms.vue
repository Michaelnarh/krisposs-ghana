<template>
  <MainLayout title="Terms & Conditions">
    <!-- Hero Section -->
    <div class="bg-gray-50">
      <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
        <div class="text-center">
          <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            Terms & Conditions
          </h1>
          <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
            Last updated: {{ new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) }}
          </p>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white">
      <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="prose prose-primary max-w-4xl mx-auto">
          <p class="text-gray-500 mb-8">
            Please read these Terms and Conditions ("Terms", "Terms and Conditions") carefully before using the 
            https://krispossghana.com website (the "Service") operated by Krisposs Ghana Ltd ("us", "we", or "our").
          </p>

          <h2>1. Agreement to Terms</h2>
          <p>
            By accessing or using our Service, you agree to be bound by these Terms. If you disagree with any part of the terms, 
            then you may not access the Service.
          </p>

          <h2>2. Use of Service</h2>
          <p>
            You agree to use the Service only for lawful purposes and in accordance with these Terms. You agree not to use the Service:
          </p>
          <ul>
            <li>In any way that violates any applicable national or international law or regulation</li>
            <li>To engage in any conduct that restricts or inhibits anyone's use or enjoyment of the Service</li>
            <li>To impersonate or attempt to impersonate Krisposs Ghana Ltd or any other person or entity</li>
          </ul>

          <h2>3. Intellectual Property</h2>
          <p>
            The Service and its original content, features, and functionality are and will remain the exclusive property of 
            Krisposs Ghana Ltd and its licensors. The Service is protected by copyright, trademark, and other laws of Ghana 
            and foreign countries.
          </p>

          <h2>4. Products and Services</h2>
          <p>
            All descriptions of products or product pricing are subject to change at any time without notice. We reserve the 
            right to discontinue any product at any time. Any offer for any product or service made on this site is void 
            where prohibited.
          </p>

          <h2>5. Orders and Payment</h2>
          <p>
            We reserve the right to refuse or cancel your order at any time for certain reasons including but not limited to: 
            product or service availability, errors in the description or price of the product or service, error in your order 
            or other reasons.
          </p>

          <h2>6. Limitation of Liability</h2>
          <p>
            In no event shall Krisposs Ghana Ltd, nor its directors, employees, partners, agents, suppliers, or affiliates, 
            be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, 
            loss of profits, data, use, goodwill, or other intangible losses, resulting from your access to or use of or 
            inability to access or use the Service.
          </p>

          <h2>7. Indemnification</h2>
          <p>
            You agree to defend, indemnify and hold harmless Krisposs Ghana Ltd and its licensee and licensors, and their 
            employees, contractors, agents, officers and directors, from and against any and all claims, damages, obligations, 
            losses, liabilities, costs or debt, and expenses (including but not limited to attorney's fees), resulting from 
            or arising out of your use and access of the Service, or a breach of these Terms.
          </p>

          <h2>8. Governing Law</h2>
          <p>
            These Terms shall be governed and construed in accordance with the laws of Ghana, without regard to its conflict 
            of law provisions. Our failure to enforce any right or provision of these Terms will not be considered a waiver 
            of those rights.
          </p>

          <h2>9. Changes to Terms</h2>
          <p>
            We reserve the right, at our sole discretion, to modify or replace these Terms at any time. By continuing to access 
            or use our Service after those revisions become effective, you agree to be bound by the revised terms. If you do not 
            agree to the new terms, please stop using the Service.
          </p>

          <h2>10. Contact Us</h2>
          <p>
            If you have any questions about these Terms, please contact us at:
          </p>
          <address class="not-italic mt-2">
            Krisposs Ghana Ltd<br>
            South West McCharthy – Tettegu 
Weija-Gbawe Municipal <br>
            Accra, Ghana<br>
            Email: krispossghana@gmail.com<br>
            Phone: 0246924964 /  
0202216052 
          </address>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
</script>
