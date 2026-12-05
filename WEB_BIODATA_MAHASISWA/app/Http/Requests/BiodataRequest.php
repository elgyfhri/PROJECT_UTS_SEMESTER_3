<?php

namespace App\Http\Requests;

use App\Models\Biodata;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BiodataRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $biodata = $this->route('biodata');

        if ($biodata instanceof Biodata) {
            return $this->user()?->can('update', $biodata) ?? false;
        }

        return $this->user()?->can('create', Biodata::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $biodata = $this->route('biodata');
        $biodataId = $biodata instanceof Biodata ? $biodata->getKey() : null;

        return [
            'nim' => [
                'required',
                'string',
                'max:20',
                Rule::unique('biodatas', 'nim')->ignore($biodataId),
            ],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'program_studi' => ['required', Rule::in(array_keys(Biodata::PROGRAM_STUDI_OPTIONS))],
            'jenis_kelamin' => ['required', Rule::in(array_keys(Biodata::JENIS_KELAMIN_OPTIONS))],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'no_hp' => ['required', 'string', 'digits_between:10,15'],
            'alamat' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM tidak boleh lebih dari 20 karakter.',
            'nim.unique' => 'NIM sudah terdaftar. Gunakan NIM lain.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap tidak boleh lebih dari 100 karakter.',
            'program_studi.required' => 'Program studi wajib dipilih.',
            'program_studi.in' => 'Program studi yang dipilih tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin yang dipilih tidak valid.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal yang valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.digits_between' => 'Nomor HP harus berupa angka dengan panjang 10 sampai 15 digit.',
            'alamat.required' => 'Alamat wajib diisi.',
            'foto.image' => 'Foto profil harus berupa gambar.',
            'foto.mimes' => 'Foto profil harus berformat jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto profil maksimal 2 MB.',
        ];
    }

    /**
     * Get custom attribute names.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nim' => 'NIM',
            'nama_lengkap' => 'nama lengkap',
            'program_studi' => 'program studi',
            'jenis_kelamin' => 'jenis kelamin',
            'tanggal_lahir' => 'tanggal lahir',
            'no_hp' => 'nomor HP',
            'alamat' => 'alamat',
            'foto' => 'foto profil',
        ];
    }
}
