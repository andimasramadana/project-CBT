<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeOrder;
use Illuminate\Http\Request;

class CafeOrderController extends Controller
{
    public function index()
    {
        $orders = CafeOrder::query()->with('items')->latest()->paginate(20);

        return view('admin.cafe-orders.index', compact('orders'));
    }

    public function update(Request $request, CafeOrder $cafeOrder)
    {
        $data = $request->validate([
            'status' => ['required', 'in:preparing,ready,delivered,cancelled'],
        ]);

        $cafeOrder->update(['status' => $data['status']]);

        return to_route('admin.cafe-orders.index')->with('status', 'Status pesanan kafe diperbarui.');
    }
}
