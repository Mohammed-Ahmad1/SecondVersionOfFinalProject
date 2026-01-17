<!-- resources/views/admin/books.blade.php -->
@extends('layouts.admin')
@section('title', 'Book Management')
@section('page-title', 'Book Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-book me-2"></i> Book Management</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
            <i class="fas fa-plus me-2"></i> Add Book
        </button>
    </div>
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Search by title, ISBN, author...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">All Categories</option>
                <option>Fiction</option>
                <option>Non-Fiction</option>
                <option>Science</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">All Stock Status</option>
                <option>In Stock</option>
                <option>Low Stock</option>
                <option>Out of Stock</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>ISBN</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>101</td>
                    <td><div style="width:40px;height:50px;background:#ddd;border-radius:3px;"></div></td>
                    <td>The Great Gatsby</td>
                    <td>978-0-7432</td>
                    <td>F. Scott Fitzgerald</td>
                    <td>Fiction</td>
                    <td>$15.99</td>
                    <td><span class="badge bg-success">234</span></td>
                    <td><i class="fas fa-star text-warning"></i> 4.5</td>
                    <td><span class="status-badge badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-info action-btn"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger action-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>102</td>
                    <td><div style="width:40px;height:50px;background:#ddd;border-radius:3px;"></div></td>
                    <td>1984</td>
                    <td>978-0-4516</td>
                    <td>George Orwell</td>
                    <td>Fiction</td>
                    <td>$13.99</td>
                    <td><span class="badge bg-warning">8</span></td>
                    <td><i class="fas fa-star text-warning"></i> 4.7</td>
                    <td><span class="status-badge badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-info action-btn"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger action-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection