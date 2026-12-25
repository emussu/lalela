<div class="modal fade" id="createTriggerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-xl overflow-hidden">

            <!-- HEADER -->
            <div class="modal-header text-white"
                 style="background: var(--lakers-purple);">

                <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">database</span>
                    Create Data Trigger
                </h5>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('triggers.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="modal-body p-4 space-y-4">

                    <!-- NAME -->
                    <div>
                        <label class="form-label fw-semibold">Trigger Name</label>
                        <input type="text"
                               name="name"
                               class="form-control lakers-input"
                               placeholder="e.g. Weekly Customer Import"
                               required>
                    </div>


                    <!-- SOURCE TYPE -->
                    <div>
                        <label class="form-label fw-semibold">Source Type</label>

                        <select name="source_type"
                                id="source_type"
                                class="form-control lakers-select"
                                required>

                            <option value="mysql_local">Local MySQL</option>
                            <option value="mysql_external">External MySQL</option>
                            <option value="file">CSV File Upload</option>
                            <option value="form">Manual Entry</option>

                        </select>
                    </div>

                    <!-- ================= LOCAL MYSQL ================= -->
                    <div id="mysql_local_config" class="source-box p-3 border rounded-lg bg-light">

                        <h6 class="fw-bold mb-2">Local Database Query</h6>

                        <textarea name="local_query"
                                  class="form-control lakers-input mb-3"
                                  rows="3"
                                  placeholder="SELECT id, phone, email FROM customers"></textarea>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                            <div>
                                <label>Phone Column</label>
                                <input type="text"
                                       name="phone_column"
                                       class="form-control lakers-input"
                                       value="phone">
                            </div>

                            <div>
                                <label>Email Column</label>
                                <input type="text"
                                       name="email_column"
                                       class="form-control lakers-input"
                                       value="email">
                            </div>

                        </div>

                    </div>

                    <!-- ================= EXTERNAL MYSQL ================= -->
                    <div id="mysql_external_config" class="source-box d-none p-3 border rounded-lg bg-light">

                        <h6 class="fw-bold mb-2">External Database Connection</h6>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                            <input type="text" name="ext_host" class="form-control lakers-input" placeholder="Host">
                            <input type="text" name="ext_port" class="form-control lakers-input" value="3306">

                            <input type="text" name="ext_dbname" class="form-control lakers-input" placeholder="Database">
                            <input type="text" name="ext_user" class="form-control lakers-input" placeholder="Username">

                            <input type="password" name="ext_pass" class="form-control lakers-input" placeholder="Password">

                        </div>

                        <div class="mt-3">
                            <label>SQL Query</label>
                            <textarea name="ext_query"
                                      class="form-control lakers-input"
                                      rows="3"
                                      placeholder="SELECT * FROM users"></textarea>
                        </div>

                    </div>

                    <!-- ================= FILE UPLOAD ================= -->
                    <div id="file_config" class="source-box d-none p-3 border rounded-lg bg-light">

                        <h6 class="fw-bold mb-2">CSV File Upload</h6>

                        <input type="file"
                               name="csv_file"
                               class="form-control lakers-input">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">

                            <input type="text"
                                   name="file_phone_col"
                                   class="form-control lakers-input"
                                   value="phone"
                                   placeholder="Phone Column">

                            <input type="text"
                                   name="file_email_col"
                                   class="form-control lakers-input"
                                   value="email"
                                   placeholder="Email Column">

                        </div>

                    </div>

                    <!-- ================= MANUAL ================= -->
                    <div id="form_config" class="source-box d-none p-3 border rounded-lg bg-light">

                        <h6 class="fw-bold mb-2">Manual Recipients</h6>

                        <textarea name="manual_recipients"
                                  class="form-control lakers-input"
                                  rows="4"
                                  placeholder="+260971234567,john@example.com"></textarea>

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer bg-light d-flex justify-content-between">

                    <button type="button"
                            class="px-4 py-2 rounded-lg bg-gray-300"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="px-4 py-2 rounded-lg lakers-btn-purple">
                        Create Trigger
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<!-- SCRIPT -->

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('source_type');

    function toggle() {
        document.querySelectorAll('.source-box').forEach(el => el.classList.add('d-none'));

        const active = document.getElementById(select.value + '_config');
        if (active) active.classList.remove('d-none');
    }

    select.addEventListener('change', toggle);

    toggle();
});
</script>