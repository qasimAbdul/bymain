<?php
/**
 * Plugin Name: ByMain Customization
 * Plugin URI: https://w3needs.com
 * Description: Site specific customizations for bymain.com
 * Version: 1.0
 * Author: Pooja G.
 * Author URI: https://w3needs.com
 * Text Domain: bymain-customization
 */

//Load text domain of custom plugin
function bymain_customization_init() {
    load_plugin_textdomain( 'bymain-customization', false, 'bymain-customization/languages' );
}
add_action('init', 'bymain_customization_init');

include('custom-email-manager.php');
include('admin/supplier-notes.php');
include('admin/print-shipping.php');

function add_custom_info_menu_item(){
    add_submenu_page('woocommerce', 'Custom Shipping Notes', 'Shipping Notes', 'manage_options', 'shipping-notes', 'custom_shipping_notes');
}

function custom_shipping_notes(){ ?>
	<div class="wrap">
		<h1>Shipping Notes</h1>
		<p>This information is used to display shipping notes at the product pages.</p>
		<form method="post" action="options.php">
			<?php
			settings_fields("section");
			do_settings_sections("shipping-notes");
			submit_button();
			?>
		</form>
	</div>

<?php }
add_action("admin_menu", "add_custom_info_menu_item");

/**
 *
 * Here you tell WP what to enqueue into the <form> area. You need:
 *
 * 1. add_settings_section
 * 2. add_settings_field
 * 3. register_setting
 *
 */

// Code Added by AQ
add_action('admin_head', 'shipping_notes_admin_styles'); // CSS for layout

function shipping_notes_admin_styles(){
    echo '<style>
    /* row container for two fields */
    .shipping-notes-row {
        display: flex;
        gap: 20px;
        align-items: flex-start;
    }
    .shipping-notes-row .field-wrap {
        flex: 1 1 50%;
    }
    .shipping-notes-row label {
        display:block;
		margin-top: 5px;
        margin-bottom:4px;
        font-weight:600;
		color: #1D2327;
    }
    .shipping-notes-row input[type="text"] {
        width:100%;
        max-width:100%;
        box-sizing:border-box;
    }
	.shipping-notes-row textarea {
        width:100%;
        max-width:100%;
        box-sizing:border-box;
    }
    </style>';
}

function display_custom_shipping_fields(){

	// Changed setting field by AQ
	add_settings_section("section", "Shipping Notes", null, "shipping-notes");
	add_settings_field("shipping_note_row_1", "Shipping Notes (1 & Extra)", "display_shipping_note_row_1", "shipping-notes", "section");
	add_settings_field("shipping_note_row_2", "Shipping Note (2 & Extra)", "display_shipping_note_row_2", "shipping-notes", "section");
	add_settings_field("shipping_note_row_3", "Shipping Note (3 & Extra)", "display_shipping_note_row_3", "shipping-notes", "section");
	add_settings_field("shipping_note_row_4", "Shipping Note (4 & Extra)", "display_shipping_note_row_4", "shipping-notes", "section");
	add_settings_field("shipping_note_row_5", "Shipping Note (5 & Extra)", "display_shipping_note_row_5", "shipping-notes", "section");
	add_settings_field("shipping_note_row_6", "Shipping Note (6 & Extra)", "display_shipping_note_row_6", "shipping-notes", "section");
	add_settings_field("shipping_note_row_7", "Shipping Note (7 & Extra)", "display_shipping_note_row_7", "shipping-notes", "section");
	register_setting("section", "shipping_note_1");
	register_setting("section", "shipping_note_1_extra");
	register_setting("section", "shipping_note_2");
	register_setting("section", "shipping_note_2_extra");
	register_setting("section", "shipping_note_3");
	register_setting("section", "shipping_note_3_extra");
	register_setting("section", "shipping_note_4");
	register_setting("section", "shipping_note_4_extra");
	register_setting("section", "shipping_note_5");
	register_setting("section", "shipping_note_5_extra");
	register_setting("section", "shipping_note_6");
	register_setting("section", "shipping_note_6_extra");
	register_setting("section", "shipping_note_7");
	register_setting("section", "shipping_note_7_extra");

}
add_action("admin_init", "display_custom_shipping_fields");

/**
 *
 * Next comes the settings fields to display. Use anything from inputs and textareas, to checkboxes multi-selects.
 *
 */
// Shipping Note 1
/*
function display_shipping_note_1(){ ?>

	<input type="text" name="shipping_note_1" placeholder="Enter Shippping Note 1" value="<?php echo get_option('shipping_note_1'); ?>" >

<?php }
*/

// New code added (Shipping Note 1) by AQ by replace above commented code
function display_shipping_note_row_1(){ ?>

    <div class="shipping-notes-row">
        <div class="field-wrap">
            <label for="shipping_note_1">Shipping Note 1</label>
			<textarea name="shipping_note_1" id="shipping_note_1" placeholder="Enter Shippping Note 1" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_1')); ?></textarea>
        </div>
        <div class="field-wrap">
            <label for="shipping_note_1_extra">Shipping Note 1 Extra</label>
            <textarea name="shipping_note_1_extra" id="shipping_note_1_extra" placeholder="Enter Shippping Note 1 Extra" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_1_extra')); ?></textarea>
        </div>
    </div>
    <?php
}

// Shipping Note 2
/*
function display_shipping_note_2(){ ?>

	<input type="text" name="shipping_note_2" placeholder="Enter Shippping Note 2" value="<?php echo get_option('shipping_note_2'); ?>" >

<?php }
*/

// New code added (Shipping Note 2) by AQ by replace above commented code
function display_shipping_note_row_2(){ ?>

    <div class="shipping-notes-row">
        <div class="field-wrap">
            <label for="shipping_note_2">Shipping Note 2</label>
			<textarea name="shipping_note_2" id="shipping_note_2" placeholder="Enter Shippping Note 2" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_2')); ?></textarea>
        </div>
        <div class="field-wrap">
            <label for="shipping_note_3">Shipping Note 2 Extra</label>
            <textarea name="shipping_note_2_extra" id="shipping_note_2_extra" placeholder="Enter Shippping Note 2 Extra" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_2_extra')); ?></textarea>
        </div>
    </div>
    <?php
}

// Shipping Note 3
/*
function display_shipping_note_3(){ ?>

	<input type="text" name="shipping_note_3" placeholder="Enter Shippping Note 3" value="<?php echo get_option('shipping_note_3'); ?>" >

<?php }
*/

// New code added (Shipping Note 3) by AQ by replace above commented code
function display_shipping_note_row_3(){ ?>

    <div class="shipping-notes-row">
        <div class="field-wrap">
            <label for="shipping_note_3">Shipping Note 3</label>
			<textarea name="shipping_note_3" id="shipping_note_3" placeholder="Enter Shippping Note 3" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_3')); ?></textarea>
        </div>
        <div class="field-wrap">
            <label for="shipping_note_3_extra">Shipping Note 3 Extra</label>
            <textarea name="shipping_note_3_extra" id="shipping_note_3_extra" placeholder="Enter Shippping Note 3 Extra" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_3_extra')); ?></textarea>
        </div>
    </div>
    <?php
}

// Shipping Note 4
/*
function display_shipping_note_4(){ ?>

	<input type="text" name="shipping_note_4" placeholder="Enter Shippping Note 4" value="<?php echo get_option('shipping_note_4'); ?>" >

<?php }
*/

// New code added (Shipping Note 4) by AQ by replace above commented code
function display_shipping_note_row_4(){ ?>

    <div class="shipping-notes-row">
        <div class="field-wrap">
            <label for="shipping_note_4">Shipping Note 4</label>
			<textarea name="shipping_note_4" id="shipping_note_4" placeholder="Enter Shippping Note 4" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_4')); ?></textarea>
        </div>
        <div class="field-wrap">
            <label for="shipping_note_4_extra">Shipping Note 4 Extra</label>
            <textarea name="shipping_note_4_extra" id="shipping_note_4_extra" placeholder="Enter Shippping Note 4 Extra" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_4_extra')); ?></textarea>
        </div>
    </div>
    <?php
}

// Shipping Note 5
/*
function display_shipping_note_5(){ ?>

	<input type="text" name="shipping_note_5" placeholder="Enter Shippping Note 5" value="<?php echo get_option('shipping_note_5'); ?>" >

<?php }
*/

// New code added (Shipping Note 5) by AQ by replace above commented code
function display_shipping_note_row_5(){ ?>

    <div class="shipping-notes-row">
        <div class="field-wrap">
            <label for="shipping_note_5">Shipping Note 5</label>
			<textarea name="shipping_note_5" id="shipping_note_5" placeholder="Enter Shippping Note 5" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_5')); ?></textarea>
        </div>
        <div class="field-wrap">
            <label for="shipping_note_5_extra">Shipping Note 5 Extra</label>
            <textarea name="shipping_note_5_extra" id="shipping_note_5_extra" placeholder="Enter Shippping Note 5 Extra" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_5_extra')); ?></textarea>
        </div>
    </div>
    <?php
}

// Shipping Note 6
/*
function display_shipping_note_6(){ ?>

	<input type="text" name="shipping_note_6" placeholder="Enter Shippping Note 6" value="<?php echo get_option('shipping_note_6'); ?>" >

<?php }
*/

// New code added (Shipping Note 6) by AQ by replace above commented code
function display_shipping_note_row_6(){ ?>

    <div class="shipping-notes-row">
        <div class="field-wrap">
            <label for="shipping_note_6">Shipping Note 6</label>
			<textarea name="shipping_note_6" id="shipping_note_6" placeholder="Enter Shippping Note 6" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_6')); ?></textarea>
        </div>
        <div class="field-wrap">
            <label for="shipping_note_6_extra">Shipping Note 6 Extra</label>
            <textarea name="shipping_note_6_extra" id="shipping_note_6_extra" placeholder="Enter Shippping Note 6 Extra" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_6_extra')); ?></textarea>
        </div>
    </div>
    <?php
}

// Shipping Note 7
/*
function display_shipping_note_7(){ ?>

	<input type="text" name="shipping_note_7" placeholder="Enter Shippping Note 7" value="<?php echo get_option('shipping_note_7'); ?>" >

<?php }
*/

// New code added (Shipping Note 7) by AQ by replace above commented code
function display_shipping_note_row_7(){ ?>

    <div class="shipping-notes-row">
        <div class="field-wrap">
            <label for="shipping_note_7">Shipping Note 7</label>
			<textarea name="shipping_note_7" id="shipping_note_7" placeholder="Enter Shippping Note 7" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_7')); ?></textarea>
        </div>
        <div class="field-wrap">
            <label for="shipping_note_7_extra">Shipping Note 7 Extra</label>
            <textarea name="shipping_note_7_extra" id="shipping_note_7_extra" placeholder="Enter Shippping Note 7 Extra" rows="2" cols="50"><?php echo esc_textarea(get_option('shipping_note_7_extra')); ?></textarea>
        </div>
    </div>
    <?php
}

/**
 * Function to override woocommerce templates through plugin
 **/
function myplugin_plugin_path() {
	// gets the absolute path to this plugin directory
	return untrailingslashit( plugin_dir_path( __FILE__ ) );
}
add_filter( 'woocommerce_locate_template', 'myplugin_woocommerce_locate_template', 10, 3 );



function myplugin_woocommerce_locate_template( $template, $template_name, $template_path ) {
	global $woocommerce;
	$_template = $template;
	if ( ! $template_path ) $template_path = $woocommerce->template_url;
	$plugin_path  = myplugin_plugin_path() . '/woocommerce/';

	// Get the template from this plugin, if it exists
	if(file_exists( $plugin_path . $template_name ))
		$template = $plugin_path . $template_name;

	if( ! $template )
		$template = locate_template(
			array(
				$template_path . $template_name,
				$template_name
			)
		);

	// Use default template
	if ( ! $template )
	  $template = $_template;

	// Return what we found
	return $template;
  }

/**
 * Show selected shipping note on single product page
 */
add_action('woocommerce_after_add_to_cart_form', 'display_selected_shipping_note_condition');

function display_selected_shipping_note_condition() {
	global $product;  
	$enable_custom_design_link = get_post_meta( $product->id, '_enable_custom_design_link', true );
    // if( $enable_custom_design_link != 'yes' ){
      	display_selected_shipping_note();
    // }
}
function display_selected_shipping_note() {
	// vars
	$selected_shipping_note = get_field('select_shipping_note');

	// check
	echo '<div class="shipping-note_cart" style="font-weight: bold; margin-bottom: 22px">';
  	echo '<img src="https://bymain.dk/wp-content/uploads/2025/11/lastbil_U.webp" alt="" width="25" style="margin-right: 10px;">';
	if( $selected_shipping_note ):
		if( get_field('select_shipping_note') == 'Shipping Note 1' ):
			echo get_option('shipping_note_1');
		elseif ( get_field('select_shipping_note') == 'Shipping Note 2' ):
			echo get_option('shipping_note_2');
		elseif( get_field('select_shipping_note') == 'Shipping Note 3' ):
			echo get_option('shipping_note_3');
		elseif( get_field('select_shipping_note') == 'Shipping Note 4' ):
			echo get_option('shipping_note_4');
		elseif( get_field('select_shipping_note') == 'Shipping Note 5' ):
			echo get_option('shipping_note_5');
		elseif( get_field('select_shipping_note') == 'Shipping Note 6' ):
			echo get_option('shipping_note_6');
		elseif( get_field('select_shipping_note') == 'Shipping Note 7' ):
			echo get_option('shipping_note_7');
		endif;
	endif;
	echo '</div>';
}
//add_shortcode('shortcode_selected_shipping_note','display_selected_shipping_note');


