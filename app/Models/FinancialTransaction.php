<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\FinancialTransaction
 *
 * @property int $id
 * @property string $transaction_date
 * @property string $description
 * @property string|null $reference_number
 * @property int $account_id
 * @property string $debit
 * @property string $credit
 * @property int|null $jamaah_id
 * @property string $transaction_type
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ChartOfAccount $account
 * @property-read \App\Models\Jamaah|null $jamaah
 * @property-read \App\Models\User $createdBy
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereDebit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereJamaahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereReferenceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereTransactionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereTransactionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereUpdatedAt($value)
 * @method static \Database\Factories\FinancialTransactionFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class FinancialTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'transaction_date',
        'description',
        'reference_number',
        'account_id',
        'debit',
        'credit',
        'jamaah_id',
        'transaction_type',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'transaction_date' => 'date',
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
    ];

    /**
     * Get the chart of account for this transaction.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    /**
     * Get the jamaah for this transaction.
     */
    public function jamaah(): BelongsTo
    {
        return $this->belongsTo(Jamaah::class);
    }

    /**
     * Get the user who created this transaction.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}