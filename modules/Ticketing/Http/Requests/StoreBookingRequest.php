<?php

namespace Modules\Ticketing\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxTickets = (int) config('ticketing.max_tickets_per_booking', 10);
        $maxDate = now('Asia/Jakarta')
            ->addDays((int) config('ticketing.max_visit_days_ahead', 90))
            ->toDateString();

        return [
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where(
                    fn ($query) => $query->where('is_active', true)->whereNull('deleted_at'),
                ),
            ],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'visit_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
                'before_or_equal:'.$maxDate,
            ],
            'quantity' => ['required', 'integer', 'min:1', "max:{$maxTickets}"],
            'agree' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxTickets = (int) config('ticketing.max_tickets_per_booking', 10);

        return [
            'product_id.required' => 'Produk tiket wajib dipilih.',
            'product_id.exists' => 'Produk tiket tidak tersedia.',
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor kontak wajib diisi.',
            'customer_phone.regex' => 'Nomor kontak hanya boleh berisi angka dan simbol telepon.',
            'customer_email.email' => 'Format email tidak valid.',
            'visit_date.required' => 'Tanggal kunjungan wajib dipilih.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'visit_date.before_or_equal' => 'Tanggal kunjungan melebihi batas yang diizinkan.',
            'quantity.required' => 'Jumlah tiket wajib diisi.',
            'quantity.min' => 'Jumlah tiket minimal 1.',
            'quantity.max' => 'Jumlah tiket maksimal '.$maxTickets.'.',
            'agree.accepted' => 'Anda harus menyetujui ketentuan pemesanan.',
        ];
    }
}
