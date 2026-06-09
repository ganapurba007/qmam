@extends('layouts.dashboard')
@section('title', 'Edit Item')
@section('link', route('items.index'))
@section('previous-title', 'List Data')
@section('page-title', 'Edit Item')
@section('content')

    <section id="input-style">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form action="{{ route('items.update', $item->id) }}" encType="multipart/form-data" method="POST">

                        <div class="card-body">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="name">Name</label>
                                        <input type="text" name="name" id="name"
                                            class="form-control round @error('name') is-invalid @enderror"
                                            value="{{ old('name', $item->name) }}" placeholder="Name Input..." required>
                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="price">Price</label>
                                        <input type="number" name="price" id="price"
                                            class="form-control round @error('price') is-invalid @enderror"
                                            value="{{ old('price', $item->price) }}"
                                            placeholder="Price Input..." required>
                                        @error('price')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control  @error('description') is-invalid @enderror" name="description" id="description"
                                            rows="3" placeholder="Description Input...">{{ old('description', $item->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select class="choices form-select @error('category_id') is-invalid @enderror"
                                            id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ ucfirst($category->cat_name) }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="is_active" class="form-label">Status</label>
                                        <select name="is_active" id="is_active"
                                            class="choices form-select @error('is_active') is-invalid @enderror">
                                            <option value="">Select Status</option>
                                            <option value="1"
                                                {{ old('is_active', $item->is_active) == '1' ? 'selected' : '' }}>Available
                                            </option>
                                            <option value="2"
                                                {{ old('is_active', $item->is_active) == '0' ? 'selected' : '' }}>
                                                Not Available</option>
                                        </select>

                                        @error('status')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="mb-3">
                                            <label for="img" class="form-label">Image</label>
                                            <input class="form-control @error('img') is-invalid @enderror" name="img"
                                                type="file" id="img">

                                            @error('img')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                            @if (isset($item) && !empty($item->img))
                                                <div class="mt-2">
                                                    <img src="{{ asset('img/items/' . $item->img) }}"
                                                        alt="{{ $item->name }}" class="img-thumbnail"
                                                        style="max-width: 200px;">
                                                </div>
                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success me-3">Save Item</button>
                            <a href="{{ route('items.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
