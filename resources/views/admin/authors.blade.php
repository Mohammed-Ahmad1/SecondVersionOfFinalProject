<!-- resources/views/admin/authors.blade.php -->
@extends('layouts.admin')
@section('title', 'Author Management')
@section('page-title', 'Author Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i> Author Management</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAuthorModal">
            <i class="fas fa-plus me-2"></i> Add Author
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Author Name</th>
                    <th>Bio</th>
                    <th>Books Count</th>
                    <th>Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>F. Scott Fitzgerald</td>
                    <td>American novelist...</td>
                    <td>12</td>
                    <td>2024-01-05</td>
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