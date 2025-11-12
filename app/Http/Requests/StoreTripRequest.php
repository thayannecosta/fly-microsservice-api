<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreTripRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
                'destination' => 'required|string|max:255',
                'start_at' => 'required|date|after_or_equal:today',
                'end_at' => 'required|date|after_or_equal:start_at',
                'status' => 'nullable|in:requested|default:requested',
                'user_id' => 'nullable|exists:users,id',
            ];
    }
}