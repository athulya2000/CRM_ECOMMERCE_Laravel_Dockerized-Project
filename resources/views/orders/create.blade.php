{{-- @extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="container-fluid p-4">
        <!-- Info Cards Start -->
        <div class="min-vh-100">
            <!-- User List Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row border-primary rounded mx-0 p-3">
                    <div class="col-12">
                        <form action="{{route('orders.store')}}" method="POST">
                            @csrf
                            <div class="row" id="editprofile" style="display: flex;">
                                <!-- <strong class="fs-16 fw-500 light-blue-txt mb-3 d-block">Add User</strong> -->
                                <h5 class="col-12 text-center fw-normal">New Order</h5>
                                
                                <div class="col-12">
                                    <div class="row g-3">
                                        <div class="col-md-6"><label>Customer<span class="text-danger">*</span></label>
                                            <select name="customer_id" class="form-control form-select border">
                                                <option value="">Select Customer</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{$customer->id}}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{$customer->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('customer_id')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>
                                        <div class="col-md-6"><label>Email<span class="text-danger">*</span></label>
                                            <input type="email" class="form-control border" name="email" value="{{old('email')}}">
                                            @error('email')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>
                                        <div class="col-md-6"><label>Phone Number<span class="text-danger">*</span></label>
                                        <input type="number" class="form-control border" name="phone" value="{{old('phone')}}">
                                        @error('phone')
                                        <span class="text-danger small">{{$message}}</span>  
                                        @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label>Status <span class="text-danger">*</span></label>
                                            <select name="status" class="form-control form-select border">
                                                <option value="">Select Status</option>
                                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger small">{{ $message }}</span>    
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label>Address<span class="text-danger">*</span></label>
                                            <textarea name="address"  class="form-control border" id="" cols="30" rows="5">{{ old('address')}}</textarea>
                                            @error('address')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end"><button type="submit"
                                        class="btn btn-primary btn-typ4">SAVE</button><button type="button"
                                        class="btn btn-primary btn-typ3 ms-2" onclick="window.history.back()">CANCEL</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- User List End -->
        </div>
        <!-- Footer Start -->
        <div class="container-fluid border-top py-2 mt-3">
            <div class="bg-secondary">
                <div class="row">
                    <div class="col-12 text-center small">
                        Copyright &copy; 2025 
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
    </div>
</div>
<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/chart/chart.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Template Javascript -->
<script src="js/main.js"></script>


@endsection --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="row">
            <h5 class="col-12 text-center fw-normal">New Order</h5>

            <!-- Customer Selection -->
            <div class="col-md-6">
                <label>Customer<span class="text-danger">*</span></label>
                <select name="customer_id" class="form-control form-select border" required>
                    <option value="">Select Customer</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
                @error('customer_id')
                    <span class="text-danger small">{{ $message }}</span>  
                @enderror
            </div>

            <!-- Products Selection -->
            <div class="col-12 mt-3">
                <label>Products <span class="text-danger">*</span></label>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="product-list">
                        <tr>
                            <td>
                                <select name="products[0][product_id]" class="form-control product-select" required>
                                    <option value="">Select Product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                            {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" class="form-control price" readonly></td>
                            <td><input type="number" name="products[0][quantity]" class="form-control quantity" min="1" value="1" required></td>
                            <td><input type="text" class="form-control subtotal" readonly></td>
                            <td><button type="button" class="btn btn-danger remove-product">X</button></td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="btn btn-primary" id="add-product">+ Add Product</button>
            </div>

            <!-- Order Total -->
            <div class="col-md-6 mt-3">
                <label>Total Amount</label>
                <input type="text" id="total-amount" class="form-control border" readonly>
            </div>

            <!-- Save & Cancel Buttons -->
            <div class="col-12 d-flex justify-content-end"><button type="submit"
                class="btn btn-primary btn-typ4">SAVE</button><button type="button"
                class="btn btn-primary btn-typ3 ms-2" onclick="window.history.back()">CANCEL</button></div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateTotals() {
        let totalAmount = 0;
        document.querySelectorAll('#product-list tr').forEach(row => {
            let price = parseFloat(row.querySelector('.price').value) || 0;
            let quantity = parseInt(row.querySelector('.quantity').value) || 1;
            let subtotal = price * quantity;
            row.querySelector('.subtotal').value = subtotal.toFixed(2);
            totalAmount += subtotal;
        });
        document.getElementById('total-amount').value = totalAmount.toFixed(2);
    }

    // Change price when product is selected
    document.addEventListener('change', function (event) {
        if (event.target.classList.contains('product-select')) {
            let price = event.target.options[event.target.selectedIndex].dataset.price || 0;
            let row = event.target.closest('tr');
            row.querySelector('.price').value = parseFloat(price).toFixed(2);
            updateTotals();
        }
    });

    // Update subtotal when quantity changes
    document.addEventListener('input', function (event) {
        if (event.target.classList.contains('quantity')) {
            updateTotals();
        }
    });

    // Add new product row
    document.getElementById('add-product').addEventListener('click', function () {
        let index = document.querySelectorAll('#product-list tr').length;
        let row = `
            <tr>
                <td>
                    <select name="products[${index}][product_id]" class="form-control product-select" required>
                        <option value="">Select Product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                {{ $product->name }} - ${{ number_format($product->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" class="form-control price" readonly></td>
                <td><input type="number" name="products[${index}][quantity]" class="form-control quantity" min="1" value="1" required></td>
                <td><input type="text" class="form-control subtotal" readonly></td>
                <td><button type="button" class="btn btn-danger remove-product">X</button></td>
            </tr>`;
        document.getElementById('product-list').insertAdjacentHTML('beforeend', row);
    });

    // Remove product row
    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-product')) {
            event.target.closest('tr').remove();
            updateTotals();
        }
    });
});
</script>

@endsection
