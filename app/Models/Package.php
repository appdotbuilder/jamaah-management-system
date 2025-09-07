<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Package
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $price
 * @property int $duration
 * @property int $airline_id
 * @property string $departure_date
 * @property string|null $return_date
 * @property int $capacity
 * @property int $available_slots
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Airline $airline
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jamaah> $jamaah
 * @property-read int|null $jamaah_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Package newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Package newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Package query()
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereAirlineId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereAvailableSlots($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereDepartureDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereReturnDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereUpdatedAt($value)
 * @method static \Database\Factories\PackageFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Package extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'price',
        'duration',
        'airline_id',
        'departure_date',
        'return_date',
        'capacity',
        'available_slots',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'departure_date' => 'date',
        'return_date' => 'date',
        'duration' => 'integer',
        'capacity' => 'integer',
        'available_slots' => 'integer',
    ];

    /**
     * Get the airline for this package.
     */
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }

    /**
     * Get the jamaah for this package.
     */
    public function jamaah(): HasMany
    {
        return $this->hasMany(Jamaah::class);
    }
}