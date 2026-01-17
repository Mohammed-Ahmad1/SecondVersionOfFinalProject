<!-- resources/views/admin/stock.blade.php -->
@extends('layouts.admin')
@section('title', 'Stock Management')
@section('page-title', 'Stock Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-boxes me-2"></i> Stock Management</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
            <i class="fas fa-edit me-2"></i> Adjust Stock
        </button>
    </div>
    <div class="row mb-3">
        <div class="col-md-3">
            <select class="form-select">
                <option value="">All Stock Levels</option>
                <option>In Stock (&gt;50)</option>
                <option>Low Stock (&lt;50)</option>
                <option>Out of Stock (0)</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Book ID</th>
                    <th>Title</th>
                    <th>Current Stock</th>
                    <th>Sold (30d)</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>101</td>
                    <td>The Great Gatsby</td>
                    <td><span class="badge bg-success">234</span></td>
                    <td>45</td>
                    <td><span class="status-badge badge-active">In Stock</span></td>
                    <td>2024-01-10</td>
                    <td>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-info action-btn"><i class="fas fa-history"></i></button>
                    </td>
                </tr>
                <tr class="table-warning">
                    <td>102</td>
                    <td>1984</td>
                    <td><span class="badge bg-warning">8</span></td>
                    <td>67</td>
                    <td><span class="status-badge badge-pending">Low Stock</span></td>
                    <td>2024-01-12</td>
                    <td>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-info action-btn"><i class="fas fa-history"></i></button>
                    </td>
                </tr>
                <tr class="table-danger">
                    <td>103</td>
                    <td>To Kill a Mockingbird</td>
                    <td><span class="badge bg-danger">0</span></td>
                    <td>89</td>
                    <td><span class="status-badge badge-inactive">Out of Stock</span></td>
                    <td>2024-01-13</td>
                    <td>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-info action-btn"><i class="fas fa-history"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection