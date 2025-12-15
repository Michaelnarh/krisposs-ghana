<template>
    <MainLayout title="Paralegal Services">
        <!-- Hero Section -->
        <div class="relative bg-primary-700">
            <div class="absolute inset-0">
                <img
                    class="w-full h-full object-cover opacity-30"
                    src="@/assets/img/services/paralegal/passport_web.webp"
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
                                    <button
                                        @click="openRequestModal(null)"
                                        class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700"
                                    >
                                        Schedule Consultation
                                    </button>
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
                        <div class="space-y-20">
                            <div
                                v-for="(service, index) in services"
                                :key="service.id"
                                :id="service.id"
                                class="scroll-mt-20"
                            >
                                <div class="relative">
                                    <!-- Image and Content Container -->
                                    <div
                                        :class="[
                                            'flex flex-col',
                                            index % 2 === 0
                                                ? 'lg:flex-row'
                                                : 'lg:flex-row-reverse',
                                            'gap-8',
                                        ]"
                                    >
                                        <!-- Image Section -->
                                        <div class="lg:w-2/5">
                                            <div
                                                class="relative overflow-hidden rounded-2xl shadow-lg"
                                            >
                                                <img
                                                    :src="service.image"
                                                    :alt="service.name"
                                                    class="w-full h-64 lg:h-80 object-cover transition-transform duration-500 hover:scale-105"
                                                />
                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300"
                                                ></div>
                                            </div>
                                            <div
                                                class="mt-4 p-4 bg-gray-50 rounded-lg"
                                            >
                                                <div class="flex items-center">
                                                    <div
                                                        class="flex-shrink-0 h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center"
                                                    >
                                                        <component
                                                            :is="service.icon"
                                                            class="h-5 w-5 text-primary-600"
                                                            aria-hidden="true"
                                                        />
                                                    </div>
                                                    <h4
                                                        class="ml-3 text-lg font-semibold text-gray-900"
                                                    >
                                                        {{ service.name }}
                                                    </h4>
                                                </div>
                                                <div
                                                    class="mt-4 flex justify-between items-center"
                                                >
                                                    <div>
                                                        <span
                                                            class="text-2xl font-bold text-primary-700"
                                                            >{{
                                                                service.pricing
                                                            }}</span
                                                        >
                                                        <p
                                                            class="text-sm text-gray-500"
                                                        >
                                                            Starting price
                                                        </p>
                                                    </div>
                                                    <button
                                                        @click="openRequestModal(service)"
                                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                                                    >
                                                        Request Service
                                                        <ArrowRightIcon
                                                            class="ml-2 -mr-1 h-4 w-4"
                                                            aria-hidden="true"
                                                        />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Content Section -->
                                        <div class="lg:w-3/5">
                                            <div class="prose prose-gray max-w-none">
                                                <h3 class="text-gray-900 text-xl font-bold mb-4">
                                                    {{ service.name }}
                                                </h3>
                                                <p class="text-gray-600 mb-6">
                                                    {{ service.description }}
                                                </p>

                                                <!-- Bullet Points -->
                                                <div class="bg-white rounded-lg p-6 border border-gray-200">
                                                    <h4 class="font-semibold text-gray-900 mb-4 text-lg">
                                                        What We Offer:
                                                    </h4>
                                                    <ul class="space-y-3">
                                                        <li
                                                            v-for="(
                                                                detail, i
                                                            ) in service.details"
                                                            :key="i"
                                                            class="flex items-start"
                                                        >
                                                            <div class="flex-shrink-0 mt-0.5">
                                                                <div class="h-2 w-2 rounded-full bg-primary-600"></div>
                                                            </div>
                                                            <span class="ml-3 text-gray-700">
                                                                {{ detail }}
                                                            </span>
                                                        </li>
                                                    </ul>

                                                    <!-- Additional Features -->
                                                    <div
                                                        v-if="service.features"
                                                        class="mt-8 pt-6 border-t border-gray-200"
                                                    >
                                                        <h5 class="font-medium text-gray-900 mb-3">
                                                            Additional Benefits:
                                                        </h5>
                                                        <div
                                                            class="grid grid-cols-1 md:grid-cols-2 gap-3"
                                                        >
                                                            <div
                                                                v-for="(
                                                                    feature, fi
                                                                ) in service.features"
                                                                :key="fi"
                                                                class="flex items-center"
                                                            >
                                                                <CheckIcon
                                                                    class="h-5 w-5 text-green-500 flex-shrink-0"
                                                                    aria-hidden="true"
                                                                />
                                                                <span
                                                                    class="ml-2 text-sm text-gray-600"
                                                                    >{{
                                                                        feature
                                                                    }}</span
                                                                >
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Timeline for Process -->
                                                <div
                                                    v-if="service.timeline"
                                                    class="mt-8"
                                                >
                                                    <h5 class="font-medium text-gray-900 mb-4">
                                                        Typical Process:
                                                    </h5>
                                                    <div
                                                        class="relative pl-8 border-l-2 border-primary-200 space-y-6"
                                                    >
                                                        <div
                                                            v-for="(
                                                                step, si
                                                            ) in service.timeline"
                                                            :key="si"
                                                            class="relative"
                                                        >
                                                            <div
                                                                class="absolute -left-9 mt-1.5 h-4 w-4 rounded-full bg-primary-600 border-4 border-white"
                                                            ></div>
                                                            <h6
                                                                class="text-sm font-medium text-gray-900"
                                                            >
                                                                {{ step.title }}
                                                            </h6>
                                                            <p
                                                                class="mt-1 text-sm text-gray-600"
                                                            >
                                                                {{ step.time }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Divider between services -->
                                <div
                                    v-if="index < services.length - 1"
                                    class="mt-20 pt-10 border-t border-gray-200"
                                ></div>
                            </div>
                        </div>

                        <!-- CTA -->
                        <div
                            class="mt-20 bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl shadow-xl overflow-hidden"
                        >
                            <div class="px-8 py-12 sm:px-12 text-center">
                                <h3
                                    class="text-3xl font-bold text-white sm:text-4xl"
                                >
                                    Ready to Get Started?
                                </h3>
                                <p class="mt-4 text-lg text-primary-100 max-w-2xl mx-auto">
                                    Contact us today for a free consultation and let our experienced paralegals handle your legal documentation needs.
                                </p>
                                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                                    <button
                                        @click="openRequestModal(null)"
                                        class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-primary-700 bg-white hover:bg-gray-50 shadow-lg"
                                    >
                                        Request Service Now
                                        <ArrowRightIcon
                                            class="ml-2 -mr-1 h-5 w-5"
                                            aria-hidden="true"
                                        />
                                    </button>
                                    <a
                                        href="tel:0246924964"
                                        class="inline-flex items-center justify-center px-6 py-3 border-2 border-white text-base font-medium rounded-lg text-white hover:bg-white hover:text-primary-700 transition-colors"
                                    >
                                        <PhoneIcon class="mr-2 -ml-1 h-5 w-5" />
                                        Call Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Request Service Modal -->
        <Modal :show="showRequestModal" @close="closeRequestModal" max-width="2xl">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        Request Service
                    </h2>
                    <button
                        @click="closeRequestModal"
                        class="text-gray-400 hover:text-gray-500"
                    >
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div v-if="selectedService" class="mb-6 p-4 bg-primary-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                            <component
                                :is="selectedService.icon"
                                class="h-5 w-5 text-primary-600"
                                aria-hidden="true"
                            />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg font-semibold text-gray-900">{{ selectedService.name }}</h3>
                            <p class="text-sm text-gray-600">{{ selectedService.description }}</p>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="submitRequest">
                    <div class="space-y-6">
                        <!-- Title Field -->
                        <div>
                            <InputLabel for="title" value="Service Title" />
                            <TextInput
                                id="title"
                                v-model="form.title"
                                type="text"
                                class="mt-1 block w-full"
                                required
                                autofocus
                                :placeholder="selectedService ? `Request for ${selectedService.name}` : 'Enter service title'"
                            />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <!-- Name Field -->
                        <div>
                            <InputLabel for="name" value="Your Name" />
                            <TextInput
                                id="name"
                                v-model="form.name"
                                type="text"
                                class="mt-1 block w-full"
                                required
                                placeholder="Enter your full name"
                            />
                            <InputError :message="form.errors.name" class="mt-2" />
                        </div>

                        <!-- Contact Field -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="phone" value="Phone Number" />
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                        +233
                                    </span>
                                    <TextInput
                                        id="phone"
                                        v-model="form.phone"
                                        type="tel"
                                        class="block w-full rounded-l-none"
                                        required
                                        placeholder="24 692 4964"
                                    />
                                </div>
                                <InputError :message="form.errors.phone" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="email" value="Email Address" />
                                <TextInput
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    required
                                    placeholder="your@email.com"
                                />
                                <InputError :message="form.errors.email" class="mt-2" />
                            </div>
                        </div>

                        <!-- Message Field -->
                        <div>
                            <InputLabel for="message" value="Message / Additional Details" />
                            <textarea
                                id="message"
                                v-model="form.message"
                                rows="4"
                                class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm"
                                placeholder="Please provide details about your request, including any specific requirements or deadlines..."
                                required
                            ></textarea>
                            <InputError :message="form.errors.message" class="mt-2" />
                        </div>

                    
                        <!-- Additional Info -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">What happens next?</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li class="flex items-start">
                                    <CheckIcon class="h-4 w-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" />
                                    <span>We'll contact you within 24 hours to discuss your request</span>
                                </li>
                                <li class="flex items-start">
                                    <CheckIcon class="h-4 w-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" />
                                    <span>Provide you with a detailed quote and timeline</span>
                                </li>
                                <li class="flex items-start">
                                    <CheckIcon class="h-4 w-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" />
                                    <span>Begin processing your documents upon confirmation</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end space-x-3">
                        <button
                            type="button"
                            @click="closeRequestModal"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                        >
                            Cancel
                        </button>
                        <PrimaryButton :disabled="form.processing">
                            <span v-if="form.processing">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Submitting...
                            </span>
                            <span v-else>Submit Request</span>
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </MainLayout>
</template>

<script setup>
import { ref } from "vue";
import { Link, useForm } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import Modal from "@/Components/Modal.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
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
    ScaleIcon as ScaleOutlineIcon,
    HandIcon as HandshakeIcon,
    ScaleIcon as StampIcon,
} from "@heroicons/vue/outline";

