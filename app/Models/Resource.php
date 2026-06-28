<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = ['type','name','color_hex','full_name','dni','college_num','phone','active'];
    protected function casts(): array { return ['active' => 'boolean']; }
    public function scopeOfType($query, string $type) { return $query->where('type', $type); }
    public function scopeActive($query) { return $query->where('active', true); }
}
