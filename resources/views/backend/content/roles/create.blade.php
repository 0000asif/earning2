@extends('backend.master')

@section('title')
    {{ env('APP_NAME') }} - Create New Role
@endsection

@section('maincontent')
    <div class="container-fluid pt-4 px-4">
        <form name="form" id="CreateRole" method="POST" action="{{ route('admin.roles.store') }}"
            enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-sm-12 col-xl-12">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4">Create New Roles</h6>
                        <div class="row">
                            <div class="col-9">
                                <div class="mb-3">
                                    <label for="roleName" class="form-label">Role Name</label>
                                    <input type="text" class="form-control @error('roleName') is-invalid @enderror"
                                        id="roleName" name="roleName" value="{{ old('roleName') }}"
                                        placeholder="Enter role name">
                                    @error('roleName')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Create Role</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-md-12 col-xl-12 mt-4">
                    <div class="h-100 bg-secondary rounded p-4">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Permission List</h6>
                            <a href="javascript:void(0)" id="expandAll">Expand All</a>
                        </div>

                        <div class="d-flex align-items-center border-bottom py-2 permission-group-header">
                            <input class="form-check-input m-0" type="checkbox" id="checkAllPermission">
                            <div class="w-100 ms-3">
                                <div class="d-flex w-100 align-items-center justify-content-between">
                                    <span class="text-white fw-bold">Check All Permissions</span>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            @php $i = 1; @endphp
                            @forelse ($permission_groups as $permission_group)
                                <div class="col-12 mb-4">
                                    <div class="card permission-group-card">
                                        <div class="card-header d-flex align-items-center" data-bs-toggle="collapse"
                                            data-bs-target="#permissionGroup{{ $i }}" aria-expanded="false">
                                            <input class="form-check-input m-0 me-2 group-checkbox" type="checkbox"
                                                id="group{{ $i }}"
                                                data-group="role-{{ $i }}-management-checkbox">
                                            <h6 class="mb-0 me-auto" style="text-transform: capitalize; cursor: pointer;">
                                                {{ $permission_group->name }} Permissions
                                            </h6>
                                            <i class="fas fa-chevron-down toggle-icon"></i>
                                        </div>

                                        <div class="collapse" id="permissionGroup{{ $i }}">
                                            <div class="card-body">
                                                <div class="row role-{{ $i }}-management-checkbox">
                                                    @php
                                                        $permissions = App\Models\Admin::getPermissionsByGroupName(
                                                            $permission_group->name,
                                                        );
                                                    @endphp
                                                    @forelse ($permissions as $permission)
                                                        <div class="col-md-4 mb-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="permission[]"
                                                                    id="permission{{ $permission->id }}"
                                                                    value="{{ $permission->name }}">
                                                                <label class="form-check-label"
                                                                    for="permission{{ $permission->id }}">
                                                                    {{ str_replace(['-', '_'], ' ', $permission->name) }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div class="col-12">
                                                            <p class="text-muted">No permissions found for this group.</p>
                                                        </div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php $i++; @endphp
                            @empty
                                <div class="col-12">
                                    <p class="text-muted">No permission groups found.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <style>
        .permission-group-card {
            background-color: #2b3445 !important;
            border: 1px solid #3a4256;
        }

        .permission-group-card .card-header {
            background-color: #3a4256;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .permission-group-card .card-header:hover {
            background-color: #4a5468;
        }

        .toggle-icon {
            transition: transform 0.3s;
        }

        [aria-expanded="true"] .toggle-icon {
            transform: rotate(180deg);
        }

        .permission-group-header {
            background-color: #3a4256;
            border-radius: 5px;
            padding: 10px 15px;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Check all permissions
            $('#checkAllPermission').click(function() {
                $('input[type=checkbox]').prop('checked', $(this).is(':checked'));
            });

            // Group checkbox functionality
            $('.group-checkbox').click(function(e) {
                e.stopPropagation();
                const groupClass = $(this).data('group');
                $(`.${groupClass} input[type=checkbox]`).prop('checked', $(this).is(':checked'));
            });

            // Expand/Collapse all groups
            $('#expandAll').click(function() {
                const isExpanded = $(this).text() === 'Collapse All';
                $('.permission-group-card .collapse').collapse(isExpanded ? 'hide' : 'show');
                $(this).text(isExpanded ? 'Expand All' : 'Collapse All');
            });

            // Prevent group checkboxes from toggling collapse
            $('.group-checkbox').on('click', function(e) {
                e.stopPropagation();
            });

            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
@endsection
    