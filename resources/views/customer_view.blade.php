@extends('layouts.main')

@section('main-section')
<div class="container">
    <h2 class="text-center mb-4">Customer List</h2>
        <a href="{{ route('customer.submit') }}">
        <button class="btn btn-primary d-inline-block m-2 float-end">Add New Customer</button>
    </a>
    <table class="table table-bordered" border="1" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>State</th>
                <th>Country</th>
                <th>Address</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->gender == 'm' ? 'Male' : 'Female' }}</td>
                <td>{{ $customer->dob }}</td>
                <td>{{ $customer->state }}</td>
                <td>{{ $customer->country }}</td>
                <td>{{ $customer->address }}</td>
                <td>{{ $customer->status == '1' ? 'Active' : 'Inactive' }}</td>
                <td>

                    <a href="{{route('customer.edit',['id'=>$customer->customer_id])}}">
                    <button class="btn btn-sm btn-outline-info">Edit</button>
                    </a>
                    <a href="{{route('customer.delete',['id'=>$customer->customer_id])}}" onclick="return confirm('Are you sure you want to delete this customer?')">
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection