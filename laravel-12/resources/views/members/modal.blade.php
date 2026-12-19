<!-- Create Member Modal -->
<div class="modal fade" id="createMemberModal" tabindex="-1" aria-labelledby="createMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('members.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="createMemberModalLabel">Add Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 row">
                    <label for="member_code" class="col-sm-3 col-form-label">Member Code</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="member_code" name="member_code" value="{{ old('member_code') }}" placeholder="Auto-generated if left empty" />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="member_name" class="col-sm-3 col-form-label">Full Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="member_name" name="name" value="{{ old('name') }}" required />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="member_email" class="col-sm-3 col-form-label">Email</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" id="member_email" name="email" value="{{ old('email') }}" />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="member_phone" class="col-sm-3 col-form-label">Phone</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="member_phone" name="phone" value="{{ old('phone') }}" required />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="member_address" class="col-sm-3 col-form-label">Address</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="member_address" name="address" rows="2">{{ old('address') }}</textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="member_points" class="col-sm-3 col-form-label">Points</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" id="member_points" name="points" value="{{ old('points', 0) }}" min="0" />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="member_status" class="col-sm-3 col-form-label">Status</label>
                    <div class="col-sm-9">
                        <select class="form-select" id="member_status" name="status" required>
                            <option value="Active" @selected(old('status', 'Active') === 'Active')>Active</option>
                            <option value="Inactive" @selected(old('status') === 'Inactive')>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Member</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Member Modal -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="editMemberForm" method="POST" action="" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title" id="editMemberModalLabel">Edit Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 row">
                    <label for="edit_member_code" class="col-sm-3 col-form-label">Member Code</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="edit_member_code" name="member_code" required />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="edit_member_name" class="col-sm-3 col-form-label">Full Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="edit_member_name" name="name" required />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="edit_member_email" class="col-sm-3 col-form-label">Email</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" id="edit_member_email" name="email" />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="edit_member_phone" class="col-sm-3 col-form-label">Phone</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="edit_member_phone" name="phone" required />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="edit_member_address" class="col-sm-3 col-form-label">Address</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="edit_member_address" name="address" rows="2"></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="edit_member_points" class="col-sm-3 col-form-label">Points</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" id="edit_member_points" name="points" min="0" />
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="edit_member_status" class="col-sm-3 col-form-label">Status</label>
                    <div class="col-sm-9">
                        <select class="form-select" id="edit_member_status" name="status" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Update Member</button>
            </div>
        </form>
    </div>
</div>
