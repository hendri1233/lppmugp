<?php

namespace App\Http\Requests;

use App\Models\Permohonan;
use App\Models\User;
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
            // Anggota tim: dosen terdaftar (id_user) atau diketik manual (nama wajib)
            'anggota' => ['nullable', 'array', 'max:'.self::MAKS_ANGGOTA],
            'anggota.*.id_user' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'dosen')],
            'anggota.*.nama' => ['required_without:anggota.*.id_user', 'nullable', 'string', 'min:3', 'max:100'],
            'anggota.*.nidn' => ['nullable', 'digits_between:8,20'],
            'anggota.*.program_studi' => ['nullable', 'string', 'max:100'],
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
            'anggota.max' => 'Anggota tim maksimal '.self::MAKS_ANGGOTA.' orang.',
            'anggota.*.id_user.exists' => 'Dosen yang dipilih tidak terdaftar.',
            'anggota.*.nama.required_without' => 'Nama anggota wajib diisi.',
            'anggota.*.nama.min' => 'Nama anggota minimal 3 karakter.',
            'anggota.*.nidn.digits_between' => 'NIDN anggota harus berupa angka 8–20 digit.',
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

    public const MAKS_ANGGOTA = 10;

    /** Buang baris anggota yang sepenuhnya kosong sebelum divalidasi. */
    protected function prepareForValidation(): void
    {
        $anggota = $this->input('anggota');
        if (! is_array($anggota)) {
            return;
        }
        $bersih = array_values(array_filter($anggota, fn ($a) => is_array($a)
            && collect($a)->only(['id_user', 'nama', 'nidn', 'program_studi'])->filter(fn ($v) => filled($v))->isNotEmpty()));
        $this->merge(['anggota' => $bersih]);
    }

    /**
     * Daftar anggota yang sudah dirapikan: data dosen terdaftar diambil dari database,
     * pengusul sendiri dan anggota ganda dibuang.
     */
    public function dataAnggota(): array
    {
        $baris = collect($this->validated('anggota') ?? []);
        $terdaftar = User::query()->whereIn('id', $baris->pluck('id_user')->filter())->where('role', 'dosen')->get()->keyBy('id');
        $hasil = [];
        $sudah = [];

        foreach ($baris as $a) {
            $id = (int) ($a['id_user'] ?? 0);
            if ($id && $terdaftar->has($id)) {
                $u = $terdaftar[$id];
                $data = ['id_user' => $u->id, 'nama' => $u->nama_lengkap, 'nidn' => $u->nidn, 'program_studi' => $u->program_studi];
            } else {
                $nama = trim((string) ($a['nama'] ?? ''));
                if ($nama === '') {
                    continue;
                }
                $data = ['id_user' => null, 'nama' => $nama, 'nidn' => filled($a['nidn'] ?? null) ? $a['nidn'] : null,
                    'program_studi' => filled($a['program_studi'] ?? null) ? trim($a['program_studi']) : null];
            }

            // Lewati pengusul sendiri dan duplikat (berdasarkan akun, NIDN, atau nama)
            if ($data['id_user'] === $this->user()->id || ($data['nidn'] && $data['nidn'] === $this->user()->nidn)) {
                continue;
            }
            $kunci = $data['id_user'] ? 'u'.$data['id_user'] : ($data['nidn'] ? 'n'.$data['nidn'] : 'm'.mb_strtolower($data['nama']));
            if ($data['nidn'] && in_array('n'.$data['nidn'], $sudah, true)) {
                continue;
            }
            if (in_array($kunci, $sudah, true)) {
                continue;
            }
            $sudah[] = $kunci;
            if ($data['nidn']) {
                $sudah[] = 'n'.$data['nidn'];
            }
            $hasil[] = $data;
        }

        return $hasil;
    }

    /** Data kolom permohonan yang boleh diisi dosen. */
    public function dataKegiatan(): array
    {
        return $this->safe()->only(['jenis_kegiatan', 'judul_kegiatan', 'lokasi', 'tgl_mulai', 'tgl_selesai', 'tujuan']);
    }
}
