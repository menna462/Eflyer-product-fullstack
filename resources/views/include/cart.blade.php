@extends('index')
@section('page-title', 'LOGO')
@section('content')
    <div class="container" dir="rtl">
        <h2 class="mb-4 text-center">Shopping Cart</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (count($cart) > 0)
            <table class="table table-bordered text-start">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach ($cart as $id => $item)
                        @php $total += $item['price'] * $item['quantity']; @endphp
                        <tr>
                            <td>
                                @if (!empty($item['image']) && file_exists(public_path('imges/products/' . $item['image'])))
                                    <img src="{{ asset('imges/products/' . $item['image']) }}" width="60">
                                @else
                                    <span>No Image</span>
                                @endif
                            </td>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['price'] }} EGP</td>
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                        class="form-control" style="width: 80px; display:inline-block;">
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                            <td>{{ $item['price'] * $item['quantity'] }} EGP</td>
                            <td>
                                <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Remove</a>
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="4"><strong>Grand Total</strong></td>
                        <td><strong>{{ $total }} EGP</strong></td>
                        <td>
                            <a href="{{ route('cart.clear') }}" class="btn btn-warning btn-sm">Clear Cart</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        @else
            <p>Your cart is empty.</p>
        @endif
    </div>

@endsection
