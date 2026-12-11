<?php

/* ---------- CHARGEMENT DES STYLES ---------- */

function portfolio_enqueue_styles() {
    wp_enqueue_style(
        'inspiro-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'inspiro-child-style',
        get_stylesheet_uri(),
        array('inspiro-parent-style'),
        filemtime(get_stylesheet_directory() . '/style.css')
    );
}

add_action('wp_enqueue_scripts', 'portfolio_enqueue_styles');


/* ---------- COMPÉTENCES DYNAMIQUES ---------- */

function portfolio_competences_shortcode() {

    if (!function_exists('get_field')) {
        return '';
    }

    $args = array(
        'post_type'      => 'competences',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_key'       => 'ordre_competence',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC'
    );

    $competences = new WP_Query($args);

    ob_start();

    if ($competences->have_posts()) {

        echo '<div class="competences-dynamiques">';

        while ($competences->have_posts()) {

            $competences->the_post();

            $logo = get_field('logo_competence');

            echo '<div class="competence-card projet-tardis">';

            if (is_array($logo) && !empty($logo['ID'])) {
                echo wp_get_attachment_image($logo['ID'], 'full');
            } elseif (is_numeric($logo)) {
                echo wp_get_attachment_image($logo, 'full');
            } elseif (is_string($logo) && !empty($logo)) {
                echo '<img src="' . esc_url($logo) . '" alt="' . esc_attr(get_the_title()) . '">';
            }

            echo '<h2>' . esc_html(get_the_title()) . '</h2>';

            echo '</div>';
        }

        echo '</div>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('competences', 'portfolio_competences_shortcode');

/* ---------- CONTACTS DYNAMIQUES ---------- */

function portfolio_contacts_shortcode() {

    if (!function_exists('get_field')) {
        return '';
    }

    $args = array(
        'post_type'      => 'contacts',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_key'       => 'ordre_contact',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC'
    );

    $contacts = new WP_Query($args);

    ob_start();

    if ($contacts->have_posts()) {

        echo '<div class="contacts-dynamiques">';

        while ($contacts->have_posts()) {

            $contacts->the_post();

            $icone = get_field('icone_contact');
            $lien = esc_url(get_field('lien_contact'), array('https', 'http', 'mailto'));

            if ($icone && $lien) {

                echo '<a href="' . $lien . '" aria-label="' . esc_attr(get_the_title()) . '">';

                echo wp_get_attachment_image(
                    $icone,
                    'thumbnail',
                    false,
                    array('alt' => get_the_title())
                );

                echo '</a>';
            }
        }

        echo '</div>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('contacts', 'portfolio_contacts_shortcode');