@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Orders</h3>

        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            + Create Order
        </a>
    </div>

    <table class="table table-bordered table-hover">

        <thead>
            <tr>
                <th>#</th>
                <th>Order No</th>
                <th>Customer</th>
                <th>Grand Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($orders as $order)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $order->order_number }}</td>

                <td>{{ $order->customer->name }}</td>

                <td>₹{{ number_format($order->grand_total,2) }}</td>

                <td>{{ $order->payment_status }}</td>

                <td>{{ $order->order_status }}</td>

                <td>{{ $order->created_at->format('d M Y') }}</td>

                <td>

                    <a href="{{ route('orders.show',$order) }}"
                       class="btn btn-info btn-sm">
                        View
                    </a>

                    <a href="{{ route('orders.edit',$order) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8" class="text-center">
                    No Orders Found
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

    {{ $orders->links() }}

</div>

@endsection