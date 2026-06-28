<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    protected $fillable = [
        'date','location_id','service_id','tramo_id',
        'departure_time','start_time','end_time',
        'total_minutes','extra_minutes',
        'vehicle_id','vehicle_raw','tes_id','tes_raw',
        'due_id','due_raw','doctor_id','doctor_raw',
        'billed','repeat_group_id',
    ];

    protected function casts(): array { return ['date' => 'date']; }

    public function location(): BelongsTo { return $this->belongsTo(Location::class); }
    public function service(): BelongsTo  { return $this->belongsTo(Service::class); }
    public function tramo(): BelongsTo    { return $this->belongsTo(Tramo::class); }
    public function vehicle(): BelongsTo  { return $this->belongsTo(Resource::class,'vehicle_id'); }
    public function tes(): BelongsTo      { return $this->belongsTo(Resource::class,'tes_id'); }
    public function due(): BelongsTo      { return $this->belongsTo(Resource::class,'due_id'); }
    public function doctor(): BelongsTo   { return $this->belongsTo(Resource::class,'doctor_id'); }

    public function getDayNameAttribute(): string
    {
        return ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'][$this->date->dayOfWeek];
    }

    public function getTotalFormattedAttribute(): string
    {
        $h = intdiv((int) $this->total_minutes, 60);
        $m = (int) $this->total_minutes % 60;
        return $m > 0 ? "{$h}h {$m}m" : "{$h}h";
    }

    public function getExtraFormattedAttribute(): string
    {
        if ((int) $this->extra_minutes === 0) return '—';
        $h = intdiv((int) $this->extra_minutes, 60);
        $m = (int) $this->extra_minutes % 60;
        return $m > 0 ? "{$h}h {$m}m" : "{$h}h";
    }
}