function display_selected_shipping_note_extra() {
	// vars
	$selected_shipping_note = get_field('select_shipping_note');

	// check
  ob_start();
	echo '<div class="shipping-note_cart_extra" style="font-weight: 400; padding: 8px 0;">';
	if( $selected_shipping_note ):
		if( get_field('select_shipping_note') == 'Shipping Note 1' ):
			echo get_option('shipping_note_1_extra');
		elseif ( get_field('select_shipping_note') == 'Shipping Note 2' ):
			echo get_option('shipping_note_2_extra');
		elseif( get_field('select_shipping_note') == 'Shipping Note 3' ):
			echo get_option('shipping_note_3_extra');
		elseif( get_field('select_shipping_note') == 'Shipping Note 4' ):
			echo get_option('shipping_note_4_extra');
		elseif( get_field('select_shipping_note') == 'Shipping Note 5' ):
			echo get_option('shipping_note_5_extra');
		elseif( get_field('select_shipping_note') == 'Shipping Note 6' ):
			echo get_option('shipping_note_6_extra');
		elseif( get_field('select_shipping_note') == 'Shipping Note 7' ):
			echo get_option('shipping_note_7_extra');
		endif;
	endif;
	echo '</div>';
  return ob_get_clean();
}
add_shortcode('shortcode_selected_shipping_note_extra','display_selected_shipping_note_extra');


function display_selected_shipping_note_shortcode() {
    ob_start();
    echo $selected_shipping_note = get_field('select_shipping_note').'<br>';
    echo get_option('shipping_note_1').'<br>';
    echo get_option('shipping_note_2').'<br>';
    echo get_option('shipping_note_3').'<br>';
    echo get_option('shipping_note_4').'<br>';
    echo get_option('shipping_note_5').'<br>';
    echo get_option('shipping_note_6').'<br>';
    echo get_option('shipping_note_7').'<br>';
}
add_shortcode('shortcode_shipping_note','display_selected_shipping_note_shortcode');




// Disable zoom on mobile
add_action('init', function(){
	//if(wp_is_mobile()){
		remove_theme_support( 'wc-product-gallery-zoom' );
	//}
});


/**
 * Register Sidebar
 */
function bymain_custom_sidebars() {

    /* Register first sidebar name Primary Sidebar */
    register_sidebar(
        array(
            'name'          => __( 'Fiter Widget Area Mobile', 'textdomain' ),
            'id'            => 'filter-widget-area-mobile',
            'description' => __( 'Widget area to display filter on mobile', 'textdomain' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>'
        )
	);

}
add_action( 'widgets_init', 'bymain_custom_sidebars' );

/**
 * Create custom shortcode which renders ad tag with ID
 * for the plugin 'Product XML Feeds Generator for WooCommerce'
 */
add_shortcode( 'id_with_tag', 'my_alg_product_id_with_tag' );
if ( ! function_exists( 'my_alg_product_id_with_tag' ) ) {
    function my_alg_product_id_with_tag( $atts, $content = '' ) {
            global $product;
            if ( $product ) {
                $output = '<ad id="'.$product->get_id().'">';
                return $output;
            }
    }
}

/**
 * Add custom function for categories shortcode [alg_product_categories_names] to render only first category url if the product has multiple categories
 * Plugin: 'Product XML Feeds Generator for WooCommerce'
 * usage: [alg_product_categories_names custom_function="get_first_cat"]
 */
function get_first_cat($data){
	$cats_ar = explode(', ', $data);
	$first_category =  $cats_ar[0];

	switch($first_category){
		case 'Bordben':
		return '/inde/mobler/bordplader-og-bordben';
		break;

		case 'Sildebensborde':
		return '/inde/mobler/spisestue/spisebord';
		break;

		case 'Plankeborde':
		return '/inde/mobler/spisestue/plankebord';
		break;

		case 'Sofabord':
		return '/inde/mobler/sofabord';
		break;

		case 'Bænke':
		return '/inde/mobler/spisestue/baenk';
		break;

		default:
		return $first_category;

	}
}

/* Get first category and update URLs for feed2 */
function get_first_cat_feed2($data){
	$cats_ar = explode(', ', $data);
	$first_category =  $cats_ar[0];

	switch($first_category){
		case 'Bordben':
		return '/inde/mobler/bordplader-og-bordben';
		break;

		case 'Sildebensborde':
		return '/inde/mobler/spisestue/spisebord';
		break;

		case 'Plankeborde':
		return '/inde/mobler/spisestue/spisebord';
		break;

		case 'Sofabord':
		return '/inde/mobler/sofabord';
		break;

		case 'Bænke':
		return '/inde/mobler/spisestue/baenk';
		break;

		default:
		return '/inde/mobler/spisestue/spisebord';
	}
}

/**
 * Change a currency symbol
 */
add_filter('woocommerce_currency_symbol', 'change_existing_currency_symbol', 10, 2);

function change_existing_currency_symbol( $currency_symbol, $currency ) {
    switch( $currency ) {
        case 'DKK': $currency_symbol = 'Kr.'; break;
    }
    return $currency_symbol;
}

#################################################################
# Remove additional information tab from 'Design Selv' products
#################################################################
add_filter( 'woocommerce_product_tabs', 'bbloomer_remove_product_tabs', 9999 );
function bbloomer_remove_product_tabs( $tabs ) {
	if(  has_term('Design selv', 'product_tag', get_the_id() ) ) {
		unset( $tabs['additional_information'] );
    	return $tabs;
	}
	return $tabs;
}

######################################################
# Add custom field in woocommerce product edit screen
######################################################

// The code for adding WooCommerce Product Custom Fields
add_action( 'woocommerce_product_options_general_product_data', 'woocommerce_product_custom_fields' );
// Following code Saves WooCommerce Product Custom Fields
add_action( 'woocommerce_process_product_meta', 'woocommerce_product_custom_fields_save' );

function woocommerce_product_custom_fields () {
	global $woocommerce, $post;
	echo '<div class=" product_custom_field ">';

	woocommerce_wp_text_input(
		array(
			'id' => '_market_price',
			'class' => 'wc_input_price short',
			'label' => __( 'Vejl. pris', 'woocommerce' ) . ' (' . get_woocommerce_currency_symbol() . ')',
			//'desc_tip'    => 'false',
			'description' => '<button type="button" class="market-price-auto button-primary" id="market-price-auto">Click to Enter Price</button>'
		)
	);

	// Checkbox
	woocommerce_wp_checkbox(
		array(
			'id'            => '_enable_custom_design_link',
			'wrapper_class' => 'custom_design_checkbox',
			'label'         => __('Enable Custom Design Button', 'bymain-customization' ),
			'description'   => __( 'Check this to enable custom design button in frontend', 'bymain-customization' )
		)
	);

	woocommerce_wp_text_input(
		array(
			'id' => '_custom_design_url',
			'type' => 'url',
			// 'class' => 'wc_input_url short',
			'label' => __( '3D Custom Design URL', 'bymain-customization' ),
			// 'desc_tip'    => 'true',
			'description' => __( 'Enter 3D custom design url for this product', 'bymain-customization' )
		)
	);

	woocommerce_wp_text_input(
		array(
			'id' => '_custom_design_data',
			'type' => 'text',
			'class' => 'short',
			'label' => __( 'Custom Design Data', 'bymain-customization' ),
			'desc_tip'    => 'true',
			'description' => __( 'Enter hash code of data that needs to be prefilled', 'bymain-customization' )
		)
	);

	woocommerce_wp_text_input(
		array(
			'id' => '_custom_design_product',
			'type' => 'text',
			'class' => 'short',
			'label' => __( 'Custom Design Product SKU', 'bymain-customization' ),
			'desc_tip'    => 'true',
			'description' => __( 'Enter SKU of the product that needs to be displayed in popup', 'bymain-customization' )
		)
	);
	echo '</div>';
}

//Save added custom fields
function woocommerce_product_custom_fields_save($post_id)
{
	$woocommerce_custom_market_price_field = isset( $_POST['_market_price'] ) ? $_POST['_market_price'] : '';
	update_post_meta($post_id, '_market_price', esc_attr($woocommerce_custom_market_price_field));

	$woocommerce_custom_design_checkbox = isset( $_POST['_enable_custom_design_link'] ) ? 'yes' : '';
	update_post_meta( $post_id, '_enable_custom_design_link', $woocommerce_custom_design_checkbox );

	$woocommerce_custom_design_url = isset( $_POST['_custom_design_url'] ) ? $_POST['_custom_design_url'] : '';
	update_post_meta( $post_id, '_custom_design_url', $woocommerce_custom_design_url );

	$woocommerce_custom_design_data = isset( $_POST['_custom_design_data'] ) ? $_POST['_custom_design_data'] : '';
	update_post_meta( $post_id, '_custom_design_data', $woocommerce_custom_design_data );

	$woocommerce_custom_design_productID = isset( $_POST['_custom_design_product'] ) ? $_POST['_custom_design_product'] : '';
	update_post_meta( $post_id, '_custom_design_product', $woocommerce_custom_design_productID );
}

/**
 * Enqueue custom script file for 'market price' button functionality
 * load only in product edit screen.
 * @hook: this parameter informs the current admin page that is loaded.
 */
function bymain_add_admin_scripts( $hook ) {
    global $post;
    if ( $hook == 'post-new.php' || $hook == 'post.php' ) {
        if ( 'product' === $post->post_type ) {
            wp_enqueue_script(  'custom-woo-script', plugin_dir_url( __FILE__ ).'/js/custom-woo-script.js' );
        }
    }
}
add_action( 'admin_enqueue_scripts', 'bymain_add_admin_scripts', 10, 1 );

#########################################################################
# Customize HTML of woocommerce price to display 'Market price' as well.
#########################################################################

function bymain_change_product_pricing_html( $price_html, $product ) {
	$market_price = get_post_meta( $product->id, '_market_price', true );
	if ( ! empty( $market_price ) ) {
		$price_html .= '<div class="market_price">Vejl. pris: ' . wc_price( $market_price ) . '</div>';
	}
	return $price_html;
}
add_filter( 'woocommerce_get_price_html', 'bymain_change_product_pricing_html', 10, 2 );

add_shortcode( 'cart_3d_config_button', 'bymain_custom_design_button' );
//add_action('woocommerce_before_add_to_cart_button','bymain_custom_design_button');
function bymain_custom_design_button() {
	global $product;
	$enable_custom_design_link = get_post_meta( $product->id, '_enable_custom_design_link', true );
	$custom_design_url = get_post_meta( $product->id, '_custom_design_url', true );
	$custom_design_data= get_post_meta( $product->get_id(), '_custom_design_data', true );

    if( $enable_custom_design_link == 'yes' ){
		if( !empty( $custom_design_url ) ) {
			//echo '<div><img src="https://bymain.dk/wp-content/uploads/2022/02/psst.jpg" alt="Configure Products" width=200></div>';
			echo '<div class="threeD_configurator_wrap"><a href="'.$custom_design_url.'" target="_blank" class="threeD_configurator">'. __( '3D Configure', 'bymain-customization' ) .'</a>';
			echo '<div class="threeD_psst"><img src="https://bymain.dk/wp-content/uploads/2025/10/change_text.png"></div></div>';
			
			//dcho '<div class="clear"></div>';
		}
        elseif( empty( $custom_design_url ) && !empty( $custom_design_data ) ) {
            //echo '<div><img src="https://bymain.dk/wp-content/uploads/2022/02/psst.jpg" alt="Configure Products" width=200></div>';
            echo '<div class="threeD_configurator_wrap"><button class="custom-design-popup" data-hash="'. $custom_design_data .'">'. __( 'Configure', 'bymain-customization' ) .'</button>';
            echo '<div class="threeD_psst"><img src="https://bymain.dk/wp-content/uploads/2025/10/change_text.png"></div></div>';
            //echo '<div class="clear"></div>';
        }
       }
    // else {
	// 	if( $enable_custom_design_link == 'yes' ){
		// if( !empty( $custom_design_url ) ) {
		// 	echo '<div class="clear"></div>
		// 	<a href="'.$custom_design_url.'" target="_blank" class="single_custom_design_button button">'. __( 'Design Yourself?', 'bymain-customization' ) .'</a>';
		// }
	// 	}
	// }
}

################################
# Adding Custom Order Status
################################

// Register new status
function register_sent_to_workshop_order_status() {
    register_post_status( 'wc-sent-to-workshop', array(
        'label'                     => __('Sent to workshop', 'bymain-customization'),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'Sent to workshop <span class="count">(%s)</span>', 'Sent to workshop <span class="count">(%s)</span>', 'bymain-customization' )
    ) );

	register_post_status( 'wc-sent-to-supplier', array(
        'label'                     => __('Sent to supplier', 'bymain-customization'),
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop( 'Sent to supplier <span class="count">(%s)</span>', 'Sent to supplier <span class="count">(%s)</span>', 'bymain-customization' )
    ) );

	// register_post_status( 'wc-sent-to-supplier-2', array(
    //     'label'                     => __('Sent to supplier 2', 'bymain-customization'),
    //     'public'                    => true,
    //     'exclude_from_search'       => false,
    //     'show_in_admin_all_list'    => true,
    //     'show_in_admin_status_list' => true,
    //     'label_count'               => _n_noop( 'Sent to supplier 2 <span class="count">(%s)</span>', 'Sent to supplier 2 <span class="count">(%s)</span>', 'bymain-customization' )
    // ) );

}
add_action( 'init', 'register_sent_to_workshop_order_status' );