import {
    DocumentReportIcon,
    ClipboardCheckIcon,
    MailIcon,
    DocumentDuplicateIcon,
    IdentificationIcon,
    MapIcon,
} from "@heroicons/vue/solid";

// Import images - make sure these images exist in your assets
import affidavitImage from '@/assets/img/services/paralegal/affidavits.jpg';
import indentureImage from '@/assets/img/services/paralegal/indenture.jpg';
import passportImage from '@/assets/img/services/paralegal/passport.jpg';
import transferImage from '@/assets/img/services/paralegal/transfer_of_deeds.jpg';
import agreementImage from '@/assets/img/services/paralegal/agreement.jpg';
import stampingImage from '@/assets/img/services/paralegal/stamping.jpg';

// Modal state
const showRequestModal = ref(false);
const selectedService = ref(null);

// Form setup
const form = useForm({
    title: '',
    name: '',
    phone: '',
    email: '',
    message: '',
  
});

// Open modal for service request
const openRequestModal = (service) => {
    selectedService.value = service;
    
    // Pre-fill form with service info if available
    if (service) {
        form.title = `Request for ${service.name}`;
      
    } else {
        form.title = '';
       
    }
    
    showRequestModal.value = true;
};

// Close modal
const closeRequestModal = () => {
    showRequestModal.value = false;
    selectedService.value = null;
    form.reset();
    form.clearErrors();
};

