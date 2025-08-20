@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="container-fluid p-4">
        <!-- Info Cards Start -->
        <div class="min-vh-100">
            <!-- User List Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row border-primary rounded mx-0 p-3">
                    <div class="col-12">
                        <form action="{{route('customers.update', $customer->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row" id="editprofile" style="display: flex;">
                                <!-- <strong class="fs-16 fw-500 light-blue-txt mb-3 d-block">Add User</strong> -->
                                <h5 class="col-12 text-center fw-normal">Edit Customer</h5>
                                
                                <div class="col-12">
                                    <div class="row g-3">
                                        <div class="col-md-6"><label>Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control border" name="name" value="{{old('name', $customer->name)}}">
                                            @error('name')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>
                                        <div class="col-md-6"><label>Email<span class="text-danger">*</span></label>
                                            <input type="email" class="form-control border" name="email" value="{{old('email', $customer->email)}}">
                                            @error('email')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>
                                        <div class="col-md-6"><label>Phone Number<span class="text-danger">*</span></label>
                                        <input type="number" class="form-control border" name="phone" value="{{old('phone', $customer->phone)}}">
                                        @error('phone')
                                        <span class="text-danger small">{{$message}}</span>  
                                        @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label>Status <span class="text-danger">*</span></label>
                                            <select name="status" class="form-control form-select border">
                                                <option value="">Select Answer</option>
                                                <option value="active" {{ (old('status', $customer->status ?? '') == 'active') ? 'selected' : '' }}>Active</option>
                                                 <option value="inactive" {{ (old('status', $customer->status ?? '') == 'inactive') ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger small">{{ $message }}</span>    
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label>Address<span class="text-danger">*</span></label>
                                            <textarea name="address"  class="form-control border" id="" cols="30" rows="5">{{ old('address', $customer->address)}}</textarea>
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


@endsection
