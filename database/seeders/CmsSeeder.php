<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Administrator
        User::updateOrCreate(
            ['email' => 'admin@ai-consultant.agency'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin@12345'),
                'is_admin' => true,
            ]
        );

        // 2. Default Header Menu (only seed if no header menu exists)
        if (! Menu::where('location', 'header')->exists()) {
            $header = Menu::create([
                'name' => 'Primary Header',
                'location' => 'header',
                'is_active' => true,
            ]);

            MenuItem::create(['menu_id' => $header->id, 'label' => 'Home', 'url' => '#hero', 'sort_order' => 0]);

            $services = MenuItem::create(['menu_id' => $header->id, 'label' => 'Services', 'url' => '#services', 'sort_order' => 1]);
            foreach ([
                ['AI Consulting', '#services'],
                ['AI Automation', '#services'],
                ['AI Agents', '#services'],
                ['AI Chatbots', '#services'],
                ['Voice AI', '#services'],
                ['Custom AI Dev', '#services'],
                ['Web Development', '#services'],
                ['SEO', '#services'],
            ] as $idx => [$label, $url]) {
                MenuItem::create(['menu_id' => $header->id, 'parent_id' => $services->id, 'label' => $label, 'url' => $url, 'sort_order' => $idx]);
            }

            MenuItem::create(['menu_id' => $header->id, 'label' => 'Solutions', 'url' => '#solutions', 'sort_order' => 2]);

            $industries = MenuItem::create(['menu_id' => $header->id, 'label' => 'Industries', 'url' => '#industries', 'sort_order' => 3]);
            foreach ([
                ['Healthcare', '#industries'],
                ['Real Estate', '#industries'],
                ['E-commerce', '#industries'],
                ['Education', '#industries'],
                ['Manufacturing', '#industries'],
                ['Professional Services', '#industries'],
            ] as $idx => [$label, $url]) {
                MenuItem::create(['menu_id' => $header->id, 'parent_id' => $industries->id, 'label' => $label, 'url' => $url, 'sort_order' => $idx]);
            }

            MenuItem::create(['menu_id' => $header->id, 'label' => 'Case Studies', 'url' => '#case-studies', 'sort_order' => 4]);
            MenuItem::create(['menu_id' => $header->id, 'label' => 'About', 'url' => '#process', 'sort_order' => 5]);
        }

        // 3. Default Footer Menu
        if (! Menu::where('location', 'footer')->exists()) {
            $footer = Menu::create([
                'name' => 'Footer Company Links',
                'location' => 'footer',
                'is_active' => true,
            ]);

            foreach ([
                ['About Us', '#hero'],
                ['Our Process', '#process'],
                ['Case Studies', '#case-studies'],
                ['Contact Us', '#cta'],
            ] as $idx => [$label, $url]) {
                MenuItem::create(['menu_id' => $footer->id, 'label' => $label, 'url' => $url, 'sort_order' => $idx]);
            }
        }

        // 4. Default Homepage SEO Setting
        SeoSetting::firstOrCreate(
            ['page_url' => '/'],
            [
                'meta_title' => 'AI Consultant | AI Consulting Services & Custom AI Solutions',
                'meta_description' => 'AI Consultant is a full-service AI consulting agency helping startups and growing enterprises build AI automation, custom AI agents, chatbots, voice AI, and RAG systems.',
            ]
        );
    }
}
