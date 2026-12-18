@include('admin.head')

<style>
    .permissions-page { padding-bottom: 32px; }
    .permissions-hero {
        border: 0;
        border-radius: 28px;
        color: #fff;
        background: linear-gradient(130deg, #111827, #3730a3 62%, #0891b2);
        box-shadow: 0 20px 50px rgba(30, 41, 59, .16);
    }
    .permissions-hero .card-body { padding: 30px; }
    .permissions-kicker {
        display: inline-flex;
        gap: 8px;
        align-items: center;
        padding: 7px 12px;
        border-radius: 999px;
        background: rgba(255,255,255,.13);
        font-size: 12px;
        font-weight: 700;
    }
    .permissions-title { margin: 14px 0 8px; font-size: 30px; font-weight: 800; }
    .permissions-copy { max-width: 700px; margin: 0; color: rgba(255,255,255,.78); }
    .permissions-card {
        border: 1px solid #e8edf5;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .06);
    }
    .permissions-card-header { padding: 22px 24px; border-bottom: 1px solid #edf1f6; }
    .permissions-card-body { padding: 24px; }
    .permission-group {
        height: 100%;
        border: 1px solid #e5eaf2;
        border-radius: 18px;
        overflow: hidden;
    }
    .permission-group-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e5eaf2;
    }
    .permission-item { padding: 14px 18px; border-bottom: 1px solid #f1f5f9; }
    .permission-item:last-child { border-bottom: 0; }
    .permission-key { display: block; color: #64748b; font-size: 12px; }
    .permission-toggle { min-width: 44px; min-height: 22px; }
    .admin-summary {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px;
        border-radius: 18px;
        background: #f8fafc;
    }
    .admin-summary-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        flex: 0 0 auto;
        border-radius: 16px;
        background: #e0e7ff;
        color: #4338ca;
        font-size: 20px;
    }
    @media (max-width: 575px) {
        .permissions-hero .card-body, .permissions-card-body { padding: 18px; }
        .permissions-title { font-size: 25px; }
    }
</style>

<body>
    <div class="app-container app-theme-white body-tabs-shadow fixed-header fixed-sidebar">
        @include('admin.header')
        @include('admin.ui-setting')

        <div class="app-main MainAnimation-appear">
            @include('admin.sidebar')

            <div class="app-main__outer">
                <div class="app-main__inner permissions-page">
                    <div class="card permissions-hero mb-4">
                        <div class="card-body">
                            <span class="permissions-kicker">
                                <i class="fa-solid fa-shield-halved"></i>
                                Administrator access control
                            </span>
                            <h1 class="permissions-title">Manage permissions</h1>
                            <p class="permissions-copy">
                                Grant this administrator only the access needed for their work. Changes are recorded in the admin activity log.
                            </p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <section class="permissions-card mb-4">
                        <div class="permissions-card-body">
                            <div class="admin-summary">
                                <div class="admin-summary-icon"><i class="fa-solid fa-user-shield"></i></div>
                                <div class="flex-grow-1">
                                    <h2 class="h5 mb-1">{{ $admin->name }}</h2>
                                    <div class="text-muted">{{ $admin->email }}</div>
                                </div>
                                <span class="badge rounded-pill text-bg-primary">{{ $admin->permissionRoleName() }}</span>
                            </div>
                        </div>
                    </section>

                    @if($admin->isSuperAdmin())
                        <div class="alert alert-info">
                            <strong>Full access protected.</strong> Super Admins have unrestricted access and cannot be limited from this screen.
                        </div>
                    @else
                        <section class="permissions-card">
                            <div class="permissions-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div>
                                    <h2 class="h5 mb-1">Access permissions</h2>
                                    <p class="text-muted mb-0">
                                        @if($usingCustomPermissions)
                                            This administrator has an individual permission set.
                                        @else
                                            The role defaults are selected. Saving creates an individual permission set for this administrator.
                                        @endif
                                    </p>
                                </div>
                                <span class="badge rounded-pill text-bg-light border">
                                    {{ count($selectedPermissions) }} selected
                                </span>
                            </div>

                            <form method="POST" action="{{ route('admin.permissions.update', $admin->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="permissions-card-body">
                                    <div class="row g-4">
                                        @foreach($permissionGroups as $groupName => $permissions)
                                            <div class="col-lg-6">
                                                <div class="permission-group">
                                                    <div class="permission-group-header">
                                                        <div>
                                                            <h3 class="h6 mb-0">{{ $groupName }}</h3>
                                                            <small class="text-muted">{{ $permissions->count() }} permissions</small>
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-outline-primary" data-select-group="{{ Str::slug($groupName) }}">
                                                            Select all
                                                        </button>
                                                    </div>
                                                    @foreach($permissions as $permission)
                                                        <label class="permission-item d-flex align-items-center gap-3" for="permission-{{ $permission['key'] }}">
                                                            <input
                                                                class="form-check-input permission-toggle"
                                                                type="checkbox"
                                                                name="permissions[]"
                                                                value="{{ $permission['key'] }}"
                                                                id="permission-{{ $permission['key'] }}"
                                                                data-permission-group="{{ Str::slug($groupName) }}"
                                                                @checked(in_array($permission['key'], $selectedPermissions, true))>
                                                            <span>
                                                                <span class="fw-semibold">{{ $permission['label'] }}</span>
                                                                <span class="permission-key">{{ $permission['key'] }}</span>
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
                                        <a href="{{ route('admin.all_admin') }}" class="btn btn-light border">
                                            <i class="fa-solid fa-arrow-left me-1"></i> Back to admins
                                        </a>
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="fa-solid fa-floppy-disk me-1"></i> Save permissions
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-select-group]').forEach(function (button) {
            button.addEventListener('click', function () {
                var group = button.dataset.selectGroup;
                var checkboxes = document.querySelectorAll('[data-permission-group="' + group + '"]');
                var shouldSelect = Array.from(checkboxes).some(function (checkbox) {
                    return !checkbox.checked;
                });

                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = shouldSelect;
                });
            });
        });
    </script>

    @include('admin.footer')
</body>
