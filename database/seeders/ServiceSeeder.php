<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['title' => 'Annual Physical', 'subtitle' => '(Adult | Pediatric)', 'category' => 'Preventive', 'description' => "In a year's time, so much can change. This is why we always encourage our patients to have their Annual Physical Examinations.", 'icon_type' => 'heartbeat', 'bullets' => null, 'order' => 1, 'is_primary' => true, 'side' => null],
            ['title' => 'Gynecology Care', 'subtitle' => null, 'category' => "Women's Health", 'description' => "Women should feel comfortable discussing concerns and learning about their health. Speak with one of our providers and we'll be sure to take good care of you.", 'icon_type' => 'female', 'bullets' => null, 'order' => 2, 'is_primary' => true, 'side' => null],
            ['title' => 'School Medical', 'subtitle' => null, 'category' => 'Preventive', 'description' => 'Education is vital to our future. Come in today for a comprehensive examination to ensure that you are in the best shape possible to take on the school year ahead.', 'icon_type' => 'firstaid', 'bullets' => null, 'order' => 3, 'is_primary' => true, 'side' => null],
            ['title' => 'Health Certificate', 'subtitle' => null, 'category' => 'General Care', 'description' => "Make sure that you don't lose out on that job opportunity with our same day health certificates.", 'icon_type' => 'certificate', 'bullets' => null, 'order' => 4, 'is_primary' => true, 'side' => null],
            ['title' => 'General Visits', 'subtitle' => null, 'category' => 'General Care', 'description' => "Whether you're not feeling well or just have a general medical complaint, call us to speak with one of our knowledgeable providers.", 'icon_type' => 'pills', 'bullets' => null, 'order' => 5, 'is_primary' => true, 'side' => null],
            ['title' => 'Antenatal Care', 'subtitle' => null, 'category' => "Women's Health", 'description' => 'Pregnancy is a very special time, especially for expectant mothers. Antenatal visits monitor the progression of the pregnancy while identifying areas of concern.', 'icon_type' => 'pregnant', 'bullets' => null, 'order' => 6, 'is_primary' => true, 'side' => null],
            ['title' => 'Postnatal Care', 'subtitle' => null, 'category' => "Women's Health", 'description' => "Women and newborns require great support and careful monitoring after birth. At Montague Medical, we're here for you and your baby.", 'icon_type' => 'motherchild', 'bullets' => null, 'order' => 7, 'is_primary' => true, 'side' => null],
            ['title' => 'Diagnostic Services', 'subtitle' => null, 'category' => 'Diagnostics', 'description' => null, 'icon_type' => 'stethoscope', 'bullets' => ['ECG Services', 'Ultrasound Services', 'Complete Laboratory Services', '(Most labs are free for NHI patients)'], 'order' => 8, 'is_primary' => true, 'side' => null],
            ['title' => 'Chronic (Non-Communicable) Diseases', 'subtitle' => null, 'category' => null, 'description' => null, 'icon_type' => null, 'bullets' => null, 'order' => 1, 'is_primary' => false, 'side' => 'left'],
            ['title' => 'Infectious Diseases', 'subtitle' => null, 'category' => null, 'description' => null, 'icon_type' => null, 'bullets' => null, 'order' => 2, 'is_primary' => false, 'side' => 'left'],
            ['title' => 'Immunizations', 'subtitle' => null, 'category' => null, 'description' => null, 'icon_type' => null, 'bullets' => null, 'order' => 3, 'is_primary' => false, 'side' => 'left'],
            ['title' => 'Minor Emergencies', 'subtitle' => null, 'category' => null, 'description' => null, 'icon_type' => null, 'bullets' => null, 'order' => 1, 'is_primary' => false, 'side' => 'right'],
            ['title' => 'Outpatient Surgeries / Procedures', 'subtitle' => null, 'category' => null, 'description' => null, 'icon_type' => null, 'bullets' => null, 'order' => 2, 'is_primary' => false, 'side' => 'right'],
            ['title' => 'Telehealth Visits', 'subtitle' => null, 'category' => null, 'description' => null, 'icon_type' => null, 'bullets' => null, 'order' => 3, 'is_primary' => false, 'side' => 'right'],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }
    }
}
