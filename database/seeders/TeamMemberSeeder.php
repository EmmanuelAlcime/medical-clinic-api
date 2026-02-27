<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Dr. Darren Donaldson', 'title' => 'General Practitioner, CEO, Director', 'bio' => 'Dr. Darren, who is the founder and Director of Montague Medical Clinic, is a general practitioner with over 25 years of experience in healthcare, having worked in both the public and private sectors throughout The Bahamas. As the CEO of MMC, he is always looking for ways to improve the quality of care and service being provided to our clients while staying current with emerging trends in healthcare. Dr. Darren is also one of the NHI providers within the practice.', 'image_url' => null, 'role' => 'founder', 'order' => 1],
            ['name' => 'Dr. Teresa Donaldson', 'title' => 'General Practitioner', 'bio' => 'Dr. Teresa is a general practitioner with over 25 years of experience in healthcare and co-founder of Montague Medical Clinic. Being of Cuban descent, Dr. Teresa is fluent in both English and Spanish. While Dr. Teresa loves working in a fast-paced environment, she ensures that quality is never diminished with each client encounter.', 'image_url' => null, 'role' => 'founder', 'order' => 2],
            ['name' => 'Dr. Kevin Simmons', 'title' => 'General Practitioner', 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220518125001-e59f59bc-1920w.jpg', 'role' => 'physician', 'order' => 1],
            ['name' => 'Dr. John Carter', 'title' => 'General Practitioner', 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/Untitled-design--2823-29-6659e399-1920w.png', 'role' => 'physician', 'order' => 2],
            ['name' => 'Dr. Drumeco Bowleg', 'title' => 'Family Medicine Specialist', 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220519110507-bcccf99b-1920w.jpg', 'role' => 'physician', 'order' => 3],
            ['name' => 'Dr. Madhu S Ravindranath', 'title' => 'General Practitioner', 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/IMG-20230222-WA0002-146db06e-1920w.jpg', 'role' => 'physician', 'order' => 4],
            ['name' => 'Mayline Bastisa', 'title' => null, 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220518122534-29de55d7-1920w.jpg', 'role' => 'clinical', 'order' => 1],
            ['name' => 'Kathia Francios', 'title' => null, 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/Untitled-design--2827-29-1920w.png', 'role' => 'clinical', 'order' => 2],
            ['name' => 'Jernae Thompson & Wayne Alcide', 'title' => null, 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220518185806-44000ec9-1920w.jpg', 'role' => 'clinical', 'order' => 3],
            ['name' => 'Yolette Rolle - Smith', 'title' => null, 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/Untitled-design--2826-29-1920w.png', 'role' => 'clinical', 'order' => 4],
            ['name' => 'Samantha Fraser', 'title' => null, 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220518141020-e77bc03d-1920w.jpg', 'role' => 'registration', 'order' => 1],
            ['name' => 'Lauren Davis', 'title' => null, 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220518184828-96780869-740a35ee-4b2e2ce7-1920w.jpg', 'role' => 'registration', 'order' => 2],
            ['name' => 'Jernea Thompson & Adriann McPhee', 'title' => null, 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220524120818-4c646566-1920w.jpg', 'role' => 'registration', 'order' => 3],
            ['name' => 'Angel Moree', 'title' => 'Office Manager: Montague Medical Clinic East', 'bio' => null, 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220524122703.v1-21e6484b-1920w.png', 'role' => 'office_manager', 'order' => 1],
        ];

        foreach ($members as $m) {
            TeamMember::create($m);
        }
    }
}
