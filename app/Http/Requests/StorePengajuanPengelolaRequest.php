<?php

namespace App\Http\Requests;

use App\Rules\ValidPersonName;
use App\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class StorePengajuanPengelolaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('wisatawan');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:150', new ValidPersonName()],
            'email_kontak' => ['required', 'string', 'lowercase', 'email', 'max:150'],
            'no_telepon' => ['required', new ValidPhoneNumber()],
            'alamat' => ['required', 'string', 'max:500'],
            'nama_usaha' => ['required', 'string', 'max:150'],
            'dokumen_ktp' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'dokumen_izin' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => ':attribute harus berupa alamat email yang valid.',
            'max' => ':attribute tidak boleh melebihi batas maksimal.',
            'dokumen_ktp.file' => 'Dokumen KTP harus berupa berkas yang valid.',
            'dokumen_ktp.mimes' => 'Dokumen KTP harus berformat JPG, PNG, atau PDF.',
            'dokumen_ktp.max' => 'Ukuran dokumen KTP maksimal 2 MB.',
            'dokumen_izin.file' => 'Dokumen Surat Izin harus berupa berkas yang valid.',
            'dokumen_izin.mimes' => 'Dokumen Surat Izin harus berformat JPG, PNG, atau PDF.',
            'dokumen_izin.max' => 'Ukuran dokumen Surat Izin maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_lengkap' => 'Nama Lengkap',
            'email_kontak' => 'Email Kontak Aktif',
            'no_telepon' => 'Nomor Telepon / WhatsApp Aktif',
            'alamat' => 'Alamat Lengkap',
            'nama_usaha' => 'Nama Pengelola / Badan Usaha',
            'dokumen_ktp' => 'Dokumen KTP',
            'dokumen_izin' => 'Surat Izin Usaha / Pengelolaan',
        ];
    }
}
