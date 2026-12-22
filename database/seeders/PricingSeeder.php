<?php

namespace Database\Seeders;

use App\Models\PricingCategory;
use App\Models\PricingItem;
use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

class PricingSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Website design & development', 'globe', [
                ['Landing page development', 'KES 15,000'], ['Personal / portfolio website', 'KES 20,000'],
                ['Business / corporate website', 'KES 30,000'], ['Company profile website', 'KES 25,000'],
                ['Blog / news website', 'KES 30,000'], ['E-commerce website', 'KES 60,000'],
                ['Website redesign', 'KES 20,000'], ['Custom website development', 'From KES 50,000'],
            ]],
            ['Custom software & web applications', 'code', [
                ['Custom web applications', 'KES 80,000'], ['Business management systems', 'KES 80,000'],
                ['Inventory management systems', 'KES 50,000'], ['Booking & reservation systems', 'KES 50,000'],
                ['Student / school management systems', 'KES 80,000'], ['CRM development', 'KES 70,000'],
                ['Admin dashboards & portals', 'KES 35,000'], ['API development & integration', 'KES 15,000'],
            ]],
            ['Software maintenance & technical support', 'shield-check', [
                ['Website maintenance', 'KES 3,000 / month'], ['Web application maintenance', 'KES 8,000 / month'],
                ['Database maintenance & optimization', 'KES 5,000'], ['Bug fixing & troubleshooting', 'KES 2,000'],
                ['Security updates & patching', 'KES 3,000'], ['Backup configuration & monitoring', 'KES 3,000'],
                ['Performance optimization', 'KES 5,000'], ['Technical support', 'KES 2,000 / hour'],
            ]],
            ['Software upgrades & modernization', 'rocket', [
                ['PHP version upgrades', 'KES 10,000'], ['Laravel framework upgrades', 'KES 20,000'],
                ['Software dependency updates', 'KES 5,000'], ['Legacy system modernization', 'Custom quote'],
                ['Database migration', 'KES 10,000'], ['Server & hosting migration', 'KES 8,000'],
                ['Application refactoring', 'KES 15,000'], ['Software technical audit', 'KES 5,000'],
            ]],
            ['Feature development & enhancements', 'star', [
                ['New application features', 'KES 5,000'], ['Admin panel enhancements', 'KES 5,000'],
                ['User authentication & authorization', 'KES 10,000'], ['Payment gateway integration', 'KES 15,000'],
                ['M-Pesa integration', 'KES 15,000'], ['Email & SMS integration', 'KES 8,000'],
                ['WhatsApp integration', 'KES 15,000'], ['Third-party API integration', 'KES 10,000'],
            ]],
            ['SEO, analytics & digital optimization', 'bar-chart', [
                ['Technical SEO setup', 'KES 8,000'], ['On-page SEO optimization', 'KES 5,000'],
                ['Google Analytics 4 integration', 'KES 5,000'], ['Google Search Console setup', 'KES 3,000'],
                ['Google Tag Manager setup', 'KES 3,000'], ['Website performance optimization', 'KES 5,000'],
                ['CRM integration', 'KES 10,000'], ['Conversion tracking setup', 'KES 5,000'],
            ]],
            ['Deployment & technical infrastructure', 'server', [
                ['Website deployment', 'KES 5,000'], ['Web application deployment', 'KES 10,000'],
                ['Domain & DNS configuration', 'KES 2,500'], ['Hosting configuration', 'KES 3,000'],
                ['SSL certificate configuration', 'KES 2,000'], ['Cloudflare configuration', 'KES 3,000'],
                ['Server configuration', 'KES 8,000'], ['Database setup & configuration', 'KES 5,000'],
            ]],
        ];

        foreach ($categories as $categoryOrder => [$title, $icon, $items]) {
            $category = PricingCategory::firstOrCreate(
                ['title' => $title],
                ['icon' => $icon, 'sort_order' => $categoryOrder, 'is_active' => true],
            );

            foreach ($items as $itemOrder => [$itemTitle, $price]) {
                PricingItem::firstOrCreate(
                    ['pricing_category_id' => $category->id, 'title' => $itemTitle],
                    ['price' => $price, 'sort_order' => $itemOrder, 'is_active' => true],
                );
            }
        }

        $plans = [
            ['Basic Care', 'KES 5,000', ['Routine updates', 'Basic bug fixes', 'Backup checks', 'Monthly health report']],
            ['Standard Care', 'KES 15,000', ['Everything in Basic Care', 'Performance monitoring', 'Security updates', 'Database maintenance', 'Up to 5 development hours / month']],
            ['Premium Care', 'KES 30,000+', ['Everything in Standard Care', 'Advanced support', 'Regular improvements', 'Up to 15 development hours / month', 'Priority issue resolution']],
        ];

        foreach ($plans as $order => [$name, $price, $features]) {
            PricingPlan::firstOrCreate(
                ['name' => $name],
                ['monthly_price' => $price, 'features' => implode("\n", $features), 'sort_order' => $order, 'is_active' => true],
            );
        }
    }
}
