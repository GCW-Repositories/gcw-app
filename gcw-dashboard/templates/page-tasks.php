<?php
/**
 * Tasks Page Template - Refined DashLite Aesthetic
 */
include 'header.php';
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'tasks';
?>

<!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <!-- Top Navigation Bar -->
                <div class="nk-block-head nk-block-head-sm pb-2">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <div class="d-flex align-items-center">
                                <a href="<?php echo home_url('/gcw-dashboard/projects'); ?>" class="btn btn-icon btn-trigger me-2"><em class="icon ni ni-chevron-left fs-18px"></em></a>
                                <h3 class="nk-block-title page-title mb-0">Alcentre</h3>
                                <ul class="nk-block-tools g-2 ms-3">
                                    <li><a href="#" class="text-soft"><em class="icon ni ni-info-fill fs-14px"></em></a></li>
                                    <li><a href="#" class="text-soft"><em class="icon ni ni-users-fill fs-14px"></em> <span class="small font-weight-bold">4</span></a></li>
                                    <li><a href="#" class="text-soft"><em class="icon ni ni-more-h fs-14px"></em></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Primary Tabs -->
                <div class="nk-block-head nk-block-head-sm mb-4">
                    <div class="nk-block-between align-items-end g-3">
                        <div class="nk-block-head-content">
                            <ul class="nav nav-tabs nav-tabs-s1">
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $active_tab == 'tasks' ? 'active' : ''; ?>" href="?page=tasks&tab=tasks">Tasks</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $active_tab == 'discussions' ? 'active' : ''; ?>" href="?page=tasks&tab=discussions">Discussions</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $active_tab == 'files' ? 'active' : ''; ?>" href="?page=tasks&tab=files">Files</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $active_tab == 'notes' ? 'active' : ''; ?>" href="?page=tasks&tab=notes">Notes</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $active_tab == 'time' ? 'active' : ''; ?>" href="?page=tasks&tab=time">Time</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $active_tab == 'expenses' ? 'active' : ''; ?>" href="?page=tasks&tab=expenses">Expenses</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $active_tab == 'activity' ? 'active' : ''; ?>" href="?page=tasks&tab=activity">Activity</a>
                                </li>
                            </ul>
                        </div>
                        <div class="nk-block-head-content pb-1">
                            <div class="d-flex align-items-center">
                                <ul class="nk-block-tools g-3 me-3">
                                    <li><a href="#" class="link link-light"><em class="icon ni ni-menu-fill-c"></em></a></li>
                                    <li><a href="#" class="link link-light active"><em class="icon ni ni-list-fill-c"></em></a></li>
                                    <li><a href="#" class="link link-light"><em class="icon ni ni-filter-alt"></em></a></li>
                                </ul>
                                <a href="#" class="btn btn-primary btn-icon rounded-circle p-1 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;"><em class="icon ni ni-plus fs-18px"></em></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content -->
                <div class="nk-block">
                    <?php if ($active_tab == 'tasks') : ?>
                        <!-- Table Header (Independent row for alignment) -->
                        <div class="nk-tb-list is-separate mb-3">
                            <div class="nk-tb-item nk-tb-head">
                                <div class="nk-tb-col nk-tb-col-check"></div>
                                <div class="nk-tb-col"><span class="sub-text font-weight-bold">Name</span></div>
                                <div class="nk-tb-col tb-col-md"><span class="sub-text font-weight-bold">Label</span></div>
                                <div class="nk-tb-col tb-col-sm text-end"><span class="sub-text font-weight-bold">Time</span></div>
                                <div class="nk-tb-col tb-col-md text-end"><span class="sub-text font-weight-bold">Date</span></div>
                                <div class="nk-tb-col nk-tb-col-tools pt-0" style="width: 40px;"><em class="icon ni ni-setting-alt-fill text-soft mt-1"></em></div>
                            </div>
                        </div>

                        <!-- Group Content -->
                        <div class="nk-block mb-4">
                            <div class="mb-2">
                                <h6 class="title fs-13px">Task List <span class="text-soft font-weight-normal ms-1">1/1</span></h6>
                            </div>
                            
                            <div class="card card-bordered card-stretch">
                                <div class="card-inner-group">
                                    <div class="card-inner p-0">
                                        <div class="nk-tb-list">
                                            <div class="nk-tb-item">
                                                <div class="nk-tb-col nk-tb-col-check">
                                                    <div class="custom-control custom-control-sm custom-checkbox notext">
                                                        <input type="checkbox" class="custom-control-input" id="task1">
                                                        <label class="custom-control-label rounded-circle" for="task1"></label>
                                                    </div>
                                                </div>
                                                <div class="nk-tb-col">
                                                    <div class="d-flex align-items-center">
                                                        <a href="<?php echo home_url('/gcw-dashboard/task-detail'); ?>" class="text-dark fs-13px font-weight-bold">QD-065 - Alcentre - Replicate Hubson Functionality</a>
                                                        <div class="ms-2 d-flex align-items-center">
                                                            <em class="icon ni ni-chat-fill text-soft fs-12px me-1"></em>
                                                            <span class="fs-11px text-soft">4</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="nk-tb-col tb-col-md">
                                                    <span class="badge badge-dim bg-outline-info text-uppercase fs-9px py-1" style="background:#e1f5fe; color:#01579b; border:none;">Waiting f...</span>
                                                </div>
                                                <div class="nk-tb-col tb-col-sm text-end">
                                                    <div class="user-avatar xs rounded-circle d-inline-block">
                                                        <img src="./images/avatar/c-sm.jpg" alt="">
                                                    </div>
                                                </div>
                                                <div class="nk-tb-col tb-col-md text-end">
                                                    <span class="fs-12px text-soft">Today</span>
                                                </div>
                                                <div class="nk-tb-col nk-tb-col-tools">
                                                    <a href="#" class="btn btn-icon btn-sm btn-trigger"><em class="icon ni ni-more-h"></em></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Add Actions Footer -->
                                    <div class="card-inner py-2 px-4 bg-lightest">
                                        <div class="d-flex align-items-center mb-2">
                                            <a href="#" class="btn btn-primary btn-icon btn-sm rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width:22px;height:22px;"><em class="icon ni ni-plus fs-12px"></em></a>
                                            <span class="text-primary fs-12px font-weight-bold cursor-pointer">Add Task to This List</span>
                                            <a href="#" class="btn btn-sm btn-outline-light ms-3 fs-11px py-0 px-2 text-soft d-inline-flex align-items-center"><em class="icon ni ni-bulb me-1"></em>Suggest Tasks</a>
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <a href="#" class="text-soft d-inline-flex align-items-center"><em class="icon ni ni-plus me-2 fs-14px"></em><span class="fs-12px cursor-pointer">Add Task List</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else : ?>
                        <!-- Blank State for other tabs -->
                        <div class="card card-bordered py-5">
                            <div class="card-inner text-center py-5">
                                <h5 class="title text-soft">No <?php echo ucfirst($active_tab); ?> Found</h5>
                                <p class="text-soft">There are no items to display in this section yet.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- content @e -->

<?php include 'footer.php'; ?>
