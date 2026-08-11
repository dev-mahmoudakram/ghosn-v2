<?php

namespace App\Http\Controllers;

class ProcurementController extends Controller
{
    public function index()
    {
        $columns = ['رقم الأمر', 'المورّد', 'الإجمالي', 'الحالة', 'التاريخ'];
        $rows = [
            ['#PO-2024-118', 'مورد الأسمدة المتحدة', '15,200 ر.س', 'بانتظار الموافقة', '14 آب'],
            ['#PO-2024-119', 'مشاتل الشمال', '63,000 ر.س', 'تم التسليم', '11 آب'],
        ];

        return view('pages.procurement.index', compact('columns', 'rows'));
    }
}
