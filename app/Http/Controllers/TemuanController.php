<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kasus;
use App\Models\Temuan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Builder;

class TemuanController extends Controller
{
    public function ajaxData(Request $request, Kasus $kasus): JsonResponse
    {
        $data = Temuan::query()
            ->active()
            ->where('id_kasus', $kasus->id_kasus)
            ->withCount(['rekomendasi as rekomendasi_count' => function (Builder $query): void {
                $query->whereNull('deleted_by');
            }])
            ->orderBy('id_temuan');

        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('total_rekomendasi', function (Temuan $value): string {
                $rekomendasiBadge = '<a href="javascript:void(0)" data-id="' . $value->id_temuan . '" '
                    . 'class="btn-openRekomendasi mt-1 inline-flex items-center gap-1 whitespace-nowrap rounded-full border border-yellow-500 bg-yellow-200 dark:bg-yellow-500 px-3 py-0.5 text-sm font-medium text-yellow-700 dark:text-white/90 transition-all duration-200 hover:border-yellow-300 hover:bg-yellow-100 hover:text-yellow-800">'
                    . $value->rekomendasi_count . ' Rekomendasi</a>';
                return '<div class="flex flex-col items-center gap-1">' . $rekomendasiBadge . '</div>';
            })
            ->addColumn('temuan', function ($value) {
                $text = $value->temuan ?? '-';
                $shortText = Str::words(strip_tags($text), 5, '...');
                return '
                    <div class="short-content">
                        <span class="short-text">' . e($shortText) . '</span>
                        <span class="full-text hidden">' . e($text) . '</span>
                        ' . (Str::wordCount(strip_tags($text)) > 5 ? '
                            <button type="button"
                    class="btn-read-more text-blue-600 underline font-medium text-xs mt-1">
                    Selengkapnya
                </button>
                        ' : '') . '
                    </div>
                ';
            })
            ->addColumn('penyebab', function ($value) {
                $text = $value->penyebab ?? '-';
                $shortText = Str::words(strip_tags($text), 5, '...');
                return '
                    <div class="short-content">
                        <span class="short-text">' . e($shortText) . '</span>
                        <span class="full-text hidden">' . e($text) . '</span>
                        ' . (Str::wordCount(strip_tags($text)) > 5 ? '
                            <button type="button"
                    class="btn-read-more text-blue-600 underline font-medium text-xs mt-1">
                    Selengkapnya
                </button>
                        ' : '') . '
                    </div>
                ';
            })
            ->addColumn('besaran_kerugian', function (Temuan $value): string {
                return '<span class="dark:text-white/90">Rp ' . number_format((float) $value->besaran_kerugian, 0, ',', '.') . '</span>';
            })
            ->addColumn('besaran_kerugian2', function (Temuan $value): string {
                return '<span class="dark:text-white/90">Rp ' . number_format((float) $value->besaran_kerugian2, 0, ',', '.') . '</span>';
            })
            ->addColumn('besaran_kerugian3', function (Temuan $value): string {
                return '<span class="dark:text-white/90">Rp ' . number_format((float) $value->besaran_kerugian3, 0, ',', '.') . '</span>';
            })
            ->addColumn('besaran_kerugian4', function (Temuan $value): string {
                return '<span class="dark:text-white/90">Rp ' . number_format((float) $value->besaran_kerugian4, 0, ',', '.') . '</span>';
            })
            ->addColumn('log', function (Temuan $value): string {
                $createdBy = isset($value->createdByRoot->nama_pegawai) ? ucwords($value->createdByRoot->nama_pegawai) : (isset($value->createdBy->nama_pegawai) ? ucwords($value->createdBy->nama_pegawai) : '-');
                $editedBy = isset($value->editedByRoot->nama_pegawai) ? ucwords($value->editedByRoot->nama_pegawai) : (isset($value->editedBy->nama_pegawai) ? ucwords($value->editedBy->nama_pegawai) : '-');
                if ($value->edited_by) {
                    return '<span class="text-gray-600 dark:text-white/90">Diedit oleh <strong>' . e($editedBy) . '</strong><br>'
                        . optional(Carbon::parse($value->edited_at ?? '-'))->translatedFormat('d F Y') . '</span>';
                }

                return '<span class="text-gray-600 dark:text-white/90">Ditambah oleh <strong>' . e($createdBy) . '</strong><br>'
                    . optional(Carbon::parse($value->created_at ?? '-'))->translatedFormat('d F Y') . '</span>';
            })
            ->addColumn('action', function (Temuan $value): string {
                return '
                    <div class="flex items-center justify-center gap-3 px-4 py-2">
                        <a href="javascript:void(0)" data-id="' . $value->id_temuan . '" title="Hapus" class="btn-deleteTemuan text-gray-500 hover:text-red-500 transition duration-200 dark:hover:text-red-400 dark:text-white/90">
                            <svg class="fill-current" width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.04142 4.29199C7.04142 3.04935 8.04878 2.04199 9.29142 2.04199H11.7081C12.9507 2.04199 13.9581 3.04935 13.9581 4.29199V4.54199H16.1252H17.166C17.5802 4.54199 17.916 4.87778 17.916 5.29199C17.916 5.70621 17.5802 6.04199 17.166 6.04199H16.8752V8.74687V13.7469V16.7087C16.8752 17.9513 15.8678 18.9587 14.6252 18.9587H6.37516C5.13252 18.9587 4.12516 17.9513 4.12516 16.7087V13.7469V8.74687V6.04199H3.8335C3.41928 6.04199 3.0835 5.70621 3.0835 5.29199C3.0835 4.87778 3.41928 4.54199 3.8335 4.54199H4.87516H7.04142V4.29199ZM15.3752 13.7469V8.74687V6.04199H13.9581H13.2081H7.79142H7.04142H5.62516V8.74687V13.7469V16.7087C5.62516 17.1229 5.96095 17.4587 6.37516 17.4587H14.6252C15.0394 17.4587 15.3752 17.1229 15.3752 16.7087V13.7469ZM8.54142 4.54199H12.4581V4.29199C12.4581 3.87778 12.1223 3.54199 11.7081 3.54199H9.29142C8.87721 3.54199 8.54142 3.87778 8.54142 4.29199V4.54199ZM8.8335 8.50033C9.24771 8.50033 9.5835 8.83611 9.5835 9.25033V14.2503C9.5835 14.6645 9.24771 15.0003 8.8335 15.0003C8.41928 15.0003 8.0835 14.6645 8.0835 14.2503V9.25033C8.0835 8.83611 8.41928 8.50033 8.8335 8.50033ZM12.9168 9.25033C12.9168 8.83611 12.581 8.50033 12.1668 8.50033C11.7526 8.50033 11.4168 8.83611 11.4168 9.25033V14.2503C11.4168 14.6645 11.7526 15.0003 12.1668 15.0003C12.581 15.0003 12.9168 14.6645 12.9168 14.2503V9.25033Z" fill=""/>
                            </svg>
                        </a>
                        <a href="javascript:void(0)" data-id="' . $value->id_temuan . '"  class="btn-editTemuan text-gray-500 hover:text-blue-600 transition duration-200 dark:hover:text-blue-400 dark:text-white/90" title="Edit">
                            <svg class="fill-current" width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M17.0911 3.53206C16.2124 2.65338 14.7878 2.65338 13.9091 3.53206L5.6074 11.8337C5.29899 12.1421 5.08687 12.5335 4.99684 12.9603L4.26177 16.445C4.20943 16.6931 4.286 16.9508 4.46529 17.1301C4.64458 17.3094 4.90232 17.3859 5.15042 17.3336L8.63507 16.5985C9.06184 16.5085 9.45324 16.2964 9.76165 15.988L18.0633 7.68631C18.942 6.80763 18.942 5.38301 18.0633 4.50433L17.0911 3.53206ZM14.9697 4.59272C15.2626 4.29982 15.7375 4.29982 16.0304 4.59272L17.0027 5.56499C17.2956 5.85788 17.2956 6.33276 17.0027 6.62565L16.1043 7.52402L14.0714 5.49109L14.9697 4.59272ZM13.0107 6.55175L6.66806 12.8944C6.56526 12.9972 6.49455 13.1277 6.46454 13.2699L5.96704 15.6283L8.32547 15.1308C8.46772 15.1008 8.59819 15.0301 8.70099 14.9273L15.0436 8.58468L13.0107 6.55175Z" fill=""/></svg>
                        </a>
                    </div>';
            })
            ->filterColumn('temuan', function (Builder $query, string $keyword) {
                $query->where(function (Builder $q) use ($keyword) {
                    foreach (Temuan::SEARCHABLE_COLUMNS as $i => $column) {
                        $method = $i === 0 ? 'where' : 'orWhere';
                        $q->{$method}($column, 'LIKE', "%{$keyword}%");
                    }
                });
            })
            ->rawColumns(['temuan', 'penyebab', 'besaran_kerugian', 'besaran_kerugian2', 'besaran_kerugian3', 'besaran_kerugian4', 'total_rekomendasi', 'log', 'action'])
            ->make(true);
    }