// Add to list of WC Order statuses
function add_sent_to_workshop_to_order_statuses( $order_statuses ) {
	$new_order_statuses = array();

    // add new order status after processing
    foreach ( $order_statuses as $key => $status ) {
        $new_order_statuses[ $key ] = $status;
        if ( 'wc-processing' === $key ) {
            $new_order_statuses['wc-sent-to-workshop'] =  __('Sent to workshop', 'bymain-customization');
			$new_order_statuses['wc-sent-to-supplier'] =  __('Sent to supplier', 'bymain-customization');
			// $new_order_statuses['wc-sent-to-supplier-2'] =  __('Sent to supplier 2', 'bymain-customization');
        }
    }

    return $new_order_statuses;
}
add_filter( 'wc_order_statuses', 'add_sent_to_workshop_to_order_statuses' );

// Adding custom status 'sent-to-workshop' to admin order list bulk dropdown
add_filter( 'bulk_actions-edit-shop_order', 'custom_dropdown_bulk_actions_shop_order', 20, 1 );
function custom_dropdown_bulk_actions_shop_order( $actions ) {
    $actions['mark_sent-to-workshop'] = __( 'Change status to: Sent to workshop', 'bymain-customization' );
    $actions['mark_sent-to-supplier'] = __( 'Change status to: Sent to supplier', 'bymain-customization' );
    // $actions['mark_sent-to-supplier-2'] = __( 'Change status to: Sent to supplier 2', 'bymain-customization' );
    return $actions;
}

#############################################
# Display emarket logo on cart and checkout
#############################################
add_action('woocommerce_cart_collaterals', 'display_emarket_logo', 9);
add_action('woocommerce_checkout_before_order_review_heading', 'display_emarket_logo', 9);

function display_emarket_logo(){
	echo '<div class="emarket-logo">
			<img src="https://bymain.dk/wp-content/uploads/2020/12/emarket-logo-t.jpg" width="70">
		  </div>';
}

add_filter( 'woocommerce_checkout_fields' , 'custom_override_checkout_fields' );
function custom_override_checkout_fields( $fields ) {
    unset($fields['billing']['billing_state']);
    return $fields;
}

#####################################
# Remove pre-filled checkout fields
#####################################
add_filter( 'woocommerce_checkout_get_value', 'clear_checkout_fields_values', 5, 2 );
function clear_checkout_fields_values( $value, $input ) {
	$keys = ['first_name','last_name','company','address_1','address_2','city','postcode','country','state', 'phone', 'email'];
	$to_be_replaced = ['billing_', 'shipping_'];
    $key  = str_replace($to_be_replaced, '', $input);
    if( in_array($key, $keys) && is_checkout() ) {
        $value = '';
    }
    return $value;
}

//Enqueue custom scripts
function bymain_custom_scripts() {

    wp_enqueue_script( 'custom-scripts', plugin_dir_url( __FILE__ ).'js/custom_scripts.js', array(), true );
	$custom_script_array = array(
								'popup_required_fields_text' => __('Some required fields are missing', 'bymain-customization'),
								'ajax_url' => admin_url('admin-ajax.php'),
								'screenshot_max_filesize_text' => __('Try to upload file less than 2MB!', 'bymain-customization')
								);

    wp_enqueue_script('jquery');
    wp_enqueue_script( 'youtube-background-script', plugin_dir_url( __FILE__ ).'js/jquery.youtube-background.js', array('jquery'), true );

	// wp_register_script( 'trustpilot-script', '//widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js', array('jquery'), true );


    wp_register_style( 'design-product-style', plugin_dir_url( __FILE__ ).'css/design-product-style.css', array(), null );

    if(is_front_page()){
        wp_enqueue_style( 'youtube-background-style', plugin_dir_url( __FILE__ ).'css/youtube-background-style.css' );
    }
	if(is_product()){
        wp_enqueue_style( 'single-product-style', plugin_dir_url( __FILE__ ).'css/single-product-style.css' );
    }
	if( is_product() || is_front_page() ){
		wp_print_script_tag(
			array(
				'id' => 'trustpilot-script',
				'src' => esc_url( '//widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js' ),
				'async' => true
			)
		);
	}
	if( in_array('product_tag_design-selv', get_body_class() ) ) {
		wp_enqueue_style('design-product-style');
	}

	wp_localize_script( 'custom-scripts', 'customScripts_obj', $custom_script_array );

	if(is_product()){
		global $post;
		$product = wc_get_product( $post->ID );
		$terms =  get_the_terms( $product->get_id(), 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
		  $taxonomy = $terms[0]->taxonomy;
		  $term_id = $terms[0]->term_id;

			if( $term_id == 71 ) {
				$custom_css .=
				".page-title.solid-bg.bg-img-enabled {
							background-image: url(https://bymain.dk/wp-content/uploads/2021/10/1-DSC02483_resized.jpg) !important;
				}";
			}
			if( $term_id == 72 ) {
				$custom_css .=
				".page-title.solid-bg.bg-img-enabled {
							background-image: url(https://bymain.dk/wp-content/uploads/2021/10/1-DSC02483_resized.jpg) !important;
				}";
			}
			if( $term_id == 144 ) {
				$custom_css .=
				".page-title.solid-bg.bg-img-enabled {
							background-image: url(https://bymain.dk/wp-content/uploads/2023/08/DSC08346.jpg) !important;
				}";
			}
			if( $term_id == 74 ) {
				$custom_css .=
				".page-title.solid-bg.bg-img-enabled {
							background-image: url(https://bymain.dk/wp-content/uploads/2023/09/IMG-7959b.jpg) !important;
				}";
			}
		}
	}
	wp_add_inline_style( 'single-product-style', $custom_css );

}
add_action( 'wp_enqueue_scripts', 'bymain_custom_scripts' );

//Youtube banner code
add_action('presscore_before_main_container', 'youtube_video_banner');
function youtube_video_banner(){
	if(is_front_page()){ ?>
		<div class="yt-banner-container">
			<div id="ytbg" data-ytbg-fade-in="true" data-youtube="https://www.youtube.com/watch?v=6QgVIS_WwH8"></div>
			<div class="video-content">
				<div class="inner">
					<h2 class="text-white">Fremstilling af Plankeborde og sildebensborde</h2>
					<h3 class="text-white">Håndlavet dansk design i hele massive planker!</h3>
					<div class="bm-btn-group">
						<a href="https://bymain.dk/vare/plankebord-3d/"><button type="button" class="custom-ubtn">3D design DIT plankebord / spisebord HER &raquo;</button></a>
<!-- 						<a href="https://bymain.dk/vare/sildebensbord-3d-designer/?config=M0a1r140e240v150o150V2i2s1I15O0N0-0-0-0q0"><button type="button" class="custom-ubtn btn-margin-left">Design DIT Sildebensbord &raquo;</button></a> -->
						<a href="https://bymain.dk/vare-kategori/plankeborde/"><button type="button" class="custom-ubtn custom-outline-ubtn btn-margin-left">Find Inspiration &raquo;</button></a>
					</div>
				</div>
			</div>
		</div>
	<?php }
}

//custom user role
function bymain_new_role() {

    //add the new user role
    add_role(
        'marketing_manager',
        'Marketing Manager',
        array(
            'read'         => true,
            'manage_woocommerce' => true,
        )
    );

	// Add Supplier Role
	add_role('supplier', 'Supplier', array(
		'read' => false,
		'edit_posts' => false,
		'create_posts' => false,
		'delete_posts' => false,
	));

	// add_role('supplier2', 'Supplier 2', array(
	// 	'read' => false,
	// 	'edit_posts' => false,
	// 	'create_posts' => false,
	// 	'delete_posts' => false,
	// ));

}
add_action('admin_init', 'bymain_new_role');

//Update marketing manager role
$edit_marketing_manager = get_role('marketing_manager');
$caps_array = array(
	'assign_product_terms',
	'delete_others_products',
	'delete_private_products',
	'delete_product',
	'delete_product_terms',
	'delete_products',
	'delete_published_products',
	'edit_others_products',
	'edit_private_products',
	'edit_product',
	'edit_product_terms',
	'edit_products',
	'edit_published_products',
	'manage_product_terms',
	'publish_products',
	'read_private_products',
	'read_product',
	'create_posts',
	'delete_others_posts',
	'delete_posts',
	'delete_private_posts',
	'delete_published_posts',
	'edit_others_posts',
	'edit_posts',
	'edit_private_posts',
	'edit_published_posts',
	'publish_posts',
	'read_private_posts',
	'rocket_purge_posts',
	'delete_others_pages',
	'delete_pages',
	'delete_private_pages',
	'delete_published_pages',
	'edit_others_pages',
	'edit_pages',
	'edit_private_pages',
	'edit_published_pages',
	'publish_pages',
	'read_private_pages',
	'unfiltered_html');
foreach( $caps_array as $cap ){
	$edit_marketing_manager->add_cap($cap);
}

//Restrictions for marketing manager user role
function bymain_menu_restrictions() {

    $user_id = get_current_user_id();

    // Get the user object.
    $user = get_userdata( $user_id );

    // Get all the user roles as an array.
    $user_roles = $user->roles;

    // Check if the role you're interested in, is present in the array.
    if ( in_array( 'marketing_manager', $user_roles, true ) ) {

        remove_all_actions('admin_notices');
        remove_all_actions('all_admin_notices');
		remove_meta_box( 'woocommerce_dashboard_status', 'dashboard', 'normal');

        if( $_GET['path'] != '' && $_GET['path'] != '/marketing') {
            wp_redirect( admin_url() );
        }

        if(
            (strpos($_GET['page'], 'tcepo')  !== false) ||
            (strpos($_GET['page'], 'yith')  !== false) ||
            (strpos($_GET['taxonomy'], 'fb_product_set')  !== false) ||
            (strpos($_GET['page'], 'reports')  !== false) ||
            ($_GET['page'] == 'wc-order-export')
        ){
            wp_redirect( admin_url() );
        }

        //remove_menu_page('woocommerce');
        remove_menu_page('yith_plugin_panel');
        remove_menu_page('wc-admin&path=/analytics/overview');
        //remove_menu_page('edit-tags.php?taxonomy=fb_product_set&post_type=product');
        remove_menu_page('wc-reports');
        //remove_menu_page('tcepo');
        //remove_menu_page('?post_type=product&page=tm-global-epo');

    }

}
add_action('admin_menu', 'bymain_menu_restrictions', 110);

add_filter('woocommerce_package_rates', 'free_shipping_for_some_products', 99, 2);
function free_shipping_for_some_products($available_shipping_methods, $package){

	$shipping_classes = array(
		'bordben-products'
	);
	$shipping_services_to_hide = array(
		'flat_rate:6'
	);
	$shipping_class_exists = false;
	$other_products_exists = false;

	//$forced_shipping_in_cart = false;
	foreach(WC()->cart->cart_contents as $key => $values) {
		//Check if other products having paid shipping exists?
		if ( !in_array($values['data']->get_shipping_class() , $shipping_classes) ) {
			$other_products_exists = true;
			break;
			//$shipping_class_exists = true;
		}

	}

	//if other products having paid shipping exists, then hide free shipping
	if($other_products_exists) {
		unset($available_shipping_methods['flat_rate:6']);
	}

	return $available_shipping_methods;
}

