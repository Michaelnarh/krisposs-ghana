<template>
    <MainLayout title="Business Consulting Services">
        <!-- Hero Section -->
        <div class="bg-gray-900">
            <div class="relative h-64 md:h-96">
                <div class="absolute inset-0">
                    <img
                        class="w-full h-full object-cover opacity-50"
                        src="@/assets/img/img_03.png"
                        alt="Business Consulting"
                    />
                    <div
                        class="absolute inset-0 bg-primary-600 mix-blend-multiply"
                        aria-hidden="true"
                    ></div>
                </div>
                <div
                    class="relative max-w-7xl mx-auto h-full flex items-center px-4 sm:px-6 lg:px-8"
                >
                    <div class="max-w-3xl">
                        <h1
                            class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl"
                        >
                            Business Consulting
                        </h1>
                        <p class="mt-6 text-xl text-primary-100 max-w-3xl">
                        At KRISPOSS GHANA LTD, we provide comprehensive business consulting 
                        services designed to help entrepreneurs and organizations establish, regularize, and 
                        grow their operations in Ghana with ease. 
                        We understand that setting up a business can be complex, especially when it involves 
                        navigating legal and regulatory requirements. That’s why our team is dedicated to 
                        simplifying the process for you — from registration to obtaining all necessary 
                        permits and certifications.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="py-16 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-3 lg:gap-8">
                    <!-- Sidebar Navigation -->
                    <div class="hidden lg:block">
                        <div class="sticky top-6 space-y-4">
                            <h2
                                class="text-sm font-semibold text-gray-900 tracking-wider uppercase"
                            >
                                Our Services
                            </h2>
                            <nav class="space-y-2">
                                <a
                                    v-for="item in sidebarNavigation"
                                    :key="item.name"
                                    :href="item.href"
                                    :class="[
                                        item.current
                                            ? 'bg-gray-50 text-primary-600'
                                            : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50',
                                        'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                    ]"
                                    :aria-current="
                                        item.current ? 'page' : undefined
                                    "
                                >
                                    <component
                                        :is="item.icon"
                                        :class="[
                                            item.current
                                                ? 'text-primary-500'
                                                : 'text-gray-400 group-hover:text-gray-500',
                                            'flex-shrink-0 -ml-1 mr-3 h-5 w-5',
                                        ]"
                                        aria-hidden="true"
                                    />
                                    <span class="truncate">{{
                                        item.name
                                    }}</span>
                                </a>
                            </nav>
                            <div class="mt-8 border-t border-gray-200 pt-6">
                                <h3 class="text-sm font-medium text-gray-900">
                                    Need help deciding?
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    Not sure which service is right for your
                                    business? We'll help you find the best
                                    solution.
                                </p>
                                <div class="mt-4">
                                    <Link
                                        href="/contact"
                                        class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700"
                                    >
                                        Contact Us
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="lg:col-span-2 lg:pl-8">
                        <!-- Overview -->
                        <div class="mb-12">
                            <h2
                                class="text-2xl font-bold text-gray-900 sm:text-3xl"
                            >
                                Strategic Business Consulting
                            </h2>
                            <div
                                class="mt-6 prose prose-primary prose-lg text-gray-500"
                            >
                                <p>
                                    Our business consulting services are
                                    designed to help organizations of all sizes
                                    navigate challenges, identify opportunities,
                                    and implement effective strategies for
                                    growth and success. With our team of
                                    experienced consultants, we provide
                                    actionable insights and practical solutions
                                    tailored to your specific business needs.
                                </p>
                                <p class="mt-4">
                                    Whether you're a startup looking to
                                    establish a strong foundation or an
                                    established business seeking to optimize
                                    operations, our consulting services can help
                                    you achieve your goals.
                                </p>
                            </div>
                        </div>

                        <!-- Key Benefits -->
                        <div class="mb-12">
                            <h3 class="text-xl font-bold text-gray-900">
                                Key Benefits
                            </h3>
                            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                                <div
                                    v-for="benefit in benefits"
                                    :key="benefit.name"
                                    class="flex"
                                >
                                    <div class="flex-shrink-0">
                                        <div
                                            class="flex items-center justify-center h-12 w-12 rounded-md bg-primary-500 text-white"
                                        >
                                            <component
                                                :is="benefit.icon"
                                                class="h-6 w-6"
                                                aria-hidden="true"
                                            />
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h4
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ benefit.name }}
                                        </h4>
                                        <p class="mt-1 text-gray-500">
                                            {{ benefit.description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Our Approach -->
                        <div class="mb-12">
                            <h3 class="text-xl font-bold text-gray-900">
                                Our Approach
                            </h3>
                            <div class="mt-6">
                                <div class="flow-root">
                                    <div class="-my-6">
                                        <div
                                            v-for="(step, stepIdx) in approach"
                                            :key="step.name"
                                            class="relative py-6"
                                        >
                                            <div
                                                v-if="
                                                    stepIdx !==
                                                    approach.length - 1
                                                "
                                                class="absolute top-0 left-0 w-6 flex justify-center -bottom-6"
                                            >
                                                <div
                                                    class="h-full w-px bg-gray-200"
                                                ></div>
                                            </div>
                                            <div
                                                class="relative flex items-center"
                                            >
                                                <span
                                                    class="h-6 w-6 rounded-full flex items-center justify-center"
                                                >
                                                    <span
                                                        class="h-4 w-4 rounded-full bg-primary-100 flex items-center justify-center"
                                                    >
                                                        <span
                                                            class="h-2 w-2 rounded-full bg-primary-600"
                                                        ></span>
                                                    </span>
                                                </span>
                                                <h4
                                                    class="ml-4 text-lg font-medium text-gray-900"
                                                >
                                                    {{ step.name }}
                                                </h4>
                                            </div>
                                            <p
                                                class="mt-2 ml-10 text-base text-gray-500"
                                            >
                                                {{ step.description }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Service Packages -->
                        <div class="mb-12">
                            <h3 class="text-xl font-bold text-gray-900">
                                Service Packages
                            </h3>
                            <div class="mt-6 space-y-4">
                                <div
                                    v-for="pkg in packages"
                                    :key="pkg.name"
                                    class="border border-gray-200 rounded-lg overflow-hidden"
                                >
                                    <div class="p-6">
                                        <div
                                            class="flex items-center justify-between"
                                        >
                                            <h4
                                                class="text-lg font-medium text-gray-900"
                                            >
                                                {{ pkg.name }}
                                            </h4>
                                            <p
                                                class="text-lg font-medium text-primary-600"
                                            >
                                                {{ pkg.price }}
                                            </p>
                                        </div>
                                        <p class="mt-2 text-gray-500">
                                            {{ pkg.description }}
                                        </p>
                                        <ul role="list" class="mt-4 space-y-2">
                                            <li
                                                v-for="feature in pkg.features"
                                                :key="feature"
                                                class="flex items-start"
                                            >
                                                <CheckIcon
                                                    class="h-5 w-5 text-green-500 flex-shrink-0"
                                                    aria-hidden="true"
                                                />
                                                <span
                                                    class="ml-3 text-gray-500"
                                                    >{{ feature }}</span
                                                >
                                            </li>
                                        </ul>
                                        <div class="mt-6">
                                            <Link
                                                href="/contact"
                                                class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700"
                                            >
                                                Get Started
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <div class="max-w-3xl mx-auto">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <img
                                            class="h-12 w-12 rounded-full"
                                            src="@/assets/img/img_02.png"
                                            alt="Testimonial"
                                        />
                                    </div>
                                    <div class="ml-4">
                                        <div
                                            class="text-base font-medium text-gray-900"
                                        >
                                            Sarah Johnson
                                        </div>
                                        <div class="text-sm text-primary-600">
                                            CEO, TechSolutions Inc.
                                        </div>
                                        <div class="mt-1 flex text-yellow-400">
                                            <StarIcon
                                                v-for="i in 5"
                                                :key="i"
                                                class="h-5 w-5"
                                            />
                                        </div>
                                        <p class="mt-2 text-gray-600">
                                            "The strategic guidance we received
                                            from Krisposs was invaluable. They
                                            helped us streamline our operations
                                            and identify new growth
                                            opportunities that we hadn't
                                            considered before."
                                        </p>
                                    </div>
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
                                    Ready to transform your business?
                                </h3>
                                <p class="mt-4 text-lg text-primary-100">
                                    Schedule a free consultation with one of our
                                    business consultants today.
                                </p>
                                <div class="mt-8">
                                    <Link
                                        href="/contact"
                                        class="inline-flex items-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary-700 bg-white hover:bg-gray-50"
                                    >
                                        Get in touch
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
import { Link } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import {
    ChartBarIcon,
    LightBulbIcon,
    UserGroupIcon,
    ClipboardListIcon,
    ClockIcon,
    ScaleIcon,
    BookOpenIcon,
    CheckIcon,
    StarIcon,
} from "@heroicons/vue/outline";

const sidebarNavigation = [
    {
        name: "Business Consulting",
        href: "/services/business-consulting",
        icon: ChartBarIcon,
        current: true,
    },
    {
        name: "School Supplies",
        href: "/services/school-supplies",
        icon: BookOpenIcon,
        current: false,
    },
    {
        name: "Paralegal Services",
        href: "/services/paralegal-services",
        icon: ScaleIcon,
        current: false,
    },
];

const benefits = [
    {
        name: "Expert Guidance",
        description:
            "Access to experienced consultants with deep industry knowledge.",
        icon: LightBulbIcon,
    },
    {
        name: "Custom Solutions",
        description:
            "Tailored strategies designed specifically for your business needs.",
        icon: ClipboardListIcon,
    },
    {
        name: "Proven Methodologies",
        description:
            "Established frameworks and approaches that deliver results.",
        icon: ChartBarIcon,
    },
    {
        name: "Ongoing Support",
        description:
            "Continued assistance to ensure successful implementation.",
        icon: UserGroupIcon,
    },
];

const approach = [
    {
        name: "Discovery",
        description:
            "We begin by thoroughly understanding your business, challenges, and objectives.",
    },
    {
        name: "Analysis",
        description:
            "Our team conducts in-depth analysis to identify opportunities and areas for improvement.",
    },
    {
        name: "Strategy Development",
        description:
            "We create a customized strategy with clear, actionable steps for success.",
    },
    {
        name: "Implementation",
        description:
            "We work alongside you to execute the strategy and achieve measurable results.",
    },
    {
        name: "Review & Optimize",
        description:
            "We continuously monitor progress and make adjustments to ensure success.",
    },
];

const packages = [
    {
        name: "Starter Package",
        price: "GHS 5,000",
        description:
            "Ideal for small businesses looking for basic consulting services.",
        features: [
            "Initial business assessment",
            "2 strategy sessions",
            "Basic business plan review",
            "30 days email support",
        ],
    },
    {
        name: "Growth Package",
        price: "GHS 12,000",
        description: "Comprehensive consulting for growing businesses.",
        features: [
            "In-depth business analysis",
            "5 strategy sessions",
            "Custom growth strategy",
            "3 months of support",
            "Financial modeling",
            "Performance metrics tracking",
        ],
    },
    {
        name: "Enterprise Package",
        price: "Custom Quote",
        description:
            "Tailored solutions for established businesses with complex needs.",
        features: [
            "Complete business transformation",
            "Unlimited consulting sessions",
            "Dedicated consultant",
            "Ongoing strategic support",
            "Team training",
            "Custom reporting",
            "Priority support",
        ],
    },
];
</script>
