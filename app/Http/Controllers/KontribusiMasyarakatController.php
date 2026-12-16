<?php

namespace App\Http\Controllers;

use App\Models\KontenKontribusiMasyarakat;
use App\Models\KontenKontribusiMasyarakatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;

class KontribusiMasyarakatController extends Controller
{
    public function indexArtikel()
    {
        return view('pages.kontribusi-masyarakat.index');
    }

    public function getDataArtikel(Request $request)
    {
        $status = $request->status;
        $q = KontenKontribusiMasyarakat::where('status', $status)->orderBy('created_at', 'desc')->get();
        return DataTables::of($q)
            ->editColumn('status', function ($query) {
                if ($query->status == 'pending') {
                    return '<span class="badge badge-light-warning">Menunggu Di Verifikasi</span>';
                } else if($query->status == 'approved') {
                    return '<span class="badge badge-light-success">Di Setujui</span>';
                } else if($query->status == 'rejected') {
                    return '<span class="badge badge-light-danger">Di Tolak</span>';
                }else if($query->status == 'publish') {
                    return '<span class="badge badge-light-primary">Di Publikasikan</span>';
                }else if($query->status == 'unpublish') {
                    return '<span class="badge badge-light-danger">Draft</span>';
                }
            })
            ->editColumn('thumbnail', function ($query) {
                return '<img src="' . asset('uploads/kontribusi_masyarakat/thumbnail/' . $query->thumbnail) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            ->editColumn('tanggal_diajukan', function ($query) {
                return dateTimeIndo($query->created_at);
            })
            ->editColumn('created_by', function ($query) {
                return $query->user->name;
            })
            ->editColumn('approved_by', function ($query) {
                return $query->user_approve != null ? $query->user_approve->name : '-';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="javascript:void(0);" onclick="detail(' . $encryptId . ')">
                            <i class="fas fa-eye me-50"></i>
                            <span>Detail</span>
                        </a>';
                if ($query->status == 'pending') {
                    $btn .= '<a class="dropdown-item" href="javascript:void(0);" onclick="approve(' . $encryptId . ')">
                            <i class="fas fa-check me-50"></i>
                            <span>Setujui</span>
                        </a>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="reject(' . $encryptId . ')">
                            <i class="fas fa-times me-50"></i>
                            <span>Tolak</span>
                        </a>';
                } else if ($query->status == 'approved') {
                    $btn .= '<a class="dropdown-item" href="javascript:void(0);" onclick="publish(' . $encryptId . ')">
                            <i class="fas fa-upload me-50"></i>
                            <span>Publikasikan</span>
                        </a>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="unpublish(' . $encryptId . ')">
                            <i class="fas fa-download me-50"></i>
                            <span>Draft</span>
                        </a>';
                } else if ($query->status == 'publish') {
                    $btn .= '<a class="dropdown-item" href="javascript:void(0);" onclick="unpublish(' . $encryptId . ')">
                            <i class="fas fa-download me-50"></i>
                            <span>Draft</span>
                        </a>';
                } else if ($query->status == 'unpublish') {
                    $btn .= '<a class="dropdown-item" href="javascript:void(0);" onclick="publish(' . $encryptId . ')">
                            <i class="fas fa-upload me-50"></i>
                            <span>Publikasikan</span>
                        </a>';
                } else if ($query->status == 'rejected') {
                    $btn .= '<a class="dropdown-item" href="javascript:void(0);" onclick="approve(' . $encryptId . ')">
                            <i class="fas fa-check me-50"></i>
                            <span>Setujui</span>
                        </a>';
                }


                $btn .= '</div></div>';
                return $btn;
            })
            ->rawColumns(['thumbnail', 'aksi', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function detailArtikel($id)
    {
        $id = Crypt::decrypt($id);
        $data = KontenKontribusiMasyarakat::find($id);
        return view('pages.kontribusi-masyarakat._detail', compact('data'));
    }
    public function detailArtikelFe($id)
    {
        $id = Crypt::decrypt($id);
        $data = KontenKontribusiMasyarakat::where('created_by', auth()->id())->findOrFail($id);
        return view('pages.kontribusi-masyarakat._detail_fe', compact('data'));
    }

    public function postStatus(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $data = KontenKontribusiMasyarakat::find($id);
        $data->status = $request->status;
        $data->approved_by = auth()->user()->id;
        if($request->status == 'rejected'){
            $data->catatan_reject = $request->catatan;
        }
        $data->save();
        $riwayat = new KontenKontribusiMasyarakatStatus();
        $riwayat->konten_id = $id;
        $riwayat->status = $request->status;
        $riwayat->user_id = auth()->user()->id;
        $riwayat->save();

        return response()->json(['status' => 'success', 'message' => 'Berhasil mengubah status']);
    }
}
