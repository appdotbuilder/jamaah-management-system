<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\ChartOfAccount
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $type
 * @property int|null $parent_id
 * @property int $level
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ChartOfAccount|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ChartOfAccount> $children
 * @property-read int|null $children_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\FinancialTransaction> $transactions
 * @property-read int|null $transactions_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ChartOfAccount whereUpdatedAt($value)
 * @method static \Database\Factories\ChartOfAccountFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class ChartOfAccount extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'type',
        'parent_id',
        'level',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'level' => 'integer',
    ];

    /**
     * Get the parent account.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    /**
     * Get the child accounts.
     */
    public function children(): HasMany
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    /**
     * Get the transactions for this account.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class, 'account_id');
    }

    /**
     * Scope a query to only include active accounts.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}