<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Block;
use App\Models\Commodity;
use App\Models\Field;
use App\Models\KontenKontribusiMasyarakat;
use App\Models\Land;
use App\Models\LayananPublikKunjungan;
use App\Models\Struktur;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class DashboardController extends Controller
{
    public function index()
    {
        $data['total_pengguna_umum'] = User::whereHas('modelRole', function (Builder $q) {
            $q->whereHas('role', function (Builder $qq) {
                $qq->where('name', 'Umum');
            });
        })->count();
    
        $data['total_pengguna_umum_active'] = User::whereHas('modelRole', function (Builder $q) {
            $q->whereHas('role', function (Builder $qq) {
                $qq->where('name', 'Umum');
            });
        })->where('is_active', 1)->count();
    
        $data['total_pengguna_umum_inactive'] = User::whereHas('modelRole', function (Builder $q) {
            $q->whereHas('role', function (Builder $qq) {
                $qq->where('name', 'Umum');
            });
        })->where('is_active', 0)->count();
    
        $data['artikel_kontribusi_masyarakat_pending'] = KontenKontribusiMasyarakat::where('status', 'pending')->count();
        $data['artikel_kontribusi_masyarakat_approved'] = KontenKontribusiMasyarakat::where('status', 'approved')->count();
    
        $data['total_permohonan_kunjungan'] = LayananPublikKunjungan::count();
        $data['total_permohonan_kunjungan_pending'] = LayananPublikKunjungan::where('status', 'pending')->count();
        $data['total_permohonan_kunjungan_approved'] = LayananPublikKunjungan::where('status', 'approved')->count();
    

        return view('pages.dashboard.index', compact('data'));
    }

    public function getData(Request $request)
    {
        // $land = Land::select('areas_id')->where('commodities_id',$request->commodityId)->whereNull('is_archive')->groupBy('areas_id')->get();
        // $areas_id = [];
        // foreach ($land as $l) {
        //     $areas_id[] = $l->areas_id;
        // }

        // $area = Area::whereIn('id',$areas_id)->get();


        $areas = Area::whereHas('land', function ($q) use ($request) {
            $q->where('commodities_id', $request->commodityId);
        })->get();

        $data['areas'] = $areas;
        $data['commodity_id'] = $request->commodityId;
        $data['html_table'] = view('pages.dashboard.partial._table_data', $data)->render();

        return response()->json($data);
    }

    public function indexPublic()
    {
        return view('pages.public.index');
    }

    public function indexPublicDashboard($id)
    {
        $data['commodity'] = Commodity::findOrFail(Crypt::decrypt($id));
        return view('pages.dashboard.index_public_dashboard', $data);
    }

    public function getDataPublic(Request $request)
    {
        $areas = Area::whereHas('land', function ($q) use ($request) {
            $q->where('commodities_id', $request->id);
        })->get();

        $data['areas'] = $areas;
        $data['commodity_id'] = $request->id;
        $data['html_table'] = view('pages.dashboard.partial._table_data_public', $data)->render();

        return response()->json($data);
    }

    public function detailLahan($id)
    {
        $land = Land::find(Crypt::decrypt($id));

        $comodity = $land->commodity;
        $detailTanggal = $this->getDetailTanggal($comodity, $land->planting_date);
        $data['detail_tanggal'] = $detailTanggal;
        $data['comodity'] = $comodity;

       

        if ($land->planting_date != null) {
            $detailTanggal = $this->getDetailTanggalEdit($land);
            $dataDetail['detail_tanggal'] = $detailTanggal;
            $dataDetail['comodity'] = $land->commodity;
            $dataDetail['land'] = $land;
            $plan =  view('pages.agrobisnis.partial._table_tanggal_detail', $dataDetail)->render();
        } else {
            $plan = '';
        }
       

        return view('pages.dashboard.detail', compact('land', 'plan'));
    }

    private function getDetailTanggal($comodity, $planting_date)
    {
        $data = [];
        $data['planting_date'] = $planting_date;
        $data['harvest_date'] = date('Y-m-d', strtotime($planting_date . ' + ' . $comodity->harvest . ' days'));
        $data['fertilizer_schedule']['basic'] = $planting_date;
        $data['fertilizer_schedule']['up'] = date('Y-m-d', strtotime($planting_date . '+30 days'));

        $treatment_amount = $comodity->treatment_amount;
        $treatment_start = date('Y-m-d', strtotime($planting_date . ' + ' . $comodity->treatment_start_after . ' days'));

        for ($i = 0; $i < $treatment_amount; $i++) {
            $data['treatment'][$i]['no'] =  $i + 1;
            $data['treatment'][$i]['date'] = $treatment_start;
            $treatment_start = date('Y-m-d', strtotime($treatment_start . ' + ' . $comodity->treatment_interval . ' days'));
        }

        return $data;
    }

    private function getDetailTanggalEdit($dataLand)
    {
        $data = [];
        $data['planting_date'] = $dataLand->planting_date;
        $data['harvest_date'] = date('Y-m-d', strtotime($dataLand->planting_date . ' + ' . $dataLand->commodity->harvest . ' days'));
        $data['fertilizer_schedule']['basic'] = $dataLand->planting_date;
        $data['fertilizer_schedule']['basic_finsished'] = $dataLand->fertilizer_basic_finish;
        $data['fertilizer_schedule']['up'] = date('Y-m-d', strtotime($dataLand->planting_date . '+30 days'));
        $data['fertilizer_schedule']['up_finished'] = $dataLand->fertilizer_up_finish;

        $treatment_amount = count($dataLand->drugSchedule);
        for ($i = 0; $i < $treatment_amount; $i++) {
            $data['treatment'][$i]['no'] =  $i + 1;
            $data['treatment'][$i]['id'] = $dataLand->drugSchedule[$i]->id;
            $data['treatment'][$i]['date'] = $dataLand->drugSchedule[$i]->date;
            $data['treatment'][$i]['is_finished'] = $dataLand->drugSchedule[$i]->is_finished;
        }

        return $data;
    }

    public function indexMobileApps(){
        return view('pages.dashboard.index_mobile_apps');
    }
}
