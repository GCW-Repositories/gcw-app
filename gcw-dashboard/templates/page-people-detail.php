<?php
/**
 * People Detail Page Template
 */
include 'header.php';
?>

<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between g-3">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">User Profile / <strong class="text-primary small">Cindy Perez</strong></h3>
                            <div class="nk-block-des text-soft">
                                <ul class="list-inline">
                                    <li>User ID: <span class="text-base">UD01923</span></li>
                                    <li>Joined Date: <span class="text-base">Mar 17, 2026</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="<?php echo home_url('/gcw-dashboard/people'); ?>" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Back to List</span></a>
                            <a href="<?php echo home_url('/gcw-dashboard/people'); ?>" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->
                
                <div class="nk-block">
                    <div class="row g-gs">
                        <div class="col-lg-4 col-xl-4 col-xxl-3">
                            <div class="card card-bordered h-100">
                                <div class="card-inner-group" data-simplebar>
                                    <div class="card-inner">
                                        <div class="user-card user-card-s2">
                                            <div class="user-avatar lg bg-primary">
                                                <span>CP</span>
                                            </div>
                                            <div class="user-info">
                                                <div class="badge badge-outline-light rounded-pill pill">Member+</div>
                                                <h5>Cindy Perez</h5>
                                                <span class="sub-text">cindy@qdigitalmarketing.com.au</span>
                                            </div>
                                        </div>
                                    </div><!-- .card-inner -->
                                    <div class="card-inner">
                                        <div class="overline-title-alt mb-2">Details</div>
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <span class="sub-text">Company:</span>
                                                <span>Q Digital Marketing</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="sub-text">Status:</span>
                                                <span class="lead-text text-success">Active</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="sub-text">Team:</span>
                                                <span>SEO Team - L1</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="sub-text">Phone:</span>
                                                <span>+61 (2) 9876 5432</span>
                                            </div>
                                        </div>
                                    </div><!-- .card-inner -->
                                    <div class="card-inner">
                                        <h6 class="overline-title-alt mb-2">Recent Activity</h6>
                                        <ul class="g-3">
                                            <li class="d-flex align-items-center">
                                                <div class="user-avatar xs bg-primary-dim me-2">
                                                    <em class="icon ni ni-file-text"></em>
                                                </div>
                                                <div class="activity-text">
                                                    <span class="d-block fs-12px">Updated Task <strong>#QD-065</strong></span>
                                                    <span class="fs-11px text-soft">2 hours ago</span>
                                                </div>
                                            </li>
                                            <li class="d-flex align-items-center">
                                                <div class="user-avatar xs bg-info-dim me-2">
                                                    <em class="icon ni ni-chat-circle"></em>
                                                </div>
                                                <div class="activity-text">
                                                    <span class="d-block fs-12px">Replied to comment in <strong>Mobile App</strong></span>
                                                    <span class="fs-11px text-soft">Yesterday</span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div><!-- .card-inner -->
                                </div>
                            </div>
                        </div><!-- .col -->
                        
                        <div class="col-lg-8 col-xl-8 col-xxl-9">
                            <div class="card card-bordered h-100">
                                <div class="card-inner p-0">
                                    <ul class="nav nav-tabs nav-tabs-s1 mb-0 px-4 pt-3">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#projects">Projects</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#tasks">Tasks</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#activity">Activity</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="projects">
                                            <div class="nk-tb-list">
                                                <div class="nk-tb-item nk-tb-head">
                                                    <div class="nk-tb-col"><span>Project Name</span></div>
                                                    <div class="nk-tb-col tb-col-sm"><span>Client</span></div>
                                                    <div class="nk-tb-col tb-col-md"><span>Last Activity</span></div>
                                                    <div class="nk-tb-col"><span>Label</span></div>
                                                    <div class="nk-tb-col nk-tb-col-tools"></div>
                                                </div>
                                                <div class="nk-tb-item">
                                                    <div class="nk-tb-col">
                                                        <span class="tb-lead">Pacific Rim Tasks</span>
                                                    </div>
                                                    <div class="nk-tb-col tb-col-sm">
                                                        <span class="sub-text">Pacific Rim</span>
                                                    </div>
                                                    <div class="nk-tb-col tb-col-md">
                                                        <span class="sub-text">Today 11:32 AM</span>
                                                    </div>
                                                    <div class="nk-tb-col">
                                                        <span class="badge badge-dim bg-info text-azure">02 - MINOR PROJECT</span>
                                                    </div>
                                                    <div class="nk-tb-col nk-tb-col-tools">
                                                        <a href="#" class="btn btn-trigger btn-icon"><em class="icon ni ni-chevron-right"></em></a>
                                                    </div>
                                                </div>
                                                <div class="nk-tb-item">
                                                    <div class="nk-tb-col">
                                                        <span class="tb-lead">Web Development Tasks</span>
                                                    </div>
                                                    <div class="nk-tb-col tb-col-sm">
                                                        <span class="sub-text">Q Digital Marketing</span>
                                                    </div>
                                                    <div class="nk-tb-col tb-col-md">
                                                        <span class="sub-text">Yesterday 11:40 AM</span>
                                                    </div>
                                                    <div class="nk-tb-col">
                                                        <span class="badge badge-dim bg-primary text-primary">01 - MAJOR PROJECT</span>
                                                    </div>
                                                    <div class="nk-tb-col nk-tb-col-tools">
                                                        <a href="#" class="btn btn-trigger btn-icon"><em class="icon ni ni-chevron-right"></em></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- .tab-pane -->
                                        <div class="tab-pane" id="tasks">
                                            <div class="p-4 text-center text-soft">
                                                <p>Assigned tasks placeholder content.</p>
                                            </div>
                                        </div><!-- .tab-pane -->
                                        <div class="tab-pane" id="activity">
                                            <div class="p-4 text-center text-soft">
                                                <p>User activity history placeholder content.</p>
                                            </div>
                                        </div><!-- .tab-pane -->
                                    </div><!-- .tab-content -->
                                </div>
                            </div>
                        </div><!-- .col -->
                    </div><!-- .row -->
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
