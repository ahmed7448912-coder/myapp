@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Create Customer</h3>
    @if($errors->any())
    @foreach($errors->all() as $error)
    <div class="alert alert-danger">{{$error}}</div>
    @endforeach
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{route('customer.update',$customer->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col">
                        <label>First Name</label>
                        <input type="text" class="form-control" name="first_name" value="{{$customer->first_name}}">
                    </div>
                    <div class="col">
                        <label>Last Name</label>
                        <input type="text" class="form-control" name="last_name" value="{{$customer->last_name}}">
                    </div>
                </div>
                <div class="row mb-3">
                    <img style="width: 100px; height: 100px;" src="{{asset($customer->image)}}" alt="">
                    <div class="col">
                        <label>image</label>
                        <input type="file" class="form-control" name="image">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label>Date of Birth</label>
                        <input type="date" class="form-control" name="Date_of_Birth" value="{{$customer->Date_of_Birth}}">
                    </div>
                    <div class="col">
                        <label>Phone Number</label>
                        <input type="text" class="form-control" name="phone" value="{{$customer->phone}}">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" value="{{$customer->email}}">
                </div>

                <div class="mb-3">
                    <label>BAN</label>
                    <input type="text" class="form-control" name="BAN" value="{{$customer->BAN}}">
                </div>

                <a href="{{route('home')}}"><button type="submit" class="btn btn-success">update Customer</button></a>
                <a href="{{route('home')}}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection