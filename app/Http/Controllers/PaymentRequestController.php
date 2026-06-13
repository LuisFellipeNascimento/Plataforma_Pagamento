<?php

namespace App\Http\Controllers;

use App\Models\PaymentRequest;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentRequestController extends Controller
{
    public function index(Request $request, ExchangeRateService $exchangeService)
    {
        $query = PaymentRequest::with('user');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $currencies = $exchangeService->getAvailableCurrencies();

        return view('payments.index', [
            'payments' => $query->latest()->paginate(3)->withQueryString(),
            'currencies' => $currencies
        ]);
    }

    public function store(Request $request, ExchangeRateService $exchangeService)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
        ]);

        try {
            $exchangeData = $exchangeService->getRateFor($validated['currency']);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['error' => $e->getMessage()], 422);
            }
            return redirect()->back()->withErrors(['currency' => $e->getMessage()]);
        }

        $payment = PaymentRequest::create([
            'user_id' => Auth::id(),
            'amount' => $validated['amount'],
            'currency' => strtoupper($validated['currency']),
            'exchange_rate' => $exchangeData['rate'],
            'amount_in_eur' => round($validated['amount'] / $exchangeData['rate'], 2),
            'exchange_rate_source' => $exchangeData['source'],
            'exchange_rate_timestamp' => $exchangeData['timestamp'],
            'status' => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Solicitação criada com sucesso.',
                'amount_in_eur' => $payment->amount_in_eur,
                'payment' => $payment
            ], 201);
        }

        return redirect()->back()->with('success', 'Solicitação enviada em EUR ' . number_format($payment->amount_in_eur, 2));
    }

    public function update(Request $request, PaymentRequest $paymentRequest)
    {
        // Apenas financeiro pode atualizar
        if (!Auth::user()->is_finance) abort(403);

        // Apenas solicitações pendentes podem ser atualizadas
        if ($paymentRequest->status !== 'pending') {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Apenas solicitações pendentes podem ser atualizadas.'], 422);
            }
            return redirect()->back()->withErrors(['status' => 'Apenas solicitações pendentes podem ser atualizadas.']);
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'reason' => 'required_if:status,rejected'
        ]);

        $paymentRequest->update([
            'status' => $validated['status'],
            'reason' => $validated['reason'] ?? null,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Status atualizado com sucesso.',
                'payment' => $paymentRequest
            ]);
        }

        return redirect()->back()->with('success', 'Status atualizado com sucesso.');
    }
}
