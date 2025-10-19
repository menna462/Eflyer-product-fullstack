@extends('backend.dashboard')
@section('main')
<div class="container">
    <div class="row">
        <div class="col-md-10 m-auto">
            <form action={{route('product.update')}} method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="old_id" value={{ $result->id }}>

                <label for="">Name</label>
                <input type="text" class="form-control" value={{$result->name}} name="name">
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <label for="">Description</label>
                <input type="text" class="form-control" value={{$result->description}} name="description">
                @error('description')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <label for="">Price</label>
                <input type="text" class="form-control" value={{$result->price}} name="price">
                @error('price')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <label for="">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">اختار قسم</option>
                    @foreach($category as $item)
                    <option value="{{ $item->id }}"
                        @if($result->category_id == $item->id) selected @endif>
                        {{ $item->name }}
                    </option>
                    @endforeach
                </select>

                @error('category_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="submit" class="btn btn-success btn-block mt-5" value="Edit Product">
            </form>

        </div>
    </div>
</div>
@endsection
