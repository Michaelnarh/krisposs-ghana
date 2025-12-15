<template>
    <MainLayout title="Our Services">
        <!-- Hero Section -->

        <BannerSection
            title="Our Services"
            description="At KRISPOSS GHANA LTD, we provide comprehensive business consulting 
services designed to help entrepreneurs and organizations establish, regularize, and 
grow their operations in Ghana with ease. We understand that setting up a business can be complex, especially when it involves 
navigating legal and regulatory requirements. That’s why our team is dedicated to 
simplifying the process for you — from registration to obtaining all necessary 
permits and certifications."
            image="assets/img/slider-1.jpg"
        />

        <!-- Main Content -->
        <div class="py-12 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:text-center">
                    <h2
                        class="text-base text-primary-600 font-semibold tracking-wide uppercase"
                    >
                        What We Offer
                    </h2>
                    <p
                        class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl"
                    >
                        Expert Services for Your Success
                    </p>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                      We provide  comprehensive business consulting 
                    services designed to help entrepreneurs and organizations establish, regularize, and 
                    grow their operations in Ghana with ease
                    </p>
                </div>

                <!-- Services Grid -->
                <div class="mt-16">
                    <div
                        class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3"
                    >
                        <div
                            v-for="service in services"
                            :key="service.id"
                            class="pt-6"
                        >
                            <div
                                class="flow-root bg-gray-50 rounded-lg px-6 pb-8 h-full flex flex-col"
                            >
                                <div class="-mt-6">
                                    <div
                                        class="flex items-center justify-center h-16 w-16 rounded-md bg-primary-500 text-white mx-auto"
                                    >
                                        <component
                                            :is="service.icon"
                                            class="h-8 w-8"
                                            aria-hidden="true"
                                        />
                                    </div>
                                    <h3
                                        class="mt-8 text-lg font-medium text-gray-900 text-center"
                                    >
                                        {{ service.title }}
                                    </h3>
                                    <p
                                        class="mt-5 text-base text-gray-500 text-center"
                                    >
                                        {{ service.description }}
                                    </p>
                                </div>
                                <div class="mt-6 flex-grow flex items-end">
                                    <Link
                                        :href="service.href"
                                        class="text-base font-medium text-primary-600 hover:text-primary-500 flex items-center justify-center w-full"
                                    >
                                        Learn more<span aria-hidden="true">
                                            &rarr;</span
                                        >
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Process Section -->
                <div class="mt-24">
                    <div
                        class="lg:mx-auto lg:max-w-7xl lg:px-8 lg:grid lg:grid-cols-2 lg:grid-flow-col-dense lg:gap-24"
                    >
                        <div
                            class="px-4 max-w-xl mx-auto sm:px-6 lg:py-16 lg:max-w-none lg:mx-0 lg:px-0"
                        >
                            <div>
                                <div class="mt-6">
                                    <h2
                                        class="text-3xl font-extrabold tracking-tight text-gray-900"
                                    >
                                        Our Process
                                    </h2>
                                    <p class="mt-4 text-lg text-gray-500">
                                        We follow a structured approach to
                                        ensure we deliver the best results for
                                        our clients.
                                    </p>
                                    <div class="mt-6">
                                        <div
                                            v-for="(
                                                step, index
                                            ) in processSteps"
                                            :key="index"
                                            class="relative pb-8"
                                        >
                                            <span
                                                v-if="
                                                    index !==
                                                    processSteps.length - 1
                                                "
                                                class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"
                                                aria-hidden="true"
                                            />
                                            <div
                                                class="relative flex items-start group"
                                            >
                                                <span
                                                    class="h-8 w-8 rounded-full bg-primary-500 flex items-center justify-center ring-8 ring-white"
                                                >
                                                    <component
                                                        :is="step.icon"
                                                        class="h-4 w-4 text-white"
                                                        aria-hidden="true"
                                                    />
                                                </span>
                                                <div class="ml-4">
                                                    <h3
                                                        class="text-lg font-medium text-gray-900"
                                                    >
                                                        <span
                                                            class="rounded-sm focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500"
                                                        >
                                                            <span
                                                                class="absolute inset-0"
                                                                aria-hidden="true"
                                                            />
                                                            {{ step.title }}
                                                        </span>
                                                    </h3>
                                                    <p
                                                        class="mt-1 text-base text-gray-600"
                                                    >
                                                        {{ step.description }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-12 sm:mt-16 lg:mt-0">
                            <div
                                class="pl-4 -mr-48 sm:pl-6 md:-mr-16 lg:px-0 lg:m-0 lg:relative lg:h-full"
                            >
                                <img
                                    class="w-full rounded-xl shadow-xl ring-1 ring-black ring-opacity-5 lg:absolute lg:left-0 lg:h-full lg:w-auto lg:max-w-none"
                                    src="@/assets/img/img_03.png"
                                    alt="Business meeting"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA Section -->
                <div
                    class="mt-24 bg-primary-700 rounded-lg shadow-xl overflow-hidden lg:grid lg:grid-cols-2 lg:gap-4"
                >
                    <div
                        class="pt-10 pb-12 px-6 sm:pt-16 sm:px-16 lg:py-16 lg:pr-0 xl:py-20 xl:px-20"
                    >
                        <div class="lg:self-center">
                            <h2
                                class="text-3xl font-extrabold text-white sm:text-4xl"
                            >
                                <span class="block">Ready to get started?</span>
                                <span class="block"
                                    >Let's talk about your project.</span
                                >
                            </h2>
                            <p class="mt-4 text-lg leading-6 text-primary-100">
                                Contact us today to learn how we can help you
                                achieve your goals with our professional
                                services.
                            </p>
                            <Link
                                href="/contact"
                                class="mt-8 bg-white border border-transparent rounded-md shadow px-5 py-3 inline-flex items-center text-base font-medium text-primary-600 hover:bg-primary-50"
                            >
                                Contact Us
                            </Link>
                        </div>
                    </div>
                    <div
                        class="-mt-6 aspect-w-5 aspect-h-3 md:aspect-w-2 md:aspect-h-1"
                    >
                        <img
                            class="transform translate-x-6 translate-y-6 rounded-md object-cover object-left-top sm:translate-x-16 lg:translate-y-20"
                            src="@/assets/img/img_04.png"
                            alt="App screenshot"
                        />
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref } from "vue";
import { Link } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import {
    ChartBarIcon,
    BookOpenIcon,
    ScaleIcon,
    LightBulbIcon,
    UserGroupIcon,
    DocumentTextIcon,
    CheckCircleIcon,
} from "@heroicons/vue/outline";
import BannerSection from "@/Components/BannerSection.vue";

