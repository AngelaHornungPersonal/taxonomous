<?php

?>
<script>
  TAX_AJAX_URL = '<?php echo esc_url(admin_url( 'admin-ajax.php', 'relative' )); ?>';
</script>
<h2>Taxonomous Management</h2>
<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="posts-tab" data-bs-toggle="tab" data-bs-target="#posts"
                type="button" role="tab" aria-controls="Posts Management" aria-selected="true">Posts Management</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="taxonomy-tab" data-bs-toggle="tab" data-bs-target="#taxonomy"
                type="button" role="tab" aria-controls="taxonomy Management" aria-selected="false">Taxonomy Management</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="forms-tab" data-bs-toggle="tab" data-bs-target="#forms"
                type="button" role="tab" aria-controls="Forms Management" aria-selected="false">Forms Management</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="wpbakery-tab" data-bs-toggle="tab" data-bs-target="#wpbakery"
                type="button" role="tab" aria-controls="WPBakery Instructions" aria-selected="falseface">WP Bakery Directions</button>
    </li>
</ul>
<div class="tab-content" id="adminTabsContent">
    <div class="tab-pane fade show active" id="posts" role="tabpanel" aria-labelledby="posts-tab">
        <?php include( plugin_dir_path( __FILE__ ) . 'partial/posts/posts.php' ); ?>
        <?php wp_enqueue_script('posts-js', TAX_ADMIN_URL . '/partial/posts/posts.js', array('jquery')); ?>
    </div>
    <div class="tab-pane fade" id="taxonomy" role="tabpanel" aria-labelledby="taxonomy-tab">
        <?php include( plugin_dir_path( __FILE__ ) . 'partial/taxonomy/taxonomy.php' ); ?>
        <?php wp_enqueue_script('taxonomy-js', TAX_ADMIN_URL . '/partial/taxonomy/taxonomy.js', array('jquery')); ?>
    </div>
    <div class="tab-pane fade" id="forms" role="tabpanel" aria-labelledby="forms-tab">
        <?php include( plugin_dir_path( __FILE__ ) . 'partial/forms/forms.php' ); ?>
        <?php wp_enqueue_script('form-js', TAX_ADMIN_URL . '/partial/forms/forms.js"', array('jquery')); ?>
    </div>
    <div class="tab-pane fade" id="wpbakery" role="tabpanel" aria-labelledby="wpbakery-tab">
        <?php include(plugin_dir_path(__FILE__) . 'partial/wpbakery/wpbakery.php'); ?>
    </div>
</div>