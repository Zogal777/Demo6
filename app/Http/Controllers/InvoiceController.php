<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('items')->orderBy('id', 'desc')->get();

        return inertia('Service/Invoices', [
            'invoices' => $invoices
        ]);
    }

    public function create()
    {
        return inertia('Service/CreateInvoice', [
            'services' => []
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_date' => 'required|date',
            'payment_date' => 'required|date',
            'company_name' => 'required|string',
            'client_name' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.pvn' => 'required|numeric|min:0',
        ]);

        $year = date('Y');

        $last = Invoice::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $last && $last->invoice_number
            ? intval(substr($last->invoice_number, 5)) + 1
            : 1;

        $invoiceNumber = "{$year}-" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);


        DB::transaction(function() use ($request, $invoiceNumber) {

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'invoice_date' => $request->invoice_date,
                'payment_date' => $request->payment_date,

                'company_id' => $request->company_id,
                'company_name' => $request->company_name,
                'company_address' => $request->company_address,
                'company_bank' => $request->company_bank,

                'client_id' => $request->client_id,
                'client_name' => $request->client_name,
                'client_address' => $request->client_address,
                'client_bank' => $request->client_bank,

                'total_without_pvn' => 0,
                'total_pvn' => 0,
                'total_sum' => 0,
            ]);

            $totalWithout = 0;
            $totalPvn = 0;

            foreach ($request->items as $item) {
                $sum = $item['price'] * $item['quantity'];
                $pvnSum = $sum * ($item['pvn'] / 100);

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item' => $item['name'],
                    'description' => $item['description'] ?? '',
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'pvn' => $item['pvn'],
                    'item_sum' => $sum
                ]);

                $totalWithout += $sum;
                $totalPvn += $pvnSum;
            }

            $invoice->update([
                'total_without_pvn' => $totalWithout,
                'total_pvn' => $totalPvn,
                'total_sum' => $totalWithout + $totalPvn,
            ]);
        });

        return redirect()->route('services.invoices');
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load('items');

        return inertia('Service/EditInvoice', [
            'invoice' => $invoice
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'invoice_date' => 'required|date',
            'payment_date' => 'required|date',

            'company_name' => 'required|string',
            'client_name' => 'required|string',

            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.pvn' => 'required|numeric|min:0',
        ]);

        DB::transaction(function() use ($request, $invoice) {

            $invoice->update([
                'invoice_date' => $request->invoice_date,
                'payment_date' => $request->payment_date,

                'company_id' => $request->company_id,
                'company_name' => $request->company_name,
                'company_address' => $request->company_address,
                'company_bank' => $request->company_bank,

                'client_id' => $request->client_id,
                'client_name' => $request->client_name,
                'client_address' => $request->client_address,
                'client_bank' => $request->client_bank,
            ]);

            $invoice->items()->delete();

            $totalWithout = 0;
            $totalPvn = 0;

            foreach ($request->items as $item) {
                $sum = $item['price'] * $item['quantity'];
                $pvnSum = $sum * ($item['pvn'] / 100);

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item' => $item['name'],
                    'description' => $item['description'] ?? '',
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'pvn' => $item['pvn'],
                    'item_sum' => $sum
                ]);

                $totalWithout += $sum;
                $totalPvn += $pvnSum;
            }

            $invoice->update([
                'total_without_pvn' => $totalWithout,
                'total_pvn' => $totalPvn,
                'total_sum' => $totalWithout + $totalPvn,
            ]);
        });

        return redirect()->route('services.invoices');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->items()->delete();
        $invoice->delete();

        return redirect()->route('services.invoices');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 1) {
            return [];
        }

        return \App\Models\Client::where('business_name', 'like', "%{$query}%")
            ->orderBy('business_name')
            ->limit(20)
            ->get();
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load('items');

        $pdf = \PDF::loadView('pdf.invoice', [
            'invoice' => $invoice
        ]);

        return $pdf->stream("invoice_{$invoice->invoice_number}.pdf");
    }
}
