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
                    <h5 class="col-12 text-center fw-normal">Orders</h5>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <a href="{{ route('orders.create') }}" class="btn btn-primary">Add Order</a>
                        <div class="d-flex align-items-center">
                            <form method="GET" action="{{ route('orders.index') }}" class="d-flex align-items-center gap-3">
                                <!-- Search Input -->
                                <input name="customer_name" type="text" placeholder="Search" value="{{ request('customer_name') }}" class="form-control border">
                            
                                <!-- Status Dropdown -->
                                <select name="status" class="form-control border">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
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
                                    <th scope="col">Order Number</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Total Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($orders->count() > 0)
                                @foreach ( $orders as $index => $order )
                                <tr>
                                    <td>{{ ($orders->currentPage() - 1) * $orders->perPage() + $index + 1 }}</td>
                                    <td>{{$order->order_number}}</td>
                                    <td>{{$order->customer->name}}</td>
                                    <td>{{ number_format($order->total_amount, 2) }}</td>
                                    <td>{{$order->status}}</td>
                                    <td>{{$order->created_at->format('d-m-Y H:i A') }}</td>
                                    <td>
                                        <div class="d-flex action">
                                            {{-- <a class="btn text-secondary edit" href="{{ route('orders.edit', $order->id) }}">
                                                <i class="fa fa-pen">Edit</i>
                                            </a> --}}
                                            <button type="button" class="btn text-secondary delete" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal{{$order->id}}">
                                                <i class="fa fa-trash">Delete</i>
                                            </button>
                                        </div>
                                    </td>
                                    
                                </tr>   
                                <!-- DELETE Modal -->
                                <div class="modal fade" id="confirmDeleteModal{{$order->id}}" tabindex="-1" aria-labelledby="confirmDeleteModalLabel{{$order->id}}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="{{ route('orders.destroy', $order->id) }}">
                                                @csrf
                                                @method('DELETE')
                                            <div class="modal-body">
                                                Are you sure you want to delete this order?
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
                                    <td colspan="7" class="text-center">No orders found.</td>
                                </tr>
                            @endif   
                            </tbody>
                        </table>
                        <div aria-label="Page navigation">
                            <ul class="pagination justify-content-center mt-3">
                                {{-- Previous Page Link --}}
                                @if ($orders->onFirstPage())
                                    <li class="page-item disabled">
                                        <a class="page-link">Previous</a>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $orders->previousPageUrl() }}">Previous</a>
                                    </li>
                                @endif
                        
                                {{-- Pagination Elements --}}
                                @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                                    @if ($page == $orders->currentPage())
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
                                @if ($orders->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $orders->nextPageUrl() }}">Next</a>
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
