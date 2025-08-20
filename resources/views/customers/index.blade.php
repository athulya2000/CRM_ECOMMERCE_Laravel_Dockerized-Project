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
                    <h5 class="col-12 text-center fw-normal">Customers</h5>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <a href="{{ route('customers.create') }}" class="btn btn-primary">Add Customer</a>
                        <div class="d-flex align-items-center">
                        <form method="GET" action="{{ route('customers.index') }}" class="d-none d-md-flex ms-4">
                            <input name="search" type="search" placeholder="Search" value="{{ request('search') }}" class="form-control border">
                        </form>
                        <a href="{{ route('customers.export') }}" class="btn btn-primary ms-3">Export CSV</a>
                        </div>
                    </div>
                    

                    <div class="table-responsive">
                        <table id="myTable" class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Sl No.</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($customers->count() > 0)
                                @foreach ( $customers as $index => $customer )
                                <tr>
                                    <td>{{ ($customers->currentPage() - 1) * $customers->perPage() + $index + 1 }}</td>
                                    <td>{{$customer->name}}</td>
                                    <td>{{$customer->email}}</td>
                                    <td>{{$customer->phone}}</td>
                                    <td>{{$customer->address}}</td>
                                    <td>{{$customer->status}}</td>
                                    <td>
                                        <div class="d-flex action">
                                            <a class="btn text-secondary edit" href="{{ route('customers.edit', $customer->id) }}">
                                                <i class="fa fa-pen">Edit</i>
                                            </a>
                                            <button type="button" class="btn text-secondary delete" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal{{$customer->id}}">
                                                <i class="fa fa-trash">Delete</i>
                                            </button>
                                        </div>
                                    </td>
                                    
                                </tr>   
                                <!-- DELETE Modal -->
                                <div class="modal fade" id="confirmDeleteModal{{$customer->id}}" tabindex="-1" aria-labelledby="confirmDeleteModalLabel{{$customer->id}}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="{{ route('customers.destroy', $customer->id) }}">
                                                @csrf
                                                @method('DELETE')
                                            <div class="modal-body">
                                                Are you sure you want to delete this customer?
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
                                    <td colspan="7" class="text-center">No customers found.</td>
                                </tr>
                            @endif   
                            </tbody>
                        </table>
                        <div aria-label="Page navigation">
                            <ul class="pagination justify-content-center mt-3">
                                {{-- Previous Page Link --}}
                                @if ($customers->onFirstPage())
                                    <li class="page-item disabled">
                                        <a class="page-link">Previous</a>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $customers->previousPageUrl() }}">Previous</a>
                                    </li>
                                @endif
                        
                                {{-- Pagination Elements --}}
                                @foreach ($customers->getUrlRange(1, $customers->lastPage()) as $page => $url)
                                    @if ($page == $customers->currentPage())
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
                                @if ($customers->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $customers->nextPageUrl() }}">Next</a>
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
