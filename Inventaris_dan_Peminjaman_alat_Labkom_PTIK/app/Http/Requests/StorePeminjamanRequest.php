<?php

namespace App\Http\Requests;

use App\Models\inventaris;
use App\Models\PeminjamanDetail;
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
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventaris_id' => ['required', 'integer', 'exists:inventaris,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $items = $this->input('items', []);
                $selectedInventarisIds = [];

                foreach ($items as $index => $item) {
                    $inventarisId = $item['inventaris_id'] ?? null;
                    $jumlahPinjam = (int) ($item['jumlah'] ?? 0);

                    if (! $inventarisId) {
                        continue;
                    }

                    if (in_array($inventarisId, $selectedInventarisIds)) {
                        $validator->errors()->add(
                            "items.{$index}.inventaris_id",
                            'Alat yang sama tidak boleh dipilih lebih dari sekali dalam satu pengajuan.'
                        );
                        continue;
                    }
                    $selectedInventarisIds[] = $inventarisId;

                    $alat = inventaris::find($inventarisId);
                    if (! $alat) {
                        continue;
                    }

                    $totalLayak = $alat->qty_baik + $alat->qty_kurang_baik;

                    if ($jumlahPinjam > $totalLayak) {
                        $validator->errors()->add(
                            "items.{$index}.jumlah",
                            "Jumlah pinjam untuk {$alat->name} melebihi total alat kondisi Baik dan Kurang Baik ({$totalLayak} unit)."
                        );
                        continue;
                    }

                    $sedangDipinjam = PeminjamanDetail::whereHas('peminjaman', function ($q) {
                        $q->where('status', 'sedang_dipinjam');
                    })
                        ->where('inventaris_id', $alat->id)
                        ->sum('jumlah');

                    $sisaTersedia = max(0, $totalLayak - $sedangDipinjam);

                    if ($jumlahPinjam > $sisaTersedia) {
                        $msg = "Stok {$alat->name} tidak mencukupi. Sisa tersedia: {$sisaTersedia} unit.";
                        if ($alat->qty_kurang_baik > 0) {
                            $msg .= " (Terdapat {$alat->qty_kurang_baik} unit kondisi kurang baik).";
                        }
                        $validator->errors()->add("items.{$index}.jumlah", $msg);
                    }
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
            'exists' => ':attribute yang dipilih tidak valid.',
            'items.required' => 'Minimal harus memilih 1 alat untuk dipinjam.',
            'items.min' => 'Minimal harus memilih 1 alat untuk dipinjam.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam minimal hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama dengan atau setelah tanggal pinjam.',
            'keperluan.max' => 'Keperluan peminjaman maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'items' => 'Daftar alat',
            'items.*.inventaris_id' => 'Alat inventaris',
            'items.*.jumlah' => 'Jumlah pinjam',
            'tanggal_pinjam' => 'Tanggal pinjam',
            'tanggal_kembali' => 'Tanggal kembali',
            'keperluan' => 'Keperluan peminjaman',
        ];
    }
}
