@extends('layouts.app-superadmin')

@section('title','Settings')

@section('content')

<h4 class="mb-3">Role & Permission Settings</h4>

<div class="card p-3">

    @if (count($roles) === 0)
        <div class="text-muted">No roles found. Create roles in database.</div>
    @else

    <form method="POST" action="{{ route('superadmin.settings.updateRoles') }}">
        @csrf

        @foreach ($roles as $role)
            <div class="border p-3 mb-3 rounded">
                <strong>{{ ucfirst($role->name) }}</strong>

                <div class="row mt-2">
                    @foreach ($permissions as $permission)
                        <div class="col-md-3">
                            <label>
                                <input type="checkbox"
                                       name="permissions[{{ $role->id }}][]"
                                       value="{{ $permission->id }}"
                                       {{ in_array($permission->id, $role->permissions ?? []) ? 'checked' : '' }}>
                                       {{ $permission->name }}
                            </label>
                        </div>
                    @endforeach
                </div>

            </div>
        @endforeach

        <button class="btn btn-primary">Save Changes</button>
    </form>

    @endif
</div>

@endsection
