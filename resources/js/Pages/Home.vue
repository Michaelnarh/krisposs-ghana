<template>
  <MainLayout title="Home">
    <!-- HERO SLIDER -->
    <div class="relative w-full">
      <HeroSlider :slides="sliderItems" />
    </div>

    <!-- PARTNERS -->
    <section class="py-12">
      <h2 class="text-center text-xl md:text-2xl font-semibold mb-8 text-gray-800">
        Over 10 strategic school partnerships across Ghana
      </h2>
      <div class="overflow-hidden">
        <div class="flex gap-10 animate-scroll-x">
          <img
            v-for="(logo, index) in schoolLogos"
            :key="index"
            :src="logo"
            class="h-24 object-contain"
            alt="Partner School"
          />
        </div>
      </div>
    </section>

    <section class="py-16 px-4 md:px-8 lg:px-16 bg-white">
      <div class="max-w-7xl mx-auto">
        <!-- Section Title -->
        <div class="text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
            Our Core Services
          </h2>
          <p class="text-gray-600 max-w-3xl mx-auto">
            Comprehensive solutions for educational institutions and businesses across Ghana
          </p>
        </div>

        <!-- Category A: School Supplies & Educational Materials -->
        <div class="mb-20">
          <div class="mb-8">
            <h3 class="text-2xl md:text-3xl font-bold text-primary-700 mb-2">
              A. School Supplies & Educational Materials
            </h3>
            <p class="text-gray-600">
              Complete range of quality educational materials and school essentials
            </p>
          </div>

          <!-- Three Column Grid for Sub-categories -->
          <div class="grid md:grid-cols-3 gap-8">
            <!-- Customized Books -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
              <div class="h-64 overflow-hidden">
                <!-- Image Slider for Customized Books -->
                <div class="relative h-full">
                  <div class="absolute inset-0 flex transition-transform duration-500" 
                       :style="{ transform: `translateX(-${currentImageIndex.customBooks * 100}%)` }">
                    <img v-for="(img, index) in categoryImages.customBooks" 
                         :key="index"
                         :src="img" 
                         alt="Customized Books"
                         class="w-full h-full object-cover flex-shrink-0">
                  </div>
                  <!-- Navigation dots -->
                  <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                    <button v-for="(_, index) in categoryImages.customBooks" 
                            :key="index"
                            @click="setImageIndex('customBooks', index)"
                            class="w-2 h-2 rounded-full transition-all"
                            :class="currentImageIndex.customBooks === index ? 'bg-blue-600 scale-125' : 'bg-white/70'">
                    </button>
                  </div>
                </div>
              </div>
              <div class="p-6">
                <h4 class="text-xl font-semibold text-blue-600 mb-3">1. Customized Books</h4>
                <p class="text-gray-700 mb-4">
                  Tailored textbooks, exercise books, and educational materials designed specifically for your institution's curriculum.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Personalized covers and content</span>
                  </li>
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Bulk order discounts</span>
                  </li>
                </ul>
              </div>
            </div>

            <!-- P.E. Kits -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
              <div class="h-64 overflow-hidden">
                <!-- Image Slider for P.E. Kits -->
                <div class="relative h-full">
                  <div class="absolute inset-0 flex transition-transform duration-500" 
                       :style="{ transform: `translateX(-${currentImageIndex.peKits * 100}%)` }">
                    <img v-for="(img, index) in categoryImages.peKits" 
                         :key="index"
                         :src="img" 
                         alt="P.E. Kits"
                         class="w-full h-full object-cover flex-shrink-0">
                  </div>
                  <!-- Navigation dots -->
                  <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                    <button v-for="(_, index) in categoryImages.peKits" 
                            :key="index"
                            @click="setImageIndex('peKits', index)"
                            class="w-2 h-2 rounded-full transition-all"
                            :class="currentImageIndex.peKits === index ? 'bg-blue-600 scale-125' : 'bg-white/70'">
                    </button>
                  </div>
                </div>
              </div>
              <div class="p-6">
                <h4 class="text-xl font-semibold text-gray-900 mb-3">2. P.E. Kits</h4>
                <p class="text-gray-700 mb-4">
                  High-quality sports uniforms and athletic wear designed for comfort, durability, and school pride.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Custom designs and colors</span>
                  </li>
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Breathable fabrics</span>
                  </li>
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Team branding options</span>
                  </li>
                </ul>
              </div>
            </div>

            <!-- School Uniforms -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
              <div class="h-64 overflow-hidden">
                <!-- Image Slider for School Uniforms -->
                <div class="relative h-full">
                  <div class="absolute inset-0 flex transition-transform duration-500" 
                       :style="{ transform: `translateX(-${currentImageIndex.schoolUniforms * 100}%)` }">
                    <img v-for="(img, index) in categoryImages.schoolUniforms" 
                         :key="index"
                         :src="img" 
                         alt="School Uniforms"
                         class="w-full h-full object-cover flex-shrink-0">
                  </div>
                  <!-- Navigation dots -->
                  <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                    <button v-for="(_, index) in categoryImages.schoolUniforms" 
                            :key="index"
                            @click="setImageIndex('schoolUniforms', index)"
                            class="w-2 h-2 rounded-full transition-all"
                            :class="currentImageIndex.schoolUniforms === index ? 'bg-blue-600 scale-125' : 'bg-white/70'">
                    </button>
                  </div>
                </div>
              </div>
              <div class="p-6">
                <h4 class="text-xl font-semibold text-gray-900 mb-3">3. School Uniforms</h4>
                <p class="text-gray-700 mb-4">
                  Professional, comfortable, and durable school uniforms that promote unity and discipline.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Premium quality fabrics</span>
                  </li>
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Custom embroidery available</span>
                  </li>
                  <li class="flex items-center">
                    <CheckIcon class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" />
                    <span>Sizes for all age groups</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Category B & C - Side by Side -->
        <div class="grid md:grid-cols-2 gap-8">
          <!-- Category B: Business Consulting -->
          <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 shadow-lg">
            <div class="flex items-start justify-between mb-6">
              <div>
                <h3 class="text-2xl font-bold text-blue-800 mb-2">
                  B. Business Consulting
                </h3>
                <p class="text-blue-600 mb-4">
                  Strategic guidance for business growth and development
                </p>
              </div>
              <div class="bg-blue-100 p-3 rounded-lg">
                <ChartBarIcon class="w-8 h-8 text-blue-600" />
              </div>
            </div>
            
            <!-- Business Consulting Image Slider -->
            <div class="mb-6 rounded-xl overflow-hidden">
              <div class="relative h-48">
                <div class="absolute inset-0 flex transition-transform duration-500" 
                     :style="{ transform: `translateX(-${currentImageIndex.businessConsulting * 100}%)` }">
                  <img v-for="(img, index) in categoryImages.businessConsulting" 
                       :key="index"
                       :src="img" 
                       alt="Business Consulting"
                       class="w-full h-full object-cover flex-shrink-0">
                </div>
                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                  <button v-for="(_, index) in categoryImages.businessConsulting" 
                          :key="index"
                          @click="setImageIndex('businessConsulting', index)"
                          class="w-2 h-2 rounded-full transition-all"
                          :class="currentImageIndex.businessConsulting === index ? 'bg-blue-600 scale-125' : 'bg-white/70'">
                  </button>
                </div>
              </div>
            </div>

            <div class="space-y-4">
              <div class="flex items-start">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                  <BriefcaseIcon class="w-5 h-5 text-blue-600" />
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900">Strategic Planning</h4>
                  <p class="text-sm text-gray-700">Business development and growth strategies</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                  <CurrencyDollarIcon class="w-5 h-5 text-blue-600" />
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900">Financial Advisory</h4>
                  <p class="text-sm text-gray-700">Budgeting, funding, and financial management</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                  <UserGroupIcon class="w-5 h-5 text-blue-600" />
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900">HR & Operations</h4>
                  <p class="text-sm text-gray-700">Staffing, training, and operational efficiency</p>
                </div>
              </div>
            </div>
            
            <button class="mt-6 w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition flex items-center justify-center">
              Consult Now
              <ArrowRightIcon class="w-5 h-5 ml-2" />
            </button>
          </div>

          <!-- Category C: Paralegal Services -->
          <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-8 shadow-lg">
            <div class="flex items-start justify-between mb-6">
              <div>
                <h3 class="text-2xl font-bold text-purple-800 mb-2">
                  C. Paralegal Services
                </h3>
                <p class="text-purple-600 mb-4">
                  Professional legal support for businesses and individuals
                </p>
              </div>
              <div class="bg-purple-100 p-3 rounded-lg">
                <ScaleIcon class="w-8 h-8 text-purple-600" />
              </div>
            </div>
            
            <!-- Paralegal Services Image Slider -->
            <div class="mb-6 rounded-xl overflow-hidden">
              <div class="relative h-48">
                <div class="absolute inset-0 flex transition-transform duration-500" 
                     :style="{ transform: `translateX(-${currentImageIndex.paralegalServices * 100}%)` }">
                  <img v-for="(img, index) in categoryImages.paralegalServices" 
                       :key="index"
                       :src="img" 
                       alt="Paralegal Services"
                       class="w-full h-full object-cover flex-shrink-0">
                </div>
                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                  <button v-for="(_, index) in categoryImages.paralegalServices" 
                          :key="index"
                          @click="setImageIndex('paralegalServices', index)"
                          class="w-2 h-2 rounded-full transition-all"
                          :class="currentImageIndex.paralegalServices === index ? 'bg-purple-600 scale-125' : 'bg-white/70'">
                  </button>
                </div>
              </div>
            </div>

            <div class="space-y-4">
              <div class="flex items-start">
                <div class="bg-purple-100 p-2 rounded-lg mr-3">
                  <DocumentTextIcon class="w-5 h-5 text-purple-600" />
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900">Document Preparation</h4>
                  <p class="text-sm text-gray-700">Contracts, agreements, and legal documents</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-purple-100 p-2 rounded-lg mr-3">
                  <BuildingLibraryIcon class="w-5 h-5 text-purple-600" />
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900">Business Registration</h4>
                  <p class="text-sm text-gray-700">Company setup and regulatory compliance</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-purple-100 p-2 rounded-lg mr-3">
                  <ShieldCheckIcon class="w-5 h-5 text-purple-600" />
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900">Compliance Support</h4>
                  <p class="text-sm text-gray-700">Legal compliance and regulatory guidance</p>
                </div>
              </div>
            </div>
            
            <button class="mt-6 w-full bg-purple-600 text-white py-3 rounded-lg font-medium hover:bg-purple-700 transition flex items-center justify-center">
              Get Legal Support
              <ArrowRightIcon class="w-5 h-5 ml-2" />
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <div class="py-12 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
          <h2 class="text-base text-primary-600 font-semibold tracking-wide uppercase">
            Services
          </h2>
          <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            Our Comprehensive Solutions
          </p>
          <p class="mt-4 max-w-2xl text-xl text-gray-600 lg:mx-auto">
            We offer a wide range of services to meet your business and educational needs.
          </p>
        </div>

        <div class="mt-10">
          <div class="space-y-10 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10">
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
              <div class="w-16 h-16 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <h3 class="text-lg font-medium text-gray-900 mb-2">
                Business Consulting
              </h3>
              <p class="text-gray-700 mb-4">
                Strategic business solutions to help your organization grow and succeed in today's competitive market.
              </p>
              <Link :href="route('')" class="text-primary-600 hover:text-primary-800 font-medium inline-flex items-center">
                Learn more
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </Link>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
              <div class="w-16 h-16 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
              </div>
              <h3 class="text-lg font-medium text-gray-900 mb-2">
                School Supplies
              </h3>
              <p class="text-gray-700 mb-4">
                High-quality educational materials and supplies for schools, students, and educational institutions.
              </p>
              <Link :href="route('services.school-supplies')" class="text-primary-600 hover:text-primary-800 font-medium inline-flex items-center">
                View Catalog
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </Link>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
              <div class="w-16 h-16 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <h3 class="text-lg font-medium text-gray-900 mb-2">
                Paralegal Services
              </h3>
              <p class="text-gray-700 mb-4">
                Professional legal document preparation and support services for individuals and businesses.
              </p>
              <Link :href="route('services.paralegal')" class="text-primary-600 hover:text-primary-800 font-medium inline-flex items-center">
                Get Started
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Message from the CEO -->
    <section class="bg-white py-16">
      <div class="max-w-7xl mx-auto px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center">
        <!-- Text Content -->
        <div>
          <p class="text-primary-600 font-medium mb-2">
            Message from the General Manager
          </p>
          <h2 class="text-3xl md:text-4xl font-extrabold text-primary-900 mb-6">
            Welcome to Krisposs Ghana
          </h2>
          <div class="space-y-5 text-gray-700 leading-relaxed">
            <p>
              Thank you for showing interest in Krisposs Ghana,
              where our commitment to business excellence meets
              the vibrant spirit of Ghana. As the General Manager, I am
              honoured to address you on our digital platform and
              share the values that drive our company forward.
            </p>

            <p>
              At Krisposs Ghana, our mission is clear: To provide
              quality business solutions at affordable prices to
              enhance the quality of health of our people. Our
              journey has been marked by significant milestones,
              positioning us as a leader in the pharmaceutical
              industry. Yet, our true measure of success lies in
              our positive impact on the health and well-being of
              individuals, communities nationwide, and beyond.
            </p>

            <p>
              As we look ahead, I implore you to explore our
              website and discover the diverse range of products
              and services delivered by our highly trained team
              that embody our commitment to quality and reliability.
            </p>

            <p>
              Thank you for being a part of Krisposs Ghana Ltd!
            </p>
          </div>
        </div>

        <!-- General Manager Image -->
        <div class="flex justify-center">
          <img
            src="@/assets/img/team/manager.jpg"
            alt="General Manager of Krisposs Ghana"
            class="rounded-xl shadow-lg w-full max-w-md object-cover"
          />
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="bg-primary-700 py-16 text-center">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-white">
        Ready to get started?
      </h2>
      <p class="mt-4 text-primary-100">
        Let us help you achieve your business goals.
      </p>
      <Link
        href="/contact"
        class="inline-block mt-8 px-6 py-3 bg-white text-primary-700 font-medium rounded-md hover:bg-gray-100 transition"
      >
        Contact Us
      </Link>
    </section>
  </MainLayout>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import HeroSlider from "@/Components/HeroSlider.vue";
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { 
  ArrowRightIcon,
  CheckIcon,
  ChartBarIcon,
  BriefcaseIcon,
  CurrencyDollarIcon,
  UserGroupIcon,
  ScaleIcon,
  DocumentTextIcon,
  AcademicCapIcon as BuildingLibraryIcon,
  ShieldCheckIcon
} from '@heroicons/vue/outline'

