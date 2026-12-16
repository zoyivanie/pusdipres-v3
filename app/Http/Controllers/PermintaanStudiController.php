<?php

namespace App\Http\Controllers;

use App\Models\PermintaanStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class PermintaanStudiController extends Controller
{
    // /**
    //  * Display a listing of the resource.
    //  *
    //  * @return \Illuminate\Http\Response
    //  */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $data = PermintaanStudi::with('user')
                ->select('permintaan_studi.*')
                ->orderBy('created_at', 'desc')
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user.name', function ($row) {

                    return $row->user ? $row->user->name : 'User Tidak Ditemukan';
                })
                ->addColumn('user.email', function ($row) {

                    return $row->user ? $row->user->email : 'User Tidak Ditemukan';
                })
                ->addColumn('user.no_wa', function ($row) {

                    return $row->user ? $row->user->no_wa : 'User Tidak Ditemukan';
                })
                ->addColumn('status', function ($row) {
                    if ($row->status == 'pending') {
                        return '<span class="badge badge-light-warning">Menunggu</span>';
                    } else if ($row->status == 'approved') {
                        return '<span class="badge badge-light-success">Disetujui</span>';
                    } else {
                        return '<span class="badge badge-light-danger">Ditolak</span>';
                    }
                })
                ->addColumn('aksi', function ($row) {

                    $id = $row->id;
                    $editUrl = route('layanan-publik.permintaan-studi.edit', $id);


                    $btn = '<div class="dropdown">
                            <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">';

                    // Menu Edit
                    $btn .= '<a class="dropdown-item" href="' . $editUrl . '">
                            <i class="fas fa-pencil-alt me-1"></i>
                            <span>Edit</span>
                        </a>';

                    // Menu Hapus
                    $btn .= '<a class="dropdown-item" href="javascript:;" onclick="destroyPermintaanStudi(' . $id . ')">
                            <i class="fas fa-trash me-1"></i>
                            <span>Hapus</span>
                        </a>';

                    if ($row->status == 'pending') {
                        $btn .= '<div class="dropdown-divider"></div>';
                        $btn .= '<a class="dropdown-item text-success" href="javascript:;" onclick="approveStudi(' . $id . ')">
                    <i class="fas fa-check me-1"></i> Setujui
                 </a>';
                        $btn .= '<a class="dropdown-item text-danger" href="javascript:;" onclick="rejectStudi(' . $id . ')">
                    <i class="fas fa-times me-1"></i> Tolak
                 </a>';
                    }
                    // Penutup Dropdown
                    $btn .= '</div></div>';

                    return $btn;
                })
                ->rawColumns(['aksi', 'status'])
                ->addIndexColumn()
                ->make(true);
        }


        return view('pages.layanan-publik.permintaan-studi.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['users'] = User::all();
        return view('pages.layanan-publik.permintaan-studi.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'keperluan_studi' => 'required|string|max:255',
        ]);
        PermintaanStudi::create($validated);
        return redirect()->route('layanan-publik.permintaan-studi.index')
            ->with('success', 'Permintaan studi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PermintaanStudi  $permintaanStudi
     * @return \Illuminate\Http\Response
     */
    public function show(PermintaanStudi $permintaanStudi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PermintaanStudi  $permintaanStudi
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['permintaanStudi'] = PermintaanStudi::findOrFail($id);
        $data['users'] = User::all();
        return view('pages.layanan-publik.permintaan-studi.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PermintaanStudi  $permintaanStudi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $permintaanStudi = PermintaanStudi::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'keperluan_studi' => 'required|string|max:255',
        ]);
        $permintaanStudi->update($validated);
        return redirect()->route('layanan-publik.permintaan-studi.index')
            ->with('success', 'Permintaan studi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PermintaanStudi  $permintaanStudi
     * @return \Illuminate\Http\Response
     */
    public function destroy(PermintaanStudi $permintaanStudi)
    {
        $permintaanStudi->delete();
        return redirect()->route('layanan-publik.permintaan-studi.index')
            ->with('success', 'Permintaan studi berhasil dihapus.');
    }

    public function updateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|min:1',
            'status' => 'required|in:approved,rejected',
            'catatan' => 'nullable|required_if:status,rejected|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data = PermintaanStudi::findOrFail($request->id);
            $data->status = $request->status;

            if ($request->status == 'rejected') {
                $data->catatan_penolakan = $request->catatan;
            } else {
                $data->catatan_penolakan = null;
            }

            $data->approved_by = $request->user()->id;
            $data->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Status permintaan berhasil diperbarui'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permintaan studi tidak ditemukan. Muat ulang daftar permintaan.',
            ], 404);
        } catch (\Exception $e) {
            // Keep database details in the server log, never in the public response.
            report($e);

            return response()->json([
                'status' => 'error',
                'message' => 'Status belum tersimpan. Periksa log server pada waktu percobaan ini (STUDI_STATUS_SAVE_FAILED).',
                'code' => 'STUDI_STATUS_SAVE_FAILED',
            ], 500);
        }
    }
}
