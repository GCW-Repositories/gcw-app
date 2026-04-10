<?php
/**
 * People List Template - Design Refinement
 */
include 'header.php';
?>

<style>
    /* Fixed Tab/Action Layout */
    .people-nav-wrap {
        border-bottom: 1px solid #e5e9f2;
        padding: 0.5rem 1.25rem 1.25rem;
        ;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fff;
    }

    .nk-content.people-content {
        padding-top: 110px !important;
    }

    .status-active {
        color: #1ee0ac;
        font-weight: 600;
    }

    .status-inactive {
        color: #ffbd00;
        font-weight: 600;
    }

    /* Parity for Profile Images */
    .user-avatar-rect {
        border-radius: 4px;
    }
</style>

<div class="nk-content people-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">People</h3>
                            <div class="nk-block-des text-soft">
                                <p>You have total 127 users.</p>
                            </div>
                        </div>
                        <div class="nk-block-head-content">
                            <div class="toggle-wrap nk-block-tools-toggle">
                                <div class="toggle-expand-content" data-content="pageMenu">
                                    <ul class="nk-block-tools g-3">
                                        <li><a href="#" class="btn btn-white btn-outline-light"><em
                                                    class="icon ni ni-download-cloud"></em><span>Export</span></a></li>
                                        <li class="nk-block-tools-opt">
                                            <a href="#" class="btn btn-primary"><em
                                                    class="icon ni ni-plus"></em><span>Add User</span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <div class="card card-bordered card-stretch">
                        <div class="people-nav-wrap">
                            <ul class="nav nav-tabs nav-tabs-s1 mb-n1" style="border-bottom: none;">
                                <li class="nav-item">
                                    <a class="nav-link active py-3" href="#">People</a>
                                </li>
                            </ul>
                            <div class="d-flex align-items-center g-3">
                                <a href="#" class="text-soft p-1"><em class="icon ni ni-search fs-18px"></em></a>
                                <div class="dropdown">
                                    <a href="#" class="text-soft p-1" data-bs-toggle="dropdown"><em
                                            class="icon ni ni-setting fs-18px"></em></a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-xs">
                                        <ul class="link-list-opt no-bdr">
                                            <li><a href="#"><span>Filter: All</span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-inner p-0">
                            <div class="nk-tb-list nk-tb-ulist">
                                <div class="nk-tb-item nk-tb-head bg-lightest">
                                    <div class="nk-tb-col nk-tb-col-check">
                                        <div class="custom-control custom-control-sm custom-checkbox notext">
                                            <input type="checkbox" class="custom-control-input" id="uid">
                                            <label class="custom-control-label" for="uid"></label>
                                        </div>
                                    </div>
                                    <div class="nk-tb-col"><span class="sub-text">User</span></div>
                                    <div class="nk-tb-col tb-col-mb"><span class="sub-text">Role / Email</span></div>
                                    <div class="nk-tb-col tb-col-md"><span class="sub-text">Company</span></div>
                                    <div class="nk-tb-col tb-col-lg"><span class="sub-text">Last Login</span></div>
                                    <div class="nk-tb-col tb-col-md"><span class="sub-text">Status</span></div>
                                    <div class="nk-tb-col nk-tb-col-tools text-end">
                                    </div>
                                </div>

                                <?php
                                $users = [
                                    ['name' => 'Cindy Perez', 'email' => 'cindy@qdigitalmarketing.com.au', 'role' => 'Member+', 'company' => 'Q Digital Marketing', 'last' => 'Yesterday 11:32 AM', 'status' => 'Active', 'init' => 'CP', 'color' => 'bg-primary'],
                                    ['name' => 'Elijah Marie Vicher', 'email' => 'elijah@qdigitalmarketing.com.au', 'role' => 'Member+', 'company' => 'Q Digital Marketing', 'last' => 'Yesterday 11:32 AM', 'status' => 'Active', 'init' => 'EV', 'color' => 'bg-warning'],
                                    ['name' => 'Eric Fajardo', 'email' => 'eric@qdigitalmarketing.com.au', 'role' => 'Member+', 'company' => 'Q Digital Marketing', 'last' => 'Yesterday 11:32 AM', 'status' => 'Active', 'init' => 'EF', 'color' => 'bg-danger'],
                                    ['name' => 'Greg Pearce', 'email' => 'sales@pacificrim.com.au', 'role' => 'Client', 'company' => 'Pacific Rim', 'last' => 'Yesterday 11:32 AM', 'status' => 'Active', 'init' => 'GP', 'color' => 'bg-orange'],
                                    ['name' => 'James Howie', 'email' => 'james@qdigitalmarketing.com.au', 'role' => 'Member+', 'company' => 'Q Digital Marketing', 'last' => 'Yesterday 11:32 AM', 'status' => 'Active', 'init' => 'JH', 'color' => 'bg-purple'],
                                    ['name' => 'Jerome Altarejos', 'email' => 'jerome@qdigitalmarketing.com.au', 'role' => 'Member+', 'company' => 'Q Digital Marketing', 'last' => 'Yesterday 11:32 AM', 'status' => 'Active', 'init' => 'JA', 'color' => 'bg-info'],
                                ];

                                foreach ($users as $user): ?>
                                    <div class="nk-tb-item">
                                        <div class="nk-tb-col nk-tb-col-check">
                                            <div class="custom-control custom-control-sm custom-checkbox notext">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="uid1_<?php echo $user['init']; ?>">
                                                <label class="custom-control-label"
                                                    for="uid1_<?php echo $user['init']; ?>"></label>
                                            </div>
                                        </div>
                                        <div class="nk-tb-col">
                                            <a href="<?php echo home_url('/gcw-dashboard/people-detail'); ?>">
                                                <div class="user-card">
                                                    <div class="user-avatar <?php echo $user['color']; ?>">
                                                        <span><?php echo $user['init']; ?></span>
                                                    </div>
                                                    <div class="user-info">
                                                        <span class="tb-lead"><?php echo $user['name']; ?></span>
                                                        <span><?php echo $user['email']; ?></span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nk-tb-col tb-col-mb">
                                            <span
                                                class="badge badge-dim bg-lighter text-soft"><?php echo $user['role']; ?></span>
                                        </div>
                                        <div class="nk-tb-col tb-col-md">
                                            <span><?php echo $user['company']; ?></span>
                                        </div>
                                        <div class="nk-tb-col tb-col-lg">
                                            <span><?php echo $user['last']; ?></span>
                                        </div>
                                        <div class="nk-tb-col tb-col-md">
                                            <span class="status-active"><?php echo $user['status']; ?></span>
                                        </div>
                                        <div class="nk-tb-col nk-tb-col-tools">
                                            <ul class="nk-tb-actions gx-1">
                                                <li>
                                                    <div class="drodown">
                                                        <a href="#" class="dropdown-toggle btn btn-icon btn-trigger"
                                                            data-bs-toggle="dropdown"><em
                                                                class="icon ni ni-more-h"></em></a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <ul class="link-list-opt no-bdr">
                                                                <li><a href="#"><em class="icon ni ni-eye"></em><span>View
                                                                            Details</span></a></li>
                                                                <li><a href="#"><em class="icon ni ni-edit"></em><span>Edit
                                                                            Member</span></a></li>
                                                                <li class="divider"></li>
                                                                <li><a href="#"><em class="icon ni ni-na"></em><span>Suspend
                                                                            Member</span></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>