<?php
/**
 * Type de contenu « Âme » + champs personnalisés.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function souls_register_cpt() {
	register_post_type(
		'soul',
		array(
			'labels'       => array(
				'name'          => 'Âmes',
				'singular_name' => 'Âme',
				'add_new'       => 'Ajouter une Âme',
				'add_new_item'  => 'Ajouter une nouvelle Âme',
				'edit_item'     => 'Modifier l\'Âme',
				'all_items'     => 'Toutes les Âmes',
				'menu_name'     => 'Âmes',
			),
			'public'       => true,
			'has_archive'  => 'souls',
			'rewrite'      => array( 'slug' => 'souls' ),
			'menu_icon'    => 'dashicons-superhero',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'souls_register_cpt' );

/**
 * Champs : clé => [libellé, type].
 */
function souls_meta_fields() {
	return array(
		'_soul_role'       => array( 'Rôle (ex : Arcaniste, Colosse…)', 'text' ),
		'_soul_faction'    => array( 'Faction', 'text' ),
		'_soul_tagline'    => array( 'Phrase d\'accroche', 'text' ),
		'_soul_color'      => array( 'Couleur d\'âme', 'color' ),
		'_soul_force'      => array( 'Force (0-10)', 'number' ),
		'_soul_mobilite'   => array( 'Mobilité (0-10)', 'number' ),
		'_soul_arcane'     => array( 'Arcane (0-10)', 'number' ),
		'_soul_difficulte' => array( 'Difficulté (1-3)', 'number' ),
		'_soul_abilities'  => array( 'Capacités : une par ligne, format « Nom | Description »', 'textarea' ),
	);
}

function souls_add_meta_box() {
	add_meta_box( 'souls_meta', 'Fiche de l\'Âme', 'souls_render_meta_box', 'soul', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'souls_add_meta_box' );

function souls_render_meta_box( $post ) {
	wp_nonce_field( 'souls_save_meta', 'souls_meta_nonce' );
	echo '<table class="form-table"><tbody>';
	foreach ( souls_meta_fields() as $key => $field ) {
		list( $label, $type ) = $field;
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'textarea' === $type ) {
			echo '<textarea class="large-text" rows="5" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'number' === $type ) {
			echo '<input type="number" min="0" max="10" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		} elseif ( 'color' === $type ) {
			echo '<input type="color" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ? $value : '#6fe3d0' ) . '">';
		} else {
			echo '<input type="text" class="regular-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

function souls_save_meta( $post_id ) {
	if ( ! isset( $_POST['souls_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['souls_meta_nonce'] ), 'souls_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( souls_meta_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] );
		switch ( $field[1] ) {
			case 'number':
				$value = max( 0, min( 10, absint( $raw ) ) );
				break;
			case 'color':
				$value = sanitize_hex_color( $raw );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			default:
				$value = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_soul', 'souls_save_meta' );
