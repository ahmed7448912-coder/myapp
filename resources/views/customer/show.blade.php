@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Customer Details</h3>
        <a href="{{route('home')}}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Customer Information</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th class="table-light" style="width: 30%;">Image</th>
                        <td>
                            @if($customer->image)
                            <img src="{{asset($customer->image)}}" alt="Customer Image" class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                            <span class="text-muted">No Image</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="table-light">First Name</th>
                        <td>{{$customer->first_name}}</td>
                    </tr>
                    <tr>
                        <th class="table-light">Last Name</th>
                        <td>{{$customer->last_name}}</td>
                    </tr>
                    <tr>
                        <th class="table-light">Date of Birth</th>
                        <td>{{$customer->Date_of_Birth}}</td>
                    </tr>
                    <tr>
                        <th class="table-light">Phone Number</th>
                        <td>{{$customer->phone}}</td>
                    </tr>
                    <tr>
                        <th class="table-light">Email Address</th>
                        <td><a href="mailto:{{$customer->email}}">{{$customer->email}}</a></td>
                    </tr>
                    <tr>
                        <th class="table-light">Bank Account Number (BAN)</th>
                        <td>{{$customer->BAN}}</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4">
                <a href="{{route('customer.edit', $customer->id)}}" class="btn btn-warning">
                    <i class="fa fa-edit"></i> Edit Details
                </a>
            </div>
        </div>
    </div>
</div>
@endsection