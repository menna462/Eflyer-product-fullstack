@extends('backend.dashboard')
@section('main')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                        <h3 class="mb-2">User</h3>
                     {{-- </div> --}}
                    <h1 class="text-primary">{{$users}} </h1>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h3 class="mb-2">Product</h3>
                    <h1 class="text-primary">{{$product}} </h1>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h3 class="mb-2">Category</h3>
                    <h1 class="text-primary">{{$category}}</h1>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection









