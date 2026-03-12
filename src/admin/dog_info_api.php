<?php
global $wpdb;
$dog_info_api_breeds = '';
$dog_info_api_facts = '';
$table_name = $wpdb->prefix . 'dog_info_api';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dog_info_api_breeds = sanitize_text_field($_POST['dog_info_api_breeds']);
    $dog_info_api_facts = sanitize_text_field($_POST['dog_info_api_facts']);
    $existing_entry = $wpdb->get_row("SELECT id FROM $table_name WHERE id = 1");
    if ($existing_entry) {
        $wpdb->update(
            $table_name,
            array(
                'dog_info_api_breeds' => $dog_info_api_breeds,
                'dog_info_api_facts' => $dog_info_api_facts
            ),
            array('id' => 1)
        );
    } else {
        $wpdb->insert(
            $table_name,
            array(
                'id' => 1,
                'dog_info_api_breeds' => $dog_info_api_breeds,
                'dog_info_api_facts' => $dog_info_api_facts
            )
        );
    }
} else {
    $get_data = $wpdb->get_row("SELECT * FROM $table_name WHERE id = 1");

    if ($get_data) {
        $dog_info_api_breeds = $get_data->dog_info_api_breeds;
        $dog_info_api_facts = $get_data->dog_info_api_facts;
    }
}
?>
<div class="wrap">
	<h1 class="text-center heading_tag">Enter Dog Info Api's Endpoint</h1>
    <form method="post">
        <div>
            <label for="dog_info_api_breeds" class="form-label">Dog Info Api Breeds</label>
            <input type="text" id="dog_info_api_breeds" name="dog_info_api_breeds" value="<?php echo esc_attr($dog_info_api_breeds); ?>">
        </div>

        <div>
            <label for="dog_info_api_facts" class="form-label">Dog Info Api Facts</label>
            <input type="text" id="dog_info_api_facts" name="dog_info_api_facts" value="<?php echo esc_attr($dog_info_api_facts); ?>">
        </div>
        
        <div class="submit-container">
            <input type="submit" class="submit_btn" value="Submit">
        </div>
    </form>
</div>
