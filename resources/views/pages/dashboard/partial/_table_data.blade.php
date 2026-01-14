
<div class="row">
    <div class="col-md-12">
        <h5 class="px-2">Luas Lahan Tertanam <span class="badge bg-light-secondary m-2 px-2 fs-5">{{ getSumLandArea($commodity_id) }} Ha</span></h5>
    </div>
</div>
@foreach ($areas as $area)

<div class="table-responsive mb-3 px-2">
    <table class="table table-bordered table-sm" style="width: 100%;">
        <thead>
            <tr>
                <th colspan="2">Area</th>
                <th colspan="4"> <span class="badge bg-light-warning">{{ $area->name }}</span> <span class="badge bg-light-warning">{{ $area->region->name }}</span> </th>
            </tr>
            <tr>
                <th style="width:10px">No</th>
                <th>Blok</th>
                <th>Sub Blok</th>
                <th>Luas <span style="text-transform: lowercase">(ha)</span></th>
                <th>Tanggal Tanam</th>
                <th>Tanggal Panen</th>
            </tr>
        </thead>
        <tbody>
            @foreach (getLandArea($area->id,$commodity_id) as $key => $land)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $land->block->name }}</td>
                    <td><a href="{{ route('agrobisnis.detail', Crypt::encrypt($land->id)) }}" class="fw-bold"> <u> {{ $land->sub_blok }} </u></a> </td>
                    <td>{{ $land->land_area }}</td>
                    <td>{{ dateIndo($land->planting_date) }}</td>
                    <td>{{ empty($land->planting_date) ? '-' : dateIndo($land->harvest_date) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="background-color: #f3f2f7">Lahan Tertanam Pada Area Ini</td>
                <th colspan="3" style="background-color: #f3f2f7">{{ getLandArea($area->id,$commodity_id)->sum('land_area') }}</th>
            </tr>
        </tfoot>

    </table>
</div>
@endforeach
