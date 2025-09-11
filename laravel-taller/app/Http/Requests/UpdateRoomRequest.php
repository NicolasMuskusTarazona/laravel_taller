<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roomId = $this->route('room')->id ?? null; // evita conflicto con su mismo registro
        return [
            'space_id'  => ['sometimes','exists:spaces,id'],
            'name'      => ['sometimes','string','min:3','max:120',"unique:rooms,name,$roomId"],
            'capacity'  => ['sometimes','integer','min:1','max:200'],
            'type'      => ['sometimes','in:meeting,workshop,phonebooth,auditorium'],
            'is_active' => ['boolean'],
        ];
    }
}
