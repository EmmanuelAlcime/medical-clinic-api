<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr. Kevin Simmons', 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220518125001-e59f59bc-1920w.jpg', 'specialty' => 'General Practitioner', 'location' => 'Shirley Street', 'location_full' => 'Shirley Street, Nassau, Bahamas', 'booking_link' => '/doctors/dr-kevin-simmons', 'availability' => 'Monday, Wednesday, Friday', 'available_days' => ['Monday', 'Wednesday', 'Friday'], 'order' => 1],
            ['name' => 'Dr. John Carter', 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/Untitled-design--2823-29-6659e399-1920w.png', 'specialty' => 'General Practitioner', 'location' => 'Independence Drive', 'location_full' => 'Independence Drive, Nassau, Bahamas', 'booking_link' => '/doctors/dr-john-carter', 'availability' => 'Tuesday, Thursday, Saturday', 'available_days' => ['Tuesday', 'Thursday', 'Saturday'], 'order' => 2],
            ['name' => 'Dr. Drumeco Bowleg', 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/AirBrush_20220519110507-bcccf99b-1920w.jpg', 'specialty' => 'Family Medicine Specialist', 'location' => 'Shirley Street', 'location_full' => 'Shirley Street, Nassau, Bahamas', 'booking_link' => '/doctors/dr-drumeco-bowleg', 'availability' => 'Monday, Wednesday, Friday', 'available_days' => ['Monday', 'Wednesday', 'Friday'], 'order' => 3],
            ['name' => 'Dr. Madhu S Ravindranath', 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/IMG-20230222-WA0002-146db06e-1920w.jpg', 'specialty' => 'General Practitioner', 'location' => 'Independence Drive', 'location_full' => 'Independence Drive, Nassau, Bahamas', 'booking_link' => '/doctors/dr-madhu-ravindranath', 'availability' => 'Tuesday, Thursday, Saturday', 'available_days' => ['Tuesday', 'Thursday', 'Saturday'], 'order' => 4],
            ['name' => 'Dr. Darren Donaldson', 'image_url' => null, 'specialty' => 'General Practitioner', 'location' => 'Independence Drive', 'location_full' => 'Independence Drive, Nassau, Bahamas', 'booking_link' => '/doctors/dr-darren-donaldson', 'availability' => 'Tuesday, Thursday, Saturday', 'available_days' => ['Tuesday', 'Thursday', 'Saturday'], 'order' => 5],
            ['name' => 'Dr. Teresa Donaldson', 'image_url' => null, 'specialty' => 'General Practitioner', 'location' => 'Independence Drive', 'location_full' => 'Independence Drive, Nassau, Bahamas', 'booking_link' => '/doctors/dr-teresa-donaldson', 'availability' => 'Tuesday, Thursday, Saturday', 'available_days' => ['Tuesday', 'Thursday', 'Saturday'], 'order' => 6],
        ];

        foreach ($doctors as $d) {
            Doctor::create($d);
        }
    }
}
