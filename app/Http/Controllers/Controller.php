<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** Pesan validasi dalam Bahasa Indonesia. */
    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah digunakan.',
            'exists' => ':attribute tidak ditemukan.',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min.numeric' => ':attribute minimal :min.',
            'between.numeric' => ':attribute harus antara :min dan :max.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat :values.',
            'date_format' => ':attribute harus berformat jam:menit, contoh 09:30.',
            'regex' => 'Format :attribute tidak valid.',
            'before' => ':attribute harus sebelum hari ini.',
            'after_or_equal' => ':attribute tidak boleh sebelum :date.',
        ];
    }
}
