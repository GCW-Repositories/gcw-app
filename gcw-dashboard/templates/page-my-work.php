<?php
/**
 * My Work Page Template - Navigation & Accordion Final
 */
include 'header.php';
?>

<style>
    /* Spacing Adjustment */
    .nk-content.mywork-content {
        padding-top: 110px !important;
    }

    /* Robust Alignment */
    .nk-tb-list.is-compact .nk-tb-item {
        padding: 10px 0;
        border-bottom: 1px solid #f1f3f9;
        display: flex;
        align-items: center;
        width: 100%;
        transition: all 0.2s;
    }

    .col-task-name {
        width: 55%;
        flex-shrink: 0;
        padding-left: 1.5rem;
    }

    .col-task-label {
        width: 15%;
        flex-shrink: 0;
        text-align: center;
    }

    .col-task-date {
        width: 15%;
        flex-shrink: 0;
        text-align: center;
    }

    .col-task-tools {
        width: 15%;
        flex-shrink: 0;
        text-align: right;
        padding-right: 1.5rem;
    }

    .group-row {
        background: #f4f6fa !important;
        border-top: 1px solid #e5e9f2 !important;
        border-bottom: 1px solid #e5e9f2 !important;
        cursor: pointer;
    }

    .sub-group-row {
        background: #fff !important;
        border-bottom: none !important;
        cursor: pointer;
    }

    .status-badge-refined {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        border: 1px solid #dbdfea;
        background: #fff;
        color: #8094ae;
        display: inline-block;
        min-width: 90px;
    }

    .status-badge-refined.active {
        background: #e1e3ff;
        color: #4b52cc;
        border-color: #4b52cc;
    }

    .mywork-nav-wrap {
        border-bottom: 1px solid #e5e9f2;
        padding: 0.5rem 1.25rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .tab-content-mywork:not(.active) {
        display: none;
    }

    /* Accordion States */
    .is-collapsed .ni-chevron-down {
        transform: rotate(-90deg);
    }

    .hidden-row {
        display: none !important;
    }
</style>

<div class="nk-content mywork-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">My Work</h3>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="#" class="btn btn-primary btn-icon rounded-circle"><em
                                    class="icon ni ni-plus"></em></a>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <div class="card card-bordered bg-white">
                        <div class="mywork-nav-wrap">
                            <ul class="nav nav-tabs nav-tabs-s1 mb-n1" style="border-bottom: none;">
                                <li class="nav-item">
                                    <a class="nav-link active py-3" data-tab="tasks-content"
                                        href="javascript:void(0)">Tasks <span
                                            class="badge badge-dim bg-light ms-1">4</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-soft py-3" data-tab="timesheet-content"
                                        href="javascript:void(0)">Timesheet</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-soft py-3" data-tab="activity-content"
                                        href="javascript:void(0)">Activity</a>
                                </li>
                            </ul>
                            <div class="d-flex align-items-center g-3">
                                <a href="#" class="text-soft p-1"><em class="icon ni ni-search fs-18px"></em></a>
                                <div class="dropdown">
                                    <a href="#" class="text-soft p-1" data-bs-toggle="dropdown"><em
                                            class="icon ni ni-setting fs-18px"></em></a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-xs">
                                        <ul class="link-list-opt no-bdr">
                                            <li><a href="#"><span>Group: By Project</span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-inner p-0">
                            <div id="tasks-content" class="tab-content-mywork active">
                                <div class="nk-tb-list is-compact">
                                    <!-- Header -->
                                    <div class="nk-tb-item nk-tb-head bg-lightest">
                                        <div class="col-task-name"><span class="sub-text">Name</span></div>
                                        <div class="col-task-label"><span class="sub-text">Label</span></div>
                                        <div class="col-task-date"><span class="sub-text">Date</span></div>
                                        <div class="col-task-tools"><span class="sub-text">Status</span></div>
                                    </div>

                                    <!-- PROJECT: ALCENTRE -->
                                    <div class="nk-tb-item group-row project-toggle" data-project="alcentre">
                                        <div class="w-100 ps-4">
                                            <div class="d-flex align-items-center">
                                                <em class="icon ni ni-chevron-down text-primary me-2"></em>
                                                <a href="<?php echo home_url('/gcw-dashboard/tasks'); ?>"
                                                    class="fs-14px font-weight-bold text-primary stop-prop">Alcentre
                                                    (1)</a>
                                                <span class="ms-2 text-soft fs-12px font-weight-normal">· Q Digital
                                                    Marketing</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="nk-tb-item sub-group-row list-toggle alcentre-child"
                                        data-list="alcentre-list1">
                                        <div class="w-100 ps-5 py-1">
                                            <span class="fs-12px font-weight-bold text-dark"><em
                                                    class="icon ni ni-chevron-down me-1"></em>Task List (1)</span>
                                        </div>
                                    </div>
                                    <div class="nk-tb-item alcentre-child alcentre-list1-child">
                                        <div class="col-task-name ps-5 text-nowrap overflow-hidden">
                                            <div class="d-flex align-items-center">
                                                <div class="status-indicator border rounded-circle me-3"
                                                    style="width:16px; height:16px;"></div>
                                                <a href="<?php echo home_url('/gcw-dashboard/task-detail'); ?>"
                                                    class="text-dark fs-13px font-weight-medium text-truncate">QD-065 -
                                                    Alcentre - Replicate Hubson Functionality</a>
                                                <span class="ms-3 text-soft fs-11px"><em
                                                        class="icon ni ni-chat-circle me-1"></em>4</span>
                                            </div>
                                        </div>
                                        <div class="col-task-label"><span class="status-badge-refined">WAITING
                                                F...</span></div>
                                        <div class="col-task-date"><span class="text-soft fs-12px">Today</span></div>
                                        <div class="col-task-tools"><a href="#" class="text-soft"><em
                                                    class="icon ni ni-more-h"></em></a></div>
                                    </div>

                                    <!-- PROJECT: ANPS -->
                                    <div class="nk-tb-item group-row project-toggle" data-project="anps">
                                        <div class="w-100 ps-4">
                                            <div class="d-flex align-items-center">
                                                <em class="icon ni ni-chevron-down text-primary me-2"></em>
                                                <a href="<?php echo home_url('/gcw-dashboard/tasks'); ?>"
                                                    class="fs-14px font-weight-bold text-primary stop-prop">ANPS -
                                                    Placenames Australia Inc (2)</a>
                                                <span class="ms-2 text-soft fs-12px font-weight-normal">· Q Digital
                                                    Marketing</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="nk-tb-item sub-group-row list-toggle anps-child" data-list="anps-list1">
                                        <div class="w-100 ps-5 py-1">
                                            <span class="fs-12px font-weight-bold text-dark"><em
                                                    class="icon ni ni-chevron-down me-1"></em>Task List (2)</span>
                                        </div>
                                    </div>
                                    <div class="nk-tb-item anps-child anps-list1-child">
                                        <div class="col-task-name ps-5 text-nowrap overflow-hidden">
                                            <div class="d-flex align-items-center">
                                                <div class="status-indicator border rounded-circle me-3"
                                                    style="width:16px; height:16px;"></div>
                                                <a href="<?php echo home_url('/gcw-dashboard/task-detail'); ?>"
                                                    class="text-dark fs-13px font-weight-medium text-truncate">QD-039 -
                                                    ANPS: Placenames Australia Inc ANPS Website Upgrade/Refresh</a>
                                                <span class="ms-3 text-soft fs-11px"><em
                                                        class="icon ni ni-chat-circle me-1"></em>13</span>
                                            </div>
                                        </div>
                                        <div class="col-task-label"><span class="status-badge-refined active">IN
                                                PROGR...</span></div>
                                        <div class="col-task-date"><span class="text-soft fs-12px">Today</span></div>
                                        <div class="col-task-tools"><a href="#" class="text-soft"><em
                                                    class="icon ni ni-more-h"></em></a></div>
                                    </div>
                                    <div class="nk-tb-item anps-child anps-list1-child">
                                        <div class="col-task-name ps-5 text-nowrap overflow-hidden">
                                            <div class="d-flex align-items-center">
                                                <div class="status-indicator border rounded-circle me-3"
                                                    style="width:16px; height:16px;"></div>
                                                <a href="<?php echo home_url('/gcw-dashboard/task-detail'); ?>"
                                                    class="text-dark fs-13px font-weight-medium text-truncate">QD-026 -
                                                    Placenames Australia - ANPS Interface</a>
                                            </div>
                                        </div>
                                        <div class="col-task-label"><span class="status-badge-refined active">IN
                                                PROGR...</span></div>
                                        <div class="col-task-date"><span class="text-soft fs-12px">Today</span></div>
                                        <div class="col-task-tools"><a href="#" class="text-soft"><em
                                                    class="icon ni ni-more-h"></em></a></div>
                                    </div>

                                    <!-- Footer Actions -->
                                    <div class="nk-tb-item bg-white border-0">
                                        <div class="w-100 ps-5 py-3">
                                            <a href="#" class="text-primary fs-13px me-3 font-weight-bold"><em
                                                    class="icon ni ni-plus-circle me-1"></em>Add Task to This List</a>
                                            <a href="#"
                                                class="btn btn-dim btn-outline-light btn-xs border bg-lighter fs-11px px-2">Suggest
                                                Tasks</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="timesheet-content" class="tab-content-mywork p-5 text-center">
                                <em class="icon ni ni-clock text-soft fs-32px mb-2"></em>
                                <p class="text-soft">No time logs available for today.</p>
                            </div>
                            <div id="activity-content" class="tab-content-mywork p-5 text-center">
                                <em class="icon ni ni-activity-round text-soft fs-32px mb-2"></em>
                                <p class="text-soft">No activity recorded for this week.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tab Switcher
        const tabs = document.querySelectorAll('[data-tab]');
        tabs.forEach(tab => {
            tab.addEventListener('click', function () {
                const target = this.getAttribute('data-tab');
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                document.querySelectorAll('.tab-content-mywork').forEach(c => c.classList.remove('active'));
                document.getElementById(target).classList.add('active');
            });
        });

        // Accordion Logic
        document.querySelectorAll('.project-toggle').forEach(row => {
            row.addEventListener('click', function (e) {
                if (e.target.classList.contains('stop-prop')) return;
                this.classList.toggle('is-collapsed');
                const project = this.getAttribute('data-project');
                document.querySelectorAll('.' + project + '-child').forEach(child => {
                    child.classList.toggle('hidden-row');
                });
            });
        });

        document.querySelectorAll('.list-toggle').forEach(row => {
            row.addEventListener('click', function () {
                this.classList.toggle('is-collapsed');
                const list = this.getAttribute('data-list');
                document.querySelectorAll('.' + list + '-child').forEach(child => {
                    child.classList.toggle('hidden-row');
                });
            });
        });

        // Prevent link click from toggling accordion
        document.querySelectorAll('.stop-prop').forEach(link => {
            link.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        });
    });
</script>

<?php include 'footer.php'; ?>