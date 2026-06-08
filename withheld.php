<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Endsem Results | Withheld Entry & Publish</title>
    <?php $this->load->view('header'); ?>
    <link rel="stylesheet" href="<?= base_url() ?>assets/bootstrap.min.css">
    <style>
        body { background: #f4f6f9; }
        .card-primary.card-outline { border-top: 3px solid #007bff; }
        .card-success.card-outline { border-top: 3px solid #28a745; }
        .status-badge {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .loader {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #007bff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .table-wrapper { max-height: 400px; overflow-y: auto; margin-top: 20px; }
        hr { margin: 2rem 0; border-top: 2px dashed #ced4da; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php $this->load->view('topnavbar'); ?>
    <?php $this->load->view('aside'); ?>
    
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Endsem Results Withheld Entry </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= base_url('Staff/dashboard') ?>">Home</a></li>
                            <li class="breadcrumb-item active">Withheld</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <!-- ========== SINGLE CYCLE SELECTOR (TOP) ========== -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Select Academic Cycle</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6">
                                        <select class="form-control" id="main_cycle">
                                            <option value="">-- Select Cycle --</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2">
                                        <button type="button" id="refreshPublishList" class="btn btn-secondary">
                                            <i class="fas fa-sync-alt"></i> Refresh List
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========== ENTRY FORM (uses same cycle) ========== -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card card-primary card-outline">
                            <div class="card-header">
                                <h3 class="card-title">New Withheld Entry</h3>
                            </div>
                            <div class="card-body">
                                <form id="withheldEntryForm">
                                    <div class="row align-items-end">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label>Register No <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="reg_no" id="reg_no" 
                                                       placeholder="e.g., 3122" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label>WH Category <span class="text-danger">*</span></label>
                                                <select class="form-control" name="category" id="category">
                                                    <option value="">-- Select Category --</option>
                                                    <option value="2">Malpractice</option>
                                                    <option value="3">Want Of Clarification</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <button type="submit" class="btn btn-primary btn-block" id="submitEntryBtn">
                                                <i class="fas fa-save"></i> Save Entry
                                            </button>
                                        </div>
                                    </div>
                                    <!-- hidden field to pass the selected cycle -->
                                    <input type="hidden" name="cycle" id="hidden_cycle">
                                </form>
                                <div id="entryMessage" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- ========== PUBLISH SECTION (shows withheld students for the same cycle) ========== -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-success card-outline">
                            <div class="card-header">
                                <h3 class="card-title">  Publish Results – Withheld Students</h3>
                            </div>
                            <div class="card-body">
                                <div id="publish_table">
                                    <div class="alert alert-secondary text-center">
                                        <i class="fas fa-info-circle"></i> Select a cycle above and click "Refresh List" to load withheld students.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php $this->load->view('footer'); ?>
<script src="<?= base_url() ?>assets/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // -------------------- LOAD CYCLES INTO MAIN DROPDOWN --------------------
    function loadCycles() {
        $.ajax({
            type: 'POST',
            url: "<?= base_url('Admin/get_cycle'); ?>",
            dataType: 'html',
            success: function(response) {
                $('#main_cycle').html(response);
            },
            error: function() {
                $('#main_cycle').html('<option value="">Error loading cycles</option>');
            }
        });
    }
    loadCycles();

    // When main cycle changes, update hidden field and optionally refresh list automatically?
    $('#main_cycle').on('change', function() {
        let selectedCycle = $(this).val();
        $('#hidden_cycle').val(selectedCycle);
        // Auto-refresh the publish list when cycle changes
        if(selectedCycle !== '') {
            loadWithheldStudents(selectedCycle);
        } else {
            $('#publish_table').html('<div class="alert alert-secondary text-center"> Please select a cycle.</div>');
        }
    });

    // Refresh button manually triggers load
    $('#refreshPublishList').click(function() {
        let cycle = $('#main_cycle').val();
        if(cycle === '') {
            $('#publish_table').html('<div class="alert alert-warning text-center"> Please select a cycle first.</div>');
            return;
        }
        loadWithheldStudents(cycle);
    });

    // Function to load withheld students for a given cycle
    function loadWithheldStudents(cycle) {
        let $btn = $('#refreshPublishList');
        let originalText = $btn.html();
        $btn.html('<span class="loader"></span> Loading...').prop('disabled', true);
        
        $.ajax({
            url: "<?= base_url('Admin_second/get_withheld_students'); ?>",
            type: "POST",
            data: { cycle: cycle },
            success: function(response) {
                $('#publish_table').html(response);
                if($.trim(response) === '' || $(response).filter('table').length === 0) {
                    $('#publish_table').html('<div class="alert alert-info text-center"> No withheld students found for this cycle.</div>');
                }
            },
            error: function() {
                $('#publish_table').html('<div class="alert alert-danger text-center"> Failed to load data. Please try again.</div>');
            },
            complete: function() {
                $btn.html(originalText).prop('disabled', false);
            }
        });
    }

    // -------------------- SAVE WITHHELD ENTRY (uses cycle from hidden field) --------------------
    $('#withheldEntryForm').on('submit', function(e) {
        e.preventDefault();
        
        let cycle = $('#main_cycle').val();
        let reg_no = $('#reg_no').val().trim();
        let category = $('#category').val();
        
        if(!cycle) { showMessage('entryMessage', 'Please select a Cycle from the top dropdown.', 'danger'); return; }
        if(!reg_no) { showMessage('entryMessage', 'Please enter Register Number.', 'danger'); return; }
        if(!category) { showMessage('entryMessage', 'Please select WH Category.', 'danger'); return; }
        
        // Set hidden field value before submit
        $('#hidden_cycle').val(cycle);
        
        let $btn = $('#submitEntryBtn');
        let originalHtml = $btn.html();
        $btn.html('<span class="loader"></span> Saving...').prop('disabled', true);
        
        $.ajax({
            url: "<?= base_url('Admin_second/save_withheld'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                if(response.status == 1) {
                    showMessage('entryMessage', response.message || 'Withheld entry saved successfully!', 'success');
                    $('#withheldEntryForm')[0].reset();
                    $('#reg_no').val(''); // clear only reg_no and category, keep cycle selected
                    $('#category').val('');
                    // Refresh the publish list to show newly added student
                    let currentCycle = $('#main_cycle').val();
                    if(currentCycle) loadWithheldStudents(currentCycle);
                } else {
                    showMessage('entryMessage', response.message || ' Failed to save. Please try again.', 'danger');
                }
            },
            error: function(xhr) {
                let errMsg = ' Server error.';
                if(xhr.responseJSON && xhr.responseJSON.message) errMsg = xhr.responseJSON.message;
                showMessage('entryMessage', errMsg, 'danger');
            },
            complete: function() {
                $btn.html(originalHtml).prop('disabled', false);
            }
        });
    });
    
    // Global publish function (called from dynamic table buttons)
    window.publish_result = function(id) {
        if(confirm('Are you sure you want to publish this result?\nThe student will be removed from withheld list.')) {
            let $btn = $(`button[onclick="publish_result(${id})"]`);
            let originalText = $btn.text();
            $btn.text(' Publishing...').prop('disabled', true);
            
            $.ajax({
                url: "<?= base_url('Admin_second/publish_result'); ?>",
                type: "POST",
                data: { id: id },
                dataType: "json",
                success: function(response) {
                    if(response.status == 1) {
                        // Refresh the list after publish
                        let currentCycle = $('#main_cycle').val();
                        if(currentCycle) loadWithheldStudents(currentCycle);
                        showFloatingMessage('✅ ' + (response.message || 'Result published successfully!'), 'success');
                    } else {
                        showFloatingMessage('❌ ' + (response.message || 'Failed to publish.'), 'danger');
                    }
                },
                error: function() {
                    showFloatingMessage('⚠️ Server error while publishing.', 'danger');
                },
                complete: function() {
                    $btn.text(originalText).prop('disabled', false);
                }
            });
        }
    };
    
    // Helper: show message inside entry form area
    function showMessage(containerId, msg, type) {
        let alertClass = `alert alert-${type} alert-dismissible fade show`;
        let html = `<div class="${alertClass}" role="alert">
                        ${msg}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>`;
        $('#' + containerId).html(html);
        setTimeout(() => { $('#' + containerId).find('.alert').alert('close'); }, 5000);
    }
    
    function showFloatingMessage(msg, type) {
        let toastHtml = `<div style="position:fixed; bottom:20px; right:20px; z-index:9999; min-width:250px;" class="alert alert-${type} shadow-lg alert-dismissible fade show" role="alert">
                            ${msg}
                            <button type="button" class="close" data-dismiss="alert">×</button>
                         </div>`;
        $('body').append(toastHtml);
        setTimeout(() => { $('body').find('.alert:last').alert('close'); }, 4000);
    }
window.remove_withheld = function(id)
{
    if(confirm('Are you sure want to remove?'))
    {
        $.ajax({
            url : "<?= base_url('Admin_second/remove_withheld'); ?>",
            type : "POST",
            data : {id:id},
            success : function(response)
            {
                showFloatingMessage('✅ Removed Successfully', 'success');

                // reload current cycle table
                let currentCycle = $('#main_cycle').val();

                if(currentCycle)
                {
                    loadWithheldStudents(currentCycle);
                }
            },
            error : function()
            {
                showFloatingMessage('❌ Remove Failed', 'danger');
            }
        });
    }
}
});
</script>
</body>
</html>