const services = [
    {
        id: 1,
        title: "Business Consulting",
        description:
            "Strategic guidance to help your business grow and thrive in competitive markets.",
        icon: ChartBarIcon,
        href: "/services/business-consulting",
    },
    {
        id: 2,
        title: "School Supplies",
        description:
            "High-quality educational materials and resources for institutions and students.",
        icon: BookOpenIcon,
        href: "/services/school-supplies",
    },
    {
        id: 3,
        title: "Paralegal Services",
        description:
            "Professional legal document preparation and support services.",
        icon: ScaleIcon,
        href: "/services/paralegal-services",
    },
    {
        id: 4,
        title: "Strategic Planning",
        description:
            "Develop clear roadmaps to achieve your business objectives.",
        icon: LightBulbIcon,
        href: "/services/strategic-planning",
    },
    {
        id: 5,
        title: "Training & Development",
        description:
            "Enhance your teams skills with our professional development programs.",
        icon: UserGroupIcon,
        href: "/services/training-development",
    },
    {
        id: 6,
        title: "Document Services",
        description:
            "Professional document preparation, review, and processing.",
        icon: DocumentTextIcon,
        href: "/services/document-services",
    },
];

const processSteps = [
    {
        id: 1,
        title: "Discovery",
        description:
            "We begin by understanding your unique needs, challenges, and objectives.",
        icon: LightBulbIcon,
    },
    {
        id: 2,
        title: "Planning",
        description:
            "Our team develops a customized strategy tailored to your specific requirements.",
        icon: DocumentTextIcon,
    },
    {
        id: 3,
        title: "Execution",
        description:
            "We implement the plan with precision and attention to detail.",
        icon: CheckCircleIcon,
    },
    {
        id: 4,
        title: "Review",
        description:
            "We evaluate the results and make necessary adjustments for continuous improvement.",
        icon: ChartBarIcon,
    },
];
</script>
