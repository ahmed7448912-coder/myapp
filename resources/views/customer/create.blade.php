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
            <form action="{{route('customer.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col">
                        <label>First Name</label>
                        <input type="text" class="form-control" name="first_name" value="{{old('first_name')}}">
                    </div>
                    <div class="col">
                        <label>Last Name</label>
                        <input type="text" class="form-control" name="last_name" value="{{old('last_name')}}">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label>image</label>
                        <input type="file" class="form-control" name="image">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label>Date of Birth</label>
                        <input type="date" class="form-control" name="Date_of_Birth" value="{{old('Date_of_Birth')}}">
                    </div>
                    <div class="col">
                        <label>Phone Number</label>
                        <input type="text" class="form-control" name="phone" value="{{old('phone')}}">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" value="{{old('email')}}">
                </div>

                <div class="mb-3">
                    <label>BAN</label>
                    <input type="text" class="form-control" name="BAN" value="{{old('BAN')}}">
                </div>

                <button type="submit" class="btn btn-success">Save Customer</button>
                <a href="{{route('home')}}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection