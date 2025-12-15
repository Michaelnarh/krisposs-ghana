<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $services = [
            ['name' => 'Business Consulting', 'description' => 'At KRISPOSS GHANA LTD, we provide comprehensive business consulting 
            services designed to help entrepreneurs and organizations establish, regularize, and 
            grow their operations in Ghana with ease. 
            We understand that setting up a business can be complex, especially when it involves 
            navigating legal and regulatory requirements. That’s why our team is dedicated to 
            simplifying the process for you — from registration to obtaining all necessary 
            permits and certifications'
            ],
            ['name' => 'School Suppplies and Educationl Materials ', 'description' => 'We are dedicated to supporting educational institutions with high-quality, 
            customized school supplies that reflect excellence, identity, and durability. We 
            understand that every school has its own unique brand and culture — and our 
            products are designed to capture just that. 
            We provide a full range of school supplies tailored to meet the needs of basic, 
            secondary, and tertiary institutions across Ghana'
            ],

            ['name' => 'Para Legal Services', 'description' => 
            'We provide reliable and professional para legal services to individuals, businesses, 
            and organizations. Our goal is to make legal and documentation processes simple, 
            accessible, and efficient for our clients. We assist with the preparation, processing, 
            and authentication of essential legal documents — saving you time and ensuring 
            accuracy in every detail.'
],
 
        ];
        
        foreach ($services as $service) {
            \App\Models\Service::factory()->create($service);
        }
    }
}




