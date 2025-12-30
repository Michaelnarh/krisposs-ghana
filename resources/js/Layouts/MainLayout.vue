<template>
  <div class="min-h-screen bg-white flex flex-col">
    <Head>
      <title>{{ title }}</title>
      <link rel="icon" href="/favicon.ico" />
      <meta name="description" content="Krisposs Ghana Ltd - Your trusted partner for business consulting, school supplies, and paralegal services in Ghana." />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
    </Head>

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 lg:h-20">
          <!-- Logo -->
          <div class="flex items-center">
            <Link href="/" class="flex-shrink-0 flex items-center">
              <img
                class="h-8 w-auto lg:h-10"
                src="@/assets/img/krisposs.png"
                alt="Krisposs Ghana Ltd"
              />
              <!-- <span class="ml-2 text-xl lg:text-2xl font-bold text-gray-900">Krisposs Ghana Ltd</span> -->
            </Link>
          </div>

          <!-- Desktop Navigation -->
          <nav class="hidden lg:flex lg:items-center lg:space-x-8">
            <Link href="/" :class="['inline-flex items-center px-1 pt-1 border-b-2 text-base font-medium transition-colors duration-200', 
              $page.url === '/' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-700 hover:border-primary-300 hover:text-primary-500']">
              Home
            </Link>
             <!-- about us dropdown -->
            <div class="relative group">
              <button :class="['inline-flex items-center px-1 pt-1 border-b-2 text-base font-medium transition-colors duration-200', 
                $page.url.startsWith('/about') 
                  ? 'border-primary-500 text-primary-600' 
                  : 'border-transparent text-gray-700 hover:border-primary-300 hover:text-primary-500']">
                <span>About Us</span>
                <svg class="ml-1 h-5 w-5 text-gray-500 group-hover:text-primary-500 transition-colors duration-200" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
              </button>
              <div class="absolute z-10 left-0 mt-3 w-64 origin-top-left rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-1">
                <div class="py-2">
                  <Link href="/about" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                    
                    <div>
                      <p class="font-medium">Who we are</p>
                      <p class="text-xs text-gray-500 mt-1">Your trusted partner for business consulting, school supplies, and paralegal services in Ghana.</p>
                    </div>
                  </Link>
                  <Link href="/corporate-social-responsibilities" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                    <div>
                      <p class="font-medium">Cooperate Social Responsibilities</p>
                      <p class="text-xs text-gray-500 mt-1">Care beyond Business</p>
                    </div>
                  </Link>
                  <Link href="/news" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                    <div>
                      <p class="font-medium">News</p>
                      <p class="text-xs text-gray-500 mt-1">Stay informed about Krisposs Ghana Ltd</p>
                    </div>
                  </Link>
                </div>
              </div>
            </div>
            
            <!-- Services Dropdown -->
            <div class="relative group">
              <button :class="['inline-flex items-center px-1 pt-1 border-b-2 text-base font-medium transition-colors duration-200', 
                $page.url.startsWith('/services') || $page.url.startsWith('/school-supplies') || $page.url.startsWith('/paralegal-services') 
                  ? 'border-primary-500 text-primary-600' 
                  : 'border-transparent text-gray-700 hover:border-primary-300 hover:text-primary-500']">
                <span>Services</span>
                <svg class="ml-1 h-5 w-5 text-gray-500 group-hover:text-primary-500 transition-colors duration-200" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
              </button>
              <div class="absolute z-10 left-0 mt-3 w-64 origin-top-left rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-1">
                <div class="py-2">
                  <Link href="/services" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                    <div class="flex-shrink-0 h-5 w-5 text-primary-500 mr-3">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="font-medium">Business Consulting</p>
                      <p class="text-xs text-gray-500 mt-1">Strategic business solutions</p>
                    </div>
                  </Link>
                  <Link href="/school-supplies" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                    <div class="flex-shrink-0 h-5 w-5 text-primary-500 mr-3">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="font-medium">School Supplies</p>
                      <p class="text-xs text-gray-500 mt-1">Quality educational materials</p>
                    </div>
                  </Link>
                  <Link href="/paralegal-services" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                    <div class="flex-shrink-0 h-5 w-5 text-primary-500 mr-3">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="font-medium">Paralegal Services</p>
                      <p class="text-xs text-gray-500 mt-1">Legal document assistance</p>
                    </div>
                  </Link>
                </div>
              </div>
            </div>
            
            <Link href="/products" :class="['inline-flex items-center px-1 pt-1 border-b-2 text-base font-medium transition-colors duration-200', 
              $page.url.startsWith('/products') ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-700 hover:border-primary-300 hover:text-primary-500']">
              Products
            </Link>
            <div class="relative group">
              <button :class="['inline-flex items-center px-1 pt-1 border-b-2 text-base font-medium transition-colors duration-200', 
                $page.url.startsWith('/contact') || $page.url.startsWith('/complainant-form') 
                  ? 'border-primary-500 text-primary-600' 
                  : 'border-transparent text-gray-700 hover:border-primary-300 hover:text-primary-500']">
                <span>Get in touch</span>
                <svg class="ml-1 h-5 w-5 text-gray-500 group-hover:text-primary-500 transition-colors duration-200" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
              </button>
              <div class="absolute z-10 left-0 mt-3 w-64 origin-top-left rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-1">
                <div class="py-2">
                  <Link href="/contact" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                   
                    <div>
                      <p class="font-medium">Contact Us</p>
                      <p class="text-xs text-gray-500 mt-1">We are happy to help with any enquiries</p>
                    </div>
                  </Link>
                  <Link href="/product-complainant-form" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150">
                    <div>
                      <p class="font-medium">Product Complainant Form</p>
                      <p class="text-xs text-gray-500 mt-1">Fill out the form to submit a complaint</p>
                    </div>
                  </Link>
                </div>
              </div>
            </div>
          </nav>

          <!-- Mobile menu button -->
          <div class="flex items-center lg:hidden">
            <button
              @click="isMenuOpen = !isMenuOpen"
              class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-primary-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500 transition-colors duration-200"
              :aria-expanded="isMenuOpen"
            >
              <span class="sr-only">Open main menu</span>
              <svg :class="{'hidden': isMenuOpen, 'block': !isMenuOpen}" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <svg :class="{'block': isMenuOpen, 'hidden': !isMenuOpen}" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile menu -->
      <div :class="{'block': isMenuOpen, 'hidden': !isMenuOpen}" class="lg:hidden bg-white border-t border-gray-200 shadow-lg">
        <div class="pt-2 pb-3 space-y-1 px-4">
          <Link href="/" @click="isMenuOpen = false" :class="[$page.url === '/' ? 'bg-primary-50 border-primary-500 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800', 'block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors duration-150']">
            Home
          </Link>
           <div>
            <button @click="aboutDropdownOpen = !aboutDropdownOpen" class="flex justify-between items-center w-full pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition-colors duration-150">
              <span>About Us</span>
              <svg :class="{'rotate-180': aboutDropdownOpen}" class="h-5 w-5 text-gray-400 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
              </svg>
            </button>
            <div v-show="aboutDropdownOpen" class="mt-1 space-y-1 bg-gray-50 rounded-md ml-4 overflow-hidden">
              <Link href="/about" @click="isMenuOpen = false" :class="[$page.url.startsWith('/about') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                Who we are
              </Link>
              <Link href="/cooperate-and-social-responsibilities" @click="isMenuOpen = false" :class="[$page.url.startsWith('/cooperate-and-social-responsibilities') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                Cooperate and Social Responsibilities
              </Link>
              <Link href="/news" @click="isMenuOpen = false" :class="[$page.url.startsWith('/our-news') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                Our News
              </Link>
            </div>
          </div>
         
          <!-- Mobile Services Dropdown -->
          <div>
            <button @click="servicesDropdownOpen = !servicesDropdownOpen" class="flex justify-between items-center w-full pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition-colors duration-150">
              <span>Services</span>
              <svg :class="{'rotate-180': servicesDropdownOpen}" class="h-5 w-5 text-gray-400 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
              </svg>
            </button>
            <div v-show="servicesDropdownOpen" class="mt-1 space-y-1 bg-gray-50 rounded-md ml-4 overflow-hidden">
              <Link href="/services" @click="isMenuOpen = false" :class="[$page.url.startsWith('/services') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                Business Consulting
              </Link>
              <Link href="/school-supplies" @click="isMenuOpen = false" :class="[$page.url.startsWith('/school-supplies') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                School Supplies
              </Link>
              <Link href="/paralegal-services" @click="isMenuOpen = false" :class="[$page.url.startsWith('/paralegal-services') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                Paralegal Services
              </Link>
            </div>
          </div>
          
          <Link href="/products" @click="isMenuOpen = false" :class="[$page.url.startsWith('/products') ? 'bg-primary-50 border-primary-500 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800', 'block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors duration-150']">
            Products
          </Link>
           <div>
            <button @click="contactDropdownOpen=!contactDropdownOpen" class="flex justify-between items-center w-full pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition-colors duration-150">
              <span>Get in touch</span>
              <svg :class="{'rotate-180': contactDropdownOpen}" class="h-5 w-5 text-gray-400 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
              </svg>
            </button>
            <div v-show="contactDropdownOpen" class="mt-1 space-y-1 bg-gray-50 rounded-md ml-4 overflow-hidden">
              <Link href="/contact" @click="isMenuOpen = false" :class="[$page.url.startsWith('/contact') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                Contact
              </Link>
              <Link href="/complainant-form" @click="isMenuOpen = false" :class="[$page.url.startsWith('/complainant-form') ? 'bg-primary-100 text-primary-700' : 'text-gray-600 hover:bg-gray-100', 'block pl-6 pr-4 py-2 text-base font-medium transition-colors duration-150']">
                Complainant Form
              </Link>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
      <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 lg:py-16">
        <div class="xl:grid xl:grid-cols-3 xl:gap-8">
          <!-- Company Info -->
          <div class="space-y-8 xl:col-span-1">
            <div class="flex items-center">
              <img
                class="h-8 w-auto lg:h-10"
                src="@/assets/img/krisposs-white.png"
                alt="Krisposs Ghana Ltd"
              />
              <span class="ml-2 text-xl lg:text-2xl font-bold">Krisposs Ghana Ltd</span>
            </div>
            <p class="text-gray-300 text-base leading-relaxed">
              Your trusted partner for business consulting, school supplies, and paralegal services in Ghana.
            </p>
           <div class="flex space-x-5">
  <!-- Facebook -->
  <a href="https://www.facebook.com/share/1Bph1N7t6M" class="text-gray-400 hover:text-white transition-colors duration-200">
    <span class="sr-only">Facebook</span>
    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M22 12.07C22 6.49 17.52 2 12 2S2 6.49 2 12.07C2 17.1 5.66 21.23 10.44 22v-7.02H7.9v-2.91h2.54V9.8c0-2.53 1.5-3.92 3.8-3.92 1.1 0 2.25.2 2.25.2v2.48h-1.27c-1.25 0-1.64.78-1.64 1.57v1.89h2.78l-.44 2.91h-2.34V22C18.34 21.23 22 17.1 22 12.07z"/>
    </svg>
  </a>

  <!-- Instagram -->
  <a href="https://www.instagram.com/krisposs_ghana?igsh=MW55YmhkdGxoc3pieg==" class="text-gray-400 hover:text-white transition-colors duration-200">
    <span class="sr-only">Instagram</span>
    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M7 2C4.2 2 2 4.2 2 7v10c0 2.8 2.2 5 5 5h10c2.8 0 5-2.2 5-5V7c0-2.8-2.2-5-5-5H7zm10 2c1.7 0 3 1.3 3 3v10c0 1.7-1.3 3-3 3H7c-1.7 0-3-1.3-3-3V7c0-1.7 1.3-3 3-3h10zm-5 3.5A4.5 4.5 0 1016.5 12 4.5 4.5 0 0012 7.5zm0 7.3A2.8 2.8 0 1114.8 12 2.8 2.8 0 0112 14.8zm4.8-8.6a1.1 1.1 0 11-1.1 1.1 1.1 1.1 0 011.1-1.1z"/>
    </svg>
  </a>

  <!-- X (Twitter) -->
  <!-- <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
    <span class="sr-only">X (formerly Twitter)</span>
    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M18.244 2H21.5l-7.39 8.45L22 22h-4.87l-5.27-6.44L6 22H2.74l7.73-8.83L2 2h4.87l4.8 5.89L18.244 2zM17.33 20h1.33L8.67 4h-1.3l10 16z"/>
    </svg>
  </a> -->

  <!-- YouTube -->
  <!-- <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
    <span class="sr-only">YouTube</span>
    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M23.5 6.2s-.2-1.7-.8-2.5c-.8-.9-1.7-.9-2.2-1C17.8 2.3 12 2.3 12 2.3h-.1s-5.8 0-8.5.4c-.5.1-1.4.1-2.2 1C.7 4.5.5 6.2.5 6.2S0 8.1 0 10v1.9c0 1.9.5 3.8.5 3.8s.2 1.7.8 2.5c.8.9 1.8.9 2.2 1C6.2 19.7 12 19.7 12 19.7s5.8 0 8.5-.4c.5-.1 1.4-.1 2.2-1 .6-.8.8-2.5.8-2.5s.5-1.9.5-3.8V10c0-1.9-.5-3.8-.5-3.8zM9.7 14.8V8.8L15.5 12l-5.8 2.8z"/>
    </svg>
  </a> -->
