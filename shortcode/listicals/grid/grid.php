<?php
wp_localize_script('tax-grid-js', 'TAX_AJAX', [
        'url' => esc_url(admin_url('admin-ajax.php')),
        'nonce' => wp_create_nonce('tax_shortcode')
]);
?>
<h2>Grid</h2>
<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-12">
        <div id="posts-loader" class="loader-container">
            <div class="spinner"></div>
            <p class="loader-text">Loading content...</p>
        </div>
        <div class="form-group row" id="form-group">
            <!-- dynamically generated & behaviors applied -->
            <p>This is a test change</p>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="body-group row" id="body-group">
            <!-- dynamically generated & behaviors applied -->
        </div>
    </div>
</div>
