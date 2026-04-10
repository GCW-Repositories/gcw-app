<?php
/**
 * Task Detail Page Template - Final Polish
 */
include 'header.php';
?>

<!-- TinyMCE Assets -->
<script src="https://cdn.tiny.cloud/1/wxvkpha8yyu1mvj5ihr9tryixb5bdei3wx29392wrobpeha0/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<style>
    /* Absolute Title Visibility Fix */
    .nk-content { padding-top: 100px !important; }
    
    /* Layout Stabilization */
    .widget-box { border: 1px solid #e5e9f2; border-radius: 12px; padding: 15px; background: #fff; margin-bottom: 20px; }
    .tracking-timer { background: #f1f3f9; border-radius: 20px; padding: 6px 15px; display: flex; align-items: center; justify-content: space-between; }
    .btn-play-sm { width: 32px; height: 32px; background: #4b52cc; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: none; }
    .tab-content-panel:not(.active) { display: none; }
    
    /* TinyMCE Consistency */
    .tox-tinymce { border: 1px solid #e5e9f2 !important; border-radius: 8px !important; }

    /* Discussions Polish */
    .comment-item { border-bottom: 1px solid #e5e9f2; padding: 20px 0; }
    .comment-item:last-child { border-bottom: none; }
    .comment-text { color: #526484; font-size: 14px; line-height: 1.5; }
    .status-indicator { background: #fff; border: 2px solid #e5e9f2; }
</style>

<!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <!-- Header -->
                <div class="nk-block-head nk-block-head-lg">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content w-100">
                            <div class="d-flex align-items-center mb-1">
                                <div class="status-indicator rounded-circle me-3" style="width: 24px; height: 24px;"></div>
                                <h3 class="nk-block-title page-title mb-0">QD-065 - Alcentre - Replicate Hubson Functionality</h3>
                                <div class="ms-auto d-flex align-items-center g-2">
                                    <a href="#" class="btn btn-icon btn-trigger btn-lg text-soft"><em class="icon ni ni-edit"></em></a>
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-icon btn-trigger btn-lg text-soft" data-bs-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <ul class="link-list-opt no-bdr">
                                                <li><a href="#"><em class="icon ni ni-eye"></em><span>View Project</span></a></li>
                                                <li><a href="#"><em class="icon ni ni-file-text"></em><span>Export Task</span></a></li>
                                                <li><a href="#" class="text-danger"><em class="icon ni ni-trash"></em><span>Delete Task</span></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block-des text-soft fs-13px d-flex align-items-center">
                                <a href="<?php echo home_url('/gcw-dashboard/tasks'); ?>" class="text-soft font-weight-bold">Alcentre</a>
                                <span class="mx-2 text-soft op-50">|</span>
                                <span>Task #1</span>
                                <span class="mx-2 text-soft op-50">|</span>
                                <span>Created by <span class="text-soft font-weight-bold">QDigital Marketing</span> on Mar 17. 2026</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <div class="row g-gs">
                        <!-- Main Workspace -->
                        <div class="col-lg-8">
                            <div class="card card-bordered bg-white">
                                <div class="card-inner">
                                    <!-- Task Brief Editor -->
                                    <div class="mb-5">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <h6 class="overline-title text-soft mb-0">Task Brief / Description</h6>
                                            <div class="custom-control custom-switch custom-control-sm">
                                                <input type="checkbox" class="custom-control-input" id="editable-toggle">
                                                <label class="custom-control-label small text-soft" for="editable-toggle">Editable</label>
                                            </div>
                                        </div>
                                        <textarea id="task-description-editor">
                                            <p>This task involves replicating the core functionality of the Hubson platform within the Alcentre project environment.</p>
                                            <p><strong>Key milestones:</strong></p>
                                            <ul>
                                                <li>Interface analysis</li>
                                                <li>Data mapping</li>
                                                <li>Component reconstruction</li>
                                            </ul>
                                            <p>Please ensure all UI elements match the approved DashLite design tokens.</p>
                                        </textarea>
                                    </div>

                                    <!-- Finalized Discussions -->
                                    <div class="pt-5 border-top">
                                        <div class="mb-4">
                                            <h6 class="overline-title text-soft">Comments & Discussions</h6>
                                        </div>
                                        
                                        <div class="comment-list mb-5">
                                            <div class="comment-item d-flex">
                                                <div class="user-avatar xs bg-primary me-3 mt-1"><span>A</span></div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center mb-1">
                                                        <span class="fs-13px font-weight-bold text-dark me-2">Abu Ishtiyak</span>
                                                        <span class="fs-11px text-soft">Today 10:15 AM</span>
                                                    </div>
                                                    <div class="comment-text">Analysis phase is completed. Moving to data mapping.</div>
                                                </div>
                                            </div>
                                            <div class="comment-item d-flex">
                                                <div class="user-avatar xs bg-info me-3 mt-1"><img src="./images/avatar/c-sm.jpg" alt=""></div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center mb-1">
                                                        <span class="fs-13px font-weight-bold text-dark me-2">Desiree Edwards</span>
                                                        <span class="fs-11px text-soft">Today 11:30 AM</span>
                                                    </div>
                                                    <div class="comment-text">Great progress. Please double check the API endpoints.</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Post Comment Area -->
                                        <div class="pt-4 border-top">
                                            <div class="d-flex g-3">
                                                <div class="user-avatar xs bg-purple me-3"><span>JS</span></div>
                                                <div class="flex-grow-1">
                                                    <textarea id="comment-tiny-editor" placeholder="Write a comment..."></textarea>
                                                    <div class="mt-3 text-end">
                                                        <button class="btn btn-primary px-4">Post Comment</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="col-lg-4">
                            <div class="card card-bordered bg-white h-100">
                                <div class="card-inner">
                                    <ul class="nav nav-tabs nav-tabs-s1 mb-4" id="task-tabs">
                                        <li class="nav-item"><a class="nav-link active" data-tab="settings" href="javascript:void(0)">Task Settings</a></li>
                                        <li class="nav-item"><a class="nav-link" data-tab="history" href="javascript:void(0)">History</a></li>
                                    </ul>

                                    <div id="settings-content" class="tab-content-panel active">
                                        <div class="form-group mb-4">
                                            <label class="form-label text-soft overline-title fs-10px">Status</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select js-select2"><option selected>Active</option><option>Completed</option></select>
                                            </div>
                                        </div>
                                        <div class="form-group mb-4">
                                            <label class="form-label text-soft overline-title fs-10px">Assign To</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select js-select2"><option selected>Sibi Gaming</option></select>
                                            </div>
                                        </div>
                                        <div class="form-group mb-4">
                                            <label class="form-label text-soft overline-title fs-10px">Labels</label>
                                            <input type="text" class="form-control" value="QD-065, Alcentre">
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <label class="form-label text-soft overline-title fs-10px">Start Date</label>
                                                <input type="text" class="form-control" value="08/04/2026">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label text-soft overline-title fs-10px">Due Date</label>
                                                <input type="text" class="form-control" value="15/04/2026">
                                            </div>
                                        </div>

                                        <hr class="my-5">

                                        <p class="overline-title text-soft mb-2">Time Tracking</p>
                                        <div class="widget-box mb-4">
                                            <div class="d-flex justify-content-between mb-2">
                                                <a href="#" class="text-primary fs-13px font-weight-bold">+ Time</a>
                                                <span class="fs-18px font-weight-bold">0:00 h</span>
                                            </div>
                                            <div class="tracking-timer">
                                                <button class="btn-play-sm"><em class="icon ni ni-play-fill text-white"></em></button>
                                                <span class="fs-15px font-weight-bold">00:00</span>
                                            </div>
                                        </div>

                                        <p class="overline-title text-soft mb-2">Expense Tracking</p>
                                        <div class="widget-box mb-4">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="#" class="text-primary fs-13px font-weight-bold">+ Expense</a>
                                                <span class="fs-15px font-weight-bold">0 AUD</span>
                                            </div>
                                        </div>

                                        <hr class="my-5">

                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <p class="overline-title text-soft mb-0">Subscribers</p>
                                            <a href="#" class="text-soft"><em class="icon ni ni-edit-alt"></em></a>
                                        </div>
                                        <ul class="g-3">
                                            <li class="d-flex align-items-center">
                                                <div class="user-avatar xs me-2"><img src="./images/avatar/a-sm.jpg" alt=""></div>
                                                <span class="fs-13px">Jerome Altarejos</span>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <div id="history-content" class="tab-content-panel">
                                        <p class="text-soft text-center py-5">History logs placeholder.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mode set to readonly by default
        tinymce.init({
            selector: '#task-description-editor',
            height: 450,
            menubar: false,
            plugins: 'lists link image table code wordcount',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | table link image | code removeformat',
            content_style: 'body { font-family: Roboto, sans-serif; font-size:14px; color: #364a63; }',
            skin: 'oxide',
            promotion: false,
            branding: false,
            readonly: true 
        });

        tinymce.init({
            selector: '#comment-tiny-editor',
            height: 180,
            menubar: false,
            plugins: 'lists link emoticons',
            toolbar: 'bold italic underline | bullist numlist | link emoticons',
            placeholder: 'Write a comment...',
            content_style: 'body { font-family: Roboto, sans-serif; font-size:13px; color: #364a63; }',
            skin: 'oxide',
            promotion: false,
            branding: false,
            statusbar: false
        });

        // Toggle Logic
        const toggle = document.getElementById('editable-toggle');
        toggle.addEventListener('change', function() {
            const editor = tinymce.get('task-description-editor');
            if (editor) {
                editor.mode.set(this.checked ? 'design' : 'readonly');
                
                // Visual feedback for toggle state
                const container = editor.getContainer();
                if(this.checked) {
                    container.style.opacity = '1';
                } else {
                    container.style.opacity = '0.85';
                }
            }
        });

        // Tab Switching
        const tabs = document.querySelectorAll('#task-tabs .nav-link');
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const target = this.getAttribute('data-tab');
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                document.querySelectorAll('.tab-content-panel').forEach(p => p.classList.remove('active'));
                document.getElementById(target + '-content').classList.add('active');
            });
        });
    });
</script>

<?php include 'footer.php'; ?>
