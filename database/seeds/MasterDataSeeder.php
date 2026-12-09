<?php

use Illuminate\Database\Seeder;
use App\LeadSource;
use App\LeadStatus;
use App\ProductCategory;
use App\OrderStatus;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        $sources = [
            'Website', 'TradeIndia', 'IndiaMART', 'Facebook', 'Google Ads',
            'Referral', 'Cold Call', 'Email Campaign', 'Exhibition', 'LinkedIn',
            'WhatsApp', 'Direct Walk-In', 'Other',
        ];
        foreach ($sources as $source) {
            LeadSource::firstOrCreate(['name' => $source], ['is_active' => true]);
        }

        $statuses = [
            ['name' => 'New Lead',          'color' => '#0d6efd', 'sort_order' => 1],
            ['name' => 'Contacted',         'color' => '#6f42c1', 'sort_order' => 2],
            ['name' => 'Follow-Up Pending', 'color' => '#fd7e14', 'sort_order' => 3],
            ['name' => 'Qualified',         'color' => '#20c997', 'sort_order' => 4],
            ['name' => 'Quotation Sent',    'color' => '#0dcaf0', 'sort_order' => 5],
            ['name' => 'Negotiation',       'color' => '#ffc107', 'sort_order' => 6],
            ['name' => 'Order Confirmed',   'color' => '#198754', 'sort_order' => 7],
            ['name' => 'Lost',              'color' => '#dc3545', 'sort_order' => 8],
            ['name' => 'Closed',            'color' => '#6c757d', 'sort_order' => 9],
        ];
        foreach ($statuses as $status) {
            LeadStatus::firstOrCreate(['name' => $status['name']], [
                'color' => $status['color'],
                'sort_order' => $status['sort_order'],
                'is_active' => true,
            ]);
        }

        $categories = [
            'Textiles & Garments', 'Chemicals', 'Pharmaceuticals', 'Agriculture',
            'Electronics', 'Machinery & Equipment', 'Food & Beverages',
            'Plastics & Rubber', 'Metals & Steel', 'Gems & Jewellery',
            'Handicrafts', 'Automotive Parts', 'Construction Materials', 'Other',
        ];
        foreach ($categories as $category) {
            ProductCategory::firstOrCreate(['name' => $category], ['is_active' => true]);
        }

        $orderStatuses = [
            ['name' => 'No Order',        'color' => '#6c757d'],
            ['name' => 'Sample Sent',     'color' => '#0dcaf0'],
            ['name' => 'Order Received',  'color' => '#0d6efd'],
            ['name' => 'In Production',   'color' => '#fd7e14'],
            ['name' => 'Dispatched',      'color' => '#20c997'],
            ['name' => 'Delivered',       'color' => '#198754'],
            ['name' => 'Payment Pending', 'color' => '#ffc107'],
            ['name' => 'Completed',       'color' => '#198754'],
            ['name' => 'Cancelled',       'color' => '#dc3545'],
        ];
        foreach ($orderStatuses as $os) {
            OrderStatus::firstOrCreate(['name' => $os['name']], [
                'color' => $os['color'],
                'is_active' => true,
            ]);
        }
    }
}
