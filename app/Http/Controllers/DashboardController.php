<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Jamaah;
use App\Models\Package;
use App\Models\FinancialTransaction;
use App\Models\Inventory;
use App\Models\ChartOfAccount;
use App\Models\Supplier;
use App\Models\Bank;
use App\Models\Airline;
use App\Models\Facility;
use App\Models\City;
use App\Models\MarketingPartner;
use App\Models\TravelIdentity;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard.
     */
    public function index()
    {
        // Key statistics with fallbacks
        try {
            $stats = [
                'total_jamaah' => Jamaah::count(),
                'active_packages' => Package::where('departure_date', '>=', now())->count(),
                'outstanding_balance' => Jamaah::where('payment_status', 'belum_lunas')->sum('remaining_balance') ?: 0,
                'recent_transactions' => FinancialTransaction::whereDate('created_at', today())->count(),
            ];

            // Recent jamaah
            $recentJamaah = Jamaah::with(['package', 'marketingPartner'])
                ->latest()
                ->take(5)
                ->get();

            // Recent transactions
            $recentTransactions = FinancialTransaction::with(['account', 'jamaah'])
                ->latest()
                ->take(5)
                ->get();

            // Packages summary
            $packages = Package::with('airline')
                ->where('departure_date', '>=', now())
                ->orderBy('departure_date')
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            // Fallback data when tables don't exist
            $stats = [
                'total_jamaah' => 0,
                'active_packages' => 0,
                'outstanding_balance' => 0,
                'recent_transactions' => 0,
            ];
            $recentJamaah = collect([]);
            $recentTransactions = collect([]);
            $packages = collect([]);
        }

        // Supporting data for reference (with fallbacks for missing tables)
        $supportingData = [];
        try {
            $supportingData = [
                'inventory' => Inventory::all(),
                'chart_of_accounts' => ChartOfAccount::active()->get(),
                'suppliers' => Supplier::all(),
                'banks' => Bank::all(),
                'airlines' => Airline::all(),
                'facilities' => Facility::all(),
                'cities' => City::all(),
                'marketing_partners' => MarketingPartner::all(),
                'travel_identity' => TravelIdentity::first(),
            ];
        } catch (\Exception $e) {
            // Handle case where migrations haven't run yet
            $supportingData = [
                'inventory' => collect([]),
                'chart_of_accounts' => collect([]),
                'suppliers' => collect([]),
                'banks' => collect([]),
                'airlines' => collect([]),
                'facilities' => collect([]),
                'cities' => collect([]),
                'marketing_partners' => collect([]),
                'travel_identity' => null,
            ];
        }

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'recent_jamaah' => $recentJamaah,
            'recent_transactions' => $recentTransactions,
            'packages' => $packages,
            'supporting_data' => $supportingData,
        ]);
    }
}