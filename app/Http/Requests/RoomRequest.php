<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $roomId = $this->route('room'); // for update

        return [
            'nama'       => ['required', 'string', 'max:255'],
            'deskripsi'  => ['required', 'string'],
            'harga'      => ['required', 'integer', 'min:700000', 'max:3500000'],
            'gambar'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,JPG,JPEG', 'max:2048'],
            'status'     => ['required', Rule::in(['Tersedia', 'Tidak Tersedia'])],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama.required'      => 'Nama kamar wajib diisi.',
            'deskripsi.required' => 'Deskripsi kamar wajib diisi.',
            'harga.required'     => 'Harga kamar wajib diisi.',
            'harga.integer'      => 'Harga harus berupa angka.',
            'harga.min'          => 'Harga minimal Rp 700.000.',
            'harga.max'          => 'Harga maksimal Rp 3.500.000.',
            'gambar.image'       => 'File harus berupa gambar.',
            'gambar.mimes'       => 'Gambar harus berformat jpeg, png, atau jpg.',
            'gambar.max'         => 'Ukuran gambar maksimal 2MB.',
            'status.required'    => 'Status kamar wajib dipilih.',
        ];
    }
}