//Disable "pick up at warehouse" selection in the shipping for some products
add_filter('woocommerce_package_rates', 'forced_shipping_for_some_products', 100, 2);
function forced_shipping_for_some_products($available_shipping_methods, $package){
$forced_shipping_in_cart = false;
foreach(WC()->cart->cart_contents as $key => $values) {

	if( $values['data']->get_shipping_class_id() == 290 ) {
		$forced_shipping_in_cart = true;
		break;
	}

}

if ( $forced_shipping_in_cart ) {
	unset( $available_shipping_methods['local_pickup:4'] ); // shipping method with ID (to find it, see screenshot below)
}

return $available_shipping_methods;
}

// "FREE SHIPPING OCTOBER" selection in the shipping for all products except some
add_filter('woocommerce_package_rates', 'another_free_shipping_for_some_products', 101, 2);
function another_free_shipping_for_some_products($available_shipping_methods, $package){
	$another_free_shipping = array(
		'gratis-lev-in-op'
	);
	$shipping_services_to_hide = array(
		'flat_rate:9'
	);

	$other_products_exists = false;

	foreach(WC()->cart->cart_contents as $key => $values) {
		//Check if other products having paid shipping exists?
		if ( !in_array($values['data']->get_shipping_class() , $another_free_shipping) ) {
			$other_products_exists = true;
			break;
		}

	}

	//if other products having paid shipping exists, then hide free shipping
	if($other_products_exists) {
		unset($available_shipping_methods['flat_rate:9']);
	}

	//if free shipping available, then hide all shipping methods except free
	$free_shipping_methods = array();
	foreach ( $available_shipping_methods as $rate_id => $rate ) {
		if ( 'flat_rate:9' === $rate->id ) {
			$free_shipping_methods[ $rate_id ] = $rate;
			break;
		}
	}
	return !empty( $free_shipping_methods ) ? $free_shipping_methods : $available_shipping_methods;
}

//Remove 'Have a Coupon' notice from checkout page
add_action( 'woocommerce_before_checkout_form', 'remove_checkout_coupon_form', 9 );
function remove_checkout_coupon_form(){
    remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
}

add_action('wp_footer', 'floating_side_panel');
function floating_side_panel() {
    if( is_cart() || is_checkout() || is_product() || is_page_template('page-order.php') ) {
        return false;
    } else {
		?>
		<button class="floating-btn">Design selv 3D</button>
		<div class="side-panel">
			<div class="side-panel-inner">
				<div class="exit-panel">LUK</div>
				<div class="side-panel-content">
					<h3>Design selv dit drømmebord!</h3>
					<p>Du har ideerne og målene. Vi har kompetencerne til at sætte det hele samme og få det til at gå op i en højere enhed. Vælg mellem Plankebord, Sofabord eller Bænk og bestil DIT drømmebord!</p>

					<?php

					// $args = array(
					// 		'include' => array( 12945, 12779, 13197, 12392, 12529, 12545, 12698 ),
					// 		'orderby' => 'include',
					// 		'limit' => -1,
					// 	);

					$products = array(
						array(
							'id'		=> 12945,
							'link' 		=> ''
						),
						array(
							'id'		=> 12779,
							'link' 		=> 'https://bymain.dk/vare/plankebord-3d-designer/?config=w0N0e0W7L240t7s1D4d0.275l0C0a0e1c22.5o0-0-0-0q0'
						),
						array(
							'id'		=> 13197,
							'link' 		=> ''
						),
						array(
							'id'		=> 12392,
							'link' 		=> ''
						),
						array(
							'id'		=> 12529,
							'link' 		=> ''
						),
						array(
							'id'		=> 12545,
							'link' 		=> ''
						),
						array(
							'id'		=> 12698,
							'link' 		=> ''
						),
					);

					//$products = wc_get_products( $args );
					foreach( $products as $product ){
						$product_obj = wc_get_product( $product['id'] );
						$product_link = ( empty( $product['link'] ) ) ? get_permalink( $product_obj->get_id() ) : $product['link'];
						echo '<div class="prod-wrap">';
						echo '<a href="'. $product_link .'"><div class="prod-image">';
						echo $product_obj->get_image();
						echo '</div><div class="prod-name"><h4>';
						echo $product_obj->get_name();
						echo '</h4></div></a>';
						echo '</div>';

					}
					?>
				</div>
			</div>
		</div>
		<?php
	}
}

##########################################
# Send Price Functionality
##########################################
add_action('woocommerce_after_add_to_cart_form','bymain_send_price_button');
function bymain_send_price_button() {
	if(  has_term('Design selv', 'product_tag', get_the_id() ) && current_user_can( 'administrator' ) ) {
		echo '<div class="email-to-friend"><h5>'. __( 'Send Price to Email:', 'bymain-customization' ) .'</h5>';
		echo '<input type="email" name="receiver_email" id="receiver_email" placeholder="'. __( 'Enter your email', 'bymain-customization' ) .'">';
		echo '<button class="send_price_button"><span class="button__text">'. __( 'Send', 'bymain-customization' ) .'</span></button>';
		echo '<div class="op-message"></div></div>';
	}
}

//Ajax send email for design price
add_action( 'wp_ajax_nopriv_send_custom_price', 'send_custom_price' );
add_action( 'wp_ajax_send_custom_price', 'send_custom_price' );

function send_custom_price() {

	$to = $_POST['receiverEmail'];
	$from = "info@bymain.dk";
    $content = $_POST['emailContent'];
    $subject = __( 'Price from ByMAIN', 'bymain-customization' );
	$productUrl = $_POST['productUrl'];
	$email_body = '<div style="font-family: Roboto"><div>
				Hej, <br>
				Tak for dit besøg i showroomet :) <br>
				Hermed fremsendes specifikationerne valgt fra prisberegneren på ByMAIN.dk. Husk på at priserne KUN er gældende i 14 dage fra
				dagsdato. Benyt linket nederst i mailen for bestilling eller ændring af dine valg.
				'.
				stripslashes($content). '</div>
				<div>
				<br>
				<strong>Ønsker du at bestille?</strong>
				Bestil eller ændre dine valg ved at trykke på nedenstående link:
				</div>
				<a href="'. $productUrl .'" target="_blank" style="background-color: #bdab92; padding: 8px 12px; border: 1px solid #bdab92;border-radius: 2px;font-family: Helvetica, Arial, sans-serif;font-size: 14px; color: #ffffff;text-decoration: none;font-weight:bold;display: inline-block; margin: 8px 0 20px 0;">
					Kilk her
				</a>
				<div>
				<br>
				<p>Har du spørgsmål, er du selvfølgelig altid velkommen til at kontakte os.
				Rigtig god dag. </p>
				Mvh. ByMAIN.dk <br>
				ByMAIN Silkeborg | Funder Dalgårdsvej 22 | 8600 Silkeborg | Tlf.: 50 28 28 29 <br>
				ByMAIN Ringsted | Rosendal 2 | 2860 SØBORG | Tlf.: 40 90 20 70 <br>
				</div></div>';
	$headers  = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	$headers .= 'From: ByMAIN <no-reply@bymain.dk>' . "\r\n" .
    			'Reply-To: ' . $from . "\r\n";
	$mail = wp_mail($to, $subject, $email_body, $headers);
	if($mail){
		echo __( 'An email has now been sent with all entered specifications and prices.<br> Note: The price is ONLY valid for 14 days.', 'bymain-customization' );
	}
	else {
		echo __( 'Email could not be sent', 'bymain-customization' );
	}
	exit();
}

#####################################
### Calc page output testimonials
#####################################
add_action('wp', function(){
    if(  has_term('Design selv', 'product_tag', get_the_id() ) ) {
        remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
    }
});


/*
add_action( 'woocommerce_after_single_product_summary', 'bymain_output_faq', 17 );
add_action( 'woocommerce_after_single_product_summary', 'bymain_output_showroom', 18 );
add_action( 'woocommerce_after_single_product_summary', 'bymain_output_testimonials', 19 );
*/
/* LNI 20250918 :: START */





