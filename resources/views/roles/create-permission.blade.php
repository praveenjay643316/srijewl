@extends('layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Create Permissions</h3>

    <form method="POST" action="{{ route('roles.storePermission') }}">
        @csrf

        <!-- Select Menu Module -->
        <div class="mb-3">
            <label for="module" class="form-label">Select Module (Menu)</label>
            <select name="module" id="module" class="form-control" required>
                <option value="">-- Select Menu --</option>
                @foreach($menus as $menu)
                    <option value="{{ $menu->module }}">{{ $menu->module }}</option>
                @endforeach
            </select>
        </div>

        <!-- Actions checkboxes -->
        <div class="mb-3">
            <label class="form-label">Select Actions</label>
            <div class="row">
                @php
                    $actions = ['read','write','create','delete','import','export'];
                @endphp
                @foreach($actions as $action)
                    <div class="col-md-2 col-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="actions[]" value="{{ $action }}" id="action_{{ $action }}">
                            <label class="form-check-label" for="action_{{ $action }}">
                                {{ ucfirst($action) }}
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="btn btn-success">Create Permissions</button>
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
