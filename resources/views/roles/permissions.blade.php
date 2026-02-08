@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Permissions for {{ $role->name }}</h3>
        <a href="{{ route('roles.createPermission') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Create Permission
        </a>
    </div>

    <form method="POST" action="{{ route('roles.updatePermissions', $role->id) }}">
        @csrf
        @method('PUT')

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Module</th>
                    <th>Allow All</th>
                    <th>Read</th>
                    <th>Write</th>
                    <th>Create</th>
                    <th>Delete</th>
                    <th>Import</th>
                    <th>Export</th>
                </tr>
            </thead>
            <tbody>
                @foreach($permissions as $module => $perms)
                    <tr>
                        <td>{{ $module }}</td>
                        <td>
                            <input type="checkbox" class="allow-all" data-module="{{ $module }}">
                        </td>
                        @php 
                            $byAction = $perms->keyBy('action'); 
                            $actions = ['read','write','create','delete','import','export']; 
                        @endphp
                        @foreach($actions as $action)
                            @php $p = $byAction->get($action); @endphp
                            <td>
                                @if($p)
                                    <input type="checkbox" 
                                           name="permissions[{{ $p->id }}]" 
                                           value="1" 
                                           {{ $role->permissions->contains($p->id) ? 'checked' : '' }}>
                                @else 
                                    - 
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        <button class="btn btn-success mt-2">Save</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.allow-all').forEach(function (chk) {
        chk.addEventListener('change', function () {
            var row = this.closest('tr');
            row.querySelectorAll('input[type=checkbox]').forEach(function (c) {
                if (c !== chk) c.checked = chk.checked;
            });
        });
    });
});
</script>
@endsection
