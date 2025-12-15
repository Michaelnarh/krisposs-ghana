<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $categories = [
            //Business Consulting
            [
            'name' => 'Business Registration',
            'description' => 'We assist in registering your business with the Office 
            of Registrar of Companies, ensuring full compliance with Ghanaian laws and 
            regulations, be it Sole proprietor business, Partnership, Limited by Shares or 
            NGO, we get you covered',
             'service_id' => 1
            ],
            [
            'name' => 'Business Operation Permit Acquisition',
            'description' => 'We guide you through the process 
            of acquiring operation permits from relevant municipal and government 
            authorities so you can run your business legally and confidently',
            'service_id' => 1
            ],
            [
            'name' => 'Public Procurement Authority (PPA) Certificate', 
            'description' => 'We help your business register with the Public Procurement Authority so 
            you can qualify to bid for and execute government contracts. This 
            certification gives your company the credibility and authorization to 
            participate in public sector tenders',
            'service_id' => 1
            ],
            [
            'name' => 'Works and Housing Certificate', 
            'description' => 'For construction, civil engineering, and real estate companies, we facilitate 
            the acquisition of Works and Housing Certificates, granting you the legal 
            backing to undertake projects within the housing and infrastructure sector',
            'service_id' => 1
            ],
            [
            'name' => 'GNPC Certificate', 
            'description' => 'We support businesses seeking recognition and registration with the Ghana 
            National Petroleum Corporation (GNPC). This enables your company to 
            engage in oil and gas-related services, partnerships, or supply opportunities 
            within Ghana’s energy sector.',
            'service_id' => 1
            ],
            [
            'name' => 'Microcredit Certificate', 
            'description' => 'If you intend to operate a microfinance or money-lending business, we assist 
            in securing your Microcredit Certificate from the Bank of Ghana, ensuring 
            your operations are fully compliant with financial regulations.',
            'service_id' => 1
            ],

            //School Supplies 

             [
            'name' => 'Customised Exercise Books',
            'description' => 'Designed with your school’s name, logo, and colours for a professional and unified look.',
            'service_id' => 2,
            ],
            [
                'name' => 'Customised Note 3 Books',
                'description' => 'Durable and well-branded notebooks ideal for students and higher-level learning.',
                'service_id' => 2,
            ],
            [
                'name' => 'Customised Graph Books',
                'description' => 'Precision-printed graph books for mathematics, science, and technical drawing classes.',
                'service_id' => 2,
            ],
            [
                'name' => 'P.E. Kits',
                'description' => 'Quality Physical Education kits made from breathable materials, available in your school’s colours and design.',
                'service_id' => 2,
            ],
            [
                'name' => 'Track Suits',
                'description' => 'Comfortable and stylish tracksuits for sports, extracurricular activities, and school events.',
                'service_id' => 2,
            ],
            [
                'name' => 'School Clothes and Uniforms',
                'description' => 'Professionally tailored uniforms and school clothes that promote identity, discipline, and pride among students.',
                'service_id' => 2,
            ],
            [
                'name' => 'Textbooks',
                'description' => 'Supply of approved textbooks across all subjects and educational levels, supporting schools and students.',
                'service_id' => 2,
            ],

            //para legal services'

            [
            'name' => 'Affidavits and Statutory Declarations',
            'description' => 'Preparation and processing of affidavits and declarations for official, legal, and personal use in compliance with Ghanaian legal standards.',
            'service_id' => 3,
            ],
            [
                'name' => 'Indentures',
                'description' => 'Assistance with drafting and registering indentures for land transactions, ensuring documents are properly executed and recognized by the Lands Commission.',
                'service_id' => 3,
            ],
            [
                'name' => 'Passport Applications and Renewals',
                'description' => 'Support for completing and submitting passport applications or renewals quickly and correctly.',
                'service_id' => 3,
            ],
            [
                'name' => 'Deed of Transfer',
                'description' => 'Preparation and processing of property transfer documents to ensure smooth and legal ownership transitions.',
                'service_id' => 3,
            ],
            [
                'name' => 'Agreements',
                'description' => 'Drafting of tenancy, business, partnership, and service agreements that are clear, binding, and protect your interests.',
                'service_id' => 3,
            ],
            [
                'name' => 'Stamping and Notarisation',
                'description' => 'Handling of document stamping, certification, and notarisation in line with legal and institutional requirements.',
                'service_id' => 3,
            ],
        ];
        
        foreach ($categories as $category) {
            \App\Models\Category::factory()->create($category);
        }
    }
}