add_action( 'woocommerce_after_single_product_summary', 'bymain_output_visitshowroom', 17 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

function bymain_output_visitshowroom(){
    echo '<div><img src="https://bymain.dk/wp-content/uploads/2025/10/Showroom-billede3.jpg"></div>';
    
    
    
    echo '<div style="margin-top:80px;">'; //div wrapper-start
    
    echo '<div class="vc_row wpb_row vc_row-fluid vc_row-o-equal-height vc_row-flex wd-rs-688a14a9d5539"><div class="wpb_column vc_column_container vc_col-sm-6 wd-enabled-flex wd-rs-684825f12cf49"><div class="vc_column-inner"><div class="wpb_wrapper">
	<div class="wpb_single_image wpb_content_element vc_align_right vc_custom_1754384680505 img_std_roundcorners">
		
		<figure class="wpb_wrapper vc_figure">
			<div class="vc_single_image-wrapper   vc_box_border_grey"><img loading="lazy" decoding="async" width="600" height="427" src="https://bymain.dk/wp-content/uploads/2025/10/Vidste-du2.jpg" class="vc_single_image-img attachment-thumbnail" alt="" title="Vidste-du2"></div>
		</figure>
	</div>
</div></div></div><div class="wpb_column vc_column_container vc_col-sm-6 wd-enabled-flex wd-rs-688a14b82937e"><div class="vc_column-inner"><div class="wpb_wrapper"><div class="vc_empty_space" style="height: 32px"><span class="vc_empty_space_inner"></span></div>
	<div class="wpb_text_column wpb_content_element">
		<div class="wpb_wrapper">
			<h2 style="text-align:center;">Vidste du …</h2>';


    
    
    echo do_shortcode("[wpcode id=15523]");
    
echo '<div id="wd-684828bb19043" class=" wd-rs-684828bb19043 vc_custom_1749559490354 wd-button-wrapper text-center">
<a href="https://bymain.dk/baeredygtighed/" title="" class="btn btn-color-primary btn-style-default btn-style-round btn-size-large">Læs mere</a>
</div>';


echo '		</div>
	</div>
</div>
		</div>
	</div>

</div></div></div></div>
';


    echo '</div>'; //div wrapper
    
    
    /*
    echo ABSPATH.'#<br>'; 
    echo plugin_dir_path(__FILE__).'#<br>'; 
    echo wp_upload_dir()['basedir'].'#<br>'; 
    */
}    

/* LNI 20250918 :: END */

function bymain_output_testimonials(){

	echo '<div style="clear:both; font-size:50px; color:#313131; line-height:45px; margin:35px 0;">Det siger vores kunder</div>';
    echo do_shortcode('[dt_testimonials_carousel dis_posts_total="" content_bg="n" img_max_width="80px" img_border_radius="18px" speed="6000" autoplay="y" el_class="bymain-testimonials" post_title_bottom_margin="0px" content_bottom_margin="0px" arrow_bg_width="36x" arrow_border_width="0px" r_arrow_icon_paddings="0px 0px 0px 0px" r_arrow_v_offset="0px" l_arrow_icon_paddings="0px 0px 0px 0px" l_arrow_v_offset="0px" category=""]');
	echo '<div style="float:right;">
		<!-- TrustBox widget - Micro Review Count -->
			<div class="trustpilot-widget" data-locale="da-DK" data-template-id="5419b6a8b0d04a076446a9ad" data-businessunit-id="5e0506b876f5a3000161febe" data-style-height="24px" data-style-width="100%" data-theme="light" data-min-review-count="10" data-style-alignment="center">
			<a href="https://dk.trustpilot.com/review/bymain.dk" target="_blank" rel="noopener">Trustpilot</a>
			</div>
		<!-- End TrustBox widget -->
	</div>';

}

function bymain_output_showroom(){ ?>
	<div class="section-showroom">
		<div class="showroom-col showroom-col-left">
			<div class="showroom-col-content">
				<img src="https://bymain.dk/wp-content/uploads/2023/04/silkeborg_showroom_min.jpg" alt="silkeborg_showroom_min">
				<p style="text-align:right;">Billede fra ByMAIN Silkeborg showroom</p>
			</div>
		</div>
		<div class="showroom-col showroom-col-right">
			<div class="showroom-col-content">
				<h2 class="heading">Udstillingslokaler</h2>
				<p class="sub-heading">Kommer du snart forbi?</p>

				<div class="showroom-description">
					<p>Du kan altid besøge vores showrooms for indretningsrådgivning, se
					farveprøver eller for at se dine
					yndlingsdesigns. Vi hjælper dig gerne med at sammesætte
					dit nye møbel med vores 3d designer.</p>
				</div>

				<div class="buttons-wrap">
					<a href="https://bymain.dk/silkeborg/" class="dt-btn">Besøg ByMAIN Silkeborg</a>
					<a href="https://bymain.dk/kobenhavn/" class="dt-btn">Besøg ByMAIN København</a>
				</div>
			</div>
		</div>
	</div>
<?php }

function bymain_output_faq() {
	global $product;
	$terms =  get_the_terms( $product->get_id(), 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$taxonomy = $terms[0]->taxonomy;
    	$term_id = $terms[0]->term_id;

		$faq = get_field('faq', $taxonomy . '_' . $term_id);
		?>
		<div class="section-faq">
			<h2>FAQ</h2>
			<?php echo $faq; ?>

			<div style="margin-top: 50px;">
				<h4><strong>Fik du ikke svar på dine spørgsmål?</strong></h4>
				<p><a href="https://bymain.dk/kontakt/">Ring eller skriv til os her! Vi vil meget gerne høre fra dig!</a></p>
			</div>
		</div>
	<?php }
}

#############################
### Disable admin notices
#############################
add_action('admin_enqueue_scripts', 'ds_admin_theme_style');
add_action('login_enqueue_scripts', 'ds_admin_theme_style');
function ds_admin_theme_style() {
	//if (!current_user_can( 'manage_options' )) {
		echo '<style>.update-nag, .notice-error, .notice-warning, .notice-info { display: none !important; }</style>';
	//}
}

#####################################
#### Disable VC Activation Notices
#####################################
add_action('admin_init', function()
{
    if(is_admin()) {
        setcookie('vchideactivationmsg', '1', strtotime('+3 years'), '/');
        setcookie('vchideactivationmsg_vc11', (defined('WPB_VC_VERSION') ? WPB_VC_VERSION : '1'), strtotime('+3 years'), '/');
    }
});

####################################
### Popup function
####################################
/** Button for Popup */
//add_action('woocommerce_after_add_to_cart_button','bymain_popup_button', 999);
function bymain_popup_button() {
	global $product;
	$custom_design_data= get_post_meta( $product->get_id(), '_custom_design_data', true );
	if( is_single(3676) && is_product() && current_user_can( 'administrator' ) ):
	?>

	<button class="custom-design-popup button" data-hash="<?php echo $custom_design_data; ?>">Design Custom</button>

	<?php
	endif;
}

/** Popup HTML Structure */
add_action('wp_footer','bymain_popup_data');
function bymain_popup_data() {
	//if( is_single(3676) && is_product() && current_user_can( 'administrator' ) ):
	if( is_product() ):

	?>
	<div class="wrap-bymain-modal">
		<div class="bymain-modal-data">
			<div class="bymain-modal-header">
					<div class="modal-title">Konfigurer</div>
					<div class="bymain-modal-exit"><span>LUK</span></div>
			</div>
			<div class="bymain-modal-body">
				<?php
				global $product;
				$custom_design_productSKU = get_post_meta( $product->get_id(), '_custom_design_product', true );
				if( !empty( $custom_design_productSKU ) ){
					$product_shortcode = '[bymain-product-page sku="'. $custom_design_productSKU .'"]';
					echo do_shortcode( $product_shortcode );
				} else {
					echo 'No products to Configure.';
				}
				 ?>
			</div>
		</div>
	</div>

	<?php
	endif;
}

/** Bymain Product Page Shortcode */
add_shortcode('bymain-product-page', 'bymain_product_page');
function bymain_product_page( $atts ) {
		if ( empty( $atts ) ) {
			return '';
		}

		if ( ! isset( $atts['id'] ) && ! isset( $atts['sku'] ) ) {
			return '';
		}

		$args = array(
			'posts_per_page'      => 1,
			'post_type'           => 'product',
			'post_status'         => ( ! empty( $atts['status'] ) ) ? $atts['status'] : 'publish',
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => 1,
		);

		if ( isset( $atts['sku'] ) ) {
			$args['meta_query'][] = array(
				'key'     => '_sku',
				'value'   => sanitize_text_field( $atts['sku'] ),
				'compare' => '=',
			);

			$args['post_type'] = array( 'product', 'product_variation' );
		}

		if ( isset( $atts['id'] ) ) {
			$args['p'] = absint( $atts['id'] );
		}

		// Don't render titles if desired.
		if ( isset( $atts['show_title'] ) && ! $atts['show_title'] ) {
			remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
		}

		// Change form action to avoid redirect.
		add_filter( 'woocommerce_add_to_cart_form_action', '__return_empty_string' );

		$single_product = new WP_Query( $args );

		$preselected_id = '0';

		// Check if sku is a variation.
		if ( isset( $atts['sku'] ) && $single_product->have_posts() && 'product_variation' === $single_product->post->post_type ) {

			$variation  = wc_get_product_object( 'variation', $single_product->post->ID );
			$attributes = $variation->get_attributes();

			// Set preselected id to be used by JS to provide context.
			$preselected_id = $single_product->post->ID;

			// Get the parent product object.
			$args = array(
				'posts_per_page'      => 1,
				'post_type'           => 'product',
				'post_status'         => 'publish',
				'ignore_sticky_posts' => 1,
				'no_found_rows'       => 1,
				'p'                   => $single_product->post->post_parent,
			);

			$single_product = new WP_Query( $args );
			?>
			<script type="text/javascript">
				jQuery( function( $ ) {
					var $variations_form = $( '[data-product-page-preselected-id="<?php echo esc_attr( $preselected_id ); ?>"]' ).find( 'form.variations_form' );

					<?php foreach ( $attributes as $attr => $value ) { ?>
						$variations_form.find( 'select[name="attribute_<?php echo esc_attr( $attr ); ?>"]' ).val( '<?php echo esc_js( $value ); ?>' );
					<?php } ?>
				});
			</script>
			<?php
		}

		// For "is_single" to always make load comments_template() for reviews.
		$single_product->is_single = true;

		ob_start();

		global $wp_query;

		// Backup query object so following loops think this is a product page.
		$previous_wp_query = $wp_query;
		// @codingStandardsIgnoreStart
		$wp_query          = $single_product;
		// @codingStandardsIgnoreEnd

		wp_enqueue_script( 'wc-single-product' );

		while ( $single_product->have_posts() ) {
			$single_product->the_post()
			?>
			<div class="single-product" data-product-page-preselected-id="<?php echo esc_attr( $preselected_id ); ?>">
				<?php wc_get_template_part( 'content', 'modal-single-product' ); ?>
			</div>
			<?php
		}

		// Restore $previous_wp_query and reset post data.
		// @codingStandardsIgnoreStart
		$wp_query = $previous_wp_query;
		// @codingStandardsIgnoreEnd
		wp_reset_postdata();

		// Re-enable titles if they were removed.
		if ( isset( $atts['show_title'] ) && ! $atts['show_title'] ) {
			add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
		}

		remove_filter( 'woocommerce_add_to_cart_form_action', '__return_empty_string' );

		return '<div class="woocommerce">' . ob_get_clean() . '</div>';
	}

/** Add function to popup product page action */
add_action('woocommerce_modal_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);

###################################################
### Remove sparsx finensring from some products
###################################################
include('wp-filters-extras.php');
add_action('wp', function(){
	if(  has_term('Design selv', 'product_tag', get_the_id() ) ) {
		remove_filters_for_anonymous_class( 'woocommerce_after_add_to_cart_form', 'SparxpresWebSaleFrontend', 'addProductPageContent', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	}
});

###################################
#### Validation Error
###################################
add_action('wc_epo_after_totals_box', 'some_test');
function some_test(){
	echo '<div class="bymain-validation-error" style="color:red; width: 100%; font-weight: bold"></div>';
}

#############################################
### Change from name and email of WordPress
#############################################
// Function to change email address
function bymain_sender_email( $original_email_address ) {
    return 'no-reply@bymain.dk';
}

// Function to change sender name
function bymain_sender_name( $original_email_from ) {
    return 'ByMAIN';
}

// Hooking up our functions to WordPress filters
add_filter( 'wp_mail_from', 'bymain_sender_email' );
add_filter( 'wp_mail_from_name', 'bymain_sender_name' );

###############################################################
#### Followup emails after order goes to workshop and supplier
###############################################################
add_action( 'woocommerce_order_status_sent-to-workshop', 'bymain_workshop_custom_notification', 20, 2 );
function bymain_workshop_custom_notification( $order_id, $order ) {

	$args = array( $order_id, $order );
	wp_schedule_single_event( time()+10, 'workshop_first_followup_hook', $args);
	wp_schedule_single_event( time()+60, 'workshop_second_followup_hook', $args);

}

add_action( 'woocommerce_order_status_sent-to-supplier', 'bymain_supplier_custom_notification', 20, 2 );
function bymain_supplier_custom_notification( $order_id, $order ) {

	$args = array( $order_id, $order );
	wp_schedule_single_event( time()+ (WEEK_IN_SECONDS * 7), 'supplier_first_followup_hook', $args);
	// wp_schedule_single_event( time()+60, 'supplier_second_followup_hook', $args);

}

add_action('workshop_first_followup_hook','workshop_first_followup_email', 10, 2);
add_action('supplier_first_followup_hook','supplier_first_followup_email', 10, 2);
function workshop_first_followup_email( $order_id, $order ) {
	$order_status = $order->get_status();
	//$to = $order->get_billing_email();;
	$to = 'info@bymain.dk';
    $subject = 'Staus på din bestilling #'. $order_id .' - ByMAIN';
	$body = '<p style="font-family: Arial Narrow">Hej '. $order->get_billing_first_name() . ' ' . 					$order->get_billing_last_name() .'!<br>
				Der er nu gået 7 uger og vi er i fuld gang med at lave din ordre. Du kan godt glæde dig, det bliver rigtigt godt!</p>

				<p style="font-family: Arial Narrow">Sælg endelig ikke dit gamle bord endnu. Forventet produktionstid er nemlig fortsat 8-12 uger. Vi kan endnu ikke sige hvornår din ordre er klar, men vær sikker på at vi gør alt hvad vi kan for at det sker hurtigst muligt!</p>

				<p style="font-family: Arial Narrow">Har du valgt <strong>levering</strong> bliver der sendt 2-3 “rå lagerbilleder” af din ordre. Det er hurtige billeder, hvor personen bag bestemt ikke har nogen fotografisk uddannelse :-) Forvent billederne derefter.</p>

				<p style="font-family: Arial Narrow">Har du valgt <strong>"afhentning i Silkeborg"</strong> må du vente med at se det flotte resultat til du kommer og henter. Vi sætter bordet op samme dag som du afhenter, så vi har desværre ikke mulighed for at sende billeder af det forinden.</p>

				<p style="font-family: Arial Narrow">Rigtig god dag.</p>

				<p style="font-family: Arial Narrow">
				Med Venlig Hilsen / Best Regards <br>
				<strong>ByMAIN.dk</strong><br>
				<strong>Michael Main</strong><br>
				Funder Dalgårdsvej 22<br>
				DK-8600 Silkeborg</p>

				<p style="font-family: Arial Narrow">
				<strong>Tlf.</strong>: +45 40 90 20 70 <br>
				<strong>CVR/Vat.no.</strong>: 41024348</p>';
    $headers = array('Content-Type: text/html; charset=UTF-8');
    wp_mail( $to, $subject, $body, $headers );
}
function supplier_first_followup_email( $order_id, $order ) {
	$order_status = $order->get_status();
	if( $order_status == 'sent-to-supplier' ) {
		$to = $order->get_billing_email();
		// $to = 'info@bymain.dk';
		$subject = 'Staus på din bestilling #'. $order_id .' - ByMAIN';
		$body = '<p style="font-family: Arial Narrow">Hej '. $order->get_billing_first_name() . ' ' . 					$order->get_billing_last_name() .'!<br>
					Der er nu gået 7 uger og vi er i fuld gang med at lave din ordre. Du kan godt glæde dig, det bliver rigtigt godt!</p>

					<p style="font-family: Arial Narrow">Forventet leveringsuge kan nu slåes op i systemet på <a href="https://bymain.dk/forsendelse/">siden her!</a> Indtast blot ordre nr. samt registeret telefon nr.</p>

					<p style="font-family: Arial Narrow">Har du valgt <strong>levering</strong> bliver der sendt 2-3 “rå lagerbilleder” af din ordre. Det er hurtige billeder, hvor personen bag bestemt ikke har nogen fotografisk uddannelse :-) Forvent billederne derefter.</p>

					<p style="font-family: Arial Narrow">Har du valgt <strong>"afhentning i Silkeborg"</strong> må du vente med at se det flotte resultat til du kommer og henter. Vi sætter bordet op samme dag som du afhenter, så vi har desværre ikke mulighed for at sende billeder af det forinden.</p>

					<p style="font-family: Arial Narrow">Vi giver lyd såsnart det er klar til dig :)</p>

					<p style="font-family: Arial Narrow">Rigtig god dag.</p>

					<p style="font-family: Arial Narrow">
					Med Venlig Hilsen / Best Regards <br>
					<strong>ByMAIN.dk</strong><br>
					<strong>Michael Main</strong><br>
					Funder Dalgårdsvej 22 <br>
					DK-8600 Silkeborg</p>

					<p style="font-family: Arial Narrow">
					<strong>Tlf.</strong>: +45 40 90 20 70 <br>
					<strong>CVR/Vat.no.</strong>: 41024348</p>';
		$headers = array('Content-Type: text/html; charset=UTF-8');
		wp_mail( $to, $subject, $body, $headers );
	}
}

