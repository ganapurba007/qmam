@extends('layouts.dashboard')
@section('content')
@section('title', 'Items')
@section('link', route('items.index'))
@section('previous-title', 'List Data')
<section class="section">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title">
                List Data
            </h5>
            <div class="align-item-center">
                <a href="{{ route('items.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>&nbsp;
                    New Item</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert"><i
                                class="bi bi-check-circle"></i>
                            {{ session('success') }}.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @elseif (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert"><i
                                class="bi bi-x-circle"></i>
                            {{ session('error') }}.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            </div>
            <table class="table" id="table1">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th width="100">Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th width="140">Price</th>
                        <th width="150">Category</th>
                        <th width="140">Status</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="avatar avatar-xl">
                                    <img src="{{ $item->img ? asset('img/items/' . $item->img) : asset('template/fe/images/f1.png') }}"
                                        alt="{{ $item->name }}" class="rounded shadow-sm">
                                </div>
                            </td>

                            <td>
                                <div>
                                    <h6 class="mb-0 fw-bold">
                                        {{ $item->name }}
                                    </h6>
                                </div>
                            </td>

                            <td>
                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->description), 80) }}
                                </small>
                            </td>

                            <td>
                                <span class="badge bg-light-primary fs-6">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-light-info">
                                    {{ $item->category->cat_name }}
                                </span>
                            </td>

                            <td>
                                @if ($item->is_active)
                                    <span class="badge bg-success">
                                        Available
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Not Available
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">

                                    <form action="{{ route('items.updateStatus', $item->id) }}" method="POST"
                                        class="mb-0">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-check form-switch m-0">
                                            <input class="form-check-input" type="checkbox" name="is_active"
                                                id="is_active{{ $item->id }}" value="1"
                                                {{ $item->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                                        </div>
                                    </form>

                                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm"
                                        data-bs-toggle="tooltip" title="Edit Item">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
