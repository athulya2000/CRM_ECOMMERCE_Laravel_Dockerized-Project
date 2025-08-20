@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="container-fluid p-4">
        <!-- Info Cards Start -->
        <div class="min-vh-100">
            <!-- User List Start -->
            <div class="container-fluid pt-4 px-4">
                 <!-- Flash Message -->
                @if(session('success'))
                <div class="alert alert-dismissible fade show" 
                    role="alert" 
                    style="background-color: white; color: black; border: 1px solid #ccc; max-width: 300px; margin: 10px 0 10px auto; text-align: center; padding: 15px;">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="border-primary text-center rounded p-4">
                    <h5 class="col-12 text-center fw-normal">Products</h5>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Products</a>
                        <div class="d-flex align-items-center">
                        {{-- <form method="GET" action="{{ route('products.index') }}" class="d-none d-md-flex ms-4">
                            <input name="search" type="search" placeholder="Search" value="{{ request('search') }}" class="form-control border">
                        </form> --}}
                        {{-- <form method="GET" action="{{ route('products.index') }}" class="d-flex align-items-center gap-3">
                            <!-- Search Input -->
                            <input name="search" type="text" placeholder="Search" value="{{ request('search') }}" class="form-control border">
                        
                            <!-- Price Range Dropdown -->
                            <select name="price_range" class="form-control border">
                                <option value="">Price Range</option>
                                <option value="0-50" {{ request('price_range') == '0-50' ? 'selected' : '' }}>$0 - $50</option>
                                <option value="51-100" {{ request('price_range') == '51-100' ? 'selected' : '' }}>$51 - $100</option>
                                <option value="101-500" {{ request('price_range') == '101-500' ? 'selected' : '' }}>$101 - $500</option>
                                <option value="501-1000" {{ request('price_range') == '501-1000' ? 'selected' : '' }}>$501 - $1000</option>
                            </select>
                        
                            <!-- Featured Dropdown -->
                            <select name="featured" class="form-control border">
                                <option value="">Select Featured</option>
                                <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Yes</option>
                                <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>No</option>
                            </select>
                        
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </form> --}}
                        <form method="GET" action="{{ route('products.index') }}" class="d-flex align-items-center gap-3">
                            <!-- Search Input -->
                            <input name="search" type="text" placeholder="Search" value="{{ request('search') }}" class="form-control border">
                        
                            <!-- Color Dropdown -->
                            <select name="color" class="form-control border">
                                <option value="">Select Color</option>
                                @foreach(['red', 'blue', 'green', 'black', 'white'] as $color)
                                    <option value="{{ $color }}" {{ request('color') == $color ? 'selected' : '' }}>
                                        {{ ucfirst($color) }}
                                    </option>
                                @endforeach
                            </select>
                        
                            <!-- Size Dropdown -->
                            <select name="size" class="form-control border">
                                <option value="">Select Size</option>
                                @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                    <option value="{{ $size }}" {{ request('size') == $size ? 'selected' : '' }}>
                                        {{ $size }}
                                    </option>
                                @endforeach
                            </select>
                        
                            <!-- Status Dropdown -->
                            <select name="status" class="form-control border">
                                <option value="">Select Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        
                            <!-- Price Range Dropdown -->
                            <select name="price_range" class="form-control border">
                                <option value="">Price Range</option>
                                <option value="0-50" {{ request('price_range') == '0-50' ? 'selected' : '' }}>$0 - $50</option>
                                <option value="51-100" {{ request('price_range') == '51-100' ? 'selected' : '' }}>$51 - $100</option>
                                <option value="101-500" {{ request('price_range') == '101-500' ? 'selected' : '' }}>$101 - $500</option>
                                <option value="501-1000" {{ request('price_range') == '501-1000' ? 'selected' : '' }}>$501 - $1000</option>
                            </select>
                        
                            <!-- Featured Dropdown -->
                            <select name="featured" class="form-control border">
                                <option value="">Select Featured</option>
                                <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Yes</option>
                                <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>No</option>
                            </select>
                        
                            <!-- Category Dropdown -->
                            <select name="category_id" class="form-control border">
                                <option value="">Select Category</option>
                                @foreach($categories as $id => $name)
                                    <option value="{{ $id }}" {{ request('category_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </form>
                        
                        
                       
                        </div>
                    </div>
                    

                    <div class="table-responsive">
                        <table id="myTable" class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Sl No.</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">SKU</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quntity</th>
                                    <th scope="col">Discount</th>
                                    <th scope="col">Tax Rate</th>
                                    <th scope="col">Colour</th>
                                    <th scope="col">Size</th>
                                    <th scope="col">Featured</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($products->count() > 0)
                                @foreach ( $products as $index => $product )
                                <tr>
                                    <td>{{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}</td>
                                    <td>{{$product->name}}</td>
                                    <td>{{$product->sku}}</td>
                                    <td>{{$product->price}}</td>
                                    <td>{{$product->quantity}}</td>
                                    <td>{{$product->discount}}</td>
                                    <td>{{$product->tax_rate}}</td>
                                    <td>{{$product->color}}</td>
                                    <td>{{$product->size}}</td>
                                    <td>{{$product->featured}}</td>
                                    <td>{{$product->description}}</td>
                                    <td>
                                        @if ($product->image_url)
                                        <img src="{{ asset('storage/' . $product->image_url) }}" alt="Product Image" width="150"></td>
                                        @else
                                        No Image
                                        @endif
                                    </td>
                                        
                                    <td>{{$product->status}}</td>
                                    <td>
                                        <div class="d-flex action">
                                            <a class="btn text-secondary edit" href="{{ route('products.edit', $product->id) }}">
                                                <i class="fa fa-pen">Edit</i>
                                            </a>
                                            <button type="button" class="btn text-secondary delete" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal{{$product->id}}">
                                                <i class="fa fa-trash">Delete</i>
                                            </button>
                                        </div>
                                    </td>
                                    
                                </tr>   
                                <!-- DELETE Modal -->
                                <div class="modal fade" id="confirmDeleteModal{{$product->id}}" tabindex="-1" aria-labelledby="confirmDeleteModalLabel{{$product->id}}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="{{ route('products.destroy', $product->id) }}">
                                                @csrf
                                                @method('DELETE')
                                            <div class="modal-body">
                                                Are you sure you want to delete this product?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">No</button>
                                                <button type="submit" class="btn btn-primary" id="confirmDeleteButton">Yes</button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- DELETE Modal -->
                                @endforeach
                                @else
                                <tr>
                                    
                                    <td colspan="15" class="text-center">No products found.</td>
                                  
                                </tr>
                                
                            @endif   
                            </tbody>
                        </table>
                        <div aria-label="Page navigation">
                            <ul class="pagination justify-content-center mt-3">
                                {{-- Previous Page Link --}}
                                @if ($products->onFirstPage())
                                    <li class="page-item disabled">
                                        <a class="page-link">Previous</a>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->previousPageUrl() }}">Previous</a>
                                    </li>
                                @endif
                        
                                {{-- Pagination Elements --}}
                                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                    @if ($page == $products->currentPage())
                                        <li class="page-item active">
                                            <a class="page-link btn-primary" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach
                        
                                {{-- Next Page Link --}}
                                @if ($products->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->nextPageUrl() }}">Next</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <a class="page-link">Next</a>
                                    </li>
                                @endif
                            </ul>
                        </div>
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
<script>
    setTimeout(function() {
        let alert = document.querySelector(".alert");
        if (alert) {
            alert.style.transition = "opacity 0.5s";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }
    }, 3000);
</script>


@endsection
