@extends('backend.dashboard')
@section('main')
<div class="container">
    <div class="row">
        <div class="col-md-12 m-auto pt-5">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        Product Images - {{ $productimg->count() }}
                    </div>
                    <a href= {{ route('productimg.create') }} class="btn btn-success">Create New Product Image</a>

                </div>

                <div class="card-body">
                    {{-- @if (session('message'))
                        <h4 class="alert alert-success text-center">{{ session('message') }}</h4>
                    @endif --}}

                    <table class="table table-dark">
                        <thead>
                            <tr>
                                <td>ID</td>
                                <td>Product Name</td>
                                <td>Image</td>
                                <td>Operation</td>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($productimg as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>

                                    {{-- اسم المنتج المرتبط بالصورة --}}
                                    <td>{{ $item->product->name ?? 'No Product' }}</td>

                                    {{-- الصورة نفسها --}}
                                    <td>
                                        <img src="{{ asset('imges/products/' . $item->image_path) }}" width="100" alt="Product Image">
                                    </td>

                                    {{-- العمليات --}}
                                    <td>
                                        <a href={{route('productimg.edit', $item->id)}} class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i></a>

                                        <a href= {{ route('productimg.delete', $item->id) }} class="btn btn-success"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

