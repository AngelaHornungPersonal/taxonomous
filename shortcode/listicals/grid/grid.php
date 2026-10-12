<?php
wp_localize_script('tax-grid-js', 'TAX_AJAX', [
        'url' => esc_url(admin_url('admin-ajax.php')),
        'nonce' => wp_create_nonce('tax_shortcode')
]);
?>
<h2>Grid</h2>
<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-12">
        <div class="form-group row" id="form-group" <?php echo ((intval($atts[1]) === 0) ? 'hidden':''); ?>>
            <p>Form Section</p>
            <!-- dynamically generated & behaviors applied -->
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