<template>
    <MainLayout title="Home">
        <!-- Hero Section -->
        <!-- <div class="relative bg-white overflow-hidden">
      <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
          <svg
            class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2"
            fill="currentColor"
            viewBox="0 0 100 100"
            preserveAspectRatio="none"
            aria-hidden="true"
          >
            <polygon points="50,0 100,0 50,100 0,100" />
          </svg>

          <div class="pt-10 sm:pt-16 lg:pt-8 lg:pb-14 lg:overflow-hidden">
            <div class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
              <div class="sm:text-center lg:text-left">
                <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                  <span class="block">Your Trusted Partner in</span>
                  <span class="block text-primary-600">Business Excellence</span>
                </h1>
                <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                  Providing comprehensive business consulting, quality school supplies, and reliable paralegal services in Ghana.
                </p>
                <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                  <div class="rounded-md shadow">
                    <Link
                      href="/contact"
                      class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 md:py-4 md:text-lg md:px-10"
                    >
                      Get Started
                    </Link>
                  </div>
                  <div class="mt-3 sm:mt-0 sm:ml-3">
                    <Link
                      href="/about"
                      class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 md:py-4 md:text-lg md:px-10"
                    >
                      Learn More
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <img
          class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full"
          src="/assets/img/hero-img.jpg"
          alt="Krisposs Ghana Ltd team"
        />
      </div>
    </div>  -->

        <div class="px-8 mb-5">
        <div class="relative h-[430px]">
    <div class="absolute inset-0">
        <img
            class="w-full h-full object-cover rounded-2xl object-top"
            src="@/assets/img/banner1.jpg"
            alt="School Supplies"
            style="height: 430px"
        />

        <!-- DARK OVERLAY HERE -->
        <div class="absolute inset-0 bg-black/50 rounded-2xl"></div>
    </div>

    <div
        class="relative max-w-7xl mx-auto h-full flex items-center px-4 sm:px-6 lg:px-8"
    >
        <div class="max-w-3xl">
            <h1
                class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl"
            >
                Grow with Us
            </h1>
            <p class="mt-6 text-xl text-primary-100 max-w-3xl">
                Three decades of impact. Advancing health & changing lives.
            </p>
        </div>
    </div>
</div>

        </div>
        <!-- <HeroSlider :slides="sliderItems" :intervalTime="5000" /> -->

        <section class="py-12">
    <h2 class="text-center text-xl md:text-2xl font-semibold mb-8">
        Over 10 strategic school partnerships across the ghana (and still counting)
    </h2>

    <div class="overflow-hidden relative">
        <div class="flex gap-6 animate-scroll-x">
            <img
                src="@/assets/img/schools/Royal_Charisma.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
      
            <img
                src="@/assets/img/schools/St_Patrick_High_School.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
                        <img
                src="@/assets/img/schools/Young_Executive_School.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
           
            <img
                src="@/assets/img/schools/Panel_Education.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
            <img
                src="@/assets/img/schools/Golden_Spring_School.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
            <img
                src="@/assets/img/schools/Continous_Praise.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
            <img
                src="@/assets/img/schools/Abofu_Presby_School.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />

            <!-- Add more images as needed -->
                    <img
                src="@/assets/img/schools/Royal_Charisma.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
      
            <img
                src="@/assets/img/schools/St_Patrick_High_School.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
                        <img
                src="@/assets/img/schools/Young_Executive_School.png"
                class="h-24 mx-6 object-contain"
                alt="Partners"
            />
        </div>
    </div>
