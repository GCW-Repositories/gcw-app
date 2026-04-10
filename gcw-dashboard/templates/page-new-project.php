<?php
/**
 * New Project Page Template
 */
include 'header.php';
?>

<style>
    .nk-content.new-project-content { padding-top: 110px !important; }
    
    .form-label-refined { font-size: 13px; font-weight: 700; color: #364a63; margin-bottom: 8px; display: block; }
    .form-control-refined { border: 1px solid #dbdfea; border-radius: 6px; padding: 10px 15px; font-size: 14px; transition: all 0.2s; }
    .form-control-refined:focus { border-color: #4b52cc; box-shadow: 0 0 0 3px rgba(75, 82, 204, 0.1); }
    
    .permission-group .btn { border: 1px solid #dbdfea; background: #fff; color: #526484; font-size: 12px; font-weight: 600; padding: 6px 15px; }
    .permission-group .btn.active { background: #4b52cc; color: #fff; border-color: #4b52cc; }
    
    .options-toggle { color: #4b52cc; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; }
    .options-toggle:hover { text-decoration: underline; }
    
    .form-help-text { font-size: 11px; color: #8094ae; margin-top: 4px; }
    
    #extra-options.hidden { display: none; }
</style>

<div class="nk-content new-project-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <div class="d-flex align-items-center">
                                <a href="<?php echo home_url('/gcw-dashboard'); ?>" class="btn btn-icon btn-trigger me-2"><em class="icon ni ni-chevron-left fs-24px"></em></a>
                                <h3 class="nk-block-title page-title">New Project</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card card-bordered bg-white">
                                <div class="card-inner">
                                    <form action="#" class="gy-4">
                                        <div class="form-group mb-4">
                                            <label class="form-label-refined" for="project-name">Project Name*</label>
                                            <div class="form-control-wrap">
                                                <input type="text" class="form-control form-control-refined w-100" id="project-name" placeholder="Enter the name of the project">
                                            </div>
                                        </div>

                                        <div class="form-group mb-4">
                                            <label class="form-label-refined" for="description">Description</label>
                                            <div class="form-control-wrap">
                                                <textarea class="form-control form-control-refined w-100" id="description" rows="5" placeholder="Describe the project"></textarea>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <span class="options-toggle" id="toggle-options">Show less options</span>
                                        </div>

                                        <div id="extra-options">
                                            <div class="form-group mb-4">
                                                <label class="form-label-refined">Label</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2" data-placeholder="Choose a label...">
                                                        <option value=""></option>
                                                        <option value="planning">Planning</option>
                                                        <option value="active">Active</option>
                                                        <option value="review">Review</option>
                                                    </select>
                                                </div>
                                                <div class="form-help-text">The label shows what stage the project is in</div>
                                            </div>

                                            <div class="form-group mb-4">
                                                <label class="form-label-refined">Category</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2" data-placeholder="Choose a category...">
                                                        <option value=""></option>
                                                        <option value="web">Web Development</option>
                                                        <option value="seo">SEO</option>
                                                        <option value="design">Graphic Design</option>
                                                    </select>
                                                </div>
                                                <div class="form-help-text">Choose a category to stay organized</div>
                                            </div>

                                            <div class="form-group mb-4">
                                                <label class="form-label-refined">Client Company</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2">
                                                        <option value="qdigital">Q Digital Marketing</option>
                                                        <option value="pacific">Pacific Rim</option>
                                                        <option value="internal">Internal Project</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group mb-4">
                                                <label class="form-label-refined">Member Permissions</label>
                                                <div class="btn-group permission-group" role="group">
                                                    <button type="button" class="btn active">Collaborative</button>
                                                    <button type="button" class="btn">Strict</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group mt-5 border-top pt-4">
                                            <button type="submit" class="btn btn-lg btn-primary">Create Project</button>
                                            <a href="<?php echo home_url('/gcw-dashboard'); ?>" class="btn btn-lg btn-link text-soft">Cancel</a>
                                        </div>
                                    </form>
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
        // Toggle options visibility
        const toggleBtn = document.getElementById('toggle-options');
        const extraOptions = document.getElementById('extra-options');
        
        toggleBtn.addEventListener('click', function() {
            const isHidden = extraOptions.classList.contains('hidden');
            if (isHidden) {
                extraOptions.classList.remove('hidden');
                this.innerText = 'Show less options';
            } else {
                extraOptions.classList.add('hidden');
                this.innerText = 'Show more options';
            }
        });

        // Permission group toggle
        document.querySelectorAll('.permission-group .btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.parentNode.querySelectorAll('.btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
</script>

<?php include 'footer.php'; ?>
