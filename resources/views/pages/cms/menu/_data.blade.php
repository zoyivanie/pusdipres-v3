@php
    $no = 1;
@endphp
@foreach ($menu as $key => $item)
    @php
        $nos = 1;
        $nosubmenu = $no . '.' . $nos;
    @endphp
    <tr>
        <td>{{ $key + 1 }}</td>
        <td>{{ $item->nama_menu }}</td>
        <td>
            @if ($item->is_active == 1)
                <span class="badge badge-light-success">Aktif</span>
            @else
                <span class="badge badge-light-danger">Tidak Aktif</span>
            @endif



        </td>
        <td class="text-center">
            @if ($item->sort > 1)
                <button class="btn btn-success" onclick="sortMenu({{ $item->id }}, 'up')">
                    <i class="fas fa-arrow-up"></i>
                </button>
            @endif


            @if ($item->sort != $menu->whereNull('parent_id')->max('sort'))
                <button class="btn btn-danger" onclick="sortMenu({{ $item->id }}, 'down')">
                    <i class="fas fa-arrow-down"></i>
                </button>
            @endif
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-warning" onclick="edit(this)" id="{{ $item->id }}">
                <i class="fas fa-edit"></i>
            </button>

        </td>
    </tr>
    @foreach ($item->submenu as $submenu)
        @php
            $nosubmenu = $no . '.' . $nos;
        @endphp
        <tr>
            <td>&nbsp;&nbsp;{{ $nosubmenu }}</td>
            <td>{{ $submenu->nama_menu }}</td>
            <td>
                @if ($submenu->is_active == 1)
                    <span class="badge badge-light-success">Aktif</span>
                @else
                    <span class="badge badge-light-danger">Tidak Aktif</span>
                @endif
            </td>
            <td class="text-center">
                @if ($submenu->sort > 1)
                    <button class="btn btn-sm btn-success" onclick="sortMenuSub({{ $submenu->id }}, 'up')">
                        <i class="fas fa-sort-amount-up"></i>
                    </button>
                @endif
                @if ($submenu->sort != $item->submenu->max('sort'))
                    <button class="btn btn-sm btn-danger" onclick="sortMenuSub({{ $submenu->id }}, 'down')">
                        <i class="fas fa-sort-amount-down"></i>
                    </button>
                @endif
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-warning" onclick="edit(this)" id="{{ $submenu->id }}">
                    <i class="fas fa-edit"></i>
                </button>
            </td>
        </tr>
        @php
            $nos++;
        @endphp
    @endforeach
    @php
        $no++;
    @endphp
@endforeach
