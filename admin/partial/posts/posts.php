<?php

?>
<script>
    TAX_AJAX_URL = '<?php echo esc_url(admin_url('admin-ajax.php', 'relative')); ?>';
</script>
<h3>Post Management</h3>
<p>Posts are custom page types. Example post types products, events, storytime, etc.</p>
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
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="postsTable"></tbody>
    </table>
</div>
