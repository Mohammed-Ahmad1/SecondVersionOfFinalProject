<!-- resources/views/admin/orders.blade.php -->
@extends('layouts.admin')
@section('title', 'Order Management')
@section('page-title', 'Order Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i> Order Management</h5>
    </div>
    <div class="row mb-3">
        <div class="col-md-3">
            <select class="form-select">
                <option value="">All Status</option>
                <option>Pending</option>
                <option>Paid</option>
                <option>Shipped</option>
                <option>Delivered</option>
                <option>Canceled</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" placeholder="From Date">
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" placeholder="To Date">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Discount</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD-1001</td>
                    <td>John Doe</td>
                    <td>3</td>
                    <td>$45.97</td>
                    <td>$5.00</td>
                    <td><span class="badge bg-success">Delivered</span></td>
                    <td><span class="badge bg-success">Paid</span></td>
                    <td>2024-01-12</td>
                    <td>
                        <button class="btn btn-sm btn-info action-btn" data-bs-toggle="modal" data-bs-target="#orderDetailModal"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-primary action-btn"><i class="fas fa-print"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>#ORD-1002</td>
                    <td>Jane Smith</td>
                    <td>2</td>
                    <td>$29.98</td>
                    <td>$0.00</td>
                    <td><span class="badge bg-warning">Pending</span></td>
                    <td><span class="badge bg-info">Processing</span></td>
                    <td>2024-01-13</td>
                    <td>
                        <button class="btn btn-sm btn-info action-btn" data-bs-toggle="modal" data-bs-target="#orderDetailModal"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-success action-btn"><i class="fas fa-check"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection