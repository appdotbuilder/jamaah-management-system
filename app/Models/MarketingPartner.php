<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\MarketingPartner
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $contact_person
 * @property string|null $phone
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jamaah> $jamaah
 * @property-read int|null $jamaah_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner query()
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner whereContactPerson($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MarketingPartner whereUpdatedAt($value)
 * @method static \Database\Factories\MarketingPartnerFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class MarketingPartner extends Model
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
        'contact_person',
        'phone',
    ];

    /**
     * Get the jamaah for this marketing partner.
     */
    public function jamaah(): HasMany
    {
        return $this->hasMany(Jamaah::class);
    }
}