</div>

          </div>
          
          <!-- Links Section -->
          <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 xl:mt-0 xl:col-span-2">
            <div class="md:grid md:grid-cols-2 md:gap-8">
              <div>
                <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Services</h3>
                <ul class="mt-4 space-y-3">
                  <li>
                    <Link href="/services" class="text-base text-gray-400 hover:text-white transition-colors duration-200">
                      Business Consulting
                    </Link>
                  </li>
                  <li>
                    <Link href="/school-supplies" class="text-base text-gray-400 hover:text-white transition-colors duration-200">
                      School Supplies
                    </Link>
                  </li>
                  <li>
                    <Link href="/paralegal-services" class="text-base text-gray-400 hover:text-white transition-colors duration-200">
                      Paralegal Services
                    </Link>
                  </li>
                </ul>
              </div>
              <div class="mt-8 md:mt-0">
                <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Company</h3>
                <ul class="mt-4 space-y-3">
                  <li>
                    <Link href="/about" class="text-base text-gray-400 hover:text-white transition-colors duration-200">
                      About Us
                    </Link>
                  </li>
                  <li>
                    <Link href="/products" class="text-base text-gray-400 hover:text-white transition-colors duration-200">
                      Products
                    </Link>
                  </li>
                  <li>
                    <Link href="/contact" class="text-base text-gray-400 hover:text-white transition-colors duration-200">
                      Contact Us
                    </Link>
                  </li>
                </ul>
              </div>
            </div>
            
            <!-- Contact Section -->
            <div>
              <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Contact Info</h3>
              <ul class="mt-4 space-y-4">
                <li class="flex items-start">
                  <a href="https://maps.app.goo.gl/7EwNc1chb4b78EgC9" target="_blank">
                  <svg class="h-6 w-6 text-gray-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  </a>

                  <span class="ml-3 text-base text-gray-400">
                    South West McCharthy – Tettegu 
