<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('categories.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="createCategoryModalLabel">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="category_name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="category_name" name="name" value="{{ old('name') }}" required />
                </div>
                <div class="mb-3">
                    <label for="category_description" class="form-label">Description</label>
                    <textarea class="form-control" id="category_description" name="description" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0" />
                    <input class="form-check-input" type="checkbox" role="switch" id="category_is_active" name="is_active" value="1" checked />
                    <label class="form-check-label" for="category_is_active">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editCategoryForm" method="POST" action="" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_category_name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="edit_category_name" name="name" required />
                </div>
                <div class="mb-3">
                    <label for="edit_category_description" class="form-label">Description</label>
                    <textarea class="form-control" id="edit_category_description" name="description" rows="3"></textarea>
                </div>
                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0" />
                    <input class="form-check-input" type="checkbox" role="switch" id="edit_category_is_active" name="is_active" value="1" />
                    <label class="form-check-label" for="edit_category_is_active">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Update Category</button>
            </div>
        </form>
    </div>
</div>
