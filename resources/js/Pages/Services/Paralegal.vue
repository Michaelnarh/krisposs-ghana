<template>
    <MainLayout title="Paralegal Services">
        <!-- Hero Section -->
        <div class="relative bg-primary-700">
            <div class="absolute inset-0">
                <img
                    class="w-full h-full object-cover opacity-30"
                    src="/assets/img/paralegal-hero.jpg"
                    alt="Legal documents"
                />
                <div
                    class="absolute inset-0 bg-primary-700 mix-blend-multiply"
                    aria-hidden="true"
                ></div>
            </div>
            <div
                class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8"
            >
                <h1
                    class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl"
                >
                    Paralegal Services
                </h1>
                <p class="mt-6 max-w-3xl text-xl text-primary-100">
                    Professional legal document preparation and support services
                    to help you navigate legal processes with confidence.
                </p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-3 lg:gap-8">
                    <!-- Sidebar Navigation -->
                    <div class="hidden lg:block">
                        <div class="sticky top-6 space-y-4">
                            <div class="bg-primary-50 p-4 rounded-lg">
                                <h3 class="text-sm font-medium text-gray-900">
                                    Need Legal Assistance?
                                </h3>
                                <p class="mt-2 text-sm text-gray-600">
                                    Our team is here to help with all your legal
                                    documentation needs.
                                </p>
                                <div class="mt-4">
                                    <Link
                                        href="/contact"
                                        class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700"
                                    >
                                        Schedule Consultation
                                    </Link>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-sm font-medium text-gray-900">
                                    Our Services
                                </h3>
                                <nav class="mt-4 space-y-2">
                                    <a
                                        v-for="service in services"
                                        :key="service.id"
                                        :href="`#${service.id}`"
                                        class="block px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-md"
                                    >
                                        {{ service.name }}
                                    </a>
                                </nav>
                            </div>

                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-sm font-medium text-gray-900">
                                    Contact Info
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <PhoneIcon
                                                class="h-5 w-5 text-gray-400"
                                                aria-hidden="true"
                                            />
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-500">
                                                Call Us
                                            </p>
                                            <p
                                                class="text-sm font-medium text-gray-900"
                                            >
                                                0246924964 / 0202216052
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex">
                                        <div class="flex-shrink-0"></div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-500">
                                                Email Us
                                            </p>
                                            <p
                                                class="text-sm font-medium text-gray-900"
                                            >
                                                krispossghana@gmail.com
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <ClockIcon
                                                class="h-5 w-5 text-gray-400"
                                                aria-hidden="true"
                                            />
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-500">
                                                Business Hours
                                            </p>
                                            <p
                                                class="text-sm font-medium text-gray-900"
                                            >
                                                Mon-Fri: 8:00 AM - 5:00 PM
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="lg:col-span-2 lg:pl-8">
                        <!-- Introduction -->
                        <div class="mb-12">
                            <h2
                                class="text-2xl font-bold text-gray-900 sm:text-3xl"
                            >
                                Professional Paralegal Support
                            </h2>
                            <div class="mt-6 prose prose-primary text-gray-600">
                                <p>
                                    At Krisposs Ghana Ltd, we understand that
                                    legal matters can be complex and
                                    overwhelming. Our professional paralegal
                                    services are designed to provide you with
                                    the support and expertise you need to
                                    navigate legal processes efficiently and
                                    effectively.
                                </p>
                                <p class="mt-4">
                                    Our team of experienced paralegals works
                                    closely with you to ensure all your legal
                                    documentation is prepared accurately and in
                                    compliance with Ghanaian laws and
                                    regulations.
                                </p>
                            </div>
                        </div>

                        <!-- Services -->
                        <div class="mb-12">
                            <div
                                v-for="(service, index) in services"
                                :key="service.id"
                                :id="service.id"
                                class="mb-12"
                            >
                                <div class="flex items-center">
                                    <div
                                        class="flex-shrink-0 h-12 w-12 rounded-full bg-primary-100 flex items-center justify-center"
                                    >
                                        <component
                                            :is="service.icon"
                                            class="h-6 w-6 text-primary-600"
                                            aria-hidden="true"
                                        />
                                    </div>
                                    <h3
                                        class="ml-4 text-xl font-bold text-gray-900"
                                    >
                                        {{ service.name }}
                                    </h3>
                                </div>
                                <div class="mt-4 pl-16">
                                    <p class="text-gray-600">
                                        {{ service.description }}
                                    </p>

                                    <div v-if="service.details" class="mt-4">
                                        <h4 class="font-medium text-gray-900">
                                            What's Included:
                                        </h4>
                                        <ul role="list" class="mt-2 space-y-2">
                                            <li
                                                v-for="(
                                                    detail, i
                                                ) in service.details"
                                                :key="i"
                                                class="flex"
                                            >
                                                <CheckIcon
                                                    class="h-5 w-5 text-green-500 flex-shrink-0"
                                                    aria-hidden="true"
                                                />
                                                <span
                                                    class="ml-2 text-gray-600"
                                                    >{{ detail }}</span
                                                >
                                            </li>
                                        </ul>
                                    </div>

                                    <div v-if="service.pricing" class="mt-4">
                                        <h4 class="font-medium text-gray-900">
                                            Pricing:
                                        </h4>
                                        <p class="mt-1 text-gray-600">
                                            {{ service.pricing }}
                                        </p>
                                    </div>

                                    <div class="mt-6">
                                        <Link
                                            href="/contact"
                                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                                        >
                                            Request Service
                                            <ArrowRightIcon
                                                class="ml-2 -mr-1 h-4 w-4"
                                                aria-hidden="true"
                                            />
                                        </Link>
                                    </div>
                                </div>

                                <div
                                    v-if="index < services.length - 1"
                                    class="mt-12 border-t border-gray-200"
                                ></div>
                            </div>
                        </div>

                        <!-- Process -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900">
                                Our Process
                            </h3>
                            <div class="mt-6">
                                <div class="flow-root">
                                    <ul role="list" class="-mb-8">
                                        <li
                                            v-for="(step, stepIdx) in process"
                                            :key="step.id"
                                        >
                                            <div class="relative pb-8">
                                                <span
                                                    v-if="
                                                        stepIdx !==
                                                        process.length - 1
                                                    "
                                                    class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"
                                                    aria-hidden="true"
                                                />
                                                <div
                                                    class="relative flex space-x-3"
                                                >
                                                    <div>
                                                        <span
                                                            :class="[
                                                                step.iconBackground,
                                                                'h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white',
                                                            ]"
                                                        >
                                                            <component
                                                                :is="step.icon"
                                                                class="h-5 w-5 text-white"
                                                                aria-hidden="true"
                                                            />
                                                        </span>
                                                    </div>
                                                    <div
                                                        class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4"
                                                    >
                                                        <div>
                                                            <p
                                                                class="text-sm text-gray-500"
                                                            >
                                                                <span
                                                                    class="font-medium text-gray-900"
                                                                    >{{
                                                                        step.name
                                                                    }}</span
                                                                >
                                                            </p>
                                                            <p
                                                                class="text-sm text-gray-500"
                                                            >
                                                                {{
                                                                    step.description
                                                                }}
                                                            </p>
                                                        </div>
                                                        <div
                                                            class="text-right text-sm whitespace-nowrap text-gray-500"
                                                        >
                                                            <span
                                                                >Step
                                                                {{
                                                                    stepIdx + 1
                                                                }}</span
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- CTA -->
                        <div
                            class="mt-12 bg-primary-700 rounded-lg shadow-xl overflow-hidden"
                        >
                            <div class="px-6 py-12 sm:px-12 text-center">
                                <h3
                                    class="text-2xl font-extrabold text-white sm:text-3xl"
                                >
                                    Need Legal Assistance?
                                </h3>
                                <p class="mt-4 text-lg text-primary-100">
                                    Our team of experienced paralegals is ready
                                    to help you with all your legal
                                    documentation needs.
                                </p>
                                <div class="mt-8">
                                    <Link
                                        href="/contact"
                                        class="inline-flex items-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary-700 bg-white hover:bg-gray-50"
                                    >
                                        Contact Us Today
                                        <ArrowRightIcon
                                            class="ml-2 -mr-1 h-4 w-4"
                                            aria-hidden="true"
                                        />
                                    </Link>
                                </div>
                            </div>
                        </div>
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
    DocumentTextIcon,
    UserGroupIcon,
    ScaleIcon,
    ClipboardListIcon,
    CheckCircleIcon,
    PhoneIcon,
    ClockIcon,
    ArrowRightIcon,
    CheckIcon,
} from "@heroicons/vue/outline";

