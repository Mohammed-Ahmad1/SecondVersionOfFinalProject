@extends('layouts.admin')
@section('title', 'Author Details: ' . $author->name)
@section('page-title', 'Author Details')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Author Details</h5>
        <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">Back to Authors</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="mb-3">
                    <strong>Author Name:</strong> {{ $author->name }}
                </div>

                @if($author->biography)
                    <div class="mb-3">
                        <strong>Biography:</strong>
                        <p>{{ $author->biography }}</p>
                    </div>
                @endif

                <div class="mb-3">
                    <strong>Books Count:</strong> 
                    {{ $author->books->count() ?? 0 }} {{-- Use collection count --}}
                </div>

                <div class="mb-3">
                    <strong>Added:</strong> {{ $author->created_at->format('Y-m-d') }}
                </div>

                @if($author->books->count() > 0)
                    <div class="mt-4">
                        <h6>Books by {{ $author->name }}:</h6>
                        <ul class="list-group">
                            @foreach($author->books as $book)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $book->title }}
                                    <span class="badge bg-primary rounded-pill">{{ $book->created_at->format('Y') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="mt-4">
                        <p>No books found for this author.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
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
