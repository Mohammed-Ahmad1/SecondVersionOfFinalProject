<!-- resources/views/admin/categories.blade.php -->
@extends('layouts.admin')
@section('title', 'Category Management')
@section('page-title', 'Category Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i> Category Management</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="fas fa-plus me-2"></i> Add Category
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Books Count</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Fiction</td>
                    <td>1,245</td>
                    <td><span class="status-badge badge-active">Active</span></td>
                    <td>2024-01-01</td>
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