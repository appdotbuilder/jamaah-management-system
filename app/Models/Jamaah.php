<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Jamaah
 *
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string|null $email
 * @property string|null $address
 * @property int $package_id
 * @property string $payment_status
 * @property string $total_amount
 * @property string $paid_amount
 * @property string $remaining_balance
 * @property string $registration_date
 * @property int|null $marketing_partner_id
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Package $package
 * @property-read \App\Models\MarketingPartner|null $marketingPartner
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\FinancialTransaction> $transactions
 * @property-read int|null $transactions_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah query()
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereMarketingPartnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah wherePackageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah wherePaidAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah wherePaymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereRegistrationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereRemainingBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jamaah whereUpdatedAt($value)
 * @method static \Database\Factories\JamaahFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Jamaah extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'package_id',
        'payment_status',
        'total_amount',
        'paid_amount',
        'remaining_balance',
        'registration_date',
        'marketing_partner_id',
        'notes',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jamaah';

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'registration_date' => 'date',
    ];

    /**
     * Get the package for this jamaah.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get the marketing partner for this jamaah.
     */
    public function marketingPartner(): BelongsTo
    {
        return $this->belongsTo(MarketingPartner::class);
    }

    /**
     * Get the financial transactions for this jamaah.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    /**
     * Scope a query to only include jamaah with outstanding balance.
     */
    public function scopeOutstandingBalance($query)
    {
        return $query->where('payment_status', 'belum_lunas');
    }

    /**
     * Scope a query to only include fully paid jamaah.
     */
    public function scopeFullyPaid($query)
    {
        return $query->where('payment_status', 'lunas');
    }
}