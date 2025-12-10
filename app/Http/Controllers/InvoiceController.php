<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\GoodsReceipt;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;

class InvoiceController extends Controller
{
    public function index($noorder)
    {
        // $user = auth()->user();

        $purchase_order = PurchaseOrder::where('order_number',$noorder)->firstOrFail();
        
        $good_receipt = GoodsReceipt::where('purchase_order_id',$purchase_order->id)->firstOrFail();

        $totalPrice = $purchase_order->items->sum('total_price');
        $priceDamaged = $good_receipt->items->where('condition', 'damaged')
            ->sum(function ($gr_item) {
                return $gr_item->poItem->price * $gr_item->quantity_received;
            });
            $recommendationTotalInvoice = $totalPrice - $priceDamaged;


        return view('make_invoice',compact('purchase_order','good_receipt','recommendationTotalInvoice'));
    }

    public function insertInvoice(Request $request)
    {
        $request->validate([
            'purchase_order_id'   => 'required|integer|exists:purchase_orders,id',
            'invoice_number'      => 'required|string',
            'amount'              => 'required|string', 
            // 'invoice_date'        => 'required|date',
            // 'description'         => 'nullable|string',
        ]);

        // Convert "Rp 1.200.000" → 1200000
        $cleanAmount = (int) preg_replace('/[^0-9]/', '', $request->amount);

        $invoice = Invoice::create([
            'invoice_number'     => $request->invoice_number,
            'amount'             => $cleanAmount,
            'purchase_order_id'  => $request->purchase_order_id,
            // 'invoice_date'       => $request->invoice_date,
            // 'description'        => $request->description,
        ]);

        return redirect()->back()->with('success', 'Invoice created successfully!');
    }

}