add_action('workshop_second_followup_hook','workshop_second_followup_email', 10, 2);
add_action('supplier_second_followup_hook','supplier_second_followup_email', 10, 2);
function workshop_second_followup_email( $order_id, $order ) {
	$order_status = $order->get_status();
	if( $order_status == 'sent-to-workshop' || $order_status == 'sent-to-supplier' ) {
		// $to = $order->get_billing_email();;
		$to = 'info@bymain.dk';
		$subject = 'Staus på din bestilling #'. $order_id .' - ByMAIN';
		$body = '<p style="font-family: Arial Narrow">Hej '. $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() .'!<br>
				<p style="font-family: Arial Narrow">Der er nu gået 12 uger og dit bord er så småt ved at være klar. Vi mangler dog lige det sidste. Vær sikker på vi kontakter dig såsnart det er klar til dig.</p>

				<p style="font-family: Arial Narrow">Har du valgt levering bliver der sendt 2-3 “rå lagerbilleder” af din ordre. Det er hurtige billeder, hvor personen bag bestemt ikke har nogen fotografisk uddannelse :-) Forvent billederne derefter.</p>

				<p style="font-family: Arial Narrow">Har du valgt “afhentning i Silkeborg” må du desværre vente med at se det flotte resultat til du kommer og henter. Vi sætter bordet op samme dag som du afhenter, så vi har desværre ikke mulighed for at sende billeder af det forinden.</p>

				<p style="font-family: Arial Narrow">Vi giver lyd såsnart det er klar til dig</p>

				<p style="font-family: Arial Narrow">Rigtig god dag.</p>

				<p style="font-family: Arial Narrow">Med Venlig Hilsen / Best Regards<br>
				<strong>ByMAIN.dk</strong><br>
				<strong>Michael Main</strong><br>
				Funder Dalgårdsvej 22<br>
				DK-8600 Silkeborg</p>

				<p style="font-family: Arial Narrow">
				<strong>Tlf.</strong>: +45 40 90 20 70<br>
				<strong>CVR/Vat.no.</strong>: 41024348</p>';
		$headers = array('Content-Type: text/html; charset=UTF-8');
		wp_mail( $to, $subject, $body, $headers );
	}
}

function supplier_second_followup_email( $order_id, $order ) {
	$order_status = $order->get_status();
	if( $order_status == 'sent-to-supplier' ) {
		// $to = $order->get_billing_email();;
		$to = 'info@bymain.dk';
		$subject = 'Staus på din bestilling #'. $order_id .' - ByMAIN';
		$body = '<p style="font-family: Arial Narrow">Hej '. $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() .'!<br>
				<p style="font-family: Arial Narrow">Der er nu gået 12 uger og din ordre er så småt ved at være klar. Vi mangler dog lige det sidste. Vær sikker på vi kontakter dig såsnart det er klar til dig.</p>

				<p style="font-family: Arial Narrow">Har du valgt <strong>levering</strong> bliver der sendt 2-3 “rå lagerbilleder” af din ordre. Det er hurtige billeder, hvor personen bag bestemt ikke har nogen fotografisk uddannelse :-) Forvent billederne derefter.</p>

				<p style="font-family: Arial Narrow">Har du valgt <strong>"afhentning i Silkeborg"</strong> må du vente med at se det flotte resultat til du kommer og henter. Vi sætter bordet op samme dag som du afhenter, så vi har desværre ikke mulighed for at sende billeder af det forinden.</p>

				<p style="font-family: Arial Narrow">Vi giver lyd såsnart det er klar til dig :-)</p>

				<p style="font-family: Arial Narrow">Rigtig god dag.</p>

				<p style="font-family: Arial Narrow">Med Venlig Hilsen / Best Regards<br>
				<strong>ByMAIN.dk</strong><br>
				<strong>Michael Main</strong><br>
				Funder Dalgårdsvej 22<br>
				DK-8600 Silkeborg</p>

				<p style="font-family: Arial Narrow">
				<strong>Tlf.</strong>: +45 40 90 20 70<br>
				<strong>CVR/Vat.no.</strong>: 41024348</p>';
		$headers = array('Content-Type: text/html; charset=UTF-8');
		wp_mail( $to, $subject, $body, $headers );
	}
}

##########################################
# Send Price on 'Name Your Price' Product
##########################################
add_action('woocommerce_after_add_to_cart_form','bymain_send_custom_price_button');
function bymain_send_custom_price_button() {
	if(  get_the_id() == 3764 && current_user_can( 'administrator' ) ) {
		echo '<div class="email-to-friend"><h5>'. __( 'Send Price to Email:', 'bymain-customization' ) .'</h5>';
		echo '<input type="email" name="receiver_email" id="receiver_email" placeholder="'. __( 'Enter your email', 'bymain-customization' ) .'">';
		echo '<button class="send_custom_price_button"><span class="button__text">'. __( 'Send', 'bymain-customization' ) .'</span></button>';
		echo '<div class="op-message"></div></div>';
	}
}

//Ajax send email for design price
add_action( 'wp_ajax_nopriv_send_defined_price', 'send_defined_price' );
add_action( 'wp_ajax_send_defined_price', 'send_defined_price' );

function send_defined_price() {

	$to = $_POST['receiverEmail'];
	$from = "info@bymain.dk";
    $content= $_POST['emailContent'];
    $subject = __( 'Price from ByMAIN', 'bymain-customization' );
	$productUrl = $_POST['productUrl'];
	$email_body = "<div style='font-family: Roboto'><div>
				Hej, <br>
				<span style='margin-bottom: 20px'>Hermed pris som aftalt. Du kan bestille ved klik på linket i mailen. Tilføj produktet til kurven og check ud.</span>".
				"$content </div>

				<div>
				<div style='margin-bottom: 20px'>Sig endelig til hvis der er nogle spørgsmål. </div>
				<a href='$productUrl' target='_blank' style='background-color: #bdab92; padding: 8px 12px; border: 1px solid #bdab92;border-radius: 2px;font-family: Helvetica, Arial, sans-serif;font-size: 14px; color: #ffffff;text-decoration: none;font-weight:bold;display: inline-block; margin: 8px 0 20px 0;'>
					Kilk her
				</a>
				<div style='margin-top: 20px'>
				Mvh. Michael MAIN / ByMAIN
				Tlf: 40 90 20 70</div>
				</div>";
	$headers  = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	$headers .= 'From: ByMAIN <no-reply@bymain.dk>' . "\r\n" .
    			'Reply-To: ' . $from . "\r\n";
	$mail = wp_mail($to, $subject, $email_body, $headers);
	if($mail){
		echo __( 'An email has now been sent with all entered specifications and prices.<br> Note: The price is ONLY valid for 14 days.', 'bymain-customization' );
	}
	else {
		echo __( 'Email could not be sent', 'bymain-customization' );
	}
	exit();
}

###################################
### Supplier Functionality
###################################

//Enqueue scripts in admin for media upload functionality in order edit screen
add_action( 'admin_enqueue_scripts', 'bymain_scripts_for_gallery', 20 );
function bymain_scripts_for_gallery(){
	wp_enqueue_script('jquery-ui-core');
	wp_enqueue_script('jquery-ui-widget');
	wp_enqueue_script('jquery-ui-sortable');

	if ( ! did_action( 'wp_enqueue_media' ) )
		wp_enqueue_media();

	wp_enqueue_script('bm_media_script', plugin_dir_url( __FILE__ ).'js/bm_media_script.js', array('jquery','jquery-ui-sortable') );
}

/**
 * Adding meta boxes
 */
add_action( 'add_meta_boxes', 'supplier_meta_boxes_func' );
function supplier_meta_boxes_func() {
    add_meta_box( 'bm_supplier_fields', __('Supplier Fields','bymain-customization'), 'bm_supplier_fields_func', 'shop_order', 'side', 'core' );

    add_meta_box('bm_supplier_gallery',
        'Supplier Screenshots',
        'bm_supplier_screenshots_fields_func',
        'shop_order',
        'normal',
        'high' );
}

/*
 * Meta Box HTML
 */
function bm_supplier_fields_func($post) {
    $order_number_code = get_post_meta( $post->ID, '_order_number_code', true ) ? get_post_meta( $post->ID, '_order_number_code', true ) : '';
    $completed_by_supplier = get_post_meta( $post->ID, '_completed_by_supplier', true);
    $supplier_note_from_admin= get_post_meta($post->ID, '_supplier_note_from_admin' , true );

    if($completed_by_supplier == "yes") {
        $checked = 'checked="checked"';
    } else {
        $checked = '';
    }
    ?>

    <input type="hidden" name="bm_supplier_fields_nonce" value="<?php echo wp_create_nonce() ?>">

    <?php
    $args = array(
        'tinymce' => false,
        'quicktags' => true,
        'media_buttons' => false
    );
    echo '<label style="font-weight:600">Note for Supplier</label>';
    wp_editor( $supplier_note_from_admin, 'supplier_note_from_admin', $args );
    ?>

    <div style="margin-top:20px">
        <label style="font-weight:600">Order Number Code</label>
        <textarea name="order_number_code" id="order_number_code" rows="3" cols="60" style="width:99%"><?php echo $order_number_code; ?></textarea>
    </div>
    <div style="margin-top:20px">
        <input type="checkbox" name="completed_by_supplier" id="completed_by_supplier" value="yes" <?php echo $checked;  ?> />
        <label for="completed_by_supplier"><?php esc_html_e( 'Completed By Supplier', 'bymain-customization' ); ?></label>
    </div>
	<?php

	global $wpdb;
	$notes = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}supplier_notes", ARRAY_A);

	$supplier_note = get_post_meta( $post->ID, 'supplier_note', true );

	// $supplier_note = $post->get_meta('supplier_note');

	$empty = ['' => '-- Select Supplier Note --'];

	$list = $empty + wp_list_pluck( $notes, 'note', 'id' );

	woocommerce_wp_select( array(
		'id' => 'supplier_note',
		'label' => 'Supplier Note:',
		'value' => $supplier_note,
		'options' => $list,
		'wrapper_class' => 'form-field-wide'
	));
	?>

	<p class="form-field-wide form-field supplier_note_field">
		<label for="select_supplier"><?php esc_html_e( 'Select Supplier', 'bymain-customization' ); ?></label>
		<?php
		wp_dropdown_users(
			array(
				'show_option_none' => '-- Select Supplier --',
				'name' => 'select_supplier',
				'role' => 'supplier',
				'show' => 'display_name_with_login',
				'selected' => get_post_meta( $post->ID, '_select_supplier', true )
			)
		);
		?>
	</p>
<?php
}

function bm_supplier_screenshots_fields_func( $post ) {
	$meta_key = 'screenshots_gallery';
	echo supplier_gallery_field( $meta_key, get_post_meta($post->ID, $meta_key, true) );
}
function supplier_gallery_field( $name, $value = '' ) {

	$html = '<div><ul class="bm_supplier_gallery_mtb">';
	/* array with image IDs for hidden field */
	$hidden = array();

	if( $images = get_posts( array(
		'post_type' => 'attachment',
		'orderby' => 'post__in', /* we have to save the order */
		'order' => 'ASC',
		'post__in' => explode(',',$value), /* $value is the image IDs comma separated */
		'numberposts' => -1,
		//'post_mime_type' => array('image', 'pdf')
	) ) ) {

		foreach( $images as $image ) {
			$hidden[] = $image->ID;
			$image_src = wp_get_attachment_image_src( $image->ID, array( 80, 80 ), true );
			$image_url = wp_get_attachment_url( $image->ID );
			$html .= '<li data-id="' . $image->ID .  '" style="display: inline-block; margin-right: 30px;"><img src="'. $image_src[0] .'" style="max-width: 150px"><a href="#" class="bm_supplier_gallery_remove" style="font-size: 20px;">&times;</a><div><a href="'. $image_url .'" target="_blank">View</a></div></li>';
		}

	}

	$html .= '</ul><div style="clear:both"></div></div>';
	$html .= '<input type="hidden" name="'.$name.'" value="' . join(',',$hidden) . '" /><a href="#" class="button supplier_upload_gallery_button">Add Images</a>';
    $html .= '<input type="hidden" name="bm_supplier_gallery_nonce" value="'. wp_create_nonce() .'">';

	return $html;
}

/*
 * Save Meta Box data
 */
