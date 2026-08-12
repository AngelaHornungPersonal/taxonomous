<?php

?>
<script>
    TAX_AJAX_URL = '<?php echo esc_url(admin_url('admin-ajax.php', 'relative')); ?>';
</script>
<h3>Post Management</h3>
<p>Posts are custom page types. Example post types products, events, storytime, etc. </p>
<div class="alert alert-warning" role="alert" style="border-radius: 15px;">
    <h4 class="alert-heading">Notice</h4>
    <p>Custom post types will not appear on the left hand sidebar until you refresh your page.</p>
</div>
<div class="row">
    <form id="post-form">
        <div class="form-group">
            <label for="post-name" hidden>Post Name</label>
            <input type="text" id="post-name" name="post-name" placeholder="Post Name" required/>
            <a class="btn btn-secondary" id="post-submit">Submit</a>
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
                <th>Title</th>
                <th>Editor</th>
                <th>Author</th>
                <th>Thumbnail</th>
                <th>Excerpt</th>
                <th>Page Attributes</th>
                <th>Active</th>
            </tr>
        </thead>
        <tbody id="postsTable"></tbody>
    </table>
</div>
