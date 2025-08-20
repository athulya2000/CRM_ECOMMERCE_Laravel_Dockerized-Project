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
                        <form action="{{route('products.store')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row" id="editprofile" style="display: flex;">
                                <!-- <strong class="fs-16 fw-500 light-blue-txt mb-3 d-block">Add User</strong> -->
                                <h5 class="col-12 text-center fw-normal">Add Products</h5>
                                
                                <div class="col-12">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label>Category <span class="text-danger">*</span></label>
                                            {{-- <select name="category_id" class="form-control form-select border">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $id => $name)
                                                    <option value="{{ $id }}" {{ request('category_id') == $id ? 'selected' : '' }}>{{ $name->name }}</option>
                                                @endforeach
                                                
                                            </select> --}}
                                            <select name="category_id" class="form-control form-select border">
                                                <option value="" {{ request('category_id') ? '' : 'selected' }}>Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            
                                            @error('category_id')
                                                <span class="text-danger small">{{ $message }}</span>  
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6"><label>Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control border" name="name" value="{{old('name')}}">
                                            @error('name')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>
                                        <div class="col-md-6"><label>SKU<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control border" name="sku" value="{{old('sku')}}">
                                            @error('sku')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>
                                        <div class="col-md-6"><label>Price<span class="text-danger">*</span></label>
                                        <input type="number" class="form-control border" name="price" value="{{old('price')}}">
                                        @error('price')
                                        <span class="text-danger small">{{$message}}</span>  
                                        @enderror
                                        </div>
                                        <div class="col-md-6"><label>Quantity<span class="text-danger">*</span></label>
                                            <input type="number" class="form-control border" name="quantity" value="{{old('quantity')}}">
                                            @error('quantity')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                            </div>
                                        <div class="col-md-6 mb-3">
                                                <label>Description</label>
                                                <textarea name="description"  class="form-control border" id="" cols="30" rows="5">{{ old('description')}}</textarea>
                                                @error('description')
                                                <span class="text-danger small">{{$message}}</span>  
                                                @enderror
                                        </div>
                                        <div class="col-md-6"><label>Discount</label>
                                                <input type="number" class="form-control border" name="discount" value="{{old('discount')}}">
                                                @error('discount')
                                                <span class="text-danger small">{{$message}}</span>  
                                                @enderror
                                        </div>   
                                        <div class="col-md-6"><label>Tax Rate</label>
                                            <input type="number" class="form-control border" name="tax_rate" value="{{old('tax_rate')}}">
                                            @error('tax_rate')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>  
                                        <div class="col-md-6"><label>Color</label>
                                            <select name="color" class="form-control form-select border">
                                                <option value="">Select Color</option>
                                                <option value="red" {{ old('color') == 'red' ? 'selected' : '' }}>Red</option>
                                                <option value="blue" {{ old('color') == 'blue' ? 'selected' : '' }}>Blue</option>
                                                <option value="green" {{ old('color') == 'green' ? 'selected' : '' }}>Green</option>
                                                <option value="white" {{ old('color') == 'white' ? 'selected' : '' }}>White</option>
                                                <option value="black" {{ old('color') == 'black' ? 'selected' : '' }}>Black</option>
                                            </select>
                                           
                                            @error('color')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>   
                                        <div class="col-md-6"><label>Size</label>
                                            <select name="size" class="form-control form-select border">
                                                <option value="">Select Color</option>
                                                <option value="S" {{ old('size') == 'S' ? 'selected' : '' }}>S</option>
                                                <option value="M" {{ old('size') == 'M' ? 'selected' : '' }}>M</option>
                                                <option value="L" {{ old('size') == 'L' ? 'selected' : '' }}>L</option>
                                                <option value="XL" {{ old('size') == 'XL' ? 'selected' : '' }}>XL</option>
                                                <option value="XXL" {{ old('size') == 'XXL' ? 'selected' : '' }}>XXL</option>
                                            </select>
                                            
                                            @error('size')
                                            <span class="text-danger small">{{$message}}</span>  
                                            @enderror
                                        </div>   

                                        <div class="col-md-6">
                                            <label>Status<span class="text-danger">*</span></label>
                                            <select name="status" class="form-control form-select border">
                                                <option value="">Select Status</option>
                                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger small">{{ $message }}</span>    
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label>Featured<span class="text-danger">*</span></label>
                                            <select name="featured" class="form-control form-select border">
                                                <option value="">Featured</option>
                                                <option value="0" {{ old('featured') == '0' ? 'selected' : '' }}>Yes</option>
                                                <option value="1" {{ old('featured') == '1' ? 'selected' : '' }}>No</option>
                                            </select>
                                            @error('featured')
                                                <span class="text-danger small">{{ $message }}</span>    
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Product Image</label>
                                            <input type="file" name="image_url" class="form-control border" accept="image/*">
                                            @error('image_url')
                                                <span class="text-danger small">{{ $message }}</span>    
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