// HERO SLIDER IMAGES
import slide1 from "@/assets/img/slider_welcome.png";
import slide2 from "@/assets/img/slider-2.png";
import slide3 from "@/assets/img/slider-3.png";
import slide4 from "@/assets/img/slider-4.png";

// SCHOOL LOGOS
import school01 from "@/assets/img/schools/Abofu_Presby_School.png";
import school02 from "@/assets/img/schools/Continous_Praise.png";
import school03 from "@/assets/img/schools/Evergreenfield.png";
import school04 from "@/assets/img/schools/Golden_Spring_School.png";
import school05 from "@/assets/img/schools/Onua_Francis.png";
import school06 from "@/assets/img/schools/Panel_Education.png";
import school07 from "@/assets/img/schools/Republic_Academy.png";
import school08 from "@/assets/img/schools/Royal_Charisma.png";
import school09 from "@/assets/img/schools/St_Patrick_High_School.png";
import school10 from "@/assets/img/schools/Westfield_Bridge_College.png";
import school11 from "@/assets/img/schools/Young_Executive_School.png";

// Import your images
import customBook1 from '@/assets/img/services/school_supplies/books_bulk.png'
import customBook2 from '@/assets/img/services/school_supplies/graph_books.jpg'
import peKit1 from '@/assets/img/services/school_supplies/track_suite_wear.png'
import uniform1 from '@/assets/img/services/school_supplies/track_suite.png'
import uniform2 from '@/assets/img/services/school_supplies/clot.jpg'
import uniform3 from '@/assets/img/services/school_supplies/jessy.jpg'
import consulting1 from '@/assets/img/services/business_consulting/certificate_of_birth.jpg'
import consulting2 from '@/assets/img/services/business_consulting/certificate_of_incoporation.png'
import paralegal1 from '@/assets/img/services/paralegal/affidavits.jpg'
import paralegal2 from '@/assets/img/services/paralegal/passport_web.webp'

