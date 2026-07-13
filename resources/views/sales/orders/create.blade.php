@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">
            <h4>Create Order</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('orders.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Customer</label>

                    <select name="customer_id" class="form-control">

                        <option value="">Select Customer</option>

                        @foreach($customers as $customer)

                            <option value="{{ $customer->id }}">
                                {{ $customer->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <hr>

                <h5>Products</h5>

                <table class="table table-bordered">

                    <thead>

                        <tr>

                            <th width="45%">Product</th>

                            <th width="15%">Price</th>

                            <th width="15%">Qty</th>

                            <th width="15%">Subtotal</th>

                            <th width="10%">Action</th>

                        </tr>

                    </thead>

                    <tbody id="orderItems">

                        <tr>

                            <td>

                                <select name="products[]" class="form-control product">

                                    <option value="">Select Product</option>

                                    @foreach($products as $product)

                                        <option
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->price }}">

                                            {{ $product->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </td>

                            <td>

                                <input
                                    type="text"
                                    class="form-control price"
                                    readonly>

                            </td>

                            <td>

                                <input
                                    type="number"
                                    name="quantities[]"
                                    class="form-control quantity"
                                    value="1"
                                    min="1">

                            </td>

                            <td>

                                <input
                                    type="text"
                                    class="form-control subtotal"
                                    readonly>

                            </td>

                            <td>

                                <button
                                    type="button"
                                    class="btn btn-danger removeRow">

                                    X

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

                <button
                    type="button"
                    class="btn btn-success"
                    id="addRow">

                    + Add Product

                </button>

                <hr>

                <div class="row">

                    <div class="col-md-4">

                        <label>Subtotal</label>

                        <input
                            type="text"
                            id="grandSubtotal"
                            class="form-control"
                            readonly>

                    </div>

                </div>

                <br>

                <button class="btn btn-primary">

                    Save Order

                </button>

            </form>

        </div>

    </div>

</div>

@endsection