import {
    UserAddIcon,
    DocumentReportIcon,
    ClipboardCheckIcon,
    MailIcon,
} from "@heroicons/vue/solid";

const services = [
    {
        id: "document-preparation",
        name: "Document Preparation",
        description:
            "Professional preparation of various legal documents with precision and attention to detail.",
        icon: DocumentTextIcon,
        details: [
            "Drafting of legal documents",
            "Filing court documents",
            "Legal correspondence",
            "Document notarization",
            "Document authentication",
        ],
        pricing: "Starting from GHS 200",
    },
    {
        id: "business-registration",
        name: "Business Registration",
        description:
            "Assistance with all aspects of business registration and compliance in Ghana.",
        icon: ClipboardListIcon,
        details: [
            "Company name search and reservation",
            "Business registration with RGD",
            "Tax identification number (TIN) registration",
            "Business operating permits",
            "Annual returns filing",
        ],
        pricing: "Starting from GHS 1,500",
    },
    {
        id: "immigration-services",
        name: "Immigration Services",
        description:
            "Support with visa applications, work permits, and other immigration-related matters.",
        icon: UserAddIcon,
        details: [
            "Visa applications and extensions",
            "Work and residence permits",
            "Dependent permits",
            "Citizenship applications",
            "Passport applications",
        ],
        pricing: "Starting from GHS 1,000",
    },
    {
        id: "land-documentation",
        name: "Land Documentation",
        description:
            "Assistance with land documentation and property registration processes.",
        icon: DocumentReportIcon,
        details: [
            "Land title search",
            "Deed preparation and registration",
            "Land title transfer",
            "Lease agreements",
            "Land dispute documentation",
        ],
        pricing: "Starting from GHS 2,000",
    },
    {
        id: "legal-research",
        name: "Legal Research",
        description:
            "Thorough legal research to support your case or business decisions.",
        icon: ClipboardCheckIcon,
        details: [
            "Case law research",
            "Statutory research",
            "Legal opinion drafting",
            "Regulatory compliance research",
            "Document review and analysis",
        ],
        pricing: "Starting from GHS 500 per hour",
    },
    {
        id: "court-process-serving",
        name: "Court Process Serving",
        description: "Professional and timely service of court documents.",
        icon: ScaleIcon,
        details: [
            "Service of court documents",
            "Filing court documents",
            "Document retrieval from courts",
            "Case status updates",
            "Court appearance support",
        ],
        pricing: "Starting from GHS 300",
    },
];

