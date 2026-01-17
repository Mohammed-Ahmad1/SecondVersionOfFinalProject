<!-- resources/views/admin/users.blade.php -->
@extends('layouts.admin')
@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i> User Management</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-plus me-2"></i> Add User
        </button>
    </div>
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" id="searchUsers" placeholder="Search by name, email, phone...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filterVerified">
                <option value="">All Users</option>
                <option value="1">Verified</option>
                <option value="0">Unverified</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filterActive">
                <option value="">All Status</option>
                <option value="1">Active</option>
                <option value="0">Blocked</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Verified</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <tr>
                    <td>001</td>
                    <td>John Doe</td>
                    <td>john@example.com</td>
                    <td>+1234567890</td>
                    <td><span class="status-badge badge-verified">Verified</span></td>
                    <td><span class="status-badge badge-active">Active</span></td>
                    <td>2024-01-10</td>
                    <td>
                        <button class="btn btn-sm btn-warning action-btn"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger action-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection