<template>
  <MainLayout title="Privacy Policy">
    <!-- Hero Section -->
    <div class="bg-gray-50">
      <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
        <div class="text-center">
          <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            Privacy Policy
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
            At Krisposs Ghana Ltd, we are committed to protecting your privacy. This Privacy Policy explains how we collect, 
            use, disclose, and safeguard your information when you visit our website https://krispossghana.com.
          </p>

          <h2>1. Information We Collect</h2>
          <p>We collect several types of information from and about users of our website, including:</p>
          <ul>
            <li>Personal Information: Name, email address, phone number, and other contact details</li>
            <li>Payment Information: Credit card details, billing address, and other payment-related information</li>
            <li>Usage Data: Information about how you use our website, products, and services</li>
            <li>Technical Data: IP address, browser type, operating system, and other technical information</li>
          </ul>

          <h2>2. How We Use Your Information</h2>
          <p>We use the information we collect for various purposes, including to:</p>
          <ul>
            <li>Provide, operate, and maintain our website and services</li>
            <li>Process your transactions and send related information</li>
            <li>Send you technical notices, updates, and support messages</li>
            <li>Respond to your comments, questions, and requests</li>
            <li>Monitor and analyze trends, usage, and activities in connection with our services</li>
            <li>Detect, investigate, and prevent fraudulent transactions and other illegal activities</li>
          </ul>

          <h2>3. How We Share Your Information</h2>
          <p>We may share your personal information in the following situations:</p>
          <ul>
            <li><strong>Service Providers:</strong> We may share your information with third-party vendors who perform services on our behalf.</li>
            <li><strong>Business Transfers:</strong> If we are involved in a merger, acquisition, or sale of assets, your information may be transferred.</li>
            <li><strong>Legal Requirements:</strong> We may disclose your information if required to do so by law or in response to valid requests by public authorities.</li>
          </ul>

          <h2>4. Data Security</h2>
          <p>
            We implement appropriate technical and organizational measures to protect the security of your personal information. 
            However, please remember that no method of transmission over the Internet or method of electronic storage is 100% 
            secure, and we cannot guarantee absolute security.
          </p>

          <h2>5. Your Data Protection Rights</h2>
          <p>Depending on your location, you may have the following rights regarding your personal information:</p>
          <ul>
            <li>The right to access, update, or delete your information</li>
            <li>The right to rectification if your information is inaccurate or incomplete</li>
            <li>The right to object to our processing of your personal data</li>
            <li>The right to request restriction of processing your personal information</li>
            <li>The right to data portability</li>
            <li>The right to withdraw consent</li>
          </ul>

          <h2>6. Cookies and Tracking Technologies</h2>
          <p>
            We use cookies and similar tracking technologies to track activity on our website and hold certain information. 
            You can instruct your browser to refuse all cookies or to indicate when a cookie is being sent.
          </p>

          <h2>7. Third-Party Links</h2>
          <p>
            Our Service may contain links to third-party websites or services that are not owned or controlled by Krisposs Ghana Ltd. 
            We have no control over, and assume no responsibility for, the content, privacy policies, or practices of any third-party 
            sites or services.
          </p>

          <h2>8. Children's Privacy</h2>
          <p>
            Our Service does not address anyone under the age of 13. We do not knowingly collect personally identifiable 
            information from children under 13. If you are a parent or guardian and you are aware that your child has provided 
            us with personal information, please contact us.
          </p>

          <h2>9. Changes to This Privacy Policy</h2>
          <p>
            We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy 
            Policy on this page and updating the "Last updated" date.
          </p>

          <h2>10. Contact Us</h2>
          <p>
            If you have any questions about this Privacy Policy, please contact us:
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
