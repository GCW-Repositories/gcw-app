<?php
/**
 * Activity Page Template
 */
include 'header.php';

$activities = [
    [
        'time' => '01:48 PM',
        'user' => 'QDigital M.',
        'action' => 'commented on Task:',
        'item' => 'QD-054 - Total Inspections Website Updates',
        'desc' => 'Hi Jose Carlos Santos, could you help Eric create these project pages? Eric recently created a template to be used.',
        'project' => 'Total Inspections',
        'initials' => 'QM',
        'theme' => 'bg-purple'
    ],
    [
        'time' => '01:42 PM',
        'user' => 'QDigital M.',
        'action' => 'commented on Task:',
        'item' => 'QD-054 - Total Inspections Website Updates',
        'desc' => 'Hi Eric Fajardo, here are the past and future projects from Total',
        'project' => 'Total Inspections',
        'initials' => 'QM',
        'theme' => 'bg-purple'
    ],
    [
        'time' => '01:36 PM',
        'user' => 'QDigital M.',
        'action' => 'created the subtask',
        'item' => 'Project Page - The Cornelia Edition Cannon Hill 6.5 year defect inspection',
        'desc' => '',
        'project' => 'Total Inspections',
        'initials' => 'QM',
        'theme' => 'bg-purple'
    ],
    [
        'time' => '01:36 PM',
        'user' => 'QDigital M.',
        'action' => 'created the subtask',
        'item' => 'Project Page - Solstice Quays - Hope Island 6.5 year defect inspection',
        'desc' => '',
        'project' => 'Total Inspections',
        'initials' => 'QM',
        'theme' => 'bg-purple'
    ],
    [
        'time' => '01:36 PM',
        'user' => 'QDigital M.',
        'action' => 'created the subtask',
        'item' => 'Project Page - Seaclusion - Palm Beach 12 month DLP',
        'desc' => '',
        'project' => 'Total Inspections',
        'initials' => 'QM',
        'theme' => 'bg-purple'
    ]
];
?>

<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between align-items-end">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Activity</h3>
                        </div>
                        <div class="nk-block-head-content">
                            <div class="d-flex g-3">
                                <div class="form-control-wrap w-150px">
                                    <select class="form-select js-select2" data-search="off">
                                        <option value="daily">Daily</option>
                                        <option value="weekly">Weekly</option>
                                    </select>
                                </div>
                                <div class="btn-group">
                                    <a href="#" class="btn btn-icon btn-white btn-dim btn-outline-light"><em class="icon ni ni-chevron-left"></em></a>
                                    <div class="btn btn-white btn-dim btn-outline-light fs-13px">Apr 08, 2026</div>
                                    <a href="#" class="btn btn-icon btn-white btn-dim btn-outline-light"><em class="icon ni ni-chevron-right"></em></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->

                <div class="nk-block">
                    <div class="card card-bordered bg-white">
                        <div class="card-inner py-5">
                            <div class="activity-timeline-wrapper" style="position: relative; padding-left: 100px;">
                                <!-- Vertical Line -->
                                <div class="timeline-v-line" style="position: absolute; left: 108px; top: 10px; bottom: 10px; width: 1px; background: #dbdfea; z-index: 1;"></div>
                                
                                <?php foreach($activities as $act): ?>
                                <div class="activity-row d-flex align-items-start mb-5" style="position: relative; z-index: 2;">
                                    <!-- Timestamp -->
                                    <div class="activity-time text-soft fs-12px text-end pe-4" style="width: 100px; padding-top: 6px; margin-left: -100px;">
                                        <?php echo $act['time']; ?>
                                    </div>
                                    
                                    <!-- Dot and Content -->
                                    <div class="activity-body flex-grow-1 ps-4" style="border-left: none;">
                                        <!-- Dot -->
                                        <div class="activity-dot rounded-circle bg-white border border-primary" style="position: absolute; left: 5px; top: 10px; width: 8px; height: 8px;"></div>
                                        
                                        <div class="d-flex align-items-start justify-content-between">
                                            <div class="d-flex align-items-start">
                                                <div class="user-avatar xs <?php echo $act['theme']; ?> me-3 mt-1">
                                                    <span><?php echo $act['initials']; ?></span>
                                                </div>
                                                <div class="activity-info">
                                                    <span class="fs-14px">
                                                        <strong class="text-dark"><?php echo $act['user']; ?></strong> 
                                                        <?php echo $act['action']; ?> 
                                                        <a href="#" class="text-primary font-weight-bold"><?php echo $act['item']; ?></a>
                                                    </span>
                                                    <?php if($act['desc']): ?>
                                                        <div class="mt-2 text-soft fs-13px bg-lighter p-2 rounded-sm border-start border-primary border-4">
                                                            <?php echo $act['desc']; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="activity-project">
                                                <span class="text-soft fs-11px overline-title"><?php echo $act['project']; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                
                            </div>
                        </div>
                    </div>
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>

<style>
    .activity-row:hover .activity-dot { background: #4b52cc !important; }
    .activity-info a:hover { text-decoration: underline !important; }
</style>

<?php include 'footer.php'; ?>
