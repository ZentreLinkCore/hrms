<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\CastNumericStrings;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Account extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, CastNumericStrings;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'empid',
        'fname',
        'lname',
        'mname',
        'email',
        'password',
        'nickname',
        'suffix',
        'salutation',
        'cnumber',
        'pnumber',
        'gender',
        'bdate',
        'birth_place',
        'addr_street',
        'addr_area',
        'addr_city',
        'addr_prov',
        'addr_code',
        'per_street',
        'per_area',
        'per_city',
        'per_prov',
        'per_code',
        'civil_status',
        'spouse',
        'citizenship',
        'religion',
        'bloodtype',
        'height_ft',
        'height_inch',
        'weight',
        'region',
        'pic',
        'tin',
        'sss',
        'philhealth',
        'pag_ibig',
        'tin_date',
        'sss_date',
        'philhealth_date',
        'pag_ibig_date',
        'bank_name',
        'bank_account',
        'passport',
        'driver_licence',
        'prc_licence',
        'emergency_name',
        'emergency_number',
        'isprivacy',
        'is_hold',
        'is_suspended',
        'privacy_filename',
        'iscorp',
        'status',
        'role_access',
        'is_mwe',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'dependents' => 'integer',
            'nationality' => 'integer',
            'bankid' => 'integer',
            'role_access' => 'integer',
            'status' => 'integer',
            'iscorp' => 'integer',
            'isprivacy' => 'integer',
            'is_hold' => 'integer',
            'is_suspended' => 'integer',
            'addr_flag' => 'integer',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_mwe' => 'integer',
        ];
    }

    /**
     * Accessor for role to support legacy systems or policy authorization.
     */
    public function getRoleAttribute(): int
    {
        return (int)$this->role_access;
    }

    /**
     * Accessor for full name.
     */
    public function getNameAttribute(): ?string
    {
        $fullName = trim(($this->fname ?? '') . ' ' . ($this->lname ?? ''));
        return $fullName !== '' ? $fullName : null;
    }
}