// Current image index for each slider
const currentImageIndex = ref({
  customBooks: 0,
  peKits: 0,
  schoolUniforms: 0,
  businessConsulting: 0,
  paralegalServices: 0
})

// Image arrays for each category
const categoryImages = {
  customBooks: [customBook1, customBook2],
  peKits: [peKit1],
  schoolUniforms: [uniform1, uniform2, uniform3],
  businessConsulting: [consulting1, consulting2],
  paralegalServices: [paralegal1, paralegal2]
}

// Auto-slide intervals for each category
let intervals = {}

const setImageIndex = (category, index) => {
  currentImageIndex.value[category] = index
}

const startAutoSlide = (category, imageCount) => {
  clearInterval(intervals[category])
  if (imageCount > 1) {
    intervals[category] = setInterval(() => {
      currentImageIndex.value[category] = 
        (currentImageIndex.value[category] + 1) % imageCount
    }, 3000)
  }
}

// Initialize auto-slide for all categories
onMounted(() => {
  Object.keys(categoryImages).forEach(category => {
    startAutoSlide(category, categoryImages[category].length)
  })
})

// Cleanup intervals
onBeforeUnmount(() => {
  Object.values(intervals).forEach(interval => {
    clearInterval(interval)
  })
})

// SLIDER DATA
const sliderItems = [
  {
    image: slide1,
    title: "Your Trusted Partner in Business Excellence",
    description: "Providing consulting, quality school supplies, and paralegal services in Ghana.",
    primaryLink: { label: "Get Started", url: "/contact" },
    secondaryLink: { label: "Learn More", url: "/about" },
  },
  {
    image: slide2,
    title: "Empowering Your Growth",
    description: "We help institutions and businesses scale through innovative solutions.",
    primaryLink: { label: "Contact Us", url: "/contact" },
  },
  {
    image: slide3,
    title: "Empowering Your Growth",
    description: "We help institutions and businesses scale through innovative solutions.",
    primaryLink: { label: "Contact Us", url: "/contact" },
  },
  {
    image: slide4,
    title: "Transforming Education Together",
    description: "We help institutions and businesses scale through innovative solutions.",
    primaryLink: { label: "Contact Us", url: "/contact" },
  },
];

// PARTNER LOGOS
const schoolLogos = [
  school01,
  school02,
  school03,
  school04,
  school05,
  school06,
  school07,
  school08,
  school09,
  school10,
  school11,
];
</script>

<style scoped>
/* Custom styles for image sliders */
img {
  transition: transform 0.5s ease;
}

/* Scroll animation for partners */
.animate-scroll-x {
  animation: scroll-x 30s linear infinite;
  display: flex;
  width: max-content;
}

@keyframes scroll-x {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-50%);
  }
}

/* Ensure smooth image transitions */
.absolute.inset-0.flex {
  transition: transform 0.5s ease;
}
</style>