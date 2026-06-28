<?php
declare(strict_types=1);
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Location extends Model
{
    protected $fillable = ['name','active'];
    protected function casts(): array { return ['active'=>'boolean']; }
    public function scopeActive($query) { return $query->where('active',true); }
}
