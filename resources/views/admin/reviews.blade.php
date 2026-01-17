<!-- resources/views/admin/reviews.blade.php -->
extends('layouts.admin')
@section('title', 'Reviews & Ratings')
@section('page-title', 'Reviews & Ratings')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-star me-2"></i> Reviews & Ratings</h5>
    </div>
    <div class="row mb-3">
        <div class="col-md-3">
            <select class="form-select">
                <option value="">All Reviews</option>
                <option>Pending Approval</option>
                <option>Approved</option>
                <option>Rejected</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">All Ratings</option>
                <option>5 Stars</option>
                <option>4 Stars</option>
                <option>3 Stars</option>
                <option>2 Stars</option>
                <option>1 Star</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Book</th>
                    <th>User</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>The Great Gatsby</td>
                    <td>John Doe <span class="badge bg-success ms-1">Verified</span></td>
                    <td>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </td>
                    <td>Excellent book! Highly recommended...</td>
                    <td><span class="badge bg-warning">Pending</span></td>
                    <td>2024-01-13</td>
                    <td>
                        <button class="btn btn-sm btn-success action-btn"><i class="fas fa-check"></i></button>
                        <button class="btn btn-sm btn-danger action-btn"><i class="fas fa-times"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>1984</td>
                    <td>Jane Smith <span class="badge bg-success ms-1">Verified</span></td>
                    <td>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="far fa-star text-warning"></i>
                    </td>
                    <td>Great dystopian novel...</td>
                    <td><span class="badge bg-success">Approved</span></td>
                    <td>2024-01-12</td>
                    <td>
                        <button class="btn btn-sm btn-danger action-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection