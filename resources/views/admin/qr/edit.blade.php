@extends('layouts.dashboard')
@section('title', 'Edit Table')
@section('link', route('qr.index'))
@section('page-title', 'Edit Table')
@section('previous-title', 'List Data')
@section('content')

    <section id="input-style">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form action="{{ route('qr.update', $table->id) }}" method="POST">

                        <div class="card-body">

                            @csrf
                            @method('PUT')
                            {{-- {{ dd($table) }} --}}
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="table_number">Table Number</label>
                                        <input type="text" name="table_number" id="table_number"
                                            class="form-control round @error('table_number') is-invalid @enderror"
                                            value="{{ old('table_number', $table->table_number) }}" placeholder="Table Number Input...">
                                        @error('table_number')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success me-3">Update Table</button>
                            <a href="{{ route('qr.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