// Submit request
const submitRequest = () => {
    form.post(route('requests.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeRequestModal();
            // Show success message (you can add a toast notification here)
            alert('Your request has been submitted successfully! We will contact you shortly.');
        },
        onError: (errors) => {
            console.error('Submission errors:', errors);
        },
        onFinish: () => {
            // Reset form processing state
        }
    });
};

const services = [
    {
        id: "affidavits-statutory-declarations",
        name: "Affidavits and Statutory Declarations",
        description: "We prepare and process affidavits and declarations for official, legal, and personal use in compliance with Ghanaian legal standards.",
        icon: DocumentDuplicateIcon,
        image: affidavitImage,
        pricing: "Starting from GHS 150",
        details: [
            "Sworn affidavits for court proceedings",
            "Statutory declarations for official purposes",
            "Affidavits for name change applications",
            "Age declaration affidavits",
            "Marriage affidavits and declarations",
            "Affidavits for lost documents",
            "Custom declarations for specific legal needs"
        ],
        features: [
            "Same-day processing available",
            "Legal expert review",
            "Notarization included",
            "Digital and physical copies",
            "Confidential service"
        ],
        timeline: [
            { title: "Document Review", time: "1-2 hours" },
            { title: "Draft Preparation", time: "2-4 hours" },
            { title: "Client Review", time: "Flexible" },
            { title: "Notarization", time: "Same day" }
        ]
    },
    {
        id: "indentures",
        name: "Indentures",
        description: "We assist in drafting and registering indentures for land transactions, ensuring all documents are properly executed and recognized by the Lands Commission.",
        icon: MapIcon,
        image: indentureImage,
        pricing: "Starting from GHS 800",
        details: [
            "Land indenture preparation and drafting",
            "Title search and verification",
            "Lands Commission registration",
            "Stamping and certification",
            "Survey plan verification",
            "Site plan preparation",
            "Boundary demarcation documentation"
        ],
        features: [
            "Lands Commission liaison",
            "Title authenticity verification",
            "Quick processing",
            "Follow-up service included",
            "Legal compliance guarantee"
        ],
        timeline: [
            { title: "Title Search", time: "1-2 days" },
            { title: "Document Drafting", time: "2-3 days" },
            { title: "Client Approval", time: "Flexible" },
            { title: "Registration", time: "5-7 working days" }
        ]
    },
    {
        id: "passport-applications",
        name: "Passport Applications and Renewals",
        description: "We support individuals in completing and submitting passport applications or renewals quickly and correctly.",
        icon: IdentificationIcon,
        image: passportImage,
        pricing: "Starting from GHS 400",
        details: [
            "New passport application processing",
            "Passport renewal applications",
            "Lost passport replacement",
            "Emergency passport services",
            "Document verification and compilation",
            "Appointment booking assistance",
            "Collection and delivery service"
        ],
        features: [
            "Express service available",
            "Error-free applications",
            "Online tracking",
            "Collection service",
            "Guaranteed submission"
        ],
        timeline: [
            { title: "Document Collection", time: "1 day" },
            { title: "Application Processing", time: "1-2 days" },
            { title: "Submission", time: "Within 3 days" },
            { title: "Collection", time: "Based on passport office" }
        ]
    },
    {
        id: "deed-transfer",
        name: "Deed of Transfer",
        description: "We help in the preparation and processing of property transfer documents, ensuring smooth and legal ownership transitions.",
        icon: DocumentReportIcon,
        image: transferImage,
        pricing: "Starting from GHS 1,200",
        details: [
            "Deed of transfer preparation",
            "Property title verification",
            "Consent letters from relevant authorities",
            "Stamp duty assessment and payment",
            "Land title registry registration",
            "Transfer tax computation",
            "Completion certificate processing"
        ],
        features: [
            "Full legal compliance",
            "Tax optimization advice",
            "Registration guarantee",
            "Title insurance guidance",
            "One-stop service"
        ],
        timeline: [
            { title: "Document Verification", time: "2-3 days" },
            { title: "Deed Preparation", time: "3-4 days" },
            { title: "Stamp Duty", time: "1-2 days" },
            { title: "Registration", time: "7-10 working days" }
        ]
    },
    {
        id: "agreements",
        name: "Agreements",
        description: "From tenancy and business agreements to partnership and service contracts, we help draft clear, binding, and fair agreements that protect your interests.",
        icon: HandshakeIcon,
        image: agreementImage,
        pricing: "Starting from GHS 300",
        details: [
            "Tenancy and lease agreements",
            "Business partnership agreements",
            "Service contracts and agreements",
            "Employment contracts",
            "Sales and purchase agreements",
            "Loan and financial agreements",
            "Confidentiality agreements"
        ],
        features: [
            "Custom drafting",
            "Legal review",
            "Negotiation support",
            "Amendment services",
            "Digital signing support"
        ],
        timeline: [
            { title: "Requirement Analysis", time: "1-2 hours" },
            { title: "Draft Preparation", time: "2-3 days" },
            { title: "Review Cycles", time: "Flexible" },
            { title: "Finalization", time: "1 day" }
        ]
    },
    {
        id: "stamping-notarisation",
        name: "Stamping and Notarisation",
        description: "We handle document stamping, certification, and notarisation in line with legal and institutional requirements.",
        icon: StampIcon,
        image: stampingImage,
        pricing: "Starting from GHS 100",
        details: [
            "Document stamping at IRS",
            "Notarization of legal documents",
            "Certification of true copies",
            "Apostille services",
            "Embassy legalization",
            "Document authentication",
            "Witness services"
        ],
        features: [
            "Same-day service",
            "Multiple document discount",
            "Pickup and delivery",
            "Bulk processing",
            "Government liaison"
        ],
        timeline: [
            { title: "Document Review", time: "1-2 hours" },
            { title: "Stamping Process", time: "Same day" },
            { title: "Notarization", time: "Same day" },
            { title: "Certification", time: "Same day" }
        ]
    },
];

