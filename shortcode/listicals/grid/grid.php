<?php

?>
<h2>Grid</h2>
<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-12">
        <div class="form-group row" id="form-group">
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

<?php

/*if (!isset($_GET['data']['active']) && !isset($_GET['data']['taxId']) || intval($_GET['data']['taxId']) === 0) {
    $taxonomies = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME);
} else {
    $conditional = ((isset($_GET['data']['active']) ? " WHERE active=" . intval($_GET['data']['active']) .
            ((isset($_GET['data']['taxId'])) ? " AND id=" . intval($_GET['data']['taxId']) : "") :
            ((isset($_GET['data']['taxId'])) ? " WHERE id=" . intval($_GET['data']['taxId']) : "")));
    $taxonomies = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . $conditional);
}*/