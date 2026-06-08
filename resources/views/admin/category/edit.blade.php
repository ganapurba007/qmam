@extends('layouts.dashboard')
@section('title', 'Edit Category')
@section('link', route('categories.index'))
@section('page-title', 'Edit Category')
@section('previous-title', 'List Data')
@section('content')

    <section id="input-style">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">

                        <div class="card-body">

                            @csrf
                            @method('PUT')
                            {{-- {{ dd($category) }} --}}
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="cat_name">Category Name</label>
                                        <input type="text" name="cat_name" id="cat_name"
                                            class="form-control round @error('cat_name') is-invalid @enderror"
                                            value="{{ old('cat_name', $category->cat_name) }}" placeholder="Category Name Input...">
                                        @error('cat_name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control  @error('description') is-invalid @enderror" name="description" id="description"
                                            rows="3" placeholder="Description Input...">{{ old('description', $category->description) }}</textarea>
                                        @error('description')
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
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
