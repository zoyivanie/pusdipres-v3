@extends('master')

@section('custom-css')
    <style>
        .float-btn {
            position: fixed;
            width: 200px;
            height: 40px;
            bottom: 50px;
            right: 100px;
            background-color: #0C9;
            color: #FFF;

            text-align: center;
            box-shadow: 2px 2px 3px #999;
        }

        .my-float {
            margin-top: 22px;
        }
    </style>
@endsection

{{-- @section('breadcrumb')
    @if (menuActive()->parent != null)
        <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">{{ menuActive()->parent->name }}</a></li>
    @endif
    <li class="breadcrumb-item active" class="fw-bold" aria-current="page">
        {{ menuActive() != null ? menuActive()->name : '-' }}</li>
@endsection --}}

@section('content')
    <section id="ajax-datatable">
        <div class="row">
            <div class="col-12">

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body d-flex align-items-center">
                            {!! getSvgBold('icon-check') !!}
                            <span> {{ session('success') }} </span>
                        </div>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">{{ menuActive()->name }}</h4>
                        <div class="dt-action-buttons text-end">


                        </div>
                    </div>
                    <div class="card-datatable">
                        <form action="{{ route('role-management.access-rights.update') }}" id="formSubmit" method="POST">
                            @csrf
                            <div class="table-responsive">
                                <table class="datatables-ajax table" id="datatable-menu">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            @foreach ($roles as $key => $item)
                                                <th>{{ $item->name }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $no = 0;
                                        @endphp
                                        @foreach ($menus as $key => $menu)
                                            @php
                                                $no++;
                                            @endphp
                                            <tr>
                                                <td class="bg-light-secondary">
                                                    <strong>{{ $no }}. {{ $menu->name }}</strong>
                                                </td>
                                                @foreach ($roles as $key => $role)
                                                    <td class="bg-light-secondary">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                {{ $menu->menuRole->contains('role_id', $role->id) ? 'checked' : '' }}
                                                                value="{{ $menu->id }}"
                                                                name="menuRole[{{ $role->id }}][{{ $menu->id }}]"
                                                                id="menu_{{ $menu->id }}_{{ $role->id }}">
                                                            <label for="menu_{{ $menu->id }}_{{ $role->id }}"
                                                                class="fs-7"><small>{{ $role->name }}</small></label>
                                                        </div>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            @foreach ($menu->menuPermission as $menuPermission)
                                                @if (auth()->user()->hasRole('Developer'))
                                                    <tr>

                                                        <td
                                                            class="ps-5 {{ $menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning' }}">
                                                            {{ $menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - ' }}  {{ !empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name }}
                                                        </td>
                                                        @foreach ($roles as $key => $role)
                                                            @if ($menuPermission->permission->type == 'actions')
                                                                <td class="">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                            value="{{ $menuPermission->permission->id }}"
                                                                            name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                            id="rolePermission_{{ $menuPermission->id }}_{{ $role->id }}">
                                                                            <label for="rolePermission_{{ $menuPermission->id }}_{{ $role->id }}"
                                                                                class="fs-7"><small>{{ $role->name }}</small></label>
                                                                            

                                                                    </div>
                                                                </td>
                                                            @else
                                                                <td class="bg-light-warning">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                            value="{{ $menuPermission->permission->id }}"
                                                                            name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                            id="rolePermission_{{ $menuPermission->id }}">
                                                                            <label for="rolePermission_{{ $menuPermission->id }}"
                                                                                class="fs-7"><small>{{ $role->name }}</small></label>

                                                                    </div>
                                                                </td>
                                                            @endif
                                                        @endforeach
                                                    </tr>
                                                @else
                                                    @if ($menuPermission->permission->is_dev != 1)
                                                        <tr>
                                                            <td
                                                                class="ps-5 {{ $menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning' }}">
                                                                {{ $menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - ' }}  {{ !empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name }}
                                                            </td>
                                                            @foreach ($roles as $key => $role)
                                                                @if ($menuPermission->permission->type == 'actions')
                                                                    <td class="">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                                value="{{ $menuPermission->permission->id }}"
                                                                                name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                                id="rolePermission_{{ $menuPermission->id }}">
                                                                                <label for="rolePermission_{{ $menuPermission->id }}"
                                                                                    class="fs-7"><small>{{ $role->name }}</small></label>

                                                                        </div>
                                                                    </td>
                                                                @else
                                                                    <td class="bg-light-warning">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                                value="{{ $menuPermission->permission->id }}"
                                                                                name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                                id="rolePermission_{{ $menuPermission->id }}">
                                                                                <label for="rolePermission_{{ $menuPermission->id }}"
                                                                                    class="fs-7"><small>{{ $role->name }}</small></label>

                                                                        </div>
                                                                    </td>
                                                                @endif
                                                            @endforeach
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach

                                            @php
                                                $childNo = 0;
                                            @endphp
                                            @foreach ($menu->children as $children)
                                                @php
                                                    $childNo++;
                                                @endphp
                                                <tr>
                                                    <td class="ps-3 fw-bold bg-light-secondary">
                                                        {{ $no }}.{{ $childNo }}
                                                        {{ $children->name }}
                                                    </td>
                                                    @foreach ($roles as $key => $role)
                                                        <td class="bg-light-secondary">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    {{ $children->menuRole->contains('role_id', $role->id) ? 'checked' : '' }}
                                                                    value="{{ $children->id }}"
                                                                    name="menuRole[{{ $role->id }}][{{ $children->id }}]"
                                                                    id="chilmenu_{{ $children->id }}">
                                                                    <label
                                                                        class="fs-7"><small>{{ $role->name }}</small></label>

                                                            </div>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                                @foreach ($children->menuPermission as $menuPermission)
                                                    @if (!auth()->user()->hasRole('Developer'))
                                                        @if ($menuPermission->permission->is_dev != 1)
                                                            <tr>
                                                                <td
                                                                    class="ps-5 {{ $menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning' }}">
                                                                    {{ $menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - ' }}  {{ !empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name }}
                                                                </td>
                                                                @foreach ($roles as $key => $role)
                                                                    @if ($menuPermission->permission->type == 'actions')
                                                                        <td class="">
                                                                            <div class="form-check form-check-inline">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox"
                                                                                    {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                                    value="{{ $menuPermission->permission->id }}"
                                                                                    name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                                    id="childMenuPermission_{{ $menuPermission->id }}">
                                                                                    <label
                                                                        class="fs-7"><small>{{ $role->name }}</small></label>
                                                                                    

                                                                            </div>
                                                                        </td>
                                                                    @else
                                                                        <td class="bg-light-warning">
                                                                            <div class="form-check form-check-inline">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox"
                                                                                    {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                                    value="{{ $menuPermission->permission->id }}"
                                                                                    name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                                    id="childMenuPermission_{{ $menuPermission->id }}">
                                                                                    <label
                                                                        class="fs-7"><small>{{ $role->name }}</small></label>

                                                                            </div>
                                                                        </td>
                                                                    @endif
                                                                @endforeach
                                                            </tr>
                                                        @endif
                                                    @else
                                                        <tr>
                                                            <td
                                                                class="ps-5 {{ $menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning' }}">
                                                                {{ $menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - ' }} {{ !empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name }}
                                                            </td>
                                                            @foreach ($roles as $key => $role)
                                                                @if ($menuPermission->permission->type == 'actions')
                                                                    <td class="">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                                value="{{ $menuPermission->permission->id }}"
                                                                                name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                                id="childMenuPermission_{{ $menuPermission->id }}">
                                                                                <label
                                                                        class="fs-7"><small>{{ $role->name }}</small></label>

                                                                        </div>
                                                                    </td>
                                                                @else
                                                                    <td class="bg-light-warning">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                {{ checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : '' }}
                                                                                value="{{ $menuPermission->permission->id }}"
                                                                                name="rolePermission[{{ $role->id }}][{{ $menuPermission->permission->id }}]"
                                                                                id="childMenuPermission_{{ $menuPermission->id }}">
                                                                                <label
                                                                        class="fs-7"><small>{{ $role->name }}</small></label>

                                                                        </div>
                                                                    </td>
                                                                @endif
                                                            @endforeach
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        @endforeach
                                        @if (count($other_permissions) > 0)
                                            <tr>
                                                <td class="fw-bold bg-light-secondary" colspan="{{ count($roles) + 1 }}">
                                                    {{ $no + 1 }}. Lainnya</td>
                                            </tr>
                                            @foreach ($other_permissions as $other)
                                                @if (auth()->user()->hasRole('Developer'))
                                                    <tr>
                                                        <td
                                                            class="ps-5 {{ $other->type == 'actions' ? '' : 'bg-light-warning' }}">
                                                            {{ $other->type == 'actions' ? 'View - ' : 'Akses - ' }} {{ !empty($other->alias) ? $other->alias : $other->name }}</td>
                                                        @foreach ($roles as $key => $role)
                                                            @if ($other->type == 'actions')
                                                                <td class="">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input"
                                                                            {{ checkPermission($other->id, $role->id) ? 'checked' : '' }}
                                                                            type="checkbox" value="{{ $other->id }}"
                                                                            name="rolePermission[{{ $role->id }}][{{ $other->id }}]"
                                                                            id="otherPermission_{{ $other->id }}">
                                                                            <label
                                                                        class="fs-7"><small>{{ $role->name }}</small></label>
                                                                    </div>
                                                                </td>
                                                            @else
                                                                <td class="bg-light-warning">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input"
                                                                            {{ checkPermission($other->id, $role->id) ? 'checked' : '' }}
                                                                            type="checkbox" value="{{ $other->id }}"
                                                                            name="rolePermission[{{ $role->id }}][{{ $other->id }}]"
                                                                            id="otherPermission_{{ $other->id }}">
                                                                            <label
                                                                        class="fs-7"><small>{{ $role->name }}</small></label>
                                                                    </div>
                                                                </td>
                                                            @endif
                                                        @endforeach

                                                    </tr>
                                                @else
                                                    @if ($other->is_dev != 1)
                                                        <tr>
                                                            <td
                                                                class="ps-5 {{ $other->type == 'actions' ? '' : 'bg-light-warning' }}">
                                                                {{ $other->type == 'actions' ? 'View - ' : 'Akses - ' }} {{ !empty($other->alias) ? $other->alias : $other->name }}</td>
                                                            @foreach ($roles as $key => $role)
                                                                @if ($other->type == 'actions')
                                                                    <td class="">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input"
                                                                                {{ checkPermission($other->id, $role->id) ? 'checked' : '' }}
                                                                                type="checkbox"
                                                                                value="{{ $other->id }}"
                                                                                name="rolePermission[{{ $role->id }}][{{ $other->id }}]"
                                                                                id="otherPermission_{{ $other->id }}">
                                                                        </div>
                                                                    </td>
                                                                @else
                                                                    <td class="bg-light-warning">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input"
                                                                                {{ checkPermission($other->id, $role->id) ? 'checked' : '' }}
                                                                                type="checkbox"
                                                                                value="{{ $other->id }}"
                                                                                name="rolePermission[{{ $role->id }}][{{ $other->id }}]"
                                                                                id="otherPermission_{{ $other->id }}">
                                                                        </div>
                                                                    </td>
                                                                @endif
                                                            @endforeach

                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach
                                        @endif

                                    </tbody>
                                </table>
                            </div>
                            <div class="divider"></div>
                            {{-- <div class="dt-buttons d-inline-flex float-end">
                                <button type="submit" onclick="pageBlocking()"
                                    class="btn btn-primary btn-sm float-end my-2 mx-2" tabindex="0">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-device-floppy" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2">
                                            </path>
                                            <circle cx="12" cy="14" r="2"></circle>
                                            <polyline points="14 4 14 8 8 8 8 4"></polyline>
                                        </svg>
                                        Simpan Perubahan
                                    </span>
                                </button>
                            </div> --}}
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <a href="javascript:void(0)" class="float-btn btn btn-danger"
            onclick="pageBlocking();$('#formSubmit').submit();">
            Simpan Perubahan
        </a>
    </section>
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('role-management.list-permissions.get-all') }}';
        const tableMenu = $('#datatable-menu');

        $(document).ready(function() {

            @if ($errors->any())
                $('#modalTambah').modal('show');
            @endif
        });
    </script>
@endsection
