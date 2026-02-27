<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            ['title' => 'Spirituality In Healthcare', 'slug' => 'spirituality-in-healthcare', 'category' => 'Wellness', 'image_url' => 'https://lirp.cdn-website.com/md/pexels/dms3rep/multi/opt/pexels-photo-2383010-1920w.jpeg', 'published_at' => '2022-04-14', 'excerpt' => "One source defined spirituality as \"the quality of being concerned with the human spirit or soul as opposed to material or physical things\". Although definitions vary by source, a general consensus among wisdom keepers from the world's traditions suggest that human spirituality is a tightly woven integration of three facets: an insightful relationship with oneself and others, a strong personal value system, and the fulfillment of a meaningful purpose to one's life.", 'content' => "Content for this post would be loaded here. This is a placeholder for the full blog post."],
            ['title' => 'Stress, The Uninvited Guest', 'slug' => 'stress-the-uninvited-guest', 'category' => 'Mental Health', 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/kelly-sikkema-1TLgfpPfDZA-unsplash-1920w.jpg', 'published_at' => '2022-04-14', 'excerpt' => "In today's world, stress is a major cause for concern - one that can possibly be affecting your health without you even knowing. There are so many factors, big and small, that can contribute to rising stress levels.", 'content' => "Content for this post would be loaded here. This is a placeholder for the full blog post."],
            ['title' => 'Healthy Living', 'slug' => 'healthy-living', 'category' => 'Lifestyle', 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/jannis-brandt-mmsQUgMLqUo-unsplash-1920w.jpg', 'published_at' => '2022-04-14', 'excerpt' => "Everyday we wake up and follow the same routine over and over, like clockwork. The million dollar question, though, is this; how is your routine affecting your health?", 'content' => "Content for this post would be loaded here. This is a placeholder for the full blog post."],
            ['title' => 'Annual Checkups: Why They Matter', 'slug' => 'annual-checkups-why-they-matter', 'category' => 'Preventive Care', 'image_url' => 'https://lirp.cdn-website.com/md/pexels/dms3rep/multi/opt/pexels-photo-2383010-1920w.jpeg', 'published_at' => '2022-03-08', 'excerpt' => 'Annual physical examinations are a cornerstone of preventive healthcare. They help detect issues early, track your health over time, and establish a strong relationship with your care provider.', 'content' => "Content for this post would be loaded here. This is a placeholder for the full blog post."],
            ['title' => 'Sleep and Your Health', 'slug' => 'sleep-and-your-health', 'category' => 'Lifestyle', 'image_url' => 'https://lirp.cdn-website.com/03a3b48e/dms3rep/multi/opt/kelly-sikkema-1TLgfpPfDZA-unsplash-1920w.jpg', 'published_at' => '2022-05-22', 'excerpt' => 'Quality sleep is essential for physical and mental health. Poor sleep has been linked to an increased risk of heart disease, diabetes, and depression.', 'content' => "Content for this post would be loaded here. This is a placeholder for the full blog post."],
        ];

        foreach ($posts as $p) {
            BlogPost::create($p);
        }
    }
}
