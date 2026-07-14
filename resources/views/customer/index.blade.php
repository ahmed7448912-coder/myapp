@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Customers</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{route('customer.create')}}" class="btn btn-primary">
            <i class="fa fa-plus"></i> +Create Customer
        </a>

        <form action="{{route('customer.index')}}" method="GET" class="d-flex gap-2">
            <input type="text" class="form-control" placeholder="Search anything..." style="width:250px;" name="search" value="{{request()->search}}">

            <select class="form-select" style="width:150px;" name="order">
                <option value="desc" @selected(request()->order == 'desc')>Newest to Old</option>
                <option value="asc" @selected(request()->order == 'asc')>Oldest to New</option>
            </select>

            <button type="submit" class="btn btn-secondary">Apply</button>
            <a href="{{route('customer.trash')}}" class="btn btn-outline-secondary">Trash</a>
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Date of Birth</th>
                        <th>Phone Number</th>
                        <th>Email</th>
                        <th>BAN</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <th scope="row">{{$loop->iteration}}</th>
                        <td>{{$customer->first_name}}</td>
                        <td>{{$customer->last_name}}</td>
                        <td>{{$customer->Date_of_Birth}}</td>
                        <td>{{$customer->phone}}</td>
                        <td>{{$customer->email}}</td>
                        <td>{{$customer->BAN}}</td>
                        <td>
                            <a href="{{route('customer.show',$customer->id)}}"><button class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i>view</button></a>
                            <a href="{{route('customer.edit',$customer->id)}}"><button class="btn btn-sm btn-outline-warning"><i class="fa fa-edit"></i>edit</button></a>
                            <form action="{{route('customer.destroy',$customer->id)}}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i> delete
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection