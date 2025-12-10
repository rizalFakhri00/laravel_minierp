<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseRequestItem;

class PurchaseRequestController extends Controller
{
    public function showMakePurchaseRequest(string $depart)
    {
       $user = auth()->user();

        $expectedDepart = strtolower(str_replace(' ', '-', $user->department->name));

        // Cek apakah departemen yang di URL cocok
        if ($depart !== $expectedDepart) {
            abort(403);
        }

        $items = Item::all();
        $departments = Department::all();

        $purchase_requests = PurchaseRequest::where('department_id', $user->department_id)
            ->orWhere('requested_by', $user->id)
            ->latest()
            ->get();

        return view('purchase_request', compact('items', 'departments', 'purchase_requests', 'depart'));
    }
    
    
    public function showApprovePurchaseRequest()
    {
        $user = auth()->user();
        $purchase_requests = PurchaseRequest::where('department_id', $user->department_id)
            ->latest()
            ->get();

        return view('approve_purchase_requests', compact('purchase_requests'));
        
    }

    private function generateRequestNumber()
    {
        $year = now()->year;

        // Ambil PR terakhir di tahun ini
        $latest = PurchaseRequest::whereYear('created_at', $year)
                    ->orderBy('id', 'desc')
                    ->first();

        // Tentukan nomor urut
        $nextNumber = $latest
            ? intval(substr($latest->request_number, -3)) + 1
            : 1;

        // Format tiga digit
        $nextNumberPadded = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return "PR-{$year}-{$nextNumberPadded}";
    }

    public function store(Request $request, $depart)
    {
        $validated = $request->validate([
            'requested_by'    => 'required|exists:users,id',
            'department_id'   => 'required|exists:departments,id',
            'notes'           => 'nullable|string',
            'items'           => 'required|array',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        $requestNumber = $this->generateRequestNumber();

        // Simpan Purchase Request
        $pr = PurchaseRequest::create([
            'request_number' => $requestNumber,
            'requested_by'  => $validated['requested_by'],
            'department_id' => $validated['department_id'],
            'notes'         => $validated['notes']
        ]);

        // Simpan items
        foreach ($validated['items'] as $item) {
            $pr->items()->create(attributes: [
                'item_id' => $item['item_id'],
                'quantity'        => $item['qty'],
            ]);
        }

        return redirect()->back()->with('success', 'Purchase Request berhasil dibuat!');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $pr = PurchaseRequest::findOrFail($id);

            // hapus items dulu
            $pr->items()->delete();

            // hapus PR
            $pr->delete();
        });

        return redirect()->back()->with('success', 'Purchase Request deleted.');
    }

    public function approve($id)
    {
        $pr = PurchaseRequest::findOrFail($id);

        // Validasi status
        if ($pr->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $pr->status = 'approved';
        $pr->approved_by = auth()->id();
        $pr->approved_at = now();
        $pr->save();

        return back()->with('success', 'Purchase request approved successfully!');
    }

    // REJECT
    public function reject($id)
    {
        $pr = PurchaseRequest::findOrFail($id);

        if ($pr->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $pr->status = 'rejected';
        $pr->save();

        return back()->with('success', 'Purchase request rejected.');
    }


}
