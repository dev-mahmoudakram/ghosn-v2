<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class EntryController extends Controller
{
    // ----- Product -----------------------------------------------------
    public function createProduct()
    {
        return view('pages.entries.product', [
            'categories'      => ['trees' => 'أشجار', 'shrubs' => 'شجيرات', 'flowers' => 'زهور', 'seedlings' => 'شتلات'],
            'wateringMethods' => ['drip' => 'ري بالتنقيط', 'sprinkler' => 'رش', 'manual' => 'يدوي'],
            'units'           => ['piece' => 'قطعة', 'box' => 'صندوق', 'bag' => 'كيس'],
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        // TODO: validate + persist. Dummy for now.
        return redirect()->route('inventory.index')->with('status', 'تم حفظ المنتج (وهمي)');
    }

    // ----- Generic reusable forms (nursery, supplier, purchase, etc.) --
    // These all share the same field-driven template (pages/entries/{slug}.blade.php).
    private function fieldSets(): array
    {
        return [
            'nursery' => [
                ['label' => 'اسم المشتل', 'name' => 'name', 'type' => 'text'],
                ['label' => 'الموقع', 'name' => 'location', 'type' => 'text'],
                ['label' => 'المساحة (م²)', 'name' => 'area', 'type' => 'number'],
                ['label' => 'مدير المشتل', 'name' => 'manager', 'type' => 'text'],
            ],
            'supplier' => [
                ['label' => 'اسم المورّد', 'name' => 'name', 'type' => 'text'],
                ['label' => 'رقم الهاتف', 'name' => 'phone', 'type' => 'text'],
                ['label' => 'البريد الإلكتروني', 'name' => 'email', 'type' => 'email'],
                ['label' => 'نوع المورّد', 'name' => 'type', 'type' => 'select', 'options' => ['fertilizer' => 'أسمدة', 'seeds' => 'بذور', 'equipment' => 'معدات']],
            ],
            'purchase' => [
                ['label' => 'المورّد', 'name' => 'supplier_id', 'type' => 'select', 'options' => ['1' => 'مورد الأسمدة المتحدة', '2' => 'مشاتل الشمال']],
                ['label' => 'رقم الأمر', 'name' => 'reference', 'type' => 'text'],
                ['label' => 'التاريخ المتوقع', 'name' => 'expected_at', 'type' => 'date'],
            ],
            'purchase-invoice' => [
                ['label' => 'رقم أمر الشراء', 'name' => 'purchase_order_id', 'type' => 'text'],
                ['label' => 'رقم الفاتورة', 'name' => 'invoice_number', 'type' => 'text'],
                ['label' => 'المبلغ الإجمالي', 'name' => 'total', 'type' => 'number'],
            ],
            'delivery' => [
                ['label' => 'رقم أمر البيع', 'name' => 'sales_order_id', 'type' => 'text'],
                ['label' => 'السائق', 'name' => 'driver', 'type' => 'text'],
                ['label' => 'تاريخ التسليم', 'name' => 'delivered_at', 'type' => 'date'],
            ],
            'sales-order' => [
                ['label' => 'العميل', 'name' => 'customer_id', 'type' => 'select', 'options' => ['1' => 'شركة الخليج الزراعية', '2' => 'محمد العتيبي']],
                ['label' => 'رقم الطلب', 'name' => 'reference', 'type' => 'text'],
                ['label' => 'تاريخ التسليم المطلوب', 'name' => 'due_at', 'type' => 'date'],
            ],
            'storefront' => [
                ['label' => 'اسم نقطة البيع', 'name' => 'name', 'type' => 'text'],
                ['label' => 'الموقع', 'name' => 'location', 'type' => 'text'],
                ['label' => 'المسؤول', 'name' => 'manager', 'type' => 'text'],
            ],
        ];
    }

    public function createGeneric(string $slug)
    {
        $fields = $this->fieldSets()[$slug] ?? [];

        return view("pages.entries.{$slug}", compact('fields'));
    }

    public function storeGeneric(string $slug, Request $request): RedirectResponse
    {
        // TODO: validate + persist per-slug. Dummy for now.
        return back()->with('status', "تم الحفظ (وهمي) — {$slug}");
    }
}
