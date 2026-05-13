<?php

?>
<script>
  TAX_AJAX_URL = '<?php echo esc_url(admin_url('admin-ajax.php', 'relative')); ?>';
</script>
<h3>Taxonomy Management</h3>
<p>Taxonomies are custom categories you can assign to one or more post types. If you have a post type wine, then you might have a taxonomy type country associated with your wine posts.
That way users can filter your wine posts by country. </p>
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
            <th>Actions</th>
        </tr>
        </thead>
        <tbody id="taxonomyTable"></tbody>
    </table>
</div>