</section>

        <!-- product list section -->
        <section class="py-12 px-6 md:px-12 bg-white">
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Floradish formula -->
                <div
                    class="rounded-2xl bg-[#FFE7C5] flex flex-col md:flex-row justify-between items-center p-8"
                >
                    <div class="max-w-md">
                        <h2
                            class="text-2xl md:text-3xl font-semibold text-gray-900 mb-2"
                        >
                            Floradish formula
                        </h2>
                        <p class="text-gray-700 mb-6">
                            The ideal supplement to help boost all-round health
                            and vitality
                        </p>
                        <button
                            class="flex items-center gap-2 bg-green-600 text-white px-5 py-2 rounded-full font-medium hover:bg-green-700 transition"
                        >
                            View product
                            <ArrowRightIcon class="w-5 h-5" />
                        </button>
                    </div>
                    <img
                        src="@/assets/img/img_05.png"
                        alt="Floradish formula"
                        class="w-48 md:w-60 mt-6 md:mt-0"
                    />
                </div>

                <!-- Lozaty lozenges -->
                <div
                    class="rounded-2xl bg-[#EEDCF5] flex flex-col md:flex-row justify-between items-center p-8"
                >
                    <div class="max-w-md">
                        <h2
                            class="text-2xl md:text-3xl font-semibold text-gray-900 mb-2"
                        >
                            Lozaty lozenges
                        </h2>
                        <p class="text-gray-700 mb-6">
                            Sore throat relief in just 30 seconds
                        </p>
                        <button
                            class="flex items-center gap-2 bg-green-600 text-white px-5 py-2 rounded-full font-medium hover:bg-green-700 transition"
                        >
                            View products
                            <ArrowRightIcon class="w-5 h-5" />
                        </button>
                    </div>
                    <img
                        src="@/assets/img/img_05.png"
                        alt="Lozaty lozenges"
                        class="w-48 md:w-60 mt-6 md:mt-0"
                    />
                </div>

                <!-- Green Stress -->
                <div
                    class="rounded-2xl bg-[#D8F3D8] flex flex-col md:flex-row justify-between items-center p-8 md:col-span-2 md:w-1/2"
                >
                    <div class="max-w-md">
                        <h2
                            class="text-2xl md:text-3xl font-semibold text-gray-900 mb-2"
                        >
                            Green Stress
                        </h2>
                        <p class="text-gray-700 mb-6">
                            Unlock tranquillity with the stress relief
                            herbal-based supplement
                        </p>
                        <button
                            class="flex items-center gap-2 bg-green-600 text-white px-5 py-2 rounded-full font-medium hover:bg-green-700 transition"
                        >
                            View product
                            <ArrowRightIcon class="w-5 h-5" />
                        </button>
                    </div>
                    <img
                        src="@/assets/img/img_06.png"
                        alt="Green Stress"
                        class="w-48 md:w-60 mt-6 md:mt-0"
                    />
                </div>
            </div>
        </section>

        <!-- About Section -->
        <!-- <div class="py-12 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
          <h2 class="text-base text-primary-600 font-semibold tracking-wide uppercase">About Us</h2>
          <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            Your Success is Our Business
          </p>
          <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
            Krisposs Ghana Ltd is a leading provider of business consulting, school supplies, and paralegal services in Ghana, dedicated to delivering excellence and building lasting relationships with our clients.
          </p>
        </div>

        <div class="mt-10">
          <div class="space-y-10 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10">
            <div class="relative">
              <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-primary-500 text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Expertise</p>
              <p class="mt-2 ml-16 text-base text-gray-500">
                Our team of experienced professionals brings years of industry knowledge and expertise to every project.
              </p>
            </div>

            <div class="relative">
              <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-primary-500 text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Integrity</p>
              <p class="mt-2 ml-16 text-base text-gray-500">
                We conduct our business with the highest level of integrity, honesty, and transparency.
              </p>
            </div>

            <div class="relative">
              <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-primary-500 text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
              <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Commitment</p>
              <p class="mt-2 ml-16 text-base text-gray-500">
                We are committed to delivering exceptional value and exceeding our clients' expectations.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div> -->

        <!-- Services Section -->
        <div class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:text-center">
                    <h2
                        class="text-base text-primary-600 font-semibold tracking-wide uppercase"
                    >
                        Services
                    </h2>
                    <p
                        class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl"
                    >
                        Our Comprehensive Solutions
                    </p>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                        We offer a wide range of services to meet your business
                        and educational needs.
                    </p>
                </div>

                <div class="mt-10">
                    <div
                        class="space-y-10 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10"
                    >
                        <div
                            class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300"
                        >
                            <div
                                class="w-16 h-16 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4"
                            >
                                <svg
                                    class="w-8 h-8"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                    />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                Business Consulting
                            </h3>
                            <p class="text-gray-600 mb-4">
                                Strategic business solutions to help your
                                organization grow and succeed in today's
                                competitive market.
                            </p>
                            <Link
                                href="/services/business-consulting"
                                class="text-primary-600 hover:text-primary-800 font-medium inline-flex items-center"
                            >
                                Learn more
                                <svg
                                    class="w-4 h-4 ml-1"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>
                            </Link>
                        </div>

                        <div
                            class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300"
                        >
                            <div
                                class="w-16 h-16 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4"
                            >
                                <svg
                                    class="w-8 h-8"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                    />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                School Supplies
                            </h3>
                            <p class="text-gray-600 mb-4">
                                High-quality educational materials and supplies
                                for schools, students, and educational
                                institutions.
                            </p>
                            <Link
                                href="/school-supplies"
                                class="text-primary-600 hover:text-primary-800 font-medium inline-flex items-center"
                            >
                                View Catalog
                                <svg
                                    class="w-4 h-4 ml-1"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>
                            </Link>
                        </div>

                        <div
                            class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300"
                        >
                            <div
                                class="w-16 h-16 inline-flex items-center justify-center rounded-full bg-primary-100 text-primary-500 mb-4"
                            >
                                <svg
                                    class="w-8 h-8"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                Paralegal Services
                            </h3>
                            <p class="text-gray-600 mb-4">
                                Professional legal document preparation and
                                support services for individuals and businesses.
                            </p>
                            <Link
                                href="/paralegal-services"
                                class="text-primary-600 hover:text-primary-800 font-medium inline-flex items-center"
                            >
                                Get Started
                                <svg
                                    class="w-4 h-4 ml-1"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Message from the CEO -->

        <section class="bg-white py-16">
            <div
                class="max-w-7xl mx-auto px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center"
            >
                <!-- Text Content -->
                <div>
                    <p class="text-primary-600 font-medium mb-2">
                        Message from the CEO
                    </p>
                    <h2
                        class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6"
                    >
                        Welcome to Krisposs Ghana
                    </h2>
                    <div class="space-y-5 text-gray-600 leading-relaxed">
                        <p>
                            Thank you for showing interest in Krisposs Ghana,
                            where our commitment to business excellence meets
                            the vibrant spirit of Ghana. As the CEO, I am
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
                            More than a pharmaceutical company, we are a
                            community dedicated to the health and prosperity of
                            our people. In addition to our healthcare
                            commitment, Unicom Chemist emphasises Corporate
                            Social Responsibility (CSR). We believe in giving
                            back to the communities that sustain us, aiming to
                            create a lasting, valuable contribution to the
                            well-being of the people of Ghana.
                        </p>

                        <p>
                            As we look ahead, I implore you to explore our
                            website and discover the diverse range of products
                            and services delivered by our highly trained team
                            that embody our commitment to quality healthcare you
                            can trust.
                        </p>

                        <p>
                            Thank you for being a part of the Unicom Chemist
                            journey!
                        </p>
                    </div>
                </div>

                <!-- CEO Image -->
                <div class="flex justify-center">
                    <img
                        src="@/assets/img/team/sir_emma.jpg"
                        alt="CEO of Krisposs Ghana"
                        class="rounded-xl shadow-lg w-full max-w-md object-cover"
                    />
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <div class="py-12 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:text-center mb-12">
                    <h2
                        class="text-base text-primary-600 font-semibold tracking-wide uppercase"
                    >
                        Testimonials
                    </h2>
                    <p
                        class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl"
                    >
                        What Our Clients Say
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="(testimonial, index) in testimonials"
                        :key="index"
                        class="bg-gray-50 p-6 rounded-lg"
                    >
                        <div class="flex items-center mb-4">
                            <div
                                v-for="i in 5"
                                :key="i"
                                class="text-yellow-400"
                            >
                                <svg
                                    class="w-5 h-5"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                    />
                                </svg>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-4">
                            "{{ testimonial.quote }}"
                        </p>
                        <div class="flex items-center">
                            <div
                                class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold"
                            >
                                {{ testimonial.initials }}
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-900 font-medium">
                                    {{ testimonial.name }}
                                </p>
                                <p class="text-gray-600 text-sm">
                                    {{ testimonial.position }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-primary-700">
            <div
                class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8"
            >
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    <span class="block">Ready to get started?</span>
                    <span class="block">Contact us today.</span>
                </h2>
                <p class="mt-4 text-lg leading-6 text-primary-200">
                    Let us help you achieve your business goals with our
                    professional services.
                </p>
                <Link
                    href="/contact"
                    class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 bg-white hover:bg-primary-50 sm:w-auto"
                >
                    Get in touch
                </Link>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref } from "vue";
