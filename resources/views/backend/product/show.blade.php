@extends('backend.dashboard')
@section('main')
<div class="container ">
    <div class="row">
      <div class="col-md-12  align-items-center ">
        <h3 class="text-center mb-3">Details of product <span class="badge badge-primary">{{$product ->count()}}</span> </h3>
        <table class="table table-dark">
          <thead>
            <tr>
                <td>ID</td>
                <td>Name</td>
                <td>Description</td>
                <td>Price</td>
                <td>Category_id</td>
                <td>Operation</td>
            </tr>
          </thead>
          <tbody>
              <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->description }} </td>
                <td>{{ $product->price }} </td>
                <td>{{ $product->category_id }} </td>
                  <td>
                  <a href={{ route('product') }} class="btn btn-success">
                    <i class="fa-solid fa-house"></i>
                  </a>
                  </td>
              </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
