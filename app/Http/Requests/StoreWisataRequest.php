<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWisataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status_buka' => $this->boolean('status_buka'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'kategori_wisata_id' => ['required', 'exists:kategori_wisatas,id'],
            'harga_tiket' => ['required', 'numeric', 'min:0'],
            'lokasi' => ['required', 'string', 'max:255'],
            'jam_operasional' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'status_buka' => ['boolean'],
            'tanggal_buka' => ['nullable', 'date', 'required_if:status_buka,true', 'after_or_equal:today'],
            'tanggal_tutup_mulai' => ['nullable', 'date', 'required_with:tanggal_tutup_selesai', 'after_or_equal:today'],
            'tanggal_tutup_selesai' => ['nullable', 'date', 'after_or_equal:today', 'after_or_equal:tanggal_tutup_mulai'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['exists:fasilitas,id'],
            'fasilitas_lainnya' => ['nullable', 'string', 'max:255'],
            'metode_nama' => ['required', 'array', 'min:1'],
            'metode_nama.*' => ['required', 'string', 'max:100'],
            'metode_nomor' => ['required', 'array', 'min:1'],
            'metode_nomor.*' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi ketika status operasional wisata buka.',
            'numeric' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal diisi :min item.',
            'max' => ':attribute tidak boleh lebih dari :max karakter.',
            'date' => ':attribute harus berformat tanggal yang valid.',
            'tanggal_buka.after_or_equal' => 'Tanggal Buka Operasional tidak boleh sebelum hari ini.',
            'tanggal_tutup_mulai.required_with' => 'Tanggal Mulai Tutup wajib diisi jika Sampai Tanggal diisi.',
            'tanggal_tutup_mulai.after_or_equal' => 'Tanggal Mulai Tutup tidak boleh sebelum hari ini.',
            'tanggal_tutup_selesai.after_or_equal' => 'Sampai Tanggal harus dimulai dari hari ini dan tidak boleh sebelum Tanggal Mulai Tutup.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat jpeg, png, jpg, atau webp.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'metode_nama.min' => 'Wajib menambahkan minimal 1 metode pembayaran.',
            'metode_nama.*.required' => 'Nama metode pembayaran tidak boleh kosong.',
            'metode_nomor.*.required' => 'Nomor rekening/akun pembayaran tidak boleh kosong.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Nama Destinasi Wisata',
            'kategori_wisata_id' => 'Kategori Wisata',
            'harga_tiket' => 'Harga Tiket Masuk',
            'lokasi' => 'Lokasi Wisata',
            'jam_operasional' => 'Jam Operasional',
            'deskripsi' => 'Deskripsi Wisata',
            'status_buka' => 'Status Operasional',
            'tanggal_buka' => 'Tanggal Buka',
            'tanggal_tutup_mulai' => 'Tanggal Mulai Tutup',
            'tanggal_tutup_selesai' => 'Tanggal Selesai Tutup',
            'gambar' => 'Foto Wisata',
            'fasilitas' => 'Fasilitas Wisata',
            'fasilitas_lainnya' => 'Fasilitas Lainnya',
            'metode_nama' => 'Daftar Nama Metode Pembayaran',
            'metode_nomor' => 'Daftar Nomor Akun Pembayaran',
        ];
    }
}
