<?php
/**
 * ACF field groups for every CPT plus the homepage content fields.
 *
 * Fields are registered in code (via acf_add_local_field_group) so they travel
 * with the theme and survive a database import. ACF is a hard dependency of the
 * project, but each helper degrades gracefully if the plugin is deactivated.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register all local field groups.
 */
function nexora_register_field_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	/* ---------------------------------------------------------------------
	 * Brands
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group( array(
		'key'                   => 'group_nexora_brand',
		'title'                 => __( 'Brand Details', 'nexora-gaming' ),
		'fields'                => array(
			array(
				'key'   => 'field_brand_name',
				'label' => __( 'Brand Name', 'nexora-gaming' ),
				'name'  => 'brand_name',
				'type'  => 'text',
				'required' => 1,
			),
			array(
				'key'   => 'field_brand_logo',
				'label' => __( 'Brand Logo', 'nexora-gaming' ),
				'name'  => 'brand_logo',
				'type'  => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'instructions'  => __( 'Square or wide PNG with a transparent background works best.', 'nexora-gaming' ),
			),
			array(
				'key'   => 'field_brand_description',
				'label' => __( 'Brand Description', 'nexora-gaming' ),
				'name'  => 'brand_description',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_brand_website',
				'label' => __( 'Brand Website', 'nexora-gaming' ),
				'name'  => 'brand_website',
				'type'  => 'url',
			),
			array(
				'key'           => 'field_brand_status',
				'label'         => __( 'Brand Status', 'nexora-gaming' ),
				'name'          => 'brand_status',
				'type'          => 'select',
				'choices'       => array(
					'active'   => __( 'Active', 'nexora-gaming' ),
					'inactive' => __( 'Inactive', 'nexora-gaming' ),
				),
				'default_value' => 'active',
			),
		),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'nexora_brand',
				),
			),
		),
		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'active'                => true,
	) );

	/* ---------------------------------------------------------------------
	 * Testimonials
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group( array(
		'key'    => 'group_nexora_testimonial',
		'title'  => __( 'Testimonial Details', 'nexora-gaming' ),
		'fields' => array(
			array(
				'key'      => 'field_testimonial_customer_name',
				'label'    => __( 'Customer Name', 'nexora-gaming' ),
				'name'     => 'customer_name',
				'type'     => 'text',
				'required' => 1,
			),
			array(
				'key'   => 'field_testimonial_customer_image',
				'label' => __( 'Customer Image', 'nexora-gaming' ),
				'name'  => 'customer_image',
				'type'  => 'image',
				'return_format' => 'id',
				'preview_size'  => 'thumbnail',
			),
			array(
				'key'      => 'field_testimonial_message',
				'label'    => __( 'Testimonial Message', 'nexora-gaming' ),
				'name'     => 'testimonial_message',
				'type'     => 'textarea',
				'rows'     => 4,
				'required' => 1,
			),
			array(
				'key'           => 'field_testimonial_rating',
				'label'         => __( 'Customer Rating', 'nexora-gaming' ),
				'name'          => 'customer_rating',
				'type'          => 'number',
				'min'           => 1,
				'max'           => 5,
				'default_value' => 5,
				'instructions'  => __( 'Whole number from 1 to 5.', 'nexora-gaming' ),
			),
			array(
				'key'           => 'field_testimonial_status',
				'label'         => __( 'Testimonial Status', 'nexora-gaming' ),
				'name'          => 'testimonial_status',
				'type'          => 'select',
				'choices'       => array(
					'active'   => __( 'Active', 'nexora-gaming' ),
					'inactive' => __( 'Inactive', 'nexora-gaming' ),
				),
				'default_value' => 'active',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'nexora_testimonial',
				),
			),
		),
	) );

	/* ---------------------------------------------------------------------
	 * Promotional banners
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group( array(
		'key'    => 'group_nexora_banner',
		'title'  => __( 'Banner Details', 'nexora-gaming' ),
		'fields' => array(
			array(
				'key'      => 'field_banner_title',
				'label'    => __( 'Banner Title', 'nexora-gaming' ),
				'name'     => 'banner_title',
				'type'     => 'text',
				'required' => 1,
			),
			array(
				'key'   => 'field_banner_description',
				'label' => __( 'Banner Description', 'nexora-gaming' ),
				'name'  => 'banner_description',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'           => 'field_banner_image',
				'label'         => __( 'Banner Image', 'nexora-gaming' ),
				'name'          => 'banner_image',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'instructions'  => __( 'Shown on the homepage promotional banner. 1600x800 or wider.', 'nexora-gaming' ),
			),
			array(
				'key'   => 'field_banner_button_text',
				'label' => __( 'Banner Button Text', 'nexora-gaming' ),
				'name'  => 'banner_button_text',
				'type'  => 'text',
				'default_value' => 'Shop the drop',
			),
			array(
				'key'   => 'field_banner_button_url',
				'label' => __( 'Banner Button URL', 'nexora-gaming' ),
				'name'  => 'banner_button_url',
				'type'  => 'url',
			),
			array(
				'key'           => 'field_banner_status',
				'label'         => __( 'Banner Status', 'nexora-gaming' ),
				'name'          => 'banner_status',
				'type'          => 'select',
				'choices'       => array(
					'active'   => __( 'Active', 'nexora-gaming' ),
					'inactive' => __( 'Inactive', 'nexora-gaming' ),
				),
				'default_value' => 'active',
			),
			array(
				'key'           => 'field_banner_placement',
				'label'         => __( 'Banner Placement', 'nexora-gaming' ),
				'name'          => 'banner_placement',
				'type'          => 'select',
				'choices'       => array(
					'homepage' => __( 'Homepage Promo Strip', 'nexora-gaming' ),
					'hero'     => __( 'Hero Background', 'nexora-gaming' ),
					'announce' => __( 'Announcement Bar', 'nexora-gaming' ),
				),
				'default_value' => 'homepage',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'nexora_banner',
				),
			),
		),
	) );

	/* ---------------------------------------------------------------------
	 * Services (Why choose us)
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group( array(
		'key'    => 'group_nexora_service',
		'title'  => __( 'Service Details', 'nexora-gaming' ),
		'fields' => array(
			array(
				'key'      => 'field_service_title',
				'label'    => __( 'Service Title', 'nexora-gaming' ),
				'name'     => 'service_title',
				'type'     => 'text',
				'required' => 1,
			),
			array(
				'key'           => 'field_service_icon',
				'label'         => __( 'Service Icon', 'nexora-gaming' ),
				'name'          => 'service_icon',
				'type'          => 'select',
				'choices'       => array(
					'truck'    => __( 'Truck — fast delivery', 'nexora-gaming' ),
					'shield'   => __( 'Shield — secure payment / warranty', 'nexora-gaming' ),
					'headset'  => __( 'Headset — customer support', 'nexora-gaming' ),
					'bolt'     => __( 'Bolt — performance', 'nexora-gaming' ),
					'medal'    => __( 'Medal — quality products', 'nexora-gaming' ),
					'refresh'  => __( 'Refresh — returns', 'nexora-gaming' ),
				),
				'default_value' => 'bolt',
			),
			array(
				'key'   => 'field_service_description',
				'label' => __( 'Service Description', 'nexora-gaming' ),
				'name'  => 'service_description',
				'type'  => 'textarea',
				'rows'  => 3,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'nexora_service',
				),
			),
		),
	) );

	/* ---------------------------------------------------------------------
	 * Store information
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group( array(
		'key'    => 'group_nexora_store',
		'title'  => __( 'Store Information', 'nexora-gaming' ),
		'fields' => array(
			array(
				'key'   => 'field_store_name',
				'label' => __( 'Store Name', 'nexora-gaming' ),
				'name'  => 'store_name',
				'type'  => 'text',
				'default_value' => 'Nexora Gaming',
			),
			array(
				'key'           => 'field_store_logo',
				'label'         => __( 'Store Logo', 'nexora-gaming' ),
				'name'          => 'store_logo',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
			),
			array(
				'key'   => 'field_store_description',
				'label' => __( 'Store Description', 'nexora-gaming' ),
				'name'  => 'store_description',
				'type'  => 'textarea',
				'rows'  => 4,
			),
			array(
				'key'   => 'field_store_email',
				'label' => __( 'Contact Email', 'nexora-gaming' ),
				'name'  => 'store_email',
				'type'  => 'email',
			),
			array(
				'key'   => 'field_store_phone',
				'label' => __( 'Contact Number', 'nexora-gaming' ),
				'name'  => 'store_phone',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_store_address',
				'label' => __( 'Store Address', 'nexora-gaming' ),
				'name'  => 'store_address',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_store_hours',
				'label' => __( 'Store Hours', 'nexora-gaming' ),
				'name'  => 'store_hours',
				'type'  => 'text',
				'default_value' => 'Mon–Sat, 9:00 AM – 8:00 PM',
			),
			array(
				'key'   => 'field_store_facebook',
				'label' => __( 'Facebook URL', 'nexora-gaming' ),
				'name'  => 'store_facebook',
				'type'  => 'url',
			),
			array(
				'key'   => 'field_store_instagram',
				'label' => __( 'Instagram URL', 'nexora-gaming' ),
				'name'  => 'store_instagram',
				'type'  => 'url',
			),
			array(
				'key'   => 'field_store_tiktok',
				'label' => __( 'TikTok URL', 'nexora-gaming' ),
				'name'  => 'store_tiktok',
				'type'  => 'url',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'nexora_store',
				),
			),
		),
	) );

	/* ---------------------------------------------------------------------
	 * Homepage content (options page)
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group( array(
		'key'    => 'group_nexora_homepage',
		'title'  => __( 'Homepage Content', 'nexora-gaming' ),
		'fields' => array(
			array(
				'key'   => 'field_hero_headline',
				'label' => __( 'Hero Headline', 'nexora-gaming' ),
				'name'  => 'hero_headline',
				'type'  => 'text',
				'default_value' => 'LEVEL UP YOUR GAMING EXPERIENCE.',
			),
			array(
				'key'   => 'field_hero_subtext',
				'label' => __( 'Hero Description', 'nexora-gaming' ),
				'name'  => 'hero_subtext',
				'type'  => 'textarea',
				'rows'  => 3,
				'default_value' => 'Competition-grade keyboards, mice, headsets and controllers — tuned for the players who refuse to lose. Free shipping nationwide on orders over ₱3,000.',
			),
			array(
				'key'           => 'field_hero_image',
				'label'         => __( 'Hero Background Image', 'nexora-gaming' ),
				'name'          => 'hero_image',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'large',
			),
			array(
				'key'   => 'field_hero_primary_text',
				'label' => __( 'Primary Button Text', 'nexora-gaming' ),
				'name'  => 'hero_primary_text',
				'type'  => 'text',
				'default_value' => 'Shop Now',
			),
			array(
				'key'   => 'field_hero_primary_url',
				'label' => __( 'Primary Button URL', 'nexora-gaming' ),
				'name'  => 'hero_primary_url',
				'type'  => 'text',
				'default_value' => '/shop/',
			),
			array(
				'key'   => 'field_hero_secondary_text',
				'label' => __( 'Secondary Button Text', 'nexora-gaming' ),
				'name'  => 'hero_secondary_text',
				'type'  => 'text',
				'default_value' => 'Explore Collection',
			),
			array(
				'key'   => 'field_hero_secondary_url',
				'label' => __( 'Secondary Button URL', 'nexora-gaming' ),
				'name'  => 'hero_secondary_url',
				'type'  => 'text',
				'default_value' => '/product-category/gaming-keyboards/',
			),
			array(
				'key'   => 'field_announcement_text',
				'label' => __( 'Announcement Bar Text', 'nexora-gaming' ),
				'name'  => 'announcement_text',
				'type'  => 'text',
				'default_value' => 'FREE SHIPPING on orders over ₱3,000 · Use code NEXORA10 for 10% off your first order',
			),
			array(
				'key'   => 'field_newsletter_heading',
				'label' => __( 'Newsletter Heading', 'nexora-gaming' ),
				'name'  => 'newsletter_heading',
				'type'  => 'text',
				'default_value' => 'Join the Nexora Squad',
			),
			array(
				'key'   => 'field_newsletter_text',
				'label' => __( 'Newsletter Description', 'nexora-gaming' ),
				'name'  => 'newsletter_text',
				'type'  => 'textarea',
				'rows'  => 2,
				'default_value' => 'Early access to limited drops, restock alerts and members-only discounts. No spam, ever.',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'nexora-homepage',
				),
			),
		),
	) );
}
add_action( 'acf/init', 'nexora_register_field_groups' );

/**
 * Homepage content options page, managed through ACF.
 */
function nexora_acf_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( array(
		'page_title'  => __( 'Homepage Content', 'nexora-gaming' ),
		'menu_title'  => __( 'Homepage Content', 'nexora-gaming' ),
		'menu_slug'   => 'nexora-homepage',
		'parent_slug' => 'themes.php',
		'capability'  => 'edit_posts',
		'icon_url'    => 'dashicons-layout',
		'redirect'    => false,
		'position'    => 61,
	) );
}
add_action( 'acf/init', 'nexora_acf_options_page' );
