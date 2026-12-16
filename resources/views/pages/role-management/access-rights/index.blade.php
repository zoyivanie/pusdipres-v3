@extends('master')

@section('content')
    <section class="card">
        <div class="card-header border-bottom"><h4 class="card-title">Hak Akses</h4></div>
        <div class="card-body pt-2">
            @if (session('success'))
                <div role="status" class="alert alert-success p-1">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="alert alert-danger p-1">{{ $errors->first() }}</div>
            @endif
            <nav class="d-flex flex-wrap gap-1 mb-2" aria-label="Pilih role">
                @foreach ($roles as $item)
                    <a class="btn btn-sm {{ $item->id === $role->id ? 'btn-primary' : 'btn-outline-primary' }}"
                       href="{{ route('role-management.access-rights.index', ['role_id' => $item->id]) }}">
                        {{ $item->name }}
                    </a>
                @endforeach
            </nav>
            @if ($role)
                <form method="POST" action="{{ route('role-management.access-rights.update') }}">
                    @csrf
                    <input type="hidden" name="role_id" value="{{ $role->id }}">
                    <input type="hidden" name="revision" value="{{ $revision }}">
                    <h5>Pengaturan untuk {{ $role->name }}</h5>
                    <p>Simpan sebelum pindah role. Menu mengatur tampilan navigasi. Izin menentukan tindakan yang boleh dilakukan.</p>
                    <details class="border rounded p-1 mb-1">
                        <summary>Menu yang ditampilkan</summary>
                        <div class="row mt-1">
                            @foreach ($menus as $menu)
                                <label class="col-md-6 mb-1">
                                    <input type="checkbox" name="menus[]" value="{{ $menu->id }}"
                                        {{ in_array($menu->id, $visible) ? 'checked' : '' }}>
                                    {{ $menus->get($menu->parent_id)?->name ? $menus->get($menu->parent_id)->name.' / ' : '' }}{{ $menu->name }}
                                </label>
                            @endforeach
                        </div>
                    </details>
                    @foreach ($permissions->groupBy(fn ($p) => explode('.', $p->name)[0]) as $group => $items)
                        <details class="border rounded p-1 mb-1">
                            <summary>{{ ucwords(str_replace('-', ' ', $group)) }} ({{ $items->count() }})</summary>
                            <div class="row mt-1">
                                @foreach ($items as $item)
                                    <label class="col-md-6 mb-1 text-break">
                                        <input type="checkbox" name="permissions[]" value="{{ $item->id }}"
                                            {{ in_array($item->id, $selected) ? 'checked' : '' }}>
                                        {{ $item->alias ?: $item->name }}
                                        @if ($item->alias)
                                            <small class="d-block text-muted">{{ $item->name }}</small>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                    <input type="hidden" name="complete" value="1">
                    <button class="btn btn-primary" type="submit">Simpan akses {{ $role->name }}</button>
                </form>
            @else
                <p>Belum ada role yang bisa dikelola.</p>
            @endif
        </div>
    </section>
@endsection
