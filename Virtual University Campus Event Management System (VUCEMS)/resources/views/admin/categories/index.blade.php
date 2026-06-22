@extends('layouts.app')

@section('title', 'Category Management - VUCEMS')
@section('page-title', 'Category Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Category Management</h4>
            <p class="text-muted mb-0">Manage event categories</p>
        </div>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus-circle me-1"></i>Add Category
        </button>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="categoryToast" class="toast align-items-center border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>
                    <span id="toastMessage">Action completed successfully!</span>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-tags me-2 text-primary"></i>
                Categories ({{ $categories->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @if($categories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th class="text-center">Events</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categoriesTable">
                        @foreach($categories as $index => $category)
                        <tr id="category-row-{{ $category->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-semibold">{{ $category->name }}</span>
                            </td>
                            <td>
                                @if($category->description)
                                    {{ $category->description }}
                                @else
                                    <span class="text-muted fst-italic">No description</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $category->events_count }}</span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Edit -->
                                    <button type="button" 
                                            class="btn btn-outline-primary"
                                            title="Edit"
                                            onclick="editCategory({{ $category->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <!-- Delete -->
                                    <button type="button" 
                                            class="btn btn-outline-danger"
                                            title="Delete"
                                            onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}', {{ $category->events_count }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No Categories Found</h5>
                <p class="text-muted">Start by adding your first category.</p>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle me-1"></i>Add First Category
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="addModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Add New Category
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="addName" class="form-label fw-semibold">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="addName" 
                               name="name" 
                               placeholder="Enter category name"
                               required>
                        <div class="invalid-feedback" id="addNameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="addDescription" class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea class="form-control" 
                                  id="addDescription" 
                                  name="description" 
                                  rows="3"
                                  placeholder="Enter category description (optional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus-circle me-1"></i>Add Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editModalLabel">
                    <i class="fas fa-edit me-2"></i>Edit Category
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="editCategoryId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editName" class="form-label fw-semibold">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="editName" 
                               name="name" 
                               placeholder="Enter category name"
                               required>
                        <div class="invalid-feedback" id="editNameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editDescription" class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea class="form-control" 
                                  id="editDescription" 
                                  name="description" 
                                  rows="3"
                                  placeholder="Enter category description (optional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Delete Category
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete this category?</p>
                <p class="fw-semibold text-danger mt-2 mb-0" id="deleteCategoryName"></p>
                <p class="text-muted small mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-1"></i>Yes, Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let deleteCategoryId = null;

// Show toast notification
function showToast(message, type = 'success') {
    const toast = document.getElementById('categoryToast');
    const toastMessage = document.getElementById('toastMessage');
    
    toast.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning');
    toast.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');
    
    toastMessage.textContent = message;
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

// Add Category Form Submit
document.getElementById('addForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = document.getElementById('addName').value;
    const description = document.getElementById('addDescription').value;
    
    fetch('{{ route('admin.categories.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ name, description })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('addModal')).hide();
            
            // Reset form
            document.getElementById('addForm').reset();
            
            // Add row to table
            const tbody = document.getElementById('categoriesTable');
            const rowCount = tbody.children.length + 1;
            const newRow = `
                <tr id="category-row-${data.category.id}">
                    <td>${rowCount}</td>
                    <td><span class="fw-semibold">${data.category.name}</span></td>
                    <td>${data.category.description || '<span class="text-muted fst-italic">No description</span>'}</td>
                    <td class="text-center"><span class="badge bg-primary">0</span></td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary" title="Edit" onclick="editCategory(${data.category.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteCategory(${data.category.id}, '${data.category.name}', 0)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.insertAdjacentHTML('beforeend', newRow);
            
            showToast(data.message, 'success');
        } else {
            showToast(data.message || 'Failed to add category', 'danger');
        }
    })
    .catch(error => {
        showToast('An error occurred', 'danger');
        console.error('Error:', error);
    });
});

// Edit Category
function editCategory(id) {
    fetch(`/admin/categories/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('editCategoryId').value = data.category.id;
                document.getElementById('editName').value = data.category.name;
                document.getElementById('editDescription').value = data.category.description || '';
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('editModal'));
                modal.show();
            }
        })
        .catch(error => {
            showToast('Failed to load category', 'danger');
            console.error('Error:', error);
        });
}

// Edit Category Form Submit
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('editCategoryId').value;
    const name = document.getElementById('editName').value;
    const description = document.getElementById('editDescription').value;
    
    fetch(`/admin/categories/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ name, description })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            
            // Update row in table
            const row = document.getElementById(`category-row-${id}`);
            if (row) {
                row.children[1].innerHTML = `<span class="fw-semibold">${data.category.name}</span>`;
                row.children[2].innerHTML = data.category.description || '<span class="text-muted fst-italic">No description</span>';
            }
            
            showToast(data.message, 'success');
        } else {
            showToast(data.message || 'Failed to update category', 'danger');
        }
    })
    .catch(error => {
        showToast('An error occurred', 'danger');
        console.error('Error:', error);
    });
});

// Delete Category
function deleteCategory(id, name, eventsCount) {
    if (eventsCount > 0) {
        showToast(`Cannot delete '${name}' because it has ${eventsCount} event(s) associated with it.`, 'danger');
        return;
    }
    
    deleteCategoryId = id;
    document.getElementById('deleteCategoryName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Confirm Delete
document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (!deleteCategoryId) return;
    
    fetch(`/admin/categories/${deleteCategoryId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            
            // Remove row from table
            const row = document.getElementById(`category-row-${deleteCategoryId}`);
            if (row) {
                row.remove();
            }
            
            showToast(data.message, 'success');
        } else {
            showToast(data.message, 'danger');
        }
        
        deleteCategoryId = null;
    })
    .catch(error => {
        showToast('An error occurred', 'danger');
        console.error('Error:', error);
    });
});
</script>
@endpush
