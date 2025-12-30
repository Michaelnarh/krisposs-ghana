<template>
    <MainLayout title="About Us">
        <!-- Hero Section -->

        <BannerSection
            title="Our Story"
            description="Empowering businesses and individuals in Ghana through expert consulting, quality school supplies, and reliable paralegal services."
            image="/assets/img/slider_welcome.png"
        />

        <!-- Our Story -->
        <div class="py-16 bg-white sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                    <div class="mb-12 lg:mb-0">
                        <h2
                            class="text-3xl font-extrabold text-gray-900 sm:text-4xl"
                        >
                            Our Journey
                        </h2>
                        <div class="mt-6 text-gray-500 space-y-6">
                            <p>
                                Founded in 2015, Krisposs Ghana Ltd began with a
                                simple mission: to provide comprehensive
                                business solutions that drive growth and
                                success. What started as a small consulting firm
                                has grown into a multi-faceted organization
                                serving clients across Ghana.
                            </p>
                            <p>
                                Over the years, we've expanded our services to
                                include school supplies and paralegal services,
                                always maintaining our commitment to excellence,
                                integrity, and customer satisfaction.
                            </p>
                            <p>
                                Today, we're proud to be a trusted partner for
                                businesses, educational institutions, and
                                individuals across the country.
                            </p>
                        </div>
                    </div>
                    <div class="relative">
                        <img
                            class="rounded-lg shadow-xl ring-1 ring-black ring-opacity-5"
                            src="@/assets/img/graph_books.jpg"
                            alt="Our Office"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Values -->
        <div class="bg-gray-50 py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2
                        class="text-3xl font-extrabold text-gray-900 sm:text-4xl"
                    >
                        Our Core Values
                    </h2>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                        The principles that guide everything we do
                    </p>
                </div>

                <div class="mt-16">
                    <dl
                        class="space-y-10 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10"
                    >
                        <div
                            v-for="value in values"
                            :key="value.name"
                            class="relative"
                        >
                            <dt>
                                <div
                                    class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-primary-500 text-white"
                                >
                                    <component
                                        :is="value.icon"
                                        class="h-6 w-6"
                                        aria-hidden="true"
                                    />
                                </div>
                                <p
                                    class="ml-16 text-lg leading-6 font-medium text-gray-900"
                                >
                                    {{ value.name }}
                                </p>
                            </dt>
                            <dd class="mt-2 ml-16 text-base text-gray-500">
                                {{ value.description }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="py-16 bg-white sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2
                        class="text-3xl font-extrabold text-gray-900 sm:text-4xl"
                    >
                        Our Leadership Team
                    </h2>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                        The talented people behind our success
                    </p>
                </div>

                <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <div v-for="member in team" :key="member.name" class="pt-6">
                        <div class="flow-root bg-gray-50 rounded-lg px-6 pb-8">
                            <div class="-mt-6">
                                <div class="relative">
                                    <img
                                        class="mx-auto h-40 w-40 rounded-full object-cover"
                                        :src="member.image"
                                        :alt="member.name"
                                    />
                                    <span
                                        class="absolute -bottom-2 -right-2 bg-primary-500 text-white rounded-full p-2"
                                    >
                                        <component
                                            :is="member.icon"
                                            class="h-6 w-6"
                                            aria-hidden="true"
                                        />
                                    </span>
                                </div>
                                <h3
                                    class="mt-8 text-lg font-medium text-gray-900"
                                >
                                    {{ member.name }}
                                </h3>
                                <p class="text-primary-600">
                                    {{ member.role }}
                                </p>
                                <!-- <p class="mt-3 text-base text-gray-500">
                                    {{ member.bio }}
                                </p> -->
                                <div class="mt-3 flex justify-center space-x-6">
                                    <a
                                        v-for="item in member.social"
                                        :key="item.name"
                                        :href="item.href"
                                        class="text-gray-400 hover:text-gray-500"
                                    >
                                        <span class="sr-only">{{
                                            item.name
                                        }}</span>
                                        <component
                                            :is="item.icon"
                                            class="h-6 w-6"
                                            aria-hidden="true"
                                        />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Location Section -->
        <div class="bg-gray-50">
            <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2
                        class="text-3xl font-extrabold text-gray-900 sm:text-4xl"
                    >
                        Our Location
                    </h2>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                        Visit us at our office in Accra
                    </p>
                </div>

                <div class="mt-12">
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div>
                                    <h3
                                        class="text-lg font-medium text-gray-900"
                                    >
                                        Krisposs Ghana Ltd
                                    </h3>
                                    <div class="mt-4">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <LocationMarkerIcon
                                                    class="h-6 w-6 text-gray-400"
                                                    aria-hidden="true"
                                                />
                                            </div>
                                            <div
                                                class="ml-3 text-base text-gray-500"
                                            >
                                                <p>
                                                    South West McCharthy –
                                                    Tettegu Weija-Gbawe
                                                    Municipal
                                                </p>
                                                <p class="mt-1">Accra, Ghana</p>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex items-start">
                                            <div class="flex-shrink-0">
                                                <PhoneIcon
                                                    class="h-6 w-6 text-gray-400"
                                                    aria-hidden="true"
                                                />
                                            </div>
                                            <div
                                                class="ml-3 text-base text-gray-500"
                                            >
                                                <p>0246924964 / 0202216052</p>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex items-start">
                                            <div class="flex-shrink-0">
                                                <MailIcon
                                                    class="h-6 w-6 text-gray-400"
                                                    aria-hidden="true"
                                                />
                                            </div>
                                            <div
                                                class="ml-3 text-base text-gray-500"
                                            >
                                                <p>krispossghana@gmail.com</p>
                                            </div>
                                        </div>
                                        <div class="mt-8">
                                            <h4
                                                class="text-sm font-medium text-gray-900"
                                            >
                                                Business Hours
                                            </h4>
                                            <div
                                                class="mt-2 text-sm text-gray-500 space-y-1"
                                            >
                                                <p>
                                                    Monday - Friday: 8:00 AM -
                                                    5:00 PM
                                                </p>
                                                <p>
                                                    Saturday: 9:00 AM - 1:00 PM
                                                </p>
                                                <p>Sunday: Closed</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="h-64 sm:h-80 md:h-96">
                                    <div
                                        class="h-full rounded-lg overflow-hidden bg-gray-200"
                                    >
                                        <!-- Replace with your actual map embed code -->
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3970.755056418365!2d-0.2015846847344335!3d5.603995995932471!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfdf9086b2e9351f%3A0x4e378f9aa5f8a1d9!2sAccra%2C%20Ghana!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus"
                                            width="100%"
                                            height="100%"
                                            style="border: 0"
                                            allowfullscreen=""
                                            loading="lazy"
                                            class="w-full h-full"
                                        ></iframe>
                                    </div>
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
import MainLayout from "@/Layouts/MainLayout.vue";
import BannerSection from "@/Components/BannerSection.vue";
import {
    ChartBarIcon,
    LightBulbIcon,
    ShieldCheckIcon,
    UserGroupIcon,
    BriefcaseIcon,
    AcademicCapIcon,
    ScaleIcon,
    LocationMarkerIcon,
    PhoneIcon,
    MailIcon,
} from "@heroicons/vue/outline";
import { TwitterIcon, FacebookIcon, LinkedinIcon } from "vue-feather-icons";

const values = [
    {
        name: "Teamwork",
        description:
            "We respect all persons and value their contributions. We see ourselves to be part of our clients.",
        icon: ChartBarIcon,
    },
    {
        name: "Excellence",
        description:
            "It is our commitment to deliver quality and unmatched services and always setting higher standards",
        icon: ShieldCheckIcon,
    },
    {
        name: "Innovation",
        description:
            "We embrace creativity and new ideas to provide cutting-edge solutions to our clients' challenges.",
        icon: LightBulbIcon,
    },

    {
        name: "Global",
        description:
            "We function to bring things happening around the world closer to our clients.",
        icon: UserGroupIcon,
    },
];

const team = [
      {
        name: "Dennis Nartey",
        role: "Executive Director",
        bio: "Dennis Nartey is a paralegal consultant with over 10 years of experience in providing legal services to businesses and individuals.",
        image: "/assets/img/team/team3.jpg",
        icon: ScaleIcon,
        social: [
            {
                name: "Twitter",
                href: "#",
                icon: TwitterIcon,
            },
            {
                name: "LinkedIn",
                href: "#",
                icon: LinkedinIcon,
            },
        ],
    },
    {
        name: "Emmnanuel Agmortey",
        role: "General Manager",
        bio: "Emmnanuel Agmortey has over 15 years of experience in business consulting and has helped numerous companies achieve their strategic goals.",
        image: "/assets/img/team/sir_emma.jpg",
        icon: BriefcaseIcon,
        social: [
            {
                name: "Twitter",
                href: "#",
                icon: TwitterIcon,
            },
            {
                name: "LinkedIn",
                href: "#",
                icon: LinkedinIcon,
            },
        ],
    },
    {
        name: "Mercy Koomson",
        role: "Procurement Manager",
        bio: "Mercy Koomson is passionate about education and has been instrumental in sourcing high-quality school supplies for institutions across Ghana.",
        image: "/assets/img/team/team4.jpg",
        icon: AcademicCapIcon,
        social: [
            {
                name: "Twitter",
                href: "#",
                icon: TwitterIcon,
            },
            {
                name: "LinkedIn",
                href: "#",
                icon: LinkedinIcon,
            },
        ],
    },
  
    {
        name: "Foster Kpovie",
        role: "Head of Designs",
        bio: "Foster Kpovie is an experienced graphic designer",
        image: "/assets/img/team/blank.png",
        icon: ScaleIcon,
        social: [
            {
                name: "Twitter",
                href: "#",
                icon: TwitterIcon,
            },
            {
                name: "LinkedIn",
                href: "#",
                icon: LinkedinIcon,
            },
        ],
    },
    {
        name: "Nutifafa Avevor",
        role: "Head Large Format Printing",
        bio: "Foster Kpovie is an experienced graphic designer",
        image: "/assets/img/team/blank.png",
        icon: ScaleIcon,
        social: [
            {
                name: "Twitter",
                href: "#",
                icon: TwitterIcon,
            },
            {
                name: "LinkedIn",
                href: "#",
                icon: LinkedinIcon,
            },
        ],
    },
    {
        name: "Michael Tetteh Narh",
        role: "IT Manager",
        bio: "Foster Kpovie is an experienced graphic designer",
        image: "/assets/img/team/michael.jpg",
        icon: ScaleIcon,
        social: [
            {
                name: "Twitter",
                href: "#",
                icon: TwitterIcon,
            },
            {
                name: "LinkedIn",
                href: "#",
                icon: LinkedinIcon,
            },
        ],
    },
];
</script>