import { Link } from "@inertiajs/vue3";
import HeroSlider from "@/Components/HeroSlider.vue";
import MainLayout from "@/Layouts/MainLayout.vue";
// v1
import { ArrowRightIcon } from "@heroicons/vue/solid";

const testimonials = ref([
    {
        quote: "Krisposs Ghana Ltd has been instrumental in helping our business grow. Their consulting services provided us with the strategic direction we needed.",
        name: "John Doe",
        position: "CEO, ABC Company",
        initials: "JD",
    },
    {
        quote: "The school supplies we received were of exceptional quality and delivered on time. Highly recommended for educational institutions.",
        name: "Jane Smith",
        position: "Principal, Golden Spring School",
        initials: "JS",
    },
    {
        quote: "Professional and reliable paralegal services. They made the document preparation process smooth and stress-free.",
        name: "Michael Brown",
        position: "Head Teacher, Young Executive School",
        initials: "MB",
    },
]);

const sliderItems = [
    {
        image: "@/assets/img/slider-1.jpg",
        title: "Your Trusted Partner in Business Excellence",
        description:
            "Providing comprehensive business consulting, quality school supplies, and reliable paralegal services in Ghana.",
        primaryLink: { label: "Get Started", url: "/contact" },
        secondaryLink: { label: "Learn More", url: "/about" },
    },
    {
        image: "@/assets/img/slider-2.jpg",
        title: "Empowering Your Growth",
        description:
            "We help institutions and businesses scale through innovative solutions and dedicated support.",
        primaryLink: { label: "Contact Us", url: "/contact" },
    },
];
</script>
