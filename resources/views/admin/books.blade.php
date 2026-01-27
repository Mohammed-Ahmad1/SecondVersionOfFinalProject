@extends('layouts.admin')
@section('title', 'Book Management')
@section('page-title', 'Book Management')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-book me-2"></i> Book Management</h5>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Add Book
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" id="success-alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTERS --}}
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    class="form-control"
                    id="searchBooks"
                    placeholder="Search by title, ISBN, author..."
                >
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filterCategory">
                <option value="">All Categories</option>
                @foreach($books->pluck('category.name')->unique()->filter() as $category)
                    <option value="{{ strtolower($category) }}">{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filterStock">
                <option value="">All Stock Status</option>
                <option value="in">In Stock</option>
                <option value="low">Low Stock</option>
                <option value="out">Out of Stock</option>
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
                    <th>Author</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="booksTableBody">
                @forelse($books as $book)
                @php
                    $stockType = $book->stock_quantity > 10 ? 'in' : ($book->stock_quantity > 0 ? 'low' : 'out');
                @endphp
                <tr
                    data-title="{{ strtolower($book->title) }}"
                    data-isbn="{{ strtolower($book->isbn) }}"
                    data-author="{{ strtolower($book->author->name ?? '') }}"
                    data-category="{{ strtolower($book->category->name ?? '') }}"
                    data-stock="{{ $stockType }}"
                >
                    <td class="text-center">{{ $book->id }}</td>
                    
                    <td class="text-center">
                        @if($book->cover_image)
                            <img src="{{ asset('uploads/books/' . $book->cover_image) }}"
                                 class="img-thumbnail"
                                 style="width:50px;height:70px;object-fit:cover;border-radius:4px;">
                        @else
                            <div class="bg-light border rounded"
                                 style="width:50px;height:70px;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-book text-muted"></i>
                            </div>
                        @endif
                    </td>
                    
                    <td style="max-width: 200px;" class="text-truncate fw-bold">
                        {{ $book->title }}
                      
                    </td>
                    
                    <td style="max-width: 150px;" class="text-truncate">{{ $book->author->name ?? 'N/A' }}</td>
                    <td style="max-width: 150px;" class="text-truncate">{{ $book->category->name ?? 'N/A' }}</td>
                    
                    <td class="text-center">
                        @if($book->activeDiscount)
                            <div class="text-decoration-line-through text-muted small">
                                ${{ number_format($book->price, 2) }}
                            </div>
                        @endif
                        <div class="fw-bold text-primary">
                            ${{ number_format($book->final_price, 2) }}
                        </div>
                    </td>
                    
                    <td class="text-center">
                        @if($book->stock_quantity > 10)
                            <span class="badge bg-success">{{ $book->stock_quantity }}</span>
                        @elseif($book->stock_quantity > 0)
                            <span class="badge bg-warning">{{ $book->stock_quantity }}</span>
                        @else
                            <span class="badge bg-danger">Out</span>
                        @endif
                    </td>
                    
                   
                    
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                    type="button" 
                                    id="actionMenu{{ $book->id }}" 
                                    data-bs-toggle="dropdown" 
                                    aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionMenu{{ $book->id }}">
                                <li>
                                    <a class="dropdown-item text-info" href="{{ route('admin.books.show', $book->id) }}">
                                        <i class="fas fa-eye me-2"></i> View Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-warning" href="{{ route('admin.books.edit', $book->id) }}">
                                        <i class="fas fa-edit me-2"></i> Edit Book
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @if($book->activeDiscount)
                                    <li>
                                        <button class="dropdown-item text-warning edit-discount-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#discountModal"
                                                data-book-id="{{ $book->id }}"
                                                data-discount-type="{{ $book->activeDiscount->discount_type }}"
                                                data-discount-amount="{{ $book->activeDiscount->discount_amount }}"
                                                data-valid-until="{{ $book->activeDiscount->valid_until ? $book->activeDiscount->valid_until->format('Y-m-d\TH:i') : '' }}">
                                            <i class="fas fa-tag me-2"></i> Edit Discount
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-danger remove-discount-btn"
                                                data-book-id="{{ $book->id }}"
                                                data-book-title="{{ $book->title }}">
                                            <i class="fas fa-trash me-2"></i> Remove Discount
                                        </button>
                                    </li>
                                @else
                                    <li>
                                        <button class="dropdown-item text-success add-discount-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#discountModal"
                                                data-book-id="{{ $book->id }}">
                                            <i class="fas fa-tag me-2"></i> Add Discount
                                        </button>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button class="dropdown-item text-danger delete-book-btn"
                                            data-book-title="{{ $book->title }}"
                                            data-delete-url="{{ route('admin.books.destroy', $book->id) }}">
                                        <i class="fas fa-trash me-2"></i> Delete Book
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="fas fa-book-open fa-3x text-muted mb-2 d-block"></i>
                        <p class="text-muted mb-0">No books found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Book pagination">
            <ul class="pagination pagination-sm">
                {{-- Previous --}}
                @if ($books->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">« Previous</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $books->previousPageUrl() }}" rel="prev">« Previous</a>
                    </li>
                @endif
                {{-- Next --}}
                @if ($books->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $books->nextPageUrl() }}" rel="next">Next »</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">Next »</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</div>

{{-- DISCOUNT MODAL --}}
<div class="modal fade" id="discountModal" tabindex="-1" aria-labelledby="discountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="discountForm" method="POST">
                @csrf
                {{-- @method('POST') is not needed for POST --}}
                <div class="modal-header">
                    <h5 class="modal-title" id="discountModalLabel">Add Discount</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="book_id" name="book_id">
                    
                    <div class="mb-3">
                        <label for="discount_type" class="form-label">Discount Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="discount_type" name="discount_type" required>
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount ($)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="discount_amount" class="form-label">Discount Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control" id="discount_amount" name="discount_amount" required>
                        <div class="form-text">For percentage: 0-100. For fixed: cannot exceed book price.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="valid_until" class="form-label">Valid Until (Optional)</label>
                        <input type="datetime-local" class="form-control" id="valid_until" name="valid_until">
                        <div class="form-text">Leave blank for no expiration</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Apply Discount</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- HIDDEN FORM FOR REMOVE DISCOUNT --}}
<form id="removeDiscountForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('styles')
<style>
.table-container {
    margin-top: 20px;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

.search-box {
    position: relative;
}

.search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
}

.search-box input {
    padding-left: 36px;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 500;
}

.badge-active {
    background-color: #28a745;
    color: white;
}

.badge-inactive {
    background-color: #dc3545;
    color: white;
}

.img-thumbnail {
    padding: 0;
    border: none;
    background: #f8f9fa;
}

.dropdown-menu {
    min-width: 180px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.dropdown-item {
    padding: 8px 16px;
    font-size: 0.9rem;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
}

.dropdown-item i {
    width: 20px;
    text-align: center;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-container {
        overflow-x: auto;
    }
    
    table th,
    table td {
        font-size: 0.85rem;
        padding: 8px 10px;
    }
    
    .table-header h5 {
        font-size: 1.1rem;
    }
    
    .btn-sm {
        padding: 4px 8px;
        font-size: 0.75rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    // Existing filter functionality
    const search = document.getElementById('searchBooks');
    const category = document.getElementById('filterCategory');
    const stock = document.getElementById('filterStock');
    const rows = document.querySelectorAll('#booksTableBody tr');

    function filterBooks() {
        const s = search.value.toLowerCase();
        const c = category.value;
        const st = stock.value;
        
        rows.forEach(row => {
            if (!row.dataset.title) return;
            
            const title = row.dataset.title;
            const isbn = row.dataset.isbn;
            const author = row.dataset.author;
            const cat = row.dataset.category;
            const stockType = row.dataset.stock;
            
            const matchSearch = title.includes(s) || isbn.includes(s) || author.includes(s);
            const matchCategory = c === '' || c === cat;
            const matchStock = st === '' || st === stockType;
            
            row.style.display = (matchSearch && matchCategory && matchStock) ? '' : 'none';
        });
    }
    
    search.addEventListener('input', filterBooks);
    category.addEventListener('change', filterBooks);
    stock.addEventListener('change', filterBooks);
    
    // DISCOUNT MODAL HANDLING
    const discountForm = document.getElementById('discountForm');
    const modalTitle = document.getElementById('discountModalLabel');
    
    // Handle Add/Edit Discount button clicks
    document.querySelectorAll('.add-discount-btn, .edit-discount-btn').forEach(button => {
        button.addEventListener('click', function() {
            const bookId = this.getAttribute('data-book-id');
            const isEdit = this.classList.contains('edit-discount-btn');
            
            // Reset form and set mode
            discountForm.reset();
            modalTitle.textContent = isEdit ? 'Edit Discount' : 'Add Discount';
            discountForm.action = `/admin/books/${bookId}/discount`;
            document.getElementById('book_id').value = bookId;
            
            // Pre-fill if editing
            if (isEdit) {
                document.getElementById('discount_type').value = this.getAttribute('data-discount-type');
                document.getElementById('discount_amount').value = this.getAttribute('data-discount-amount');
                const validUntil = this.getAttribute('data-valid-until');
                if (validUntil) document.getElementById('valid_until').value = validUntil;
            }
        });
    });
    
    // Handle Remove Discount button clicks
    document.querySelectorAll('.remove-discount-btn').forEach(button => {
        button.addEventListener('click', function() {
            const bookId = this.getAttribute('data-book-id');
            const bookTitle = this.getAttribute('data-book-title');
            
            if (confirm(`Remove discount from "${bookTitle}"? This action cannot be undone.`)) {
                const form = document.getElementById('removeDiscountForm');
                form.action = `/admin/books/${bookId}/discount`;
                form.submit();
            }
        });
    });
    
    // Handle Delete Book button clicks
    document.querySelectorAll('.delete-book-btn').forEach(button => {
        button.addEventListener('click', function() {
            const bookTitle = this.getAttribute('data-book-title');
            const deleteUrl = this.getAttribute('data-delete-url');
            
            if (confirm(`Are you sure you want to delete "${bookTitle}"? This action cannot be undone.`)) {
                window.location.href = deleteUrl;
            }
        });
    });
    
    // Auto-close alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
@endpush