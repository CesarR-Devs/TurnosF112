<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShiftRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'date'           => ['required','date'],
            'location_id'    => ['required','exists:locations,id'],
            'service_id'     => ['required','exists:services,id'],
            'tramo_id'       => ['nullable','exists:tramos,id'],
            'departure_time' => ['nullable','date_format:H:i'],
            'start_time'     => ['nullable','date_format:H:i'],
            'end_time'       => ['nullable','date_format:H:i'],
            'vehicle_id'     => ['nullable','exists:resources,id'],
            'tes_id'         => ['nullable','exists:resources,id'],
            'due_id'         => ['nullable','exists:resources,id'],
            'doctor_id'      => ['nullable','exists:resources,id'],
            'billed'         => ['nullable','string','max:200'],
            'recurring'      => ['boolean'],
            'recur_type'     => ['nullable','string','in:daily,monthly'],
            'recur_every'    => ['nullable','integer','min:1','max:365'],
            'recur_until'    => ['nullable','date','after:date'],
        ];
    }
}
