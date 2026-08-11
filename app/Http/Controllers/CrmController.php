<?php

namespace App\Http\Controllers;

class CrmController extends Controller
{
    public function index()
    {
        $columns = ['اسم العميل', 'النوع', 'الهاتف', 'آخر طلب'];
        $rows = [
            ['شركة الخليج الزراعية', 'B2B — شركات', '05xxxxxxxx', '12 آب'],
            ['بلدية المنطقة الشرقية', 'B2G — حكومي', '05xxxxxxxx', '08 آب'],
            ['محمد العتيبي', 'B2C — تجزئة', '05xxxxxxxx', '01 آب'],
        ];

        return view('pages.crm.index', compact('columns', 'rows'));
    }

    public function profile(int $customer)
    {
        return view('pages.crm.profile', [
            'customer' => [
                'name' => 'شركة الخليج الزراعية',
                'type' => 'B2B — شركات',
                'phone' => '05xxxxxxxx',
                'avatar' => 'https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-4.jpg',
            ],
        ]);
    }
}
