<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel17">Mapping Permission</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="alert alert-secondary" role="alert">
                <h4 class="alert-heading">Info</h4>
                <div class="alert-body">
                    <small>Mapping permission adalah fitur untuk memetakan detail dari permission Route atau Aksi akan
                        menginduk ke Menu yang Mana, Berguna untuk memudahkan ketika akan mengatur hak akses</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table" id="tableMappingPermission">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Nama</th>
                            <th>Route</th>
                            <th>Jenis</th>
                            <th>Milik Menu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permission as $item)
                           
                           
                            <tr>
                                <td>
                                    
                                    <div class="form-check form-check-secondary">
                                        <input type="checkbox" {{ havePermission($menu->id,$item->id) > 0 ? 'checked' : '' }} value="{{ $item->id }}" data-menu_id="{{ $menu->id }}" onclick="updatePermissionMapping(this)" class="form-check-input" id="colorCheck2">
                                    </div>
                                </td>
                                <td>{{ empty($item->alias) ? $item->name : $item->alias }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->type == 'actions' ? 'Aksi' : 'Route' }}</td>
                                <td>
                                    @if (count($item->menuPermission) == 0)
                                        <span class="badge badge-light-danger">Belum Di Tentukan</span>
                                    @else
                                        @foreach ($item->menuPermission as $menuPermission)
                                       
                                            <span
                                                class="badge badge-light-success">{{ $menuPermission->menu->name }}</span>
                                        @endforeach
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
    </div>
</div>
