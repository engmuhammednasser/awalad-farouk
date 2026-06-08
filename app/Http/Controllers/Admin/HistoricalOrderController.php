<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoricalOrder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HistoricalOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = HistoricalOrder::query()
            ->with('customer')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->trim().'%';
                $query->where(function ($inner) use ($term): void {
                    $inner->where('order_number', 'like', $term)
                        ->orWhere('billing_phone', 'like', $term)
                        ->orWhere('billing_email', 'like', $term);
                });
            })
            ->latest('ordered_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.historical-orders.index', [
            'orders' => $orders,
            'statuses' => HistoricalOrder::query()->select('status')->distinct()->orderBy('status')->pluck('status'),
        ]);
    }

    public function show(HistoricalOrder $historicalOrder): View
    {
        $historicalOrder->load(['items.product', 'customer']);

        return view('admin.historical-orders.show', [
            'order' => $historicalOrder,
        ]);
    }
}
