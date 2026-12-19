<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('users.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="user_name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="user_name" name="name" value="{{ old('name') }}" required />
                </div>
                <div class="mb-3">
                    <label for="user_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="user_email" name="email" value="{{ old('email') }}" required />
                </div>
                <div class="mb-3">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="user_password" name="password" minlength="8" required />
                </div>
                <div class="mb-3">
                    <label for="user_password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="user_password_confirmation" name="password_confirmation" minlength="8" required />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save User</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editUserForm" method="POST" action="" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_user_name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="edit_user_name" name="name" required />
                </div>
                <div class="mb-3">
                    <label for="edit_user_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="edit_user_email" name="email" required />
                </div>
                <div class="mb-3">
                    <label for="edit_user_password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="edit_user_password" name="password" minlength="8" />
                    <div class="form-text">Leave empty to keep the current password.</div>
                </div>
                <div class="mb-3">
                    <label for="edit_user_password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="edit_user_password_confirmation" name="password_confirmation" minlength="8" />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Update User</button>
            </div>
        </form>
    </div>
</div>
