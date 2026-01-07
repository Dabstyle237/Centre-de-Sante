<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Service;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');
        $invoices = Invoice::with('patient')
            ->when($q, fn($query) => $query->whereHas('patient', fn($q2) => $q2->where('name', 'like', "%{$q}%")))
            ->paginate(15);
        return view('invoices.index', compact('invoices','q'));
    }

    public function create()
    {
        $patients = Patient::select('id','name')->get();
        $services = Service::active()->get();
        return view('invoices.create', compact('patients', 'services'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'items']);
        return view('invoices.show', compact('invoice'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
        ]);

        $invoice = Invoice::create([
            'patient_id' => $data['patient_id'],
            'total_amount' => 0,
            'tax' => $data['tax'] ?? 0,
        ]);

        foreach ($data['items'] as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
                'type' => 'service',
            ]);
        }

        $invoice->calculateTotal();
        return redirect()->route('invoices.index')->with('success', 'Facture créée automatiquement');
    }

    public function edit(Invoice $invoice)
    {
        $patients = Patient::select('id','name')->get();
        $services = Service::active()->get();
        $invoice->load('items');
        return view('invoices.edit', compact('invoice','patients', 'services'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
        ]);

        $invoice->update([
            'patient_id' => $data['patient_id'],
            'tax' => $data['tax'] ?? 0,
        ]);

        // Supprimer les anciens items
        $invoice->items()->delete();

        // Ajouter les nouveaux items
        foreach ($data['items'] as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
                'type' => 'service',
            ]);
        }

        $invoice->calculateTotal();
        return redirect()->route('invoices.index')->with('success', 'Facture mise à jour');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->items()->delete();
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Facture supprimée');
    }

    public function generateAuto(Patient $patient)
    {
        $invoice = Invoice::generateForPatient($patient);
        return redirect()->route('invoices.show', $invoice)->with('success', 'Facture générée automatiquement');
    }
}
