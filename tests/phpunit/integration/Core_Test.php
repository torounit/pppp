<?php
/**
 * Integration tests for the PPPP_Module_Core class.
 *
 * @package PPPP\Tests
 */

declare(strict_types=1);

namespace PPPP\Tests\Integration;

use PPPP_Util;
use ReflectionProperty;

/**
 * Class Core_Test
 *
 * @covers \PPPP_Module_Core
 */
class Core_Test extends \WP_UnitTestCase {

	/**
	 * Sets the default number of posts per page.
	 */
	public function set_up() {
		parent::set_up();
		update_option( 'posts_per_page', 10 );
	}

	/**
	 * Clears the post types and taxonomies cached by PPPP_Util.
	 */
	public function tear_down() {
		// PPPP_Util caches the registered post types and taxonomies.
		foreach ( array( 'post_types', 'taxonomies' ) as $name ) {
			$property = new ReflectionProperty( 'PPPP_Util', $name );
			if ( PHP_VERSION_ID < 80100 ) {
				$property->setAccessible( true );
			}
			$property->setValue( null, null );
		}
		parent::tear_down();
	}

	/**
	 * Number of posts the main query finds at a URL.
	 *
	 * @param string $url URL.
	 */
	private function count_posts_at( $url ) {
		$this->go_to( $url );

		// go_to() replaces the global query object.
		return count( $GLOBALS['wp_query']->posts );
	}

	/**
	 * A post type archive shows the number of posts set for the post type.
	 */
	public function test_post_type_archive() {
		register_post_type(
			'pppp_book',
			array(
				'public'      => true,
				'has_archive' => true,
			)
		);
		update_option( 'posts_per_page_of_cpt_pppp_book', 2 );
		self::factory()->post->create_many( 10, array( 'post_type' => 'pppp_book' ) );

		$this->assertSame( 2, $this->count_posts_at( get_post_type_archive_link( 'pppp_book' ) ) );
	}

	/**
	 * A custom taxonomy archive shows the number of posts set for the taxonomy.
	 */
	public function test_custom_taxonomy_archive() {
		register_taxonomy( 'pppp_genre', 'post', array( 'public' => true ) );
		update_option( 'posts_per_page_of_tax_pppp_genre', 3 );
		$term_id = self::factory()->term->create( array( 'taxonomy' => 'pppp_genre' ) );
		foreach ( self::factory()->post->create_many( 10 ) as $post_id ) {
			wp_add_object_terms( $post_id, $term_id, 'pppp_genre' );
		}

		$this->assertSame( 3, $this->count_posts_at( get_term_link( $term_id, 'pppp_genre' ) ) );
	}

	/**
	 * A category archive shows the number of posts set for categories.
	 */
	public function test_category_archive() {
		update_option( 'posts_per_page_of_tax_category', 4 );
		$term_id = self::factory()->category->create();
		self::factory()->post->create_many( 10, array( 'post_category' => array( $term_id ) ) );

		$this->assertSame( 4, $this->count_posts_at( get_category_link( $term_id ) ) );
	}

	/**
	 * A tag archive shows the number of posts set for tags.
	 */
	public function test_tag_archive() {
		update_option( 'posts_per_page_of_tax_post_tag', 5 );
		$term_id = self::factory()->tag->create();
		foreach ( self::factory()->post->create_many( 10 ) as $post_id ) {
			wp_add_object_terms( $post_id, $term_id, 'post_tag' );
		}

		$this->assertSame( 5, $this->count_posts_at( get_tag_link( $term_id ) ) );
	}

	/**
	 * An archive without its own setting shows the default number of posts per page.
	 */
	public function test_archive_without_setting_uses_default() {
		update_option( 'posts_per_page', 6 );
		$term_id = self::factory()->category->create();
		self::factory()->post->create_many( 10, array( 'post_category' => array( $term_id ) ) );

		$this->assertSame( 6, $this->count_posts_at( get_category_link( $term_id ) ) );
	}

	/**
	 * The home page keeps the default number of posts per page.
	 */
	public function test_home_is_not_affected() {
		update_option( 'posts_per_page_of_tax_category', 4 );
		self::factory()->post->create_many( 10 );

		$this->assertSame( 10, $this->count_posts_at( home_url( '/' ) ) );
	}
}
