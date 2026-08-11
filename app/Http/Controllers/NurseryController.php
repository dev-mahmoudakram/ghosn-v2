<?php

namespace App\Http\Controllers;

class NurseryController extends Controller
{
    public function index()
    {
        $columns = ['اسم المشتل', 'الموقع', 'المساحة', 'السعة', 'الحالة'];
        $rows = [
            ['مشتل الأمل', 'الرياض', '4,200 م²', '72%', 'نشط'],
            ['مشتل الواحة', 'الدمام', '3,100 م²', '58%', 'نشط'],
            ['مشتل النخيل الذهبي', 'جدة', '5,600 م²', '91%', 'ممتلئ تقريباً'],
        ];

        return view('pages.nurseries.index', compact('columns', 'rows'));
    }
}