const process = [
    {
        id: 1,
        name: "Initial Consultation",
        description:
            "We discuss your legal needs and provide an overview of our services and process.",
        icon: UserGroupIcon,
        iconBackground: "bg-primary-500",
    },
    {
        id: 2,
        name: "Document Collection",
        description:
            "You provide all necessary documents and information for your case.",
        icon: DocumentTextIcon,
        iconBackground: "bg-green-500",
    },
    {
        id: 3,
        name: "Document Preparation",
        description:
            "Our paralegals prepare your documents with precision and attention to detail.",
        icon: ClipboardListIcon,
        iconBackground: "bg-blue-500",
    },
    {
        id: 4,
        name: "Review & Approval",
        description:
            "You review the prepared documents and request any necessary changes.",
        icon: CheckCircleIcon,
        iconBackground: "bg-yellow-500",
    },
    {
        id: 5,
        name: "Filing & Follow-up",
        description:
            "We file your documents with the appropriate authorities and handle all follow-ups.",
        icon: MailIcon,
        iconBackground: "bg-purple-500",
    },
    {
        id: 6,
        name: "Completion",
        description:
            "Your documents are processed and returned to you with all necessary certifications.",
        icon: CheckCircleIcon,
        iconBackground: "bg-green-500",
    },
];
</script>
