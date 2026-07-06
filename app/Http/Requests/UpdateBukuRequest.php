<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\KodeBukuFormat;
use Illuminate\Validation\Rule;
 
class UpdateBukuRequest extends FormRequest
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
        $bukuId = $this->route('buku');

        return [

            'kode_buku' => [
                'required',
                'string',
                'max:20',
                'unique:buku,kode_buku,' . $bukuId,
                new KodeBukuFormat,
            ],

            'judul' => 'required|string|max:200',

            'kategori' => 'required|in:Programming,Database,Web Design,Networking,Data Science',

            'pengarang' => 'required|string|max:100',

            'penerbit' => 'required|string|max:100',

            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),

            'isbn' => 'nullable|string|max:20',

            'harga' => 'required|numeric|min:0',

            'stok' => [
                'required',
                'integer',
                'min:0',
                Rule::when(
                    $this->tahun_terbit < 2000,
                    ['max:5']
                ),
            ],

            'deskripsi' => 'nullable|string',

            'bahasa' => [
                'required',
                'string',
                'max:20',
                Rule::when(
                    $this->kategori == 'Programming',
                    ['in:Inggris']
                ),
            ],

        ];
    }
 
    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'kode_buku.required' => 'Kode buku wajib diisi.',
            'kode_buku.unique' => 'Kode buku sudah digunakan.',
            'kode_buku.max' => 'Kode buku maksimal 20 karakter.',

            'judul.required' => 'Judul buku wajib diisi.',

            'kategori.required' => 'Kategori wajib dipilih.',
            
            'harga.required' => 'Harga buku wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',

            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'stok.max' => 'Untuk buku terbit sebelum tahun 2000, stok maksimal adalah 5.',

            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min' => 'Tahun terbit tidak valid.',
            'tahun_terbit.max' => 'Tahun terbit tidak boleh melebihi tahun sekarang.',

            'bahasa.required' => 'Bahasa wajib diisi.',
            'bahasa.in' => 'Buku kategori Programming wajib menggunakan bahasa Inggris.',

            'pengarang.required' => 'Nama pengarang wajib diisi.',
            'penerbit.required' => 'Nama penerbit wajib diisi.',

            'isbn.max' => 'ISBN maksimal 20 karakter.',
        ];
    }
}