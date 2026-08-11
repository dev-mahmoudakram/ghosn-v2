<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    /**
     * Dummy data only — wire this up to real Eloquent queries later.
     * The shape of every array here matches what resources/views/pages/dashboard.blade.php expects.
     */
    public function __invoke()
    {
        return view('pages.dashboard', [
            'updatedAt' => '09:41',
            'nurseryLabels' => ['المشتل أ', 'المشتل ب', 'المشتل ج', 'المشتل د', 'المشتل هـ', 'المشتل و'],
            'moistureSeries' => [80, 75, 60, 65, 55, 50, 45, 38, 28],
            'growthSeries'   => [35, 30, 45, 40, 30, 22, 20, 25, 18],

            'kpis' => [
                ['icon' => 'fa-seedling',            'label' => 'إجمالي الأشجار',   'value' => '1.7M+', 'trend' => '+12%', 'tone' => 'green'],
                ['icon' => 'fa-map-location-dot',    'label' => 'المواقع النشطة',   'value' => '8',      'trend' => '+1',   'tone' => 'neutral'],
                ['icon' => 'fa-percent',              'label' => 'نسبة النمو',       'value' => '97%'],
                ['icon' => 'fa-triangle-exclamation', 'label' => 'تنبيهات الجفاف',   'value' => '42 منطقة', 'tone' => 'amber'],
            ],

            'recentMovements' => [
                ['image' => 'https://images.unsplash.com/photo-1509223197845-458d87318791?w=80&q=70', 'title' => 'شتلات زيتون', 'sku' => 'SKU-OLV-204', 'nursery' => 'المشتل أ', 'qty' => '1,200', 'status' => 'وارد', 'statusVariant' => 'success', 'date' => '14 آب'],
                ['image' => 'https://images.unsplash.com/photo-1530968033775-2c92736b131e?w=80&q=70', 'title' => 'نخيل تمر', 'sku' => 'SKU-DTM-118', 'nursery' => 'المشتل ب', 'qty' => '840', 'status' => 'قيد الشحن', 'statusVariant' => 'warning', 'date' => '13 آب'],
                ['image' => 'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?w=80&q=70', 'title' => 'فيكوس بنجامينا', 'sku' => 'SKU-FIC-077', 'nursery' => 'المشتل ج', 'qty' => '320', 'status' => 'مباع', 'statusVariant' => 'neutral', 'date' => '12 آب'],
                ['image' => 'https://images.unsplash.com/photo-1501004318855-e73f5c5aaace?w=80&q=70', 'title' => 'لافندر بربري', 'sku' => 'SKU-LAV-031', 'nursery' => 'المشتل د', 'qty' => '2,500', 'status' => 'وارد', 'statusVariant' => 'success', 'date' => '11 آب'],
            ],

            'salesChannels' => [
                ['label' => 'B2B — شركات', 'percent' => 89, 'color' => '#2a7a5c'],
                ['label' => 'B2G — حكومي', 'percent' => 72, 'color' => '#1b5e20'],
                ['label' => 'B2C — تجزئة', 'percent' => 58, 'color' => '#b37d4e'],
            ],

            'weekLabels'     => ['أسبوع 1', 'أسبوع 2', 'أسبوع 3', 'أسبوع 4', 'أسبوع 5', 'أسبوع 6', 'أسبوع 7', 'أسبوع 8'],
            'inboundSeries'  => [88, 56, 100, 69, 81, 50, 94, 75],
            'outboundSeries' => [69, 88, 50, 81, 63, 100, 56, 75],

            'liveMetrics' => [
                ['icon' => 'fa-temperature-half', 'label' => 'حرارة المشتل أ', 'value' => '28.4°C'],
                ['icon' => 'fa-droplet',           'label' => 'رطوبة التربة',    'value' => '64%'],
                ['icon' => 'fa-sun',               'label' => 'ساعات الري',      'value' => '06:00'],
            ],
        ]);
    }
}