    public function store(Request $request, Kasus $kasus): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id'                    => ['nullable', 'integer', 'exists:kis_temuans,id_temuan'],
            'temuan'                => ['required', 'string'],
            'penyebab'              => ['required', 'string'],
            'id_nilai_kerugian'     => ['nullable', 'integer'],
            'besaran_kerugian'      => ['required_if:id_nilai_kerugian,1', 'nullable', 'numeric', 'min:0'],
            'id_nilai_kerugian2'    => ['nullable', 'integer'],
            'besaran_kerugian2'     => ['required_if:id_nilai_kerugian2,1', 'nullable', 'numeric', 'min:0'],
            'id_nilai_kerugian3'    => ['nullable', 'integer'],
            'besaran_kerugian3'     => ['required_if:id_nilai_kerugian3,1', 'nullable', 'numeric', 'min:0'],
            'id_nilai_kerugian4'    => ['nullable', 'integer'],
            'besaran_kerugian4'     => ['required_if:id_nilai_kerugian4,1', 'nullable', 'numeric', 'min:0'],
        ], [
            'temuan.required'               => 'Temuan wajib diisi',
            'penyebab.required'             => 'Penyebab wajib diisi',
            'besaran_kerugian.required_if'  => 'Besaran kerugian tidak boleh kosong',
            'besaran_kerugian2.required_if' => 'Besaran kerugian tidak boleh kosong',
            'besaran_kerugian3.required_if' => 'Besaran kerugian tidak boleh kosong',
            'besaran_kerugian4.required_if' => 'Besaran kerugian tidak boleh kosong',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'error'  => $validator->errors(),
            ]);
        }

        $validated = $validator->safe()->except('id');
        $validated['id_kasus'] = $kasus->id_kasus;

        for ($i = 1; $i <= 4; $i++) {
            $suffix = $i == 1 ? '' : $i;
            if ($validated['id_nilai_kerugian' . $suffix] == 0) {
                $validated['besaran_kerugian' . $suffix] = 0;
            }
        }
        $pegawai = ((int) session('is_simak') === 1) ? (session('nip_baru') ?? session('id_pegawai')) : session('id_user');
        if ($request->filled('id')) {
            $temuan = Temuan::where('id_kasus', $kasus->id_kasus)
                ->findOrFail($request->integer('id'));
            $validated['edited_by'] = $pegawai;
            $validated['edited_at'] = now();
            $temuan->update($validated);
            $message = 'Data berhasil diupdate';
        } else {
            $validated['created_by'] = $pegawai;
            $validated['created_at'] = now();
            $temuan = Temuan::create($validated);
            $kasus->selesai             = '0';
            $kasus->save();
            $message = 'Data berhasil ditambahkan';
        }

        return response()->json([
            'status'  => (bool) $temuan,
            'message' => $temuan ? $message : 'Gagal menyimpan data',
        ]);
    }

    public function edit($id): JsonResponse
    {
        $temuan = Temuan::with('kasus')->findOrFail($id);
        return response()->json([
            'id'                 => $temuan->id_temuan,
            'id_kasus'           => $temuan->id_kasus,
            'temuan'             => $temuan->temuan,
            'penyebab'           => $temuan->penyebab,
            'id_nilai_kerugian'  => $temuan->id_nilai_kerugian,
            'besaran_kerugian'   => $temuan->besaran_kerugian,
            'id_nilai_kerugian2' => $temuan->id_nilai_kerugian2,
            'besaran_kerugian2'  => $temuan->besaran_kerugian2,
            'id_nilai_kerugian3' => $temuan->id_nilai_kerugian3,
            'besaran_kerugian3'  => $temuan->besaran_kerugian3,
            'id_nilai_kerugian4' => $temuan->id_nilai_kerugian4,
            'besaran_kerugian4'  => $temuan->besaran_kerugian4,
            'nomor_lhp'          => $temuan->kasus->nomor_lhp,
            'tanggal_lhp'        => Carbon::parse($temuan->kasus->tanggal_lhp ?? '-')->translatedFormat('d F Y'),
            'id_jenis_php'       => $temuan->kasus->jenis_php->jenis_php,
            'kode_unor'          => ucwords(strtolower($temuan->kasus->instansi->nama_instansi)),
        ]);
    }

    public function destroy(Temuan $temuan): JsonResponse
    {
        if ($temuan->rekomendasi()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak dapat dihapus karena masih memiliki data rekomendasi.'
            ], 422);
        }
        $temuan->delete();
        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus.'
        ]);
    }
}
