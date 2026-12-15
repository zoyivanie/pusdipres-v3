<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use App\Models\Acara;
use App\Models\LayananPublikKunjungan;
use App\Models\LayananPublikMekanisme;
use App\Models\PermintaanStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class LayananPublikController extends Controller
{
    public function indexMekanisme()
    {
        $data['data'] = LayananPublikMekanisme::find(1);
        return view('pages.layanan-publik.mekanisme.index', $data);
    }

    public function updateMekanisme(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'content' => 'required'
        ]);

        if ($validateData->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validateData->errors()
            ]);
        }

        $data = LayananPublikMekanisme::find(1);
        $data->content = $request->content;
        $data->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil diupdate'
        ]);
    }

    public function indexKunjungan()
    {
        $data['data'] = LayananPublikMekanisme::find(2);
        return view('pages.layanan-publik.kunjungan.index', $data);
    }

    public function addKunjungan()
    {
        return view('pages.layanan-publik.kunjungan.add');
    }

    public function editKunjungan($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = LayananPublikKunjungan::find($id);
        return view('pages.layanan-publik.kunjungan.edit', $data);
    }

    public function updateKunjungan(Request $request, $id)
    {
        $validateData = Validator::make($request->all(), [
            'nama_institusi' => 'required',
            'tanggal_kunjungan' => 'required',
            'waktu_kunjungan' => 'required',
            'jumlah_pengunjung' => 'required',
            'tujuan_kunjungan' => 'required',
            'dokumen' => 'mimes:pdf|max:2048',
            // 'g-recaptcha-response' => 'required|recaptchav3:register,0.5'

        ], [
            'nama_institusi.required' => 'Nama institusi tidak boleh kosong',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan tidak boleh kosong',
            'waktu_kunjungan.required' => 'Waktu kunjungan tidak boleh kosong',
            'jumlah_pengunjung.required' => 'Jumlah pengunjung tidak boleh kosong',
            'tujuan_kunjungan.required' => 'Tujuan kunjungan tidak boleh kosong',
            'dokumen.required' => 'Surat Permohonan tidak boleh kosong',
            // 'g-recaptcha-response.required' => 'Recaptcha tidak boleh kosong',

        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $new = LayananPublikKunjungan::find($id);
        $new->nama_institusi = $request->nama_institusi;
        $new->tanggal_kunjungan = $request->tanggal_kunjungan;
        $new->waktu_kunjungan = $request->waktu_kunjungan;
        $new->jumlah_pengunjung = $request->jumlah_pengunjung;
        $new->tempat_id = $request->tujuan_kunjungan;


        if ($request->hasFile('dokumen')) {
            // check folder exists
            if (!file_exists('uploads/layanan_publik/kunjungan')) {
                mkdir('uploads/layanan_publik/kunjungan', 0777, true);
            }

            $file = $request->file('dokumen');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move('uploads/layanan_publik/kunjungan', $filename);
            $new->dokumen = 'uploads/layanan_publik/kunjungan/' . $filename;
        }

        $new->save();
        return redirect()->route('layanan-publik.kunjungan.index')->with('success', 'Data berhasil di simpan');
    }

    private function visitList(Request $request)
    {
        $filters = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'tanggal_mulai' => 'nullable|date_format:Y-m-d',
            'tanggal_selesai' => 'nullable|date_format:Y-m-d',
            'kata' => 'nullable|string|max:150',
            'urutan' => 'nullable|in:default,agenda,oldest',
        ]);
        $status = $filters['status'];
        $query = LayananPublikKunjungan::with(['user:id,name', 'tempat:id,nama', 'user_verifikasi:id,name'])
            ->where('status', $status);
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_kunjungan', '>=', $filters['tanggal_mulai']);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_kunjungan', '<=', $filters['tanggal_selesai']);
        }
        if ($request->filled('kata')) {
            $term = trim($filters['kata']);
            $query->where(function ($q) use ($term) {
                if (preg_match('/^KJG-([0-9]+)$/i', $term, $match)) {
                    $q->where('id', (int) $match[1]);
                    return;
                }
                if (ctype_digit($term)) {
                    $q->where('nomor_keputusan', (int) $term);
                    return;
                }
                $like = '%'.$term.'%';
                $q->where('nama_institusi', 'like', $like)
                    ->orWhere('kegiatan', 'like', $like)
                    ->orWhere('tujuan_lainnya', 'like', $like)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like))
                    ->orWhereHas('tempat', fn ($t) => $t->where('nama', 'like', $like));
            });
        }

        if ($request->urutan === 'oldest') {
            return $query->orderBy('created_at')->orderBy('id');
        }
        if ($status !== 'pending' && $request->urutan !== 'agenda') {
            return $query->orderByDesc('nomor_keputusan')->orderByDesc('id');
        }

        $today = now('Asia/Jakarta')->toDateString();
        return $query
            ->orderByRaw('CASE WHEN tanggal_kunjungan >= ? THEN 0 WHEN tanggal_kunjungan IS NULL THEN 2 ELSE 1 END', [$today])
            ->orderByRaw('CASE WHEN tanggal_kunjungan >= ? THEN tanggal_kunjungan END ASC', [$today])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByRaw("CASE WHEN waktu_kunjungan = 'pagi' THEN 0 ELSE 1 END")
            ->orderBy('created_at')->orderBy('id');
    }

    public function getDataKunjungan(Request $request)
    {
        $q = $this->visitList($request);
        $counts = LayananPublikKunjungan::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return DataTables::of($q)
            ->with('counts', $counts)
            ->addColumn('referensi', fn ($row) => $row->referensi())
            ->addColumn('petugas', fn ($row) => $row->user_verifikasi?->name ?? '-')
            ->addColumn('keputusan', fn ($row) => $row->waktuKeputusan())
            ->editColumn('status', function ($query) {
                if ($query->status === 'pending') {
                    return '<span class="badge badge-light-warning">Menunggu Verifikasi</span>';
                }
                if ($query->status === 'approved') {
                    return '<span class="badge badge-light-success">Disetujui</span>';
                }
                return '<span class="badge badge-light-danger">Ditolak</span>';
            })
            ->editColumn('tanggal_kunjungan', function ($query) {
                return dateIndo($query->tanggal_kunjungan);
            })
            ->editColumn('user_id', function ($query) {
                return $query->user != null ? $query->user->name : $query->nama_institusi;
            })
            ->editColumn('tempat_id', function ($query) {
                return $query->tempat ? $query->tempat->nama : '-';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '<div class="dropdown">
                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="javascript:;" onclick="detailKunjungan(' . $encryptId . ')">
                                <i class="fas fa-eye me-50"></i> Detail
                            </a>';

                // Logika tombol berdasarkan status saat ini
                if ($query->status == 'pending') {
                    $btn .= '<a class="dropdown-item" href="javascript:;" onclick="approveKunjungan(' . $encryptId . ')">
                            <i class="fas fa-check me-50 text-success"></i> Setujui
                        </a>
                        <a class="dropdown-item" href="javascript:;" onclick="rejectKunjungan(' . $encryptId . ')">
                            <i class="fas fa-times me-50 text-danger"></i> Tolak
                        </a>';
                }

                $btn .= '<a class="dropdown-item" href="' . route('layanan-publik.kunjungan.edit', $encryptId) . '">
                        <i class="fas fa-pencil-alt me-50"></i> Edit
                    </a>
                    <a class="dropdown-item text-danger" href="javascript:;" onclick="deleteKunjungan(' . $encryptId . ')">
                        <i class="fas fa-trash me-50"></i> Hapus
                    </a>
                </div></div>';
                return $btn;
            })
            ->rawColumns(['aksi', 'status'])
            ->only(['referensi', 'nomor_keputusan', 'nama_institusi', 'user_id', 'tanggal_kunjungan',
                'waktu_kunjungan', 'jumlah_pengunjung', 'tempat_id', 'kegiatan', 'tujuan_lainnya', 'status',
                'aksi', 'keputusan', 'petugas'])
            ->make(true);
    }

    public function dataKunjungan()
    {
        // Bagian Eloquent Query tetap sama
        $q = LayananPublikKunjungan::where('user_id', auth()->user()->id)
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_kunjungan', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        return DataTables::of($q)
            // Kolom 'status' dikonversi ke Tailwind Badges
            ->editColumn('status', function ($query) {
                $baseClass = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium';
                if ($query->status == 'pending') {
                    // Tailwind: bg-yellow-100 & text-yellow-800
                    return '<span class="' . $baseClass . ' bg-yellow-100 text-yellow-800">Menunggu Di Verifikasi</span>';
                } else if ($query->status == 'approved') {
                    // Tailwind: bg-green-100 & text-green-800
                    return '<span class="' . $baseClass . ' bg-green-100 text-green-800">Di Setujui</span>';
                } else if ($query->status == 'rejected') {
                    // Tailwind: bg-red-100 & text-red-800
                    return '<span class="' . $baseClass . ' bg-red-100 text-red-800">Di Tolak</span>';
                }
                return ''; // Default
            })
            ->editColumn('nama_instansi', function ($query) {
                return $query->nama_institusi;
            })
            // Kolom 'tanggal_kunjungan', 'user_id', 'tempat_id' tetap sama
            ->editColumn('tanggal_kunjungan', function ($query) {
                return dateIndo($query->tanggal_kunjungan);
            })
            ->editColumn('nama', function ($query) {
                return $query->user->name;
            })
            ->editColumn('tujuan_kunjungan', function ($query) {
                return $query->tempat->nama;
            })

            ->editColumn('kegiatan_kunjungan', function ($query) {
                return $query->kegiatan == "" ? $query->tujuan_lainnya : $query->kegiatan;
            })

            // Kolom 'dokumen' dikonversi ke Tailwind Button
            ->editColumn('dokumen', function ($query) {
                // Tailwind: Button Outline (Contoh: border-blue-500, text-blue-500)
                return '<a href="' . asset($query->dokumen) . '" target="_blank" class="px-3 py-1 text-sm font-medium border border-gray-500 text-black rounded-md hover:bg-gray-300 hover:text-white transition duration-150">
                <i class="bi-download mr-1"></i> Download
            </a>';
            })

            // Kolom 'aksi' dikonversi ke Tailwind Button
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                // Tailwind: Primary Button (bg-blue-600)
                $btn = '<button type="button" class="flex items-center text-sm px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md border border-gray-300" onclick="detailKunjungan(' . $encryptId . ')">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <span>Detail</span>
            </button>';
                return $btn;
            })

            // Bagian DataTables lainnya tetap sama
            ->rawColumns(['aksi', 'status', 'dokumen'])
            ->addIndexColumn()
            ->make(true);
    }
    public function dataKunjunganCalendar()
    {
        $kunjungan = LayananPublikKunjungan::with('tempat')->where('status', 'approved')->get();
        $data = [];
        $i = 0;
        foreach ($kunjungan as $key => $value) {
            $data[$i]['title'] = $value->nama_institusi;
            $data[$i]['start'] = $value->tanggal_kunjungan;
            $data[$i]['end'] = $value->tanggal_kunjungan;
            $data[$i]['allDay'] = true;
            // $data[$i]['waktu_kunjungan'] = $value->waktu_kunjungan == 'pagi' ? '08:00 - 12:00' : '14:00 - 16:00';
            $data[$i]['extendedProps']['waktu_kunjungan'] = $value->waktu_kunjungan == 'pagi' ? '08:00 - 12:00' : '14:00 - 16:00';
            $i++;
        }

        $event = Acara::where('is_active', 1)->get();
        foreach ($event as $key => $value) {
            $data[$i]['title'] = $value->judul;
            $data[$i]['start'] = $value->tanggal_acara;
            $data[$i]['end'] = $value->tanggal_acara;
            $data[$i]['allDay'] = true;
            $data[$i]['extendedProps']['waktu_kunjungan'] = '';
            $i++;
        }

        return response()->json($data);
    }

    public function detailKunjungan($id)
    {
        $data['data'] = LayananPublikKunjungan::find(Crypt::decrypt($id));
        return view('pages.layanan-publik.kunjungan.detail', $data);
    }

    public function deleteKunjungan(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $data = LayananPublikKunjungan::find($id);
        $data->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function exportKunjungan(Request $request)
    {
        $data = $this->visitList($request)->get();
        if ($data->isEmpty()) {
            return back()->with('error', 'Tidak ada kunjungan yang sesuai dengan filter.');
        }
        return Excel::download(new KunjunganExport(['data' => $data]),
            'Kunjungan-'.$request->status.'-'.date('Y-m-d').'.xlsx');
    }

    public function postStatus(Request $request)
    {
        $input = $request->validate([
            'id' => 'required|string',
            'status' => 'required|in:approved,rejected',
            'catatan' => 'nullable|required_if:status,rejected|string',
        ]);
        $id = Crypt::decrypt($input['id']);
        $status = $input['status'];

        // Serialise allocation per status. Deleting a visit must not recycle its number.
        $number = DB::transaction(function () use ($id, $status, $input) {
            $visit = LayananPublikKunjungan::lockForUpdate()->findOrFail($id);
            if ($visit->status !== 'pending') {
                return null;
            }
            $counter = DB::table('kunjungan_counters')->where('status', $status);
            $current = $counter->lockForUpdate()->value('nomor');
            if ($current === null) {
                throw new \RuntimeException('Penghitung kunjungan belum tersedia.');
            }
            $number = (int) $current + 1;
            $counter->update(['nomor' => $number]);
            $visit->status = $status;
            $visit->catatan_penolakan = $status === 'rejected' ? $input['catatan'] : null;
            $visit->approved_by = auth()->id();
            $visit->nomor_keputusan = $number;
            $visit->diputuskan_pada = now('Asia/Jakarta');
            $visit->saveOrFail();
            return $number;
        }, 3);

        if ($number === null) {
            return response()->json(['message' => 'Pengajuan ini sudah diproses. Daftar telah diperbarui.'], 409);
        }
        $label = $status === 'approved' ? 'persetujuan' : 'penolakan';
        return response()->json(['status' => 'success', 'message' => "Nomor {$label} {$number} berhasil dicatat."]);
    }

    public function detailKunjunganFE($id)
    {
        $id = Crypt::decrypt($id);
        $data = LayananPublikKunjungan::where('user_id', auth()->id())->findOrFail($id);
        return view('pages.layanan-publik.kunjungan.detail-fe', compact('data'));
    }

    public function dataPermintaanStudi()
    {
        $q = PermintaanStudi::with('user')
            ->where('user_id', auth()->user()->id)
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc');

        return DataTables::of($q)
            ->addIndexColumn()
            ->editColumn('status', function ($query) {
                $baseClass = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium';
                if ($query->status == 'pending') {
                    return '<span class="' . $baseClass . ' bg-yellow-100 text-yellow-800">Menunggu Di Verifikasi</span>';
                } else if ($query->status == 'approved') {
                    return '<span class="' . $baseClass . ' bg-green-100 text-green-800">Di Setujui</span>';
                } else if ($query->status == 'rejected') {
                    return '<span class="' . $baseClass . ' bg-red-100 text-red-800">Di Tolak</span>';
                }
                return '-';
            })
            // Gunakan nama kolom asli di database agar pencarian berfungsi
            ->addColumn('nama_pemohon', function ($query) {
                return $query->user ? $query->user->name : '-';
            })
            ->addColumn('permintaan_studi', function ($query) {
                // Sesuaikan keperluan_studi dengan nama kolom asli di tabel permintaan_studi
                return $query->keperluan_studi ?? '-';
            })
            // Beritahu DataTables cara mencari kolom 'nama_pemohon' (lewat relasi user)
            ->filterColumn('nama_pemohon', function ($query, $keyword) {
                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            // Beritahu DataTables cara mencari kolom 'permintaan_studi' (pakai kolom keperluan_studi)
            ->filterColumn('permintaan_studi', function ($query, $keyword) {
                $query->where('keperluan_studi', 'like', "%{$keyword}%");
            })
            ->rawColumns(['status'])
            ->make(true);
    }
}
