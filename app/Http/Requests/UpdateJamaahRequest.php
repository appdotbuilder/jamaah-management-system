<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJamaahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'package_id' => 'required|exists:packages,id',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'registration_date' => 'required|date',
            'marketing_partner_id' => 'nullable|exists:marketing_partners,id',
            'notes' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama jamaah wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'package_id.required' => 'Paket harus dipilih.',
            'package_id.exists' => 'Paket yang dipilih tidak valid.',
            'total_amount.required' => 'Total pembayaran wajib diisi.',
            'paid_amount.required' => 'Jumlah yang sudah dibayar wajib diisi.',
            'registration_date.required' => 'Tanggal registrasi wajib diisi.',
        ];
    }
}