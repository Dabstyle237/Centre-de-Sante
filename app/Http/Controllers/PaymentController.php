<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');

        $payments = Payment::with('invoice.patient')
            ->when($q, function ($query) use ($q) {
                $query->whereHas('invoice.patient', fn ($q2) => $q2->where('name', 'like', "%{$q}%"))
                    ->orWhere('reference', 'like', "%{$q}%");
            })
            ->latest('paid_at')
            ->paginate(15);

        return view('payments.index', compact('payments', 'q'));
    }

    public function create(Request $request)
    {
        $invoices = Invoice::with('patient')
            ->where('payment_status', '!=', 'paid')
            ->orderByDesc('issued_at')
            ->get();
        $invoiceId = $request->get('invoice_id');

        return view('payments.create', compact('invoices', 'invoiceId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'nullable|date',
            'method' => 'nullable|string|max:100',
            'status' => 'required|string|max:50',
            'reference' => 'nullable|string|max:191',
        ]);

        $invoice = Invoice::find($data['invoice_id']);
        $remainingAmount = $invoice->getRemainingAmount();

        // Vérifier que le montant ne dépasse pas le reste à payer
        if ($data['amount'] > $remainingAmount) {
            return back()->withErrors([
                'amount' => "Le montant ne peut pas dépasser le reste à payer ({$remainingAmount} FCFA)"
            ])->withInput();
        }

        $data['paid_at'] = $data['paid_at'] ?? now();

        Payment::create($data);

        return redirect()->route('payments.index')->with('success', 'Paiement enregistré avec succès');
    }

    public function show(Payment $payment)
    {
        $payment->load('invoice.patient');

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $payment->load('invoice');
        $invoices = Invoice::with('patient')->orderByDesc('issued_at')->get();

        return view('payments.edit', compact('payment', 'invoices'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'nullable|date',
            'method' => 'nullable|string|max:100',
            'status' => 'required|string|max:50',
            'reference' => 'nullable|string|max:191',
        ]);

        $invoice = Invoice::find($data['invoice_id']);
        
        // Calculer le total des autres paiements pour cette facture
        $otherPayments = $invoice->payments()
            ->where('id', '!=', $payment->id)
            ->sum('amount');
        
        $remainingAmount = $invoice->total_amount - $otherPayments;

        // Vérifier que le montant ne dépasse pas le reste à payer
        if ($data['amount'] > $remainingAmount) {
            return back()->withErrors([
                'amount' => "Le montant ne peut pas dépasser le reste à payer ({$remainingAmount} FCFA)"
            ])->withInput();
        }

        $payment->update($data);

        return redirect()->route('payments.index')->with('success', 'Paiement mis à jour avec succès');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Paiement supprimé avec succès');
    }

    public function createForInvoice(Invoice $invoice)
    {
        if ($invoice->isFullyPaid()) {
            return back()->with('error', 'Cette facture est déjà entièrement payée');
        }

        return view('payments.create', [
            'invoices' => collect([$invoice]),
            'invoiceId' => $invoice->id,
            'preselectedInvoice' => $invoice
        ]);
    }
}


