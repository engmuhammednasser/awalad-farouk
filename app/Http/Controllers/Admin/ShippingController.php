<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingArea;
use App\Models\ShippingGovernorate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index(): View
    {
        return view('admin.shipping.index', [
            'governorates' => ShippingGovernorate::with('areas')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function storeGovernorate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:shipping_governorates,name'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'delivery_notes' => ['nullable', 'string'],
        ]);

        ShippingGovernorate::create([
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? 0,
            'delivery_notes' => $data['delivery_notes'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'تم إضافة المحافظة.');
    }

    public function updateGovernorate(Request $request, ShippingGovernorate $governorate): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:shipping_governorates,name,'.$governorate->id],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'delivery_notes' => ['nullable', 'string'],
        ]);

        $governorate->update([
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? 0,
            'delivery_notes' => $data['delivery_notes'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'تم تحديث المحافظة.');
    }

    public function storeArea(Request $request): RedirectResponse
    {
        $data = $this->validatedArea($request);

        ShippingArea::create($data + [
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'تم إضافة المنطقة.');
    }

    public function updateArea(Request $request, ShippingArea $area): RedirectResponse
    {
        $data = $this->validatedArea($request, $area);

        $area->update($data + [
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'تم تحديث المنطقة.');
    }

    public function destroyArea(ShippingArea $area): RedirectResponse
    {
        $area->delete();

        return back()->with('status', 'تم حذف المنطقة.');
    }

    private function validatedArea(Request $request, ?ShippingArea $area = null): array
    {
        return $request->validate([
            'shipping_governorate_id' => ['required', 'integer', 'exists:shipping_governorates,id'],
            'name' => ['required', 'string', 'max:255'],
            'shipping_cost' => ['required', 'numeric', 'min:0'],
            'delivery_days_min' => ['required', 'integer', 'min:0', 'max:90'],
            'delivery_days_max' => ['required', 'integer', 'min:0', 'max:90', 'gte:delivery_days_min'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
