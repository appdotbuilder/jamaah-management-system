<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFinancialTransactionRequest extends FormRequest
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
            'transaction_date' => 'required|date',
            'description' => 'required|string|max:255',
            'reference_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('financial_transactions')->ignore($this->route('financial_transaction'))
            ],
            'account_id' => 'required|exists:chart_of_accounts,id',
            'debit' => 'required|numeric|min:0',
            'credit' => 'required|numeric|min:0',
            'jamaah_id' => 'nullable|exists:jamaah,id',
            'transaction_type' => 'required|in:payment,expense,refund,adjustment',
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
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'description.required' => 'Deskripsi transaksi wajib diisi.',
            'account_id.required' => 'Akun harus dipilih.',
            'account_id.exists' => 'Akun yang dipilih tidak valid.',
            'debit.required' => 'Jumlah debit wajib diisi.',
            'credit.required' => 'Jumlah kredit wajib diisi.',
            'transaction_type.required' => 'Jenis transaksi wajib dipilih.',
            'reference_number.unique' => 'Nomor referensi sudah digunakan.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Ensure either debit or credit has a value, not both
        if ($this->debit > 0) {
            $this->merge(['credit' => 0]);
        } elseif ($this->credit > 0) {
            $this->merge(['debit' => 0]);
        }
    }
}