<?php
wp_localize_script('tax-taxonomy-js', 'TAX_TAXONOMY_AJAX', [
        'url' => esc_url(admin_url('admin-ajax.php', 'relative')),
        'nonce' => wp_create_nonce('tax_taxonomy')
]);
?>
<h3>Taxonomy Management</h3>
<p>Taxonomies are custom categories you can assign to one or more post types. For example, your custom post type events
    may need a location taxonomy.
    So might your venue custom post type. These two can share and use the same location taxonomy and data.</p>
<div class="row">
    <form id="taxonomy-form">
        <div class="form-group">
            <label for="taxonomy-name" hidden>Taxonomy Name</label>
            <input type="text" id="taxonomy-name" name="taxonomy-name" placeholder="Taxonomy Name" required/>
            <a class="btn btn-secondary" id="taxonomy-submit">Submit</a>
        </div>
    </form>
</div>
<hr>
<div class="row">
    <table class="table table-striped" style="margin-top: 15px;">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Post(s)</th>
            <th>Hierarchical</th>
            <th>Active</th>
        </tr>
        </thead>
        <tbody id="taxonomyTable">
        </tbody>
    </table>
</div>