Weija-Gbawe Municipal, Accra-Ghana
                  </span>
                </li>
                <li class="flex items-start">
                  <svg class="h-6 w-6 text-gray-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                  </svg>
                  <span class="ml-3 text-base text-gray-400">
                    0246924964 /  
0202216052 
                  </span>
                </li>
                <li class="flex items-start">
                  <svg class="h-6 w-6 text-gray-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  <span class="ml-3 text-base text-gray-400">
                    krispossghana@gmail.com
                  </span>
                </li>
              </ul>
            </div>
          </div>
        </div>
        
        <!-- Copyright -->
        <div class="mt-12 border-t border-gray-800 pt-8">
          <div class="flex justify-center mt-4 gap-4">
          <p class="text-base text-gray-400 text-center">
            &copy; {{ new Date().getFullYear() }} Krisposs Ghana Ltd. All rights reserved.
          </p>
            <Link href="/privacy" class="text-base text-gray-400 hover:text-gray-300 transition-colors duration-200">
              Privacy Policy
            </Link>
            <Link href="/terms" class="text-base text-gray-400 hover:text-gray-300 transition-colors duration-200">
              Terms of Use
            </Link>
          </div>

        </div>

      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  title: {
    type: String,
    required: true
  }
});

const isMenuOpen = ref(false);
const servicesDropdownOpen = ref(false);
const contactDropdownOpen = ref(false);
const aboutDropdownOpen = ref(false);
</script>