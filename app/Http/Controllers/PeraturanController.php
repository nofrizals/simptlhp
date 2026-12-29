<?php

namespace App\Http\Controllers;

use App\Models\Peraturan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PeraturanController extends Controller
{
    public function index()
    {
        return view('peraturan');
    }

    public function ajaxPeraturan()
    {
        $data = Peraturan::orderByDesc('id_peraturan');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('judul', function ($value) {
                return '<span class="dark:text-white/90">' . $value->judul ?? '-' . '</span>';
            })
            ->addColumn('keterangan', function ($value) {
                return '<span class="dark:text-white/90">' . $value->keterangan ?? '-' . '</span>';
            })
            ->addColumn('file', function ($value) {
                return '<span class="dark:text-white/90">' . $value->file ?? '-' . '</span>';
            })
            ->addColumn('status', function ($value): string {
                $createdBy = isset($value->createdByRoot->nama_pegawai) ? ucwords($value->createdByRoot->nama_pegawai) : (isset($value->createdBy->nama_pegawai) ? ucwords($value->createdBy->nama_pegawai) : '-');
                $editedBy = isset($value->editedByRoot->nama_pegawai) ? ucwords($value->editedByRoot->nama_pegawai) : (isset($value->editedBy->nama_pegawai) ? ucwords($value->editedBy->nama_pegawai) : '-');
                if ($value->edited_by) {
                    return '<span class="dark:text-white/90">Diedit oleh <strong>' . e($editedBy ?? 'Admin Infokom') . '</strong><br>'
                        . optional(Carbon::parse($value->edited_at ?? '-'))->translatedFormat('d F Y') . '</span>';
                } else {
                    return '<span class="dark:text-white/90">Ditambah oleh <strong>' . e($createdBy ?? 'Admin Infokom') . '</strong><br>'
                        . optional(Carbon::parse($value->created_at ?? '-'))->translatedFormat('d F Y') . '</span>';
                }
            })
            ->addColumn('action', function ($value): string {
                return '
                    <div class="flex items-center justify-center gap-3 px-4 py-2">
                        <a href="javascript:void(0)" data-id="' . $value->id_peraturan . '" title="Hapus" class="btn-deletePeraturan text-gray-500 hover:text-red-500 transition duration-200 dark:hover:text-red-400 dark:text-white/90">
                            <svg class="fill-current" width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.04142 4.29199C7.04142 3.04935 8.04878 2.04199 9.29142 2.04199H11.7081C12.9507 2.04199 13.9581 3.04935 13.9581 4.29199V4.54199H16.1252H17.166C17.5802 4.54199 17.916 4.87778 17.916 5.29199C17.916 5.70621 17.5802 6.04199 17.166 6.04199H16.8752V8.74687V13.7469V16.7087C16.8752 17.9513 15.8678 18.9587 14.6252 18.9587H6.37516C5.13252 18.9587 4.12516 17.9513 4.12516 16.7087V13.7469V8.74687V6.04199H3.8335C3.41928 6.04199 3.0835 5.70621 3.0835 5.29199C3.0835 4.87778 3.41928 4.54199 3.8335 4.54199H4.87516H7.04142V4.29199ZM15.3752 13.7469V8.74687V6.04199H13.9581H13.2081H7.79142H7.04142H5.62516V8.74687V13.7469V16.7087C5.62516 17.1229 5.96095 17.4587 6.37516 17.4587H14.6252C15.0394 17.4587 15.3752 17.1229 15.3752 16.7087V13.7469ZM8.54142 4.54199H12.4581V4.29199C12.4581 3.87778 12.1223 3.54199 11.7081 3.54199H9.29142C8.87721 3.54199 8.54142 3.87778 8.54142 4.29199V4.54199ZM8.8335 8.50033C9.24771 8.50033 9.5835 8.83611 9.5835 9.25033V14.2503C9.5835 14.6645 9.24771 15.0003 8.8335 15.0003C8.41928 15.0003 8.0835 14.6645 8.0835 14.2503V9.25033C8.0835 8.83611 8.41928 8.50033 8.8335 8.50033ZM12.9168 9.25033C12.9168 8.83611 12.581 8.50033 12.1668 8.50033C11.7526 8.50033 11.4168 8.83611 11.4168 9.25033V14.2503C11.4168 14.6645 11.7526 15.0003 12.1668 15.0003C12.581 15.0003 12.9168 14.6645 12.9168 14.2503V9.25033Z" fill=""/>
                            </svg>
                        </a>
                        <a href="javascript:void(0)" data-id="' . e($value->id_peraturan) . '" data-judul="' . e($value->judul) . '" data-keterangan="' . e($value->keterangan) . '" data-file="' . e($value->file) . '" class="btn-editPeraturan text-gray-500 hover:text-blue-600 transition duration-200 dark:hover:text-blue-400 dark:text-white/90" title="Edit">
                            <svg class="fill-current" width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M17.0911 3.53206C16.2124 2.65338 14.7878 2.65338 13.9091 3.53206L5.6074 11.8337C5.29899 12.1421 5.08687 12.5335 4.99684 12.9603L4.26177 16.445C4.20943 16.6931 4.286 16.9508 4.46529 17.1301C4.64458 17.3094 4.90232 17.3859 5.15042 17.3336L8.63507 16.5985C9.06184 16.5085 9.45324 16.2964 9.76165 15.988L18.0633 7.68631C18.942 6.80763 18.942 5.38301 18.0633 4.50433L17.0911 3.53206ZM14.9697 4.59272C15.2626 4.29982 15.7375 4.29982 16.0304 4.59272L17.0027 5.56499C17.2956 5.85788 17.2956 6.33276 17.0027 6.62565L16.1043 7.52402L14.0714 5.49109L14.9697 4.59272ZM13.0107 6.55175L6.66806 12.8944C6.56526 12.9972 6.49455 13.1277 6.46454 13.2699L5.96704 15.6283L8.32547 15.1308C8.46772 15.1008 8.59819 15.0301 8.70099 14.9273L15.0436 8.58468L13.0107 6.55175Z" fill=""/></svg>
                        </a>
                    </div>';
            })
            ->rawColumns(['judul', 'keterangan', 'file', 'status', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $fileRule = $request->id
            ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
            : 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        $validator = Validator::make($request->all(), [
            'judul'      => 'required',
            'keterangan' => 'required',
            'file'       => $fileRule,
        ], [
            'judul.required'        => 'Masukkan judul',
            'keterangan.required'   => 'Masukkan keterangan',
            'file.required'         => 'File tidak boleh kosong',
            'file.file'             => 'File yang diupload tidak valid',
            'file.mimes'            => 'Format file harus jpg, jpeg, png atau pdf',
            'file.max'              => 'File yang diupload maksimal 2MB',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'error'  => $validator->errors(),
            ], 422);
        }
        $validated = $validator->validated();

        $data = [
            'judul'      => $validated['judul'],
            'keterangan' => $validated['keterangan'],
        ];
        $pegawai = ((int) session('is_simak') === 1) ? (session('nip_baru') ?? session('id_pegawai')) : session('id_user');
        if ($request->id) {
            $peraturan = Peraturan::find($request->id);
            if (!$peraturan) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }
            $oldFile = $peraturan->file;
            $newFile = null;

            DB::beginTransaction();
            try {
                if ($request->hasFile('file')) {
                    $newFile = $request->file('file')->store(
                        'peraturan',
                        'public'
                    );
                    if (!$newFile) {
                        throw new \Exception('Gagal menyimpan file baru.');
                    }
                    $data['file'] = $newFile;
                }
                $data['edited_by'] = $pegawai;
                $data['edited_at'] = now();
                $peraturan->update($data);
                DB::commit();

                if ($newFile && $oldFile) {
                    if (Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                }
                return response()->json([
                    'status'  => true,
                    'message' => 'Data berhasil diupdate',
                ]);
            } catch (\Throwable $e) {
                DB::rollBack();
                if ($newFile && Storage::disk('public')->exists($newFile)) {
                    Storage::disk('public')->delete($newFile);
                }
                return response()->json([
                    'status'  => false,
                    'message' => 'Gagal mengupdate data.',
                    'error'   => $e->getMessage(),
                ], 500);
            }
        }

        DB::beginTransaction();
        $newFile = null;
        try {
            $newFile = $request->file('file')->store(
                'peraturan',
                'public'
            );
            if (!$newFile) {
                throw new \Exception('Gagal menyimpan file.');
            }
            $data['file'] = $newFile;
            $data['created_by'] = $pegawai;
            $data['created_at'] = now();
            Peraturan::create($data);
            DB::commit();
            return response()->json([
                'status'  => true,
                'message' => 'Data berhasil ditambahkan',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($newFile && Storage::disk('public')->exists($newFile)) {
                Storage::disk('public')->delete($newFile);
            }
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menambahkan data.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $peraturan = Peraturan::find($id);
        if (!$peraturan) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }
        $file = $peraturan->file;
        DB::beginTransaction();
        try {
            $peraturan->delete();
            DB::commit();
            if ($file && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
            return response()->json([
                'status'  => true,
                'message' => 'Data berhasil dihapus',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menghapus data.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
