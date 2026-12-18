<?php

namespace App\Http\Requests;

use App\Models\inventaris;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('peminjaman.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'inventaris_id'   => ['required', 'integer', 'exists:inventaris,id'],
            'jumlah'          => ['required', 'integer', 'min:1'],
            'tanggal_pinjam'  => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan'       => ['required', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $alat = inventaris::find($this->input('inventaris_id'));
                if ($alat && (int) $this->input('jumlah') > $alat->qty_baik) {
                    $msg = "Stok alat kondisi baik hanya tersedia {$alat->qty_baik} unit.";
                    if ($alat->qty_kurang_baik > 0) {
                        $msg .= " Terdapat juga {$alat->qty_kurang_baik} unit dalam kondisi kurang baik yang dapat dipinjam.";
                    }
                    $validator->errors()->add('jumlah', $msg);
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'exists' => ':attribute yang dipilih tidak valid atau tidak ditemukan.',
            'jumlah.min' => 'Jumlah pinjam minimal :min unit.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam minimal hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama dengan atau setelah tanggal pinjam.',
            'keperluan.max' => 'Keperluan peminjaman maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'inventaris_id'   => 'Alat inventaris',
            'jumlah'          => 'Jumlah pinjam',
            'tanggal_pinjam'  => 'Tanggal pinjam',
            'tanggal_kembali' => 'Tanggal kembali',
            'keperluan'       => 'Keperluan peminjaman',
        ];
    }
}
