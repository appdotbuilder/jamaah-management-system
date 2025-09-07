<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Airlines table
        Schema::create('airlines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->timestamps();
            
            $table->index('name');
        });

        // Cities table
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country')->default('Indonesia');
            $table->timestamps();
            
            $table->index('name');
        });

        // Facilities table
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index('name');
        });

        // Banks table
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->timestamps();
            
            $table->index('name');
        });

        // Marketing Partners table
        Schema::create('marketing_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['agent', 'online', 'direct', 'referral']);
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
            
            $table->index('name');
            $table->index('type');
        });

        // Suppliers table
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->string('city');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
            
            $table->index('name');
            $table->index('category');
            $table->index('city');
        });

        // Travel Identity table
        Schema::create('travel_identity', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->text('address');
            $table->string('email');
            $table->string('phone');
            $table->string('license_number')->nullable();
            $table->timestamps();
        });

        // Packages table
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['umroh', 'haji', 'wisata_religi']);
            $table->decimal('price', 12, 2);
            $table->integer('duration'); // in days
            $table->foreignId('airline_id')->constrained('airlines');
            $table->date('departure_date');
            $table->date('return_date')->nullable();
            $table->integer('capacity')->default(45);
            $table->integer('available_slots')->default(45);
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index('name');
            $table->index('type');
            $table->index('departure_date');
        });

        // Inventory table
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->integer('stock')->default(0);
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->string('unit')->default('pcs');
            $table->timestamps();
            
            $table->index('name');
            $table->index('category');
        });

        // Chart of Accounts table
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->enum('type', ['asset', 'liability', 'equity', 'income', 'expense']);
            $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts');
            $table->integer('level')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('code');
            $table->index('type');
        });

        // Jamaah (Pilgrims) table
        Schema::create('jamaah', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('package_id')->constrained('packages');
            $table->enum('payment_status', ['lunas', 'belum_lunas'])->default('belum_lunas');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('remaining_balance', 12, 2)->default(0);
            $table->date('registration_date');
            $table->foreignId('marketing_partner_id')->nullable()->constrained('marketing_partners');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('name');
            $table->index('phone');
            $table->index('payment_status');
            $table->index('registration_date');
        });

        // Financial Transactions table
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date');
            $table->string('description');
            $table->string('reference_number')->nullable();
            $table->foreignId('account_id')->constrained('chart_of_accounts');
            $table->decimal('debit', 12, 2)->default(0);
            $table->decimal('credit', 12, 2)->default(0);
            $table->foreignId('jamaah_id')->nullable()->constrained('jamaah');
            $table->enum('transaction_type', ['payment', 'expense', 'refund', 'adjustment']);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index('transaction_date');
            $table->index('transaction_type');
            $table->index('reference_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('jamaah');
        Schema::dropIfExists('chart_of_accounts');
        Schema::dropIfExists('inventory');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('travel_identity');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('marketing_partners');
        Schema::dropIfExists('banks');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('airlines');
    }
};