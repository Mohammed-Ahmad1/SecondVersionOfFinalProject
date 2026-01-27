@extends('layouts.admin')
@section('title', 'Author Management')
@section('page-title', 'Author Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i> Author Management</h5>
        <a href="{{ route('admin.authors.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Add Author
        </a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Author Name</th>
                    <th>Bio</th>
                    <th>Books Count</th>
                    <th>Added</th>
                    <th class="text-nowrap">Actions</th> <!-- Prevent wrapping -->
                </tr>
            </thead>
            <tbody>
                @forelse($authors as $author)
                <tr>
                    <td>{{ $author->id }}</td>
                    <td>{{ $author->name }}</td>
                    <td style="max-width: 200px;" class="text-truncate">{{ $author->biography ?? 'N/A' }}</td>
                    <td>{{ $author->books_count }}</td>
                    <td>{{ $author->created_at->format('Y-m-d') }}</td>
                    <td class="text-nowrap">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.authors.show', $author->id) }}" class="btn btn-sm btn-info action-btn">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            
                            <!-- SweetAlert Delete Button -->
                            <button type="button" 
                                    class="btn btn-sm btn-danger action-btn delete-author-btn" 
                                    data-author-id="{{ $author->id }}"
                                    data-author-name="{{ $author->name }}"
                                    data-books-count="{{ $author->books_count }}"
                                    data-delete-url="{{ route('admin.authors.destroy', $author->id) }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No authors found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>




    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Category pagination">
            <ul class="pagination pagination-sm">
                {{-- Previous --}}
                @if ($authors->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">« Previous</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $authors->previousPageUrl() }}" rel="prev">« Previous</a>
                    </li>
                @endif

                {{-- Next --}}
                @if ($authors->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $authors->nextPageUrl() }}" rel="next">Next »</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">Next »</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>












@endsection

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss success alert after 3 seconds
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
        setTimeout(() => {
            successAlert.classList.remove('show');
            successAlert.classList.add('fade');
            setTimeout(() => successAlert.remove(), 150);
        }, 3000);
    }

    // Handle delete button click
    document.querySelectorAll('.delete-author-btn').forEach(button => {
        button.addEventListener('click', function() {
            const authorId = this.getAttribute('data-author-id');
            const authorName = this.getAttribute('data-author-name');
            const booksCount = parseInt(this.getAttribute('data-books-count'));
            const deleteUrl = this.getAttribute('data-delete-url');
            
            let title = 'Are you sure?';
            let text = `You won't be able to revert "${authorName}"!`;
            let icon = 'warning';
            let confirmButtonText = 'Yes, delete it!';
            let showCancelButton = true;
            let confirmButtonColor = '#d33';
            
            // If author has books, show warning and disable deletion
            if (booksCount > 0) {
                title = 'Cannot Delete Author!';
                text = `This author has ${booksCount} book(s) associated with them. Please reassign or delete the books first.`;
                icon = 'error';
                confirmButtonText = 'OK';
                showCancelButton = false;
                confirmButtonColor = '#3085d6';
            }
            
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: showCancelButton,
                confirmButtonColor: confirmButtonColor,
                cancelButtonColor: '#3085d6',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed && booksCount === 0) {
                    // Create and submit delete form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = deleteUrl;
                    
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;
                    
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    
                    form.appendChild(csrfInput);
                    form.appendChild(methodInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush