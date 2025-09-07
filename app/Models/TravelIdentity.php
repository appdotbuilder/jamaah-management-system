<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\TravelIdentity
 *
 * @property int $id
 * @property string $name
 * @property string|null $logo
 * @property string $address
 * @property string $email
 * @property string $phone
 * @property string|null $license_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity query()
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereLicenseNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TravelIdentity whereUpdatedAt($value)
 * @method static \Database\Factories\TravelIdentityFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class TravelIdentity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'logo',
        'address',
        'email',
        'phone',
        'license_number',
    ];
}