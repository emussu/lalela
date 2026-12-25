@extends('dashboard.layout')

@section('content')

        <!-- Page Content -->
        <div class="flex-1 overflow-y-auto p-6 md:p-8">

            @if ($errors->any())
                <div class="alert alert-warning">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- System Settings Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between flex-wrap align-items-center">
                            <h4 class="card-title mb-0">System Settings</h4>
                            <div class="d-flex flex-wrap gap-2">
                                <!-- New Permission Button -->
                                <a href="#" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#permissionModal">
                                    <i class="btn-inner">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </i>
                                    <span>New Permission</span>
                                </a>

                                <!-- New User Group Button -->
                                <a href="#" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#userGroupModal">
                                    <i class="btn-inner">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </i>
                                    <span>New User Group</span>
                                </a>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <form action="{{ route('saveRolePermissions') }}" method="POST">
                                    @csrf
                                    <table class="table table-bordered text-center align-middle">
                                        <thead>
                                            <tr>
                                                <th class="text-start">Permission</th>
                                                @foreach ($groups as $group)
                                                    <th>{{ strtoupper($group->group_name) }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($permission as $perm)
                                                <tr>
                                                    <td class="text-start d-flex justify-content-between align-items-center">
                                                        <span>{{ $perm->name }}</span>
                                                        <div class="d-flex gap-1">
                                                            <!-- Edit Role -->
                                                            <a class="btn btn-sm btn-icon text-primary" data-bs-toggle="tooltip" title="Edit Role" href="{{ route('settings.editUserRole', $perm->id) }}">
                                                                <svg class="icon-20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                    <path d="M11.4925 2.78906H7.75349C4.67849 2.78906 2.75049 4.96606 2.75049 8.04806V16.3621C2.75049 19.4441 4.66949 21.6211 7.75349 21.6211H16.5775C19.6625 21.6211 21.5815 19.4441 21.5815 16.3621V12.3341" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.82812 10.921L16.3011 3.44799C17.2321 2.51799 18.7411 2.51799 19.6721 3.44799L20.8891 4.66499C21.8201 5.59599 21.8201 7.10599 20.8891 8.03599L13.3801 15.545C12.9731 15.952 12.4211 16.181 11.8451 16.181H8.09912L8.19312 12.401C8.20712 11.845 8.43412 11.315 8.82812 10.921Z" stroke-width="1.5"/>
                                                                    <path d="M15.1655 4.60254L19.7315 9.16854" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                            </a>

                                                            <!-- Delete Role -->
                                                            <a href="#" class="btn btn-sm btn-icon text-danger" data-bs-toggle="tooltip" title="Delete Role" onclick="event.preventDefault(); deleteUserRole('{{ route('delete-userrole', $perm->id) }}');">
                                                                <svg class="icon-20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                    <path d="M19.3248 9.46826C19.3248 9.46826 18.7818 16.2033 18.4668 19.0403C18.3168 20.3953 17.4798 21.1893 16.1088 21.2143C13.4998 21.2613 10.8878 21.2643 8.27979 21.2093C6.96079 21.1823 6.13779 20.3783 5.99079 19.0473C5.67379 16.1853 5.13379 9.46826 5.13379 9.46826" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M20.708 6.23975H3.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </td>

                                                    @foreach($groups as $user_group)
                                                        <td>
                                                            <input type="checkbox" class="form-check-input"
                                                                name="permissions[{{ $perm->id }}][]"
                                                                value="{{ $user_group->id }}"
                                                                {{ $roles->contains(fn($role) => $role->permission_id == $perm->id && $role->user_group_id == $user_group->id) ? 'checked' : '' }}>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permission Modal -->
            <div class="modal fade" id="permissionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="permissionModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('create-userRole') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="permissionModalLabel">Add New Permission</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Permission Name</label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Permission Name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <input type="text" class="form-control" name="description" id="description" placeholder="Description" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- User Group Modal -->
            <div class="modal fade" id="userGroupModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="userGroupModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('create-usergroup') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="userGroupModalLabel">Add New User Group</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="group_name" class="form-label">Group Name</label>
                                    <input type="text" class="form-control" name="group_name" id="group_name" placeholder="Group Name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <input type="text" class="form-control" name="description" id="description" placeholder="Description" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
</div>
@endsection