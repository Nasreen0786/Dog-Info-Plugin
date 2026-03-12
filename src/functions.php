<?php
/**
 * Fetch dog breeds from the API and display them using a shortcode
 */
function fetch_dog_breeds() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'dog_info_api';
    $entry = $wpdb->get_row("SELECT dog_info_api_breeds FROM $table_name WHERE id = 1");
    
    if (!$entry || empty($entry->dog_info_api_breeds)) {
        return '<div class="dog-breeds">First fill the endpoint for Dog Breeds in admin side.</div>';
    }
    $api_endpoint = $entry->dog_info_api_breeds;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return '<div class="dog-breeds">Unable to fetch dog breeds at this time. Error: ' . esc_html($error_msg) . '</div>';
    }
    curl_close($ch);
    $data = json_decode($response, true);
    if (isset($data['data']) && is_array($data['data'])) {
        $breeds = $data['data'];
        $output = '<h1>Dog Breed Info</h1><br><div class="dog-breeds"><ul>';
        foreach ($breeds as $breed) {
            $output .= '<li>' . esc_html($breed['attributes']['name']) . '</li>';
        }
        $output .= '</ul></div>';
        return $output;
    } else {
        $error_msg = isset($data['error']) ? $data['error'] : 'Invalid API response.';
        return '<div class="dog-breeds">No breeds data found. Error: ' . esc_html($error_msg) . '</div>';
    }
}
add_shortcode('dog_breeds', 'fetch_dog_breeds');

/**
 * Fetch dog facts from the API and display them using a shortcode
 */
function fetch_dog_facts() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'dog_info_api';
    $entry = $wpdb->get_row("SELECT dog_info_api_facts FROM $table_name WHERE id = 1");
    if (!$entry || empty($entry->dog_info_api_facts)) {
        return '<div class="dog-facts">First fill the endpoint for Dog Facts in admin side.</div>';
    }
    $api_endpoint = $entry->dog_info_api_facts;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return '<div class="dog-facts">Unable to fetch dog facts at this time. Error: ' . esc_html($error_msg) . '</div>';
    }
    curl_close($ch);
    $data = json_decode($response, true);
    if (isset($data['data']) && is_array($data['data'])) {
        $facts = $data['data'];
        $output = '<h1>Dog Facts Info</h1><br><div class="dog-facts"><ul>';
        foreach ($facts as $fact) {
            $output .= '<li>' . esc_html($fact['attributes']['body']) . '</li>';
        }
        $output .= '</ul></div>';
        return $output;
    } else {
        $error_msg = isset($data['error']) ? $data['error'] : 'Invalid API response.';
        return '<div class="dog-facts">No facts data found. Error: ' . esc_html($error_msg) . '</div>';
    }
}
add_shortcode('dog_facts', 'fetch_dog_facts');
?>