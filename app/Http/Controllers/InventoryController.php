<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;

class InventoryController extends Controller
{
    public function index()
    {
        $summaryCards = [
            ['icon' => 'fa-leaf',        'label' => 'إجمالي الشتلات النشطة', 'value' => '1,742,000', 'tone' => 'green'],
            ['icon' => 'fa-heart-crack', 'label' => 'معدل الفاقد / التلف',   'value' => '1.2%',       'tone' => 'amber'],
            ['icon' => 'fa-boxes-stacked', 'label' => 'الدفعات المخزنة',     'value' => '124',        'tone' => 'neutral'],
        ];

        $rows = [
            [
                'code' => '#BATCH-2024-091', 'image' => 'https://storage.googleapis.com/uxpilot-auth.appspot.com/gen_e4f01f31a7_9215c05f5e47961f.png',
                'title' => 'نخيل خلاص (نسيجي)', 'subtitle' => 'Phoenix dactylifera · عمر سنتين',
                'location' => 'المشتل أ — القطاع 05', 'locationDetail' => 'المنطقة الخارجية · حوض 03',
                'qty' => '12,450', 'stageLabel' => 'مرحلة النمو', 'stagePercent' => 75, 'tone' => 'green', 'date' => '2024-08-15',
            ],
            [
                'code' => '#BATCH-2024-024', 'image' => 'https://storage.googleapis.com/uxpilot-auth.appspot.com/gen_e4f01f31a7_9215c05f5e47961f.png',
                'title' => 'نخيل خلاص (نسيجي)', 'subtitle' => 'Phoenix dactylifera · عمر سنتين',
                'location' => 'المشتل ب — قطاع الأشجار', 'locationDetail' => 'المنطقة الخارجية · حوض 08',
                'qty' => '3,800', 'stageLabel' => 'جاهز للبيع', 'stagePercent' => 100, 'tone' => 'amber', 'date' => '2024-08-14',
            ],
            [
                'code' => '#BATCH-2024-088', 'image' => 'https://storage.googleapis.com/uxpilot-auth.appspot.com/gen_c0883649b2_0eff7d7d842dd33d.png',
                'title' => 'لافندر هولندي', 'subtitle' => 'Lavandula angustifolia · بذور',
                'location' => 'المشتل ج — بيت زجاجي 1', 'locationDetail' => 'الرف السفلي · صف 02',
                'qty' => '25,000', 'stageLabel' => 'استلام جديد', 'stagePercent' => 15, 'tone' => 'blue', 'date' => '2024-08-15',
            ],
            [
                'code' => '#BATCH-2024-112', 'image' => 'https://storage.googleapis.com/uxpilot-auth.appspot.com/gen_96be7b236d_acffe89f9c9856da.png',
                'title' => 'ليمون شهري', 'subtitle' => 'Citrus limon · شتلات مطعمة',
                'location' => 'المشتل أ — المنطقة 05', 'locationDetail' => 'القطاع A · الصف 04',
                'qty' => '8,200', 'stageLabel' => 'نمو ناضج', 'stagePercent' => 90, 'tone' => 'green', 'date' => '2024-08-12',
            ],
        ];

        $batches = new LengthAwarePaginator($rows, 124, 4, 1);

        return view('pages.inventory.index', compact('summaryCards', 'batches'));
    }
}
