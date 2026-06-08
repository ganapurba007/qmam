@extends('layouts.dashboard')
@section('title', 'Edit Role')
@section('link', route('roles.index'))
@section('page-title', 'Edit Role')
@section('previous-title', 'List Data')
@section('content')

    <section id="input-style">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form action="{{ route('roles.update', $role->id) }}" method="POST">

                        <div class="card-body">

                            @csrf
                            @method('PUT')
                            {{-- {{ dd($role) }} --}}
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="name">Name</label>
                                        <input type="text" name="name" id="name"
                                            class="form-control round @error('name') is-invalid @enderror"
                                            value="{{ old('name', $role->name) }}" placeholder="Role Input...">
                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="role_name" class="form-label">Role Name</label>
                                        <textarea class="form-control  @error('role_name') is-invalid @enderror" name="role_name" id="role_name"
                                            rows="3" placeholder="Role Name Input...">{{ old('role_name', $role->role_name) }}</textarea>
                                        @error('role_name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success me-3">Update Role</button>
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