const process = [
    {
        id: 1,
        name: "Initial Consultation",
        description: "Free consultation to understand your needs and provide the best solution.",
        icon: UserGroupIcon,
        iconBackground: "bg-primary-500",
    },
    {
        id: 2,
        name: "Document Preparation",
        description: "Our experts prepare your documents with precision and attention to detail.",
        icon: DocumentTextIcon,
        iconBackground: "bg-green-500",
    },
    {
        id: 3,
        name: "Review & Approval",
        description: "You review the documents and approve before we proceed.",
        icon: CheckCircleIcon,
        iconBackground: "bg-blue-500",
    },
    {
        id: 4,
        name: "Processing & Filing",
        description: "We handle all government filings and follow-ups on your behalf.",
        icon: ClipboardListIcon,
        iconBackground: "bg-yellow-500",
    },
    {
        id: 5,
        name: "Quality Check",
        description: "Final verification to ensure everything meets legal standards.",
        icon: ClipboardCheckIcon,
        iconBackground: "bg-purple-500",
    },
    {
        id: 6,
        name: "Delivery & Support",
        description: "Documents delivered with ongoing support for any questions.",
        icon: MailIcon,
        iconBackground: "bg-indigo-500",
    },
];
</script>

<style scoped>
.prose ul {
    list-style-type: none;
    padding-left: 0;
}

.prose ul li {
    position: relative;
    padding-left: 1.5rem;
}

.prose ul li:before {
    content: "•";
    position: absolute;
    left: 0;
    color: #4f46e5; /* primary-600 */
    font-weight: bold;
}

.scroll-mt-20 {
    scroll-margin-top: 5rem;
}

/* Smooth hover effects */
.hover\:scale-105 {
    transition: transform 0.3s ease;
}

/* Custom bullet points */
.bullet-point {
    position: relative;
    padding-left: 1.5rem;
}

.bullet-point:before {
    content: "";
    position: absolute;
    left: 0;
    top: 0.5rem;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #4f46e5;
}
</style>