<?php

?>
<div class="alert alert-danger" role="alert" style="border-radius: 15px;">
    <h3 class="alert-heading">Incorrect Parameter Count, Recheck Shortcode</h3>
    <ul style="list-style-type: disc">
        <li>[0]: style indicator (grid: grid, list: list, carousel: carousel)</li>
        <li>[1]: present the taxonomy select filters (1: yes, 0: no)</li>
        <li>[2]: dark mode (1: yes, 0: no)</li>
        <li>[3]: post type id (0: all)</li>
        <li>[4-beyond]: taxonomy ids, any associated taxonomy not listed will appear with all its
            children
        </li>
    </ul>
    <p>Test Post & Taxonomy IDs are available on the Post & Taxonomy tables on the Taxonomous plugin settings
        page.</p>
    <p>For example, [taxonomous grid 1 0 4 4]</p>
</div>
