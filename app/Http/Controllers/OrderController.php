<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Fabric;
use App\Models\GarmentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $fabrics = Fabric::where('stock_quantity', '>', 0)->get();
        $garmentTypes = GarmentType::all();
        
        return view('orders.create', compact('customers', 'fabrics', 'garmentTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,customer_id',
            'order_date' => 'required|date',
            'delivery_date' => 'required|date|after_or_equal:order_date',
            'garment_type_id' => 'required|exists:garment_types,garment_type_id',
            'fabric_id' => 'required|exists:fabrics,fabric_id',
            'total_amount' => 'required|numeric',
            'paid_amount' => 'required|numeric',
            'status' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $order = Order::create([
                'customer_id' => $validated['customer_id'],
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'order_date' => $validated['order_date'],
                'delivery_date' => $validated['delivery_date'],
                'total_amount' => $validated['total_amount'],
                'paid_amount' => $validated['paid_amount'],
                'status' => $validated['status'],
            ]);

            // Deduction of stock logic could go here
            $fabric = Fabric::find($validated['fabric_id']);
            if ($fabric) {
                $fabric->decrement('stock_quantity', 3.5); // Default 3.5m for a thobe
            }
        });

        return redirect()->route('orders.index')->with('success', 'تم تسجيل الطلب بنجاح');
    }
}
