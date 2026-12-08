<?php

add_filter('gform_required_legend', '__return_empty_string');

add_filter('gform_submit_button', function (string $button, array $form): string {
    $tekst = $form['button']['text'] ?? __('Submit', 'gravityforms');
    $id = 'gform_submit_button_' . $form['id'];

    $onclick = '';
    if (preg_match('/onclick=([\'"])(.*?)\1/s', $button, $match)) {
        $onclick = ' onclick=' . $match[1] . $match[2] . $match[1];
    }

    return '<button type="submit" id="' . esc_attr($id) . '" class="gform_button button knop"' . $onclick . '>'
        . esc_html($tekst)
        . ' <svg class="gform_button_pijl" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>'
        . '</button>';
}, 10, 2);

add_filter('gform_disable_css', '__return_true');
add_filter('gform_disable_form_theme_css', '__return_true');

add_filter('gform_field_content', function (string $content, GF_Field $field): string {
    if ($field->type !== 'number') {
        return $content;
    }

    return preg_replace('/<div[^>]*class=[\'"]gfield_description instruction[^>]*>.*?<\/div>/s', '', $content);
}, 10, 2);

add_filter('acf/load_field/name=formulier', function (array $field): array {
    foreach (GFAPI::get_forms() as $form) {
        $field['choices'][$form['id']] = $form['title'];
    }

    return $field;
});
