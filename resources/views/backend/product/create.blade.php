@extends('backend.dashboard')
@section('main')
<div class="container">
    <div class="row">
        <div class="col-md-10 m-auto">
            <form action= {{route('product.store')}} method="post" enctype="multipart/form-data">
                @csrf
                <label for="">Name</label>
                <input type="text" class="form-control" name="name">
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <label for="">Description</label>
                <input type="text" class="form-control" name="description">
                @error('description')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <label for="">Price</label>
                <input type="text" class="form-control" name="price">
                @error('price')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <label for="">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">اختار قسم</option>
                    @foreach($category as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>

                @error('category_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="submit" class="btn btn-success btn-block mt-5" value="Create New Product">
            </form>

        </div>
    </div>
</div>
@endsection
