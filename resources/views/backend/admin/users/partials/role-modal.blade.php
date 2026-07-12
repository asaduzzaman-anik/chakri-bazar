<div id="user-role-modal" class="app-modal fixed inset-0 z-50 hidden" aria-hidden="true">
    <div class="app-modal-backdrop absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="app-modal-panel w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl"
            role="dialog" aria-modal="true" aria-labelledby="user-role-modal-title">

            <div class="mb-5">
                <h3 id="user-role-modal-title" class="text-lg font-semibold text-slate-900">
                    Change User Role
                </h3>

                <p class="mt-1 text-sm text-slate-600">
                    Update the role for
                    <span id="user-role-modal-name" class="font-medium text-slate-900"></span>.
                </p>
            </div>

            <form id="user-role-form" method="POST" action="#" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="user-role-select" class="form-label">Role</label>
                    <select id="user-role-select" name="role" class="form-select" data-modal-focus>
                        <option value="applicant">Applicant</option>
                        <option value="employer">Employer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="button" class="user-role-modal-cancel btn-secondary w-full">
                        Cancel
                    </button>

                    <button type="submit" class="btn-primary w-full">
                        Update Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
