<!-- resources/views/admin/coupons.blade.php -->
@extends('layouts.admin')
@section('title', 'Coupons & Discounts')
@section('page-title', 'Coupons & Discounts')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-tags me-2"></i> Coupons & Discounts</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCouponModal">
            <i class="fas fa-plus me-2"></i> Add Coupon
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Min Order</th>
                    <th>Usage Limit</th>
                    <th>Used</th>
                    <th>Expires</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>SAVE20</code></td>
                    <td>Percentage</td>
                    <td>20%</td>
                    <td>$50</td>
                    <td>1000</td>
                    <td>234</td>
                    <td>2024-02-28</td>
                    <td><span class="status-badge badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger action-btn"><i class="fas fa-ban"></i></button>
                    </td>
                </tr>
                <tr>
                    <td><code>FREESHIP</code></td>
                    <td>Fixed</td>
                    <td>$10</td>
                    <td>$30</td>
                    <td>500</td>
                    <td>456</td>
                    <td>2024-01-31</td>
                    <td><span class="status-badge badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger action-btn"><i class="fas fa-ban"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection