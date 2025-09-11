<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use App\Models\Booking;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id' => ['required','exists:members,id'],
            'room_id'   => ['required','exists:rooms,id'],
            'start_at'  => ['required','date','after_or_equal:now'],
            'end_at'    => ['required','date','after:start_at'],
            'purpose'   => ['nullable','string','max:160'],
        ];
    }

    // Reto: validar no solapamiento
    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $roomId = $this->input('room_id');
            $start   = $this->input('start_at');
            $end     = $this->input('end_at');

            $overlap = Booking::where('room_id', $roomId)
                ->where(function ($q) use ($start, $end) {
                    $q->whereBetween('start_at', [$start, $end])
                      ->orWhereBetween('end_at', [$start, $end])
                      ->orWhere(function ($q2) use ($start, $end) {
                          $q2->where('start_at', '<=', $start)
                             ->where('end_at', '>=', $end);
                      });
                })
                ->exists();

            if ($overlap) {
                $validator->errors()->add('room_id', 'La sala ya tiene una reserva en ese rango de fechas.');
            }
        });
    }
}
