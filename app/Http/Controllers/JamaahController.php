<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJamaahRequest;
use App\Http\Requests\UpdateJamaahRequest;
use App\Models\Jamaah;
use App\Models\Package;
use App\Models\MarketingPartner;
use Inertia\Inertia;

class JamaahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jamaah = Jamaah::with(['package', 'marketingPartner'])
            ->latest()
            ->paginate(10);

        return Inertia::render('jamaah/index', [
            'jamaah' => $jamaah
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $packages = Package::with('airline')->get();
        $marketingPartners = MarketingPartner::all();

        return Inertia::render('jamaah/create', [
            'packages' => $packages,
            'marketing_partners' => $marketingPartners
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJamaahRequest $request)
    {
        $validated = $request->validated();
        
        // Calculate remaining balance
        $validated['remaining_balance'] = $validated['total_amount'] - $validated['paid_amount'];
        
        // Set payment status based on remaining balance
        $validated['payment_status'] = $validated['remaining_balance'] <= 0 ? 'lunas' : 'belum_lunas';

        $jamaah = Jamaah::create($validated);

        return redirect()->route('jamaah.show', $jamaah)
            ->with('success', 'Jamaah created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jamaah $jamaah)
    {
        $jamaah->load(['package.airline', 'marketingPartner', 'transactions.account']);

        return Inertia::render('jamaah/show', [
            'jamaah' => $jamaah
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jamaah $jamaah)
    {
        $packages = Package::with('airline')->get();
        $marketingPartners = MarketingPartner::all();

        return Inertia::render('jamaah/edit', [
            'jamaah' => $jamaah,
            'packages' => $packages,
            'marketing_partners' => $marketingPartners
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJamaahRequest $request, Jamaah $jamaah)
    {
        $validated = $request->validated();
        
        // Calculate remaining balance
        $validated['remaining_balance'] = $validated['total_amount'] - $validated['paid_amount'];
        
        // Set payment status based on remaining balance
        $validated['payment_status'] = $validated['remaining_balance'] <= 0 ? 'lunas' : 'belum_lunas';

        $jamaah->update($validated);

        return redirect()->route('jamaah.show', $jamaah)
            ->with('success', 'Jamaah updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jamaah $jamaah)
    {
        $jamaah->delete();

        return redirect()->route('jamaah.index')
            ->with('success', 'Jamaah deleted successfully.');
    }
}