<?php
/**
 * Projects Page Template - DashLite Cards + ActiveCollab Content
 */
$assets_url = plugin_dir_url(__DIR__);
include 'header.php';
?>

<!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm pb-2">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Projects</h3>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="<?php echo home_url('/gcw-dashboard/new-project'); ?>" class="btn btn-primary btn-icon rounded-circle"><em class="icon ni ni-plus"></em></a>
                        </div>
                    </div><!-- .nk-block-between -->
                </div><!-- .nk-block-head -->

                <!-- Status Filter Bar (Restored) -->
                <div class="nk-block-head nk-block-head-sm mb-4">
                    <div class="nk-block-between g-3">
                        <div class="nk-block-head-content">
                            <ul class="nav nav-tabs nav-tabs-s1">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#">Active</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Completed</a>
                                </li>
                            </ul>
                        </div>
                        <div class="nk-block-head-content">
                            <ul class="nk-block-tools g-3 text-soft">
                                <li><a href="#" class="link link-light"><em class="icon ni ni-filter-alt"></em><span>Filter</span></a></li>
                                <li><a href="#" class="link link-light"><span>Group: Favorite</span></a></li>
                                <li><a href="#" class="link link-light"><span>Sort: Activity</span></a></li>
                                <li class="d-flex g-1">
                                    <a href="#" class="btn btn-icon btn-trigger active"><em class="icon ni ni-grid-fill-c"></em></a>
                                    <a href="#" class="btn btn-icon btn-trigger"><em class="icon ni ni-list-fill-c"></em></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <style>
                    @media (min-width: 1300px) {
                        .row-cols-custom-1300-4 > * {
                            flex: 0 0 auto;
                            width: 25%;
                        }
                    }
                </style>
                <div class="nk-block">
                    <div class="row g-gs row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-custom-1300-4 row-cols-xxl-4">
                        <?php 
                        $projects = [
                            ['title' => 'Alcentre', 'client' => 'Q Digital Marketing', 'desc' => 'Development of the client logged in Catalog system', 'tasks' => '3', 'progress' => '93.5', 'deadline' => '37 minutes ago', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-primary', 'initials' => 'AL'],
                            ['title' => '03P - Logan Hyperdome Chiropractic Centre', 'client' => 'Q Digital Marketing', 'desc' => 'Currently building the new website pages', 'tasks' => '25', 'progress' => '23', 'deadline' => 'Today 11:40 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-warning', 'initials' => 'LH'],
                            ['title' => 'Web Development Tasks', 'client' => 'Q Digital Marketing', 'desc' => 'Ad hoc tasks for Pacific Rim (Satellite World Store)', 'tasks' => '2', 'progress' => '52.5', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-danger-dim text-danger', 'avatar_bg' => 'bg-info', 'initials' => 'WD'],
                            ['title' => 'Walker Security', 'client' => 'Q Digital Marketing', 'desc' => 'Sent for a review; waiting for the client review', 'tasks' => '44', 'progress' => '65.5', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-danger', 'initials' => 'WS'],
                            ['title' => 'Total Inspections', 'client' => 'Q Digital Marketing', 'desc' => 'Build the pages Build the Capability Statement Update the website', 'tasks' => '12', 'progress' => '100', 'deadline' => 'Done', 'deadline_class' => 'bg-success-dim text-success', 'avatar_bg' => 'bg-info', 'initials' => 'TI'],
                            ['title' => 'SEO - Total Inspections', 'client' => 'Q Digital Marketing', 'desc' => 'Build the pages Build the Capability Statement Update the website', 'tasks' => '8', 'progress' => '85', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-purple', 'initials' => 'SI'],
                            ['title' => 'Jig Racing', 'client' => 'Q Digital Marketing', 'desc' => 'Finalise the Website Frontend Finalise the Web App', 'tasks' => '5', 'progress' => '10', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-blue', 'initials' => 'JR'],
                            ['title' => 'Pacific Rim Tasks', 'client' => 'Pacific Rim', 'desc' => 'Ad hoc tasks for Pacific Rim (Satellite World Store)', 'tasks' => '15', 'progress' => '45', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-azure', 'initials' => 'PR'],
                            ['title' => '05P - THL Constructions', 'client' => 'Q Digital Marketing', 'desc' => 'Currently building the new website pages', 'tasks' => '22', 'progress' => '33', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-orange', 'initials' => 'TH'],
                            ['title' => 'ANPS - Placenames Australia Inc', 'client' => 'Q Digital Marketing', 'desc' => 'Finalise the Website Finalise the Backend', 'tasks' => '10', 'progress' => '20', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-pink', 'initials' => 'AN'],
                            ['title' => 'Offtrack', 'client' => 'Q Digital Marketing', 'desc' => 'This is for ad hoc tasks from Offtrack', 'tasks' => '4', 'progress' => '5', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-indigo', 'initials' => 'OT'],
                            ['title' => 'NobleCore Recycling', 'client' => 'Q Digital Marketing', 'desc' => 'Final Stages to Launch', 'tasks' => '12', 'progress' => '90', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-teal', 'initials' => 'NC'],
                            ['title' => '01P - RamStop', 'client' => 'Q Digital Marketing', 'desc' => 'Needs a final check before sending the website for review', 'tasks' => '7', 'progress' => '75', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-dark', 'initials' => 'RS'],
                            ['title' => '04P - KP Automotive Wholesaler', 'client' => 'Q Digital Marketing', 'desc' => 'Finalise the products database Finalise the website for final review to client', 'tasks' => '18', 'progress' => '60', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-secondary', 'initials' => 'KP'],
                            ['title' => '00_All Tasks', 'client' => 'Q Digital Marketing', 'desc' => 'General tasks for all projects', 'tasks' => '150', 'progress' => '40', 'deadline' => 'Today 11:32 AM', 'deadline_class' => 'bg-light text-soft', 'avatar_bg' => 'bg-primary-dim', 'initials' => 'AT']
                        ];

                        foreach ($projects as $project) : ?>
                        <div class="col">
                            <div class="card card-bordered h-100" onclick="window.location.href='<?php echo home_url('/gcw-dashboard/tasks'); ?>'" style="cursor: pointer;">
                                <div class="project-card">
                                    <div class="project-head">
                                        <a href="#" class="project-title">
                                            <div class="user-avatar sq <?php echo $project['avatar_bg']; ?>">
                                                <span><?php echo $project['initials']; ?></span>
                                            </div>
                                            <div class="project-info">
                                                <h6 class="title"><?php echo $project['title']; ?></h6>
                                                <span class="sub-text"><?php echo $project['client']; ?></span>
                                            </div>
                                        </a>
                                        <div class="drodown">
                                            <a href="#" class="dropdown-toggle btn btn-sm btn-icon btn-trigger" data-bs-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <ul class="link-list-opt no-bdr">
                                                    <li><a href="#"><em class="icon ni ni-eye"></em><span>View Project</span></a></li>
                                                    <li><a href="#"><em class="icon ni ni-edit"></em><span>Edit Project</span></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="project-details">
                                        <p><?php echo $project['desc']; ?></p>
                                    </div>
                                    <div class="project-progress">
                                        <div class="project-progress-details">
                                            <div class="project-progress-task"><em class="icon ni ni-check-round-cut"></em><span><?php echo $project['tasks']; ?> Tasks</span></div>
                                            <div class="project-progress-percent"><?php echo $project['progress']; ?>%</div>
                                        </div>
                                        <div class="progress progress-pill progress-md bg-light">
                                            <div class="progress-bar bg-primary" data-progress="<?php echo $project['progress']; ?>" style="width: <?php echo $project['progress']; ?>%;"></div>
                                        </div>
                                    </div>
                                    <div class="project-meta">
                                        <ul class="project-users g-1">
                                            <li>
                                                <div class="user-avatar sm bg-primary"><span>A</span></div>
                                            </li>
                                            <li>
                                                <div class="user-avatar sm bg-blue"><img src="./images/avatar/b-sm.jpg" alt=""></div>
                                            </li>
                                            <li>
                                                <div class="user-avatar sm bg-light text-soft"><span>+12</span></div>
                                            </li>
                                        </ul>
                                        <span class="badge badge-dim <?php echo $project['deadline_class']; ?>"><em class="icon ni ni-clock"></em><span><?php echo $project['deadline']; ?></span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- content @e -->

<?php include 'footer.php'; ?>
