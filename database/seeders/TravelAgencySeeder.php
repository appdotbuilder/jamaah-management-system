<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Airline;
use App\Models\City;
use App\Models\Facility;
use App\Models\Bank;
use App\Models\MarketingPartner;
use App\Models\Supplier;
use App\Models\TravelIdentity;
use App\Models\Package;
use App\Models\Inventory;
use App\Models\ChartOfAccount;
use App\Models\Jamaah;

class TravelAgencySeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Airlines
        $airlines = [
            ['name' => 'Garuda Indonesia', 'code' => 'GA'],
            ['name' => 'Lion Air', 'code' => 'JT'],
            ['name' => 'Citilink', 'code' => 'QG'],
            ['name' => 'Batik Air', 'code' => 'ID'],
            ['name' => 'Sriwijaya Air', 'code' => 'SJ'],
        ];

        foreach ($airlines as $airline) {
            Airline::create($airline);
        }

        // Cities
        $cities = [
            ['name' => 'Jakarta', 'country' => 'Indonesia'],
            ['name' => 'Surabaya', 'country' => 'Indonesia'],
            ['name' => 'Medan', 'country' => 'Indonesia'],
            ['name' => 'Makassar', 'country' => 'Indonesia'],
            ['name' => 'Jeddah', 'country' => 'Saudi Arabia'],
            ['name' => 'Madinah', 'country' => 'Saudi Arabia'],
            ['name' => 'Makkah', 'country' => 'Saudi Arabia'],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }

        // Facilities
        $facilities = [
            ['name' => 'Hotel Bintang 5', 'description' => 'Akomodasi hotel berbintang 5'],
            ['name' => 'Bus AC', 'description' => 'Transportasi bus ber-AC'],
            ['name' => 'Makan 3x Sehari', 'description' => 'Paket makan lengkap'],
            ['name' => 'Guide Berpengalaman', 'description' => 'Pemandu wisata berpengalaman'],
            ['name' => 'Ziarah Lengkap', 'description' => 'Paket ziarah tempat bersejarah'],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }

        // Banks
        $banks = [
            ['name' => 'Bank Mandiri', 'code' => 'BMRI'],
            ['name' => 'Bank BCA', 'code' => 'BBCA'],
            ['name' => 'Bank BNI', 'code' => 'BBNI'],
            ['name' => 'Bank BRI', 'code' => 'BBRI'],
            ['name' => 'Bank Syariah Indonesia', 'code' => 'BRIS'],
        ];

        foreach ($banks as $bank) {
            Bank::create($bank);
        }

        // Marketing Partners
        $marketingPartners = [
            ['name' => 'Travel Agent Jakarta', 'type' => 'agent', 'contact_person' => 'Ahmad Fauzi', 'phone' => '081234567890'],
            ['name' => 'Online Platform Umroh', 'type' => 'online', 'contact_person' => 'Siti Aminah', 'phone' => '081987654321'],
            ['name' => 'Referral Network', 'type' => 'referral', 'contact_person' => 'Budi Santoso', 'phone' => '081123456789'],
            ['name' => 'Direct Marketing', 'type' => 'direct', 'contact_person' => null, 'phone' => null],
        ];

        foreach ($marketingPartners as $partner) {
            MarketingPartner::create($partner);
        }

        // Suppliers
        $suppliers = [
            ['name' => 'Hotel Supplier Makkah', 'category' => 'Hotel', 'city' => 'Makkah', 'phone' => '+966-12-1234567'],
            ['name' => 'Transport Jeddah', 'category' => 'Transportation', 'city' => 'Jeddah', 'phone' => '+966-12-9876543'],
            ['name' => 'Catering Services', 'category' => 'Food', 'city' => 'Madinah', 'phone' => '+966-14-1122334'],
            ['name' => 'Tour Guide Services', 'category' => 'Guide', 'city' => 'Makkah', 'phone' => '+966-12-5566778'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Travel Identity
        TravelIdentity::create([
            'name' => 'Al-Barokah Travel & Tours',
            'logo' => null,
            'address' => 'Jl. Raya Haji No. 123, Jakarta Selatan 12345',
            'email' => 'info@albarokahtravel.com',
            'phone' => '021-7654321',
            'license_number' => 'PPIU-123/2024',
        ]);

        // Chart of Accounts
        $chartOfAccounts = [
            ['code' => '1000', 'name' => 'AKTIVA', 'type' => 'asset', 'level' => 1],
            ['code' => '1100', 'name' => 'Kas dan Bank', 'type' => 'asset', 'level' => 2, 'parent_id' => 1],
            ['code' => '1101', 'name' => 'Kas', 'type' => 'asset', 'level' => 3, 'parent_id' => 2],
            ['code' => '1102', 'name' => 'Bank BCA', 'type' => 'asset', 'level' => 3, 'parent_id' => 2],
            ['code' => '1200', 'name' => 'Piutang', 'type' => 'asset', 'level' => 2, 'parent_id' => 1],
            ['code' => '1201', 'name' => 'Piutang Jamaah', 'type' => 'asset', 'level' => 3, 'parent_id' => 5],
            
            ['code' => '2000', 'name' => 'KEWAJIBAN', 'type' => 'liability', 'level' => 1],
            ['code' => '2100', 'name' => 'Hutang Lancar', 'type' => 'liability', 'level' => 2, 'parent_id' => 7],
            ['code' => '2101', 'name' => 'Hutang Supplier', 'type' => 'liability', 'level' => 3, 'parent_id' => 8],
            
            ['code' => '3000', 'name' => 'MODAL', 'type' => 'equity', 'level' => 1],
            ['code' => '3100', 'name' => 'Modal Pemilik', 'type' => 'equity', 'level' => 2, 'parent_id' => 10],
            
            ['code' => '4000', 'name' => 'PENDAPATAN', 'type' => 'income', 'level' => 1],
            ['code' => '4100', 'name' => 'Pendapatan Umroh', 'type' => 'income', 'level' => 2, 'parent_id' => 12],
            ['code' => '4200', 'name' => 'Pendapatan Haji', 'type' => 'income', 'level' => 2, 'parent_id' => 12],
            
            ['code' => '5000', 'name' => 'BIAYA', 'type' => 'expense', 'level' => 1],
            ['code' => '5100', 'name' => 'Biaya Operasional', 'type' => 'expense', 'level' => 2, 'parent_id' => 15],
            ['code' => '5101', 'name' => 'Biaya Hotel', 'type' => 'expense', 'level' => 3, 'parent_id' => 16],
            ['code' => '5102', 'name' => 'Biaya Transport', 'type' => 'expense', 'level' => 3, 'parent_id' => 16],
            ['code' => '5103', 'name' => 'Biaya Konsumsi', 'type' => 'expense', 'level' => 3, 'parent_id' => 16],
        ];

        foreach ($chartOfAccounts as $account) {
            ChartOfAccount::create($account);
        }

        // Packages
        $packages = [
            [
                'name' => 'Umroh Ekonomi 9 Hari',
                'type' => 'umroh',
                'price' => 28000000,
                'duration' => 9,
                'airline_id' => 1,
                'departure_date' => now()->addDays(30),
                'return_date' => now()->addDays(39),
                'capacity' => 45,
                'available_slots' => 40,
                'description' => 'Paket umroh ekonomis dengan fasilitas lengkap'
            ],
            [
                'name' => 'Umroh Premium 12 Hari',
                'type' => 'umroh',
                'price' => 45000000,
                'duration' => 12,
                'airline_id' => 1,
                'departure_date' => now()->addDays(45),
                'return_date' => now()->addDays(57),
                'capacity' => 30,
                'available_slots' => 25,
                'description' => 'Paket umroh premium dengan hotel bintang 5'
            ],
            [
                'name' => 'Haji Plus 40 Hari',
                'type' => 'haji',
                'price' => 75000000,
                'duration' => 40,
                'airline_id' => 2,
                'departure_date' => now()->addDays(180),
                'return_date' => now()->addDays(220),
                'capacity' => 200,
                'available_slots' => 150,
                'description' => 'Paket haji plus dengan fasilitas terbaik'
            ]
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }

        // Inventory
        $inventory = [
            ['name' => 'Kain Ihram', 'category' => 'Pakaian', 'stock' => 100, 'unit_price' => 150000, 'unit' => 'set'],
            ['name' => 'Mukena Umroh', 'category' => 'Pakaian', 'stock' => 75, 'unit_price' => 250000, 'unit' => 'pcs'],
            ['name' => 'Tas Travel', 'category' => 'Aksesoris', 'stock' => 50, 'unit_price' => 350000, 'unit' => 'pcs'],
            ['name' => 'Sandal Umroh', 'category' => 'Aksesoris', 'stock' => 120, 'unit_price' => 125000, 'unit' => 'pasang'],
            ['name' => 'Buku Panduan', 'category' => 'Edukasi', 'stock' => 200, 'unit_price' => 75000, 'unit' => 'pcs'],
        ];

        foreach ($inventory as $item) {
            Inventory::create($item);
        }

        // Sample Jamaah
        $jamaah = [
            [
                'name' => 'Ahmad Subhan',
                'phone' => '081234567890',
                'email' => 'ahmad.subhan@email.com',
                'address' => 'Jl. Masjid No. 15, Jakarta',
                'package_id' => 1,
                'payment_status' => 'belum_lunas',
                'total_amount' => 28000000,
                'paid_amount' => 15000000,
                'remaining_balance' => 13000000,
                'registration_date' => now()->subDays(15),
                'marketing_partner_id' => 1,
                'notes' => 'Jamaah pertama kali'
            ],
            [
                'name' => 'Siti Khadijah',
                'phone' => '081987654321',
                'email' => 'siti.khadijah@email.com',
                'address' => 'Jl. Pondok Indah No. 23, Jakarta',
                'package_id' => 2,
                'payment_status' => 'lunas',
                'total_amount' => 45000000,
                'paid_amount' => 45000000,
                'remaining_balance' => 0,
                'registration_date' => now()->subDays(10),
                'marketing_partner_id' => 2,
                'notes' => 'Jamaah VIP'
            ],
            [
                'name' => 'Muhammad Yusuf',
                'phone' => '081123456789',
                'email' => 'muhammad.yusuf@email.com',
                'address' => 'Jl. Kebayoran No. 8, Jakarta',
                'package_id' => 1,
                'payment_status' => 'belum_lunas',
                'total_amount' => 28000000,
                'paid_amount' => 10000000,
                'remaining_balance' => 18000000,
                'registration_date' => now()->subDays(5),
                'marketing_partner_id' => 3,
                'notes' => 'Butuh cicilan'
            ]
        ];

        foreach ($jamaah as $person) {
            Jamaah::create($person);
        }
    }
}