add_action( 'save_post', 'bm_save_supplier_fields', 10, 1 );
function bm_save_supplier_fields( $post_id ) {

    // We need to verify this with the proper authorization (security stuff).

    // Check if our nonce is set.
    if ( ! isset($_POST['bm_supplier_fields_nonce']) ) {
        return $post_id;
    }
    $nonce = $_REQUEST[ 'bm_supplier_fields_nonce' ];

    //Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $nonce ) ) {
        return $post_id;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }

    // Check the user's permissions.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return $post_id;
    }

    // --- Its safe for us to save the data ! --- //

    // Sanitize user input  and update the meta field in the database.
    $supplier_note_data=htmlspecialchars($_POST['supplier_note_from_admin']);
    update_post_meta($post_id, '_supplier_note_from_admin', $supplier_note_data );

    update_post_meta( $post_id, '_order_number_code', $_POST[ 'order_number_code' ] );
    update_post_meta( $post_id, '_completed_by_supplier', $_POST[ 'completed_by_supplier' ] );
	update_post_meta( $post_id, '_select_supplier', $_POST[ 'select_supplier' ] );
}

add_action('save_post', 'bm_save_supplier_gallery');
function bm_save_supplier_gallery( $post_id ) {
	// We need to verify this with the proper authorization (security stuff).

    // Check if our nonce is set.
    if ( ! isset($_POST['bm_supplier_gallery_nonce']) ) {
        return $post_id;
    }
    $nonce = $_REQUEST[ 'bm_supplier_gallery_nonce' ];

    //Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $nonce ) ) {
        return $post_id;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }

    // Check the user's permissions.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return $post_id;
    }

    // --- Its safe for us to save the data ! --- //

	$meta_key = 'screenshots_gallery';
	update_post_meta( $post_id, $meta_key, $_POST[$meta_key] );
}

/**
 * Remove some quicktags
 */
function bymain_remove_some_quicktags( $qtInit, $editor_id  ) {
    if( $editor_id == 'supplier_note_from_admin' ) {
        $qtInit['buttons'] = 'strong,em,link';
    }
    return $qtInit;
}
add_filter('quicktags_settings', 'bymain_remove_some_quicktags', 10, 2);

/**
 * Supplier view upload image ajax function call
 *
 * - Here we register our "supplier_images_upload" function to handle our AJAX request
 * - We only need this for logged in users
 */
add_action('wp_ajax_supplier_images_upload', 'supplier_images_upload_function');
function supplier_images_upload_function(){

	if (!check_ajax_referer( 'bm_supplier_upload_nonce' )){
		wp_die();
	}

	$wordpress_upload_dir = wp_upload_dir();
	$i = 1; // number of tries when the file with the same name is already exists

	$supplier_screenshots = $_FILES['supplier_screenshots'];
	$new_file_path = $wordpress_upload_dir['path'] . '/supplier_' . $supplier_screenshots['name'];
	$new_file_url = $wordpress_upload_dir['url'] . '/' . basename( $new_file_path );

	// Check the type of tile. We'll use this as the 'post_mime_type'.
	$new_file_mime = mime_content_type( $supplier_screenshots['tmp_name'] );

	$order_id = $_POST['order_id'];
	$supplier_screenshots_data = get_post_meta( $order_id, 'screenshots_gallery', true );
	$supplier_screenshots_arr = array_filter( explode(',', $supplier_screenshots_data) );

	$result = [];
	$error = false;
	$status = 'error';

	if( $supplier_screenshots['error'] ) {
		$error = true; $message = 'Something went wrong';
	} elseif( !in_array( $new_file_mime, get_allowed_mime_types() ) ) {
		$error = true; $message = 'WordPress doesn\'t allow this type of uploads.';
	} elseif( count($supplier_screenshots_arr) == 6 ) {
		$error = true; $message = 'Maximum number of images uploaded: ' . sizeof($supplier_screenshots_arr);
	}

	if( !$error ) {

		while( file_exists( $new_file_path ) ) {
			$i++;
			$new_file_path = $wordpress_upload_dir['path'] . '/supplier_' . $i . '_' . $supplier_screenshots['name'];
		}

		// looks like everything is OK
		if( move_uploaded_file( $supplier_screenshots['tmp_name'], $new_file_path ) ) {

			$status = 'success';

			$upload_id = wp_insert_attachment( array(
				'guid'           => $new_file_path,
				'post_mime_type' => $new_file_mime,
				'post_title'     => 'supplier_' . preg_replace( '/\.[^.]+$/', '', $supplier_screenshots['name'] ),
				'post_content'   => '',
				'post_status'    => 'inherit'
			), $new_file_path );

			apply_filters('wp_handle_upload', array('file' => $new_file_path, 'url' => $new_file_url, 'type' => $new_file_mime), 'upload');

			//wp_generate_attachment_metadata() won't work if you do not include this file
			require_once( ABSPATH . 'wp-admin/includes/image.php' );

			// Generate and save the attachment metas into the database
			wp_update_attachment_metadata( $upload_id, wp_generate_attachment_metadata( $upload_id, $new_file_path ) );

			$supplier_screenshots_arr[] = $upload_id;
			update_post_meta( $order_id, 'screenshots_gallery', implode(',', $supplier_screenshots_arr) );
			//$supplier_screenshots_data = get_post_meta( $order_id, 'screenshots_gallery', true );

			$result['image_id'] = $upload_id;
			$result['image_src'] = wp_get_attachment_image_src( $upload_id, 'thumbnail', true );
			$result['image_url'] = wp_get_attachment_url( $upload_id);
			$result['order_id'] = $order_id;
			$message = 'Successfully uploaded';
		} else {
			$message = 'Something went wrong!';
		}
	}

	$result['status'] = $status;
	$result['message'] = $message;

	$result = json_encode($result);
	echo $result;
	wp_die();
}

/**
 * Supplier screenshot delete
 *
 * - We only need this for logged in users
 */
add_action('wp_ajax_screenshot_remove', 'screenshot_remove_function');
add_action('wp_ajax_nopriv_screenshot_remove', 'screenshot_remove_function');

function screenshot_remove_function(){
	$order_id = $_POST['order_id'];
	$screenshot_id = $_POST['screenshot_id'];

	$supplier_screenshots_data = get_post_meta( $order_id, 'screenshots_gallery', true );
	$supplier_screenshots_arr = array_filter( explode(',', $supplier_screenshots_data) );

	if (($key = array_search($screenshot_id, $supplier_screenshots_arr)) !== false) {
		unset($supplier_screenshots_arr[$key]);
		update_post_meta( $order_id, 'screenshots_gallery', implode(',', $supplier_screenshots_arr) );
		echo 'Successfully Deleted!!';
	}
	wp_die();
}

/**
 * Supplier Mark Completion
 */

add_action('wp_ajax_supplier_mark_completion', 'supplier_mark_completion_function');
add_action('wp_ajax_nopriv_supplier_mark_completion', 'supplier_mark_completion_function');

function supplier_mark_completion_function() {

	$order_id = $_POST['order_id'];

	update_post_meta( $order_id, '_completed_by_supplier', 'yes' );
	$btn_text_to_replace = 'Completed';

	$result = array(
		'status' => 'success',
		'message' => 'Done',
		'btn_text_to_replace' => $btn_text_to_replace
	);

	echo json_encode($result);
	wp_die();
}

/**
 * Supplier Undo Completion
 */

add_action('wp_ajax_supplier_undo_completion', 'supplier_undo_completion_function');
add_action('wp_ajax_nopriv_supplier_undo_completion', 'supplier_undo_completion_function');

function supplier_undo_completion_function() {

	$order_id = $_POST['order_id'];

	update_post_meta( $order_id, '_completed_by_supplier', '' );
	$btn_text_to_replace = 'Mark as Complete';

	$result = array(
		'status' => 'success',
		'message' => 'Done',
		'btn_text_to_replace' => $btn_text_to_replace
	);

	echo json_encode($result);
	wp_die();
}

/**
 * Register Taxonomy for Extra Product Options Translation
 */
add_action( 'init', 'epo_option_translation_item' );
function epo_option_translation_item()  {
$labels = array(
    'name'                       => 'Options',
    'singular_name'              => 'Option',
    'menu_name'                  => 'EPO Option Translations',
    'all_items'                  => 'All Options',
    'parent_item'                => 'Parent Option',
    'parent_item_colon'          => 'Parent Option:',
    'new_item_name'              => 'New Option Name',
    'add_new_item'               => 'Add New Option',
    'edit_item'                  => 'Edit Option',
    'update_item'                => 'Update Option',
    'separate_items_with_commas' => 'Separate Option with commas',
    'search_items'               => 'Search Options',
    'add_or_remove_items'        => 'Add or remove Options',
    'choose_from_most_used'      => 'Choose from the most used Options',
);
$args = array(
    'labels'                     => $labels,
    'public'                     => false,
    'show_ui'                    => true,
    'show_admin_column'          => true,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
);
register_taxonomy( 'bm_epo_options', 'product', $args );
register_taxonomy_for_object_type( 'bm_epo_options', 'product' );
}

/**
 * Redirect supplier
 */
function bm_login_redirect( $redirect_to, $request, $user ) {
    //is there a user to check?
    global $user;
    if ( isset( $user->roles ) && is_array( $user->roles ) ) {

        if ( in_array( 'supplier', $user->roles ) ) {
            // redirect them to the default place
            return get_permalink(9337);
        } else {
			return $redirect_to;
		}
    } else {
        return $redirect_to;
    }
}
add_filter( 'login_redirect', 'bm_login_redirect', 10, 3 );

//Design Pages Customization
add_action('wp', 'design_page_func');
function design_page_func() {
	if( has_term('Design selv', 'product_tag', get_the_id() ) ) {
		remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);
	}
}

//Add body class to design pages
add_filter('body_class', 'pvw_design_product_body_class');
function pvw_design_product_body_class( $classes ) {
	if( is_singular('product') && (has_term('Design selv', 'product_tag', get_the_id() )) ) {
		$classes[] = 'product_tag_design-selv';
	}
	return $classes;
}

//Change reset icon of extra product options plugin radio elements
add_filter('tm_undo_radio_text', function($reset_html) {
	$reset_html = '<i class="tcfa tcfa-check"></i>';
	return $reset_html;
  } );

//Call us now Shortcode.
add_shortcode('call-us-now', 'call_us_now_func');
function call_us_now_func() {
ob_start();
echo '<div class="call-us-title">' . __('Need Help', 'bymain-customization') .'</div>';
echo '<a href="tel:50282829" class="btn-call-us-now">'. __('Call us now', 'bymain-customization') . '</a>';
return ob_get_clean();
}

//Add custom class to woocommerce variations select dropdown.
add_filter( 'woocommerce_dropdown_variation_attribute_options_args', static function( $args ) {
    $args['show_option_none'] = $args['attribute'];
    return $args;
}, 2, 99 );

// add_filter('presscore_get_dynamic_stylesheets_list', function($dynamic_stylesheets){
// 	unset( $dynamic_stylesheets['wc-dt-custom'] );
// 	return $dynamic_stylesheets;
// });

/**
 * Split all shipping class 'A' products in a separate package
 */
function custom_split_shipping_packages_shipping_class( $packages ) {

	// Reset all packages
	$packages              = array();
	$regular_package_items = array();
	$split_package_items   = array();

	$split_shipping_class = 'bordben-afhent-silkeborg'; // Shipping class slug
	foreach ( WC()->cart->get_cart() as $item_key => $item ) {

		if ( $item['data']->needs_shipping() ) {

			if ( $split_shipping_class == $item['data']->get_shipping_class() ) {
				$split_package_items[ $item_key ] = $item;
			} else {
				$regular_package_items[ $item_key ] = $item;
			}

		}

	}

	// Create shipping packages
	if ( $regular_package_items ) {
		$packages[] = array(
			'contents'        => $regular_package_items,
			'contents_cost'   => array_sum( wp_list_pluck( $regular_package_items, 'line_total' ) ),
			'applied_coupons' => WC()->cart->get_applied_coupons(),
			'user'            => array(
				 'ID' => get_current_user_id(),
			),
			'destination'    => array(
				'country'    => WC()->customer->get_shipping_country(),
				'state'      => WC()->customer->get_shipping_state(),
				'postcode'   => WC()->customer->get_shipping_postcode(),
				'city'       => WC()->customer->get_shipping_city(),
				'address'    => WC()->customer->get_shipping_address(),
				'address_2'  => WC()->customer->get_shipping_address_2()
			)
		);
	}

	if ( $split_package_items ) {
		$packages[] = array(
			'ship_via' => array( 'local_pickup' ),
			'contents'        => $split_package_items,
			'contents_cost'   => array_sum( wp_list_pluck( $split_package_items, 'line_total' ) ),
			'applied_coupons' => WC()->cart->get_applied_coupons(),
			'user'            => array(
				 'ID' => get_current_user_id(),
			),
			'destination'    => array(
				'country'    => WC()->customer->get_shipping_country(),
				'state'      => WC()->customer->get_shipping_state(),
				'postcode'   => WC()->customer->get_shipping_postcode(),
				'city'       => WC()->customer->get_shipping_city(),
				'address'    => WC()->customer->get_shipping_address(),
				'address_2'  => WC()->customer->get_shipping_address_2()
			)
		);
	}

	return $packages;

}
add_filter( 'woocommerce_cart_shipping_packages', 'custom_split_shipping_packages_shipping_class', 99 );


###################################
### Disable Google Recaptcha
###################################
function pg_disable_recaptcha_badge_page(){
	if ( !is_page( array( 3439, 3467, 3389, 3469, 3472, 7030 ) ) ) {
		wp_dequeue_script('google-recaptcha');
      	add_filter( 'wpcf7_load_js', '__return_false' );
      	add_filter( 'wpcf7_load_css', '__return_false' );
      	remove_action( 'wp_enqueue_scripts', 'wpcf7_recaptcha_enqueue_scripts', 20 );
	}
 }
add_action( 'wp_enqueue_scripts', 'pg_disable_recaptcha_badge_page' );

##########################################
### Remove the text free from local pickup in cart and checkout page
##########################################

add_filter( 'woocommerce_cart_shipping_total', 'woocommerce_cart_shipping_total_filter_callback', 11, 2 );
function woocommerce_cart_shipping_total_filter_callback( $total, $cart )
{
    // Default total assumes Free shipping.
		$total = __( 'Free!', 'woocommerce' );

		if ( $cart->get_shipping_total() == 0 ) {
			//$chosen_shipping_methods = $cart->get_chosen_shipping_methods();
			$chosen_shipping_methods = WC()->session->get( 'chosen_shipping_methods' );
			if( $chosen_shipping_methods[0] == 'local_pickup:4' ) {
				$total = 'Afhentning';
			}
		}

		if ( 0 < $cart->get_shipping_total() ) {

			if ( $cart->display_prices_including_tax() ) {
				$total = wc_price( $cart->shipping_total + $cart->shipping_tax_total );

				if ( $cart->shipping_tax_total > 0 && ! wc_prices_include_tax() ) {
					$total .= ' <small class="tax_label">' . WC()->countries->inc_tax_or_vat() . '</small>';
				}
			} else {
				$total = wc_price( $cart->shipping_total );

				if ( $cart->shipping_tax_total > 0 && wc_prices_include_tax() ) {
					$total .= ' <small class="tax_label">' . WC()->countries->ex_tax_or_vat() . '</small>';
				}
			}
		}
    	return $total;
}


// Register shortcode
function ak_order_search_form_shortcode() {
    ob_start(); // Start output buffering
    // Output the form
    ?>
    <form id="order-search-form">
        <?php wp_nonce_field('order_search', 'order_search_nonce'); ?>
        <div class="form-row">
            <label for="order_id"><?php echo __('Order ID', 'bymain-customization')?>:</label>
            <input type="text" name="order_id" id="order_id" input-order-id required>
        </div>

        <div class="form-row">
            <label for="phone"><?php _e('Phone', 'bymain-customization')?>:</label>
            <input type="text" name="phone" id="phone" input-phone required>
        </div>

		<button type="submit" class="order_search_button"><span class="button__text"><?php _e('Search', 'bymain-customization')?></span></button>
    </form>
    <div id="order-search-result"></div>
    <?php

    return ob_get_clean(); // Return the buffered content
}
add_shortcode('order_search_form', 'ak_order_search_form_shortcode');

// AJAX callback function
function order_search_ajax_callback() {
    check_ajax_referer('order_search', 'nonce');

    $order_id = isset($_POST['order_id']) ? sanitize_text_field($_POST['order_id']) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';

    // Perform order search
    $order = wc_get_order($order_id);

    if ( $order && substr($order->get_billing_phone(), -8) == substr($phone, -8) && $order->get_status() == 'sent-to-supplier' ) {
        $supplier_note = get_post_meta($order_id, 'supplier_note', true);
		if ( $supplier_note ) {
			global $wpdb;
			$supplier_note = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}supplier_notes WHERE id='{$supplier_note}'");

			echo sprintf(
				esc_html__( 'Order: #%1$d : %2$s', 'bymain-customization' ),
				$order_id,
				$supplier_note->date_range
			);
		} else {
			_e('Note not found.', 'bymain-customization');
		}
    } else {
        echo __('Order not found.', 'bymain-customization');
    }
    wp_die();
}
add_action('wp_ajax_order_search_ajax', 'order_search_ajax_callback');
add_action('wp_ajax_nopriv_order_search_ajax', 'order_search_ajax_callback');

add_filter( 'woocommerce_get_wp_query_args', function( $wp_query_args, $query_vars ){
    if ( isset( $query_vars['meta_query'] ) ) {
        $meta_query = isset( $wp_query_args['meta_query'] ) ? $wp_query_args['meta_query'] : [];
        $wp_query_args['meta_query'] = array_merge( $meta_query, $query_vars['meta_query'] );
    }
    return $wp_query_args;
}, 10, 2 );


add_filter('woocommerce_order_number', function($order_number, $order) {
    $legacy = $order->get_meta('_legacy_order_id');
    return $legacy ? $legacy : $order_number;
}, 10, 2);

function match_orders_by_email_total_date($importData, $articleData, $importOptions) {
    global $wpdb;

    // Get values from import file
    $billing_email = isset($importData['billing_email']) ? trim($importData['billing_email']) : '';
    $order_total   = isset($importData['order_total']) ? trim($importData['order_total']) : '';
    $order_date    = isset($importData['order_date']) ? trim($importData['order_date']) : '';

    // Sanity check: must have these values
    if (empty($billing_email) || empty($order_total) || empty($order_date)) return false;

    // Normalize date format if needed (optional)
    $order_date = date('Y-m-d', strtotime($order_date));

    // Query for existing WooCommerce order with matching email, total, and date
    $order_id = $wpdb->get_var($wpdb->prepare("
        SELECT p.ID
        FROM {$wpdb->posts} p
        JOIN {$wpdb->postmeta} m1 ON p.ID = m1.post_id
        JOIN {$wpdb->postmeta} m2 ON p.ID = m2.post_id
        WHERE p.post_type = 'shop_order'
        AND m1.meta_key = '_billing_email' AND m1.meta_value = %s
        AND m2.meta_key = '_order_total' AND m2.meta_value = %s
        AND DATE(p.post_date) = %s
        LIMIT 1
    ", $billing_email, $order_total, $order_date));

    return $order_id ? $order_id : false;
}

function sparxpres_loan_shortcode($atts) {

    require_once WP_PLUGIN_DIR . '/sparxpres-for-woocommerce/includes/sparxpres-utils.php';
    require_once WP_PLUGIN_DIR . '/sparxpres-for-woocommerce/includes/frontend/sparxpres-frontend.php';

    $atts = shortcode_atts([
        'price'      => '',
        'product_id' => '',
        'wrapper'    => 'simple',
        'is_product' => 'yes',
    ], $atts);

    // -----------------------------------------
    //  AUTO-DETECT PRODUCT ID IF NOT PROVIDED
    // -----------------------------------------
    if (empty($atts['product_id']) && is_product()) {
        global $product;
        if ($product && $product->get_id()) {
            $atts['product_id'] = $product->get_id();
        }
    }

    // -----------------------------------------
    // Resolve price from product ID
    // -----------------------------------------
    if (!$atts['price'] && $atts['product_id']) {
        $product = wc_get_product($atts['product_id']);
        if ($product) {
            $atts['price'] = ceil( wc_get_price_including_tax($product) );
        }
    }

    if (!$atts['price']) {
        return 'Missing price for Sparxpres.';
    }

    $price         = floatval($atts['price']);
    $wrapperType   = sanitize_text_field($atts['wrapper']);
    $isProductPage = ($atts['is_product'] === 'yes');


    // -------------------------------
    // 1) CREATE FRONTEND INSTANCE
    // -------------------------------
    $rootFile = WP_PLUGIN_DIR . '/sparxpres-for-woocommerce/sparxpres-for-woocommerce.php';
    $version  = '1.2.22'; // Plugin version

    $frontend = new SparxpresWebSaleFrontend($version, $rootFile);


    // -------------------------------
    // 2) Access private linkId
    // -------------------------------
    $ref_link = new ReflectionMethod($frontend, 'getLinkId');
    $ref_link->setAccessible(true);
    $linkId = $ref_link->invoke($frontend);

    if (empty($linkId)) {
        return "Invalid Sparxpres linkId.";
    }


    // -------------------------------
    // 3) Fetch loan info
    // -------------------------------
    $ref_loan = new ReflectionMethod($frontend, 'getLoanInformation');
    $ref_loan->setAccessible(true);
    $loanInfo = $ref_loan->invoke($frontend, $price);

    if (empty($loanInfo)) {
        return "Unable to fetch loan information.";
    }


    // -------------------------------
    // 4) Generate SPARXPRES HTML
    // -------------------------------
    $ref_content = new ReflectionMethod($frontend, 'get_loan_content');
    $ref_content->setAccessible(true);

    $html = $ref_content->invoke(
        $frontend,
        $linkId,
        $price,
        $loanInfo,
        $wrapperType,
        $isProductPage
    );


    // ------------------------------------
    // Force-load plugin CSS + JS
    // ------------------------------------
    wp_enqueue_style(
        'sparxpres-websale',
        plugins_url('assets/css/sparxpres-websale.css', $rootFile),
        array(),
        $version
    );

    wp_enqueue_script(
        'sparxpres-websale',
        plugins_url('assets/js/sparxpres-websale.js', $rootFile),
        array('jquery'),
        $version,
        false
    );

    return $html;
}

add_shortcode('sparxpres_loan', 'sparxpres_loan_shortcode');


//This code taken from main development site by AQ
add_action( 'woocommerce_after_shop_loop_item', 'add_content_after_addtocart_button_func' );

//3d config after add to cart
function add_content_after_addtocart_button_func() { 

   global $product; 
    $custom_design_url = get_post_meta( $product->id, '_custom_design_url', true ); 
    if(trim($custom_design_url)!=""){
        echo '<div class="threeD_btn_archive_wrap">'; //threeD_configurator_wrap
        echo '<a href="'.$custom_design_url.'" target="_blank">'. __( '3D Configure', 'bymain-customization' ) .'</a>';
        echo '</div>';
        echo '<div class=threeD_circle_colors></div>';
        
        
    }
    else{echo '<div class=catalog_non_threeD></div>';}
    //pris - garanti og tryg levering

    echo '<div class=cat_loop_after_buy>';
    echo '<div class=img1><img src="'. plugin_dir_url(__FILE__) . 'img/icop64x64_checked.png"></div>';
    echo '<div class=txt1>Prisgaranti</div>';
    echo '<div class=txt2>Tryg levering</div>';
    echo '<div class=img2><img src="'. plugin_dir_url(__FILE__) . 'img/shipped.png"></div>';

    echo '</div>';


}

//This code taken from main development site by AQ
function plant_tree_cart_function() {
   global $woocommerce;
   $cart_total = (int)WC()->cart->total;  //(int)$woocommerce->cart->get_cart_total();
  //echo 'total: '.$cart_total;
   
   if($cart_total>8000){
        echo '<div class="plant_wrap clearfix" style="margin-bottom:20px;">';
        echo '<div class="img"><img decoding="async" src="'. plugin_dir_url(__FILE__) . 'img/badge_Plant-et-Trae-Webstedsikon.png"></div> ';   
        echo '<div class="txt" style="width:auto;"><strong>Vi planter GRATIS et træ i den danske natur!</strong><br>- Dit køb er over <b style="color:#000;">8.000 kr.</b>, så vi planter GRATIS et nyt træ - vi gør noget for naturen.</div>';
        echo '</div>';       

   }
}
add_shortcode('plant_tree_cart', 'plant_tree_cart_function');



// Add custom textarea to the end of billing fields by AQ
add_filter('woocommerce_checkout_fields', 'add_custom_billing_field_last');

function add_custom_billing_field_last($fields) {
    // Add new field at the end of billing section
    $fields['billing']['billing_extra_details'] = array(
        'type'        => 'textarea',
        'label'       => __('Comment'),
        'placeholder' => __('Valgfrit felt (kan give lidt ekstra behandlingstid)'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'clear'       => true,
    );
    
    return $fields;
}

// Save custom billing field
add_action('woocommerce_checkout_update_order_meta', 'save_custom_billing_field');
function save_custom_billing_field($order_id){
    if (!empty($_POST['billing_extra_details'])) {
        update_post_meta($order_id, 'billing_extra_details', sanitize_textarea_field($_POST['billing_extra_details']));
    }
}

// Display in admin order page
add_action('woocommerce_admin_order_data_after_billing_address', 'show_custom_billing_field_admin', 10, 1);
function show_custom_billing_field_admin($order){
    $extra = get_post_meta($order->get_id(), 'billing_extra_details', true);
    if ($extra) {
        echo '<p><strong>Kommentar:</strong><br>' . nl2br(esc_html($extra)) . '</p>';
    }
}
