<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\GoodsReceipt;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\GoodsReceiptItem;

class WarehouseController extends Controller
{

    public function index()
    {
        $purchase_orders = PurchaseOrder::with([
            'supplier',
            'items',
            'items.prItem',
            'items.prItem.item'
        ])->latest()->get();
        return view('input_good_receipts', compact('purchase_orders'));
    }

    public function insertGoodReceipt(Request $request)
    {
        // 1. VALIDASI
        $data = $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',

            'good_items' => 'required|array',
            'good_items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'good_items.*.quantity' => 'required|integer|min:0',

            'damaged_items' => 'nullable|array',
            'damaged_items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'damaged_items.*.quantity' => 'required|integer|min:0',
            
            'notes' => 'nullable|string'
        ]);

        // 2. BUAT GOODS RECEIPT
        $gr = GoodsReceipt::create([
            'purchase_order_id' => $data['purchase_order_id'],
            'received_by'       => auth()->id(),
            'received_at'       => now(),
            'notes'             => $data['notes'] ?? null,
        ]);

        // 3. INSERT GOOD ITEMS
        foreach ($data['good_items'] as $item) {
            GoodsReceiptItem::create([
                'goods_receipt_id'        => $gr->id,
                'purchase_order_item_id'  => $item['purchase_order_item_id'],
                'quantity_received'       => $item['quantity'],
                'condition'               => 'good',
            ]);
        }

        // 4. INSERT DAMAGED ITEMS (HANYA JIKA ADA)
        if (!empty($data['damaged_items'])) {
            foreach ($data['damaged_items'] as $item) {
                GoodsReceiptItem::create([
                    'goods_receipt_id'        => $gr->id,
                    'purchase_order_item_id'  => $item['purchase_order_item_id'],
                    'quantity_received'       => $item['quantity'],
                    'condition'               => 'damaged',
                ]);
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Goods Receipt berhasil dibuat!');
    }
}
