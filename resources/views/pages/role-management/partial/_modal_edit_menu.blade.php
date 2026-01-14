<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel18">Edit Menu</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="alert-body
                    d-flex align-items-center">
                    {!! getSvgBold('icon-alert-circle') !!}
                    <span>
                        @foreach ($errors->all() as $error)
                            {{ $error }} <br>
                        @endforeach
                    </span>
                </div>
            </div>
        @endif

        <form action="{{ route('role-management.list-menu.update-menu', $menu->id) }}" method="POST" id="editForm">
            @csrf
            <div class="modal-body">
                @can('Inputan Developer')
                    <div class="alert alert-info">
                        <div class="alert-body
                    d-flex align-items-center">
                            <span>
                                <strong> Info!</strong> <br>
                                <span> Sebelum mengedit menu, pastikan menu telah terdaftar di web.php nya</span>
                            </span>
                        </div>
                    </div>
                @endcan
                <div class="mb-1">
                    <input type="hidden" name="h_jenis_menu" id="h_jenis_menu" value="{{ $menu->type }}">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" value="{{ old('name') ? old('name') : $menu->name }}"
                        name="name" placeholder="Nama" />
                </div>
                @can('Inputan Developer')
                    <div class="mb-1">
                        <label class="form-label">Jenis Menu</label>
                        <select name="jenis_menu" class="form-select" id="jenis_menu_edit">
                            <option value="">Pilih Jenis Menu</option>
                            <option value="single-menu" {{ $menu->type == 'single' ? 'selected' : '' }}>Single Menu</option>
                            <option value="menu-utama" {{ $menu->type == 'parent' ? 'selected' : '' }}>Menu Utama</option>
                            <option value="menu-sub" {{ $menu->type == '' ? 'selected' : '' }}>Menu Sub</option>
                        </select>
                    </div>
                    <div class="mb-1 route_name_box_edit">
                        <label class="form-label">Route</label>
                        <input type="text" class="form-control"
                            value="{{ old('route_name') ? old('route_name') : $menu->route_name }}" name="route_name"
                            placeholder="Route" />
                    </div>
                    <div class="mb-1 url_box_edit">
                        <label class="form-label">Url</label>
                        <input type="text" class="form-control" value="{{ old('url') ? old('url') : $menu->url }}"
                            name="url" placeholder="Url" />
                    </div>
                    <div class="mb-1 parent_menu_box_edit">
                        <label class="form-label">Parent Menu {{ $menu->id }}</label>
                        <select name="parent_id" id="parent_menu" class="form-select">
                            <option value="">Pilih Parent Menu</option>
                            @foreach ($menus as $m)
                                <option value="{{ $m->id }}" {{ $m->id == $menu->parent_id ? 'selected' : '' }}>
                                    {{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endcan
                <div class="mb-1">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select" id="jenis_menu">
                        <option value="1" {{ $menu->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $menu->is_active == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="mb-1 box_icon_edit">
                    <label class="form-label">Icon <small class="text-muted">Referensi Icon : <a target="_blank"
                                href="https://feathericons.com/">https://feathericons.com/</a></small></label>
                    <input type="text" class="form-control" value="{{ old('icon') ? old('icon') : $menu->icon }}"
                        name="icon" placeholder="Icon" />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <span class="d-none d-sm-block">Tutup</span></button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
