<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFinancialTransactionRequest;
use App\Http\Requests\UpdateFinancialTransactionRequest;
use App\Models\FinancialTransaction;
use App\Models\ChartOfAccount;
use App\Models\Jamaah;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FinancialTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = FinancialTransaction::with(['account', 'jamaah', 'createdBy']);

        // Filter by date range if provided
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        // Filter by transaction type if provided
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        $transactions = $query->latest('transaction_date')
            ->paginate(15);

        return Inertia::render('financial-transactions/index', [
            'transactions' => $transactions,
            'filters' => $request->only(['start_date', 'end_date', 'transaction_type'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $accounts = ChartOfAccount::active()->orderBy('code')->get();
        $jamaah = Jamaah::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('financial-transactions/create', [
            'accounts' => $accounts,
            'jamaah' => $jamaah
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFinancialTransactionRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        // Generate reference number if not provided
        if (empty($validated['reference_number'])) {
            $validated['reference_number'] = 'TXN-' . date('Ymd') . '-' . str_pad(
                (string)(FinancialTransaction::whereDate('created_at', today())->count() + 1),
                4,
                '0',
                STR_PAD_LEFT
            );
        }

        $transaction = FinancialTransaction::create($validated);

        return redirect()->route('financial-transactions.show', $transaction)
            ->with('success', 'Financial transaction created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FinancialTransaction $financialTransaction)
    {
        $financialTransaction->load(['account', 'jamaah', 'createdBy']);

        return Inertia::render('financial-transactions/show', [
            'transaction' => $financialTransaction
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinancialTransaction $financialTransaction)
    {
        $accounts = ChartOfAccount::active()->orderBy('code')->get();
        $jamaah = Jamaah::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('financial-transactions/edit', [
            'transaction' => $financialTransaction,
            'accounts' => $accounts,
            'jamaah' => $jamaah
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFinancialTransactionRequest $request, FinancialTransaction $financialTransaction)
    {
        $financialTransaction->update($request->validated());

        return redirect()->route('financial-transactions.show', $financialTransaction)
            ->with('success', 'Financial transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinancialTransaction $financialTransaction)
    {
        $financialTransaction->delete();

        return redirect()->route('financial-transactions.index')
            ->with('success', 'Financial transaction deleted successfully.');
    }
}