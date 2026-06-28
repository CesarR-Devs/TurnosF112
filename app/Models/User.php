<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name','username','password','role','email','is_protected'];
    protected $hidden   = ['password','remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_protected' => 'boolean'];
    }

    public function otpCodes(): HasMany       { return $this->hasMany(OtpCode::class); }
    public function notifications(): HasMany  { return $this->hasMany(Notification::class); }
    public function isAdmin(): bool           { return in_array($this->role, ['admin','developer'], true); }
    public function isStaff(): bool           { return in_array($this->role, ['doctor','due','tes'], true); }

    public function getStaffResourceType(): ?string
    {
        return match($this->role) { 'doctor'=>'doctor','due'=>'due','tes'=>'tes', default=>null };
    }
}
