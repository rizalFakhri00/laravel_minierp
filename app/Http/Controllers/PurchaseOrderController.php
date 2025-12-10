<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\GoodsReceipt;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\PurchaseOrderItem;

class PurchaseOrderController extends Controller
{
    public function index($department)
    {
        $user = auth()->user();

        $approved_purchase_requests = PurchaseRequest::where('status','approved')
            ->with([
                'items.item',
                'purchaseOrder',
                'items.poItems'])   // ← tambahkan ini
            ->latest()
            ->get();
        $suppliers = Supplier::all();

        return view('create_purchase_order',compact('approved_purchase_requests','suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pr_id'     => 'required|integer',
            'supplier'  => 'required|integer',
            'items'     => 'required|array',
        ]);

        // 1. BUAT PO
        $po = PurchaseOrder::create([
            'order_number' => PurchaseOrder::generateOrderNumber(),
            'purchase_request_id' => $request->pr_id,
            'supplier_id' => $request->supplier,
            'created_by'  => auth()->id(),
        ]);

        // 2. LOOP ITEM
        foreach ($request->items as $item) {
            PurchaseOrderItem::create([
                'purchase_order_id'         => $po->id,
                'purchase_request_item_id'  => $item['id'],
                'quantity'                  => $item['qty'],
                'price'                     => $item['price'],
                'total_price'               => $item['total'],
            ]);
        }

        return redirect()->back()->with('success', 'PO berhasil dibuat!');
    }

    public function detailPurchasingOrder($noPurchasingOrder)
    {
        // 1. Ambil Purchase Order berdasarkan nomor PO
        $purchase_order = PurchaseOrder::where('order_number', $noPurchasingOrder)
            ->firstOrFail();

        // 2. Ambil Purchase Request terkait
        //    (melalui PRitem → purchase_request_id)
        $purchase_request = PurchaseRequest::where('id', 
            $purchase_order->purchase_request_id
        )
        ->first();

        // 3. Ambil semua Goods Receipt berdasarkan PO
        $good_receipt = GoodsReceipt::where('purchase_order_id', operator: $purchase_order->id)->first();

        // 4. Ambil Invoice berdasarkan PO
        $invoice = Invoice::where('purchase_order_id', $purchase_order->id)->first();

        // Return ke view
        return view('detail_purchase_order', compact(
            'purchase_request',
            'purchase_order',
            'good_receipt',
            'invoice'
        ));
    }

}
