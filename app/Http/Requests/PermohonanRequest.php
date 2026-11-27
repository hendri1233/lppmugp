<?php

namespace App\Http\Requests;

use App\Models\Permohonan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi formulir pengajuan / revisi permohonan. */
class PermohonanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isDosen();
    }

    public function kirim(): bool
    {
        return $this->input('aksi', 'kirim') === 'kirim';
    }

    public function rules(): array
    {
        /** @var Permohonan|null $p */
        $p = $this->route('permohonan');
        $sudahAdaBerkas = $p && filled($p->file_proposal);

        return [
            'aksi' => ['nullable', Rule::in(['kirim', 'draf'])],
            'jenis_kegiatan' => ['required', Rule::in(Permohonan::JENIS)],
            'judul_kegiatan' => ['required', 'string', 'min:10', 'max:500'],
            'lokasi' => ['required', 'string', 'min:3', 'max:255'],
            'tgl_mulai' => ['required', 'date'],
            'tgl_selesai' => ['required', 'date', 'after_or_equal:tgl_mulai'],
            'tujuan' => ['nullable', 'string', 'max:2000'],
            'proposal' => [
                ($this->kirim() && ! $sudahAdaBerkas) ? 'required' : 'nullable',
                'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:'.config('lppm.maks_unggah_kb'),
            ],
        ];
    }

    public function messages(): array
    {
        $pesanBerkas = 'Berkas harus berformat PDF dan berukuran maksimal 5 MB.';

        return [
            'jenis_kegiatan.required' => 'Pilih jenis kegiatan: Penelitian atau Pengabdian.',
            'judul_kegiatan.min' => 'Judul kegiatan terlalu pendek. Tulis judul lengkap (minimal 10 karakter).',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'proposal.required' => 'Unggah berkas proposal (PDF, maksimal 5 MB) sebelum mengirim permohonan.',
            'proposal.file' => $pesanBerkas,
            'proposal.uploaded' => $pesanBerkas,
            'proposal.mimes' => $pesanBerkas,
            'proposal.mimetypes' => $pesanBerkas,
            'proposal.max' => $pesanBerkas,
        ];
    }

    public function attributes(): array
    {
        return [
            'jenis_kegiatan' => 'jenis kegiatan',
            'judul_kegiatan' => 'judul kegiatan',
            'lokasi' => 'lokasi pelaksanaan',
            'tgl_mulai' => 'tanggal mulai',
            'tgl_selesai' => 'tanggal selesai',
            'tujuan' => 'tujuan singkat',
            'proposal' => 'berkas proposal',
        ];
    }

    /** Data kolom permohonan yang boleh diisi dosen. */
    public function dataKegiatan(): array
    {
        return $this->safe()->only(['jenis_kegiatan', 'judul_kegiatan', 'lokasi', 'tgl_mulai', 'tgl_selesai', 'tujuan']);
    }
}
