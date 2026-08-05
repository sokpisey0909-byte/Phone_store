@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">
        <div class="card-header">
            <h3>Add Phone</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('phones.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label>Brand</label>
                    <select name="brand_id" class="form-control" required>
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Phone Name</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Model</label>
                    <input type="text" name="model" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Stock</label>
                    <input type="number" name="stock" class="form-control">
                </div>

                <div class="mb-3">
                    <label>RAM</label>
                    <input type="text" name="ram" class="form-control" placeholder="8GB">
                </div>

                <div class="mb-3">
                    <label>Storage</label>
                    <input type="text" name="storage" class="form-control" placeholder="256GB">
                </div>

                <div class="mb-3">
                    <label>Color</label>
                    <input type="text" name="color" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Battery Capacity</label>
                    <input type="text" name="battery_capacity" class="form-control" placeholder="5000mAh">
                </div>

                <div class="mb-3">
                    <label>Phone Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" rows="5" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Save Phone
                </button>

                <a href="{{ route('phones.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

@endsection