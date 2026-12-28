<?php

namespace Netivo\Module\WooCommerce\Filters\Widget;

use Automattic\WooCommerce\Internal\ProductAttributesLookup\Filterer;
use Netivo\Module\WooCommerce\AlternateCategories\Product;use WC_Query;
use WP_Meta_Query;
use WP_Tax_Query;
use WP_Term_Query;
use WP_Widget;

class Filters extends WP_Widget {

    protected $is_alternate_category = false;
	public function __construct() {
		parent::__construct( 'netivo_filters', 'Netivo - Filtry produktowe', [ 'description' => __( 'Wyświetla widget z możliwością filtrowania produktów.', 'netivo' ) ] );
        if(class_exists('Netivo\Module\WooCommerce\AlternateCategories\Module')) {
            $this->is_alternate_category = true;
        }
	}

	/**
	 * Wyświetla formularz edycji widgetu.
	 *
	 * @param array $instance Instancja ustawień widgetu.
	 *
	 * @return void
	 */
	public function form( $instance ) {
		$values = ( isset( $instance['filters'] ) ) ? $instance['filters'] : [];
        $form = (isset($instance['form'])) ? $instance['form'] : false;
        $always_show = (isset($instance['always_show'])) ? $instance['always_show'] : false;
		if ( function_exists( 'WC' ) ) {
			?>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'filters' ) ); ?>">Wybierz filtry, które chcesz
                    włączyć</label>
                <select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'filters' ) ); ?>"
                        name="<?php echo esc_attr( $this->get_field_name( 'filters' ) ); ?>[]" multiple>
                    <option value="category" <?php echo ( ! empty( $values ) && in_array( 'category', $values ) ) ? 'selected' : ''; ?>>
                        Kategorie
                    </option>
                    <option value="brand" <?php echo ( ! empty( $values ) && in_array( 'brand', $values ) ) ? 'selected' : ''; ?>>
                        Marki
                    </option>
                    <option value="availability" <?php echo ( ! empty( $values ) && in_array( 'availability', $values ) ) ? 'selected' : ''; ?>>
                        Dostępność
                    </option>
                    <option value="promotion" <?php echo ( ! empty( $values ) && in_array( 'promotion', $values ) ) ? 'selected' : ''; ?>>
                        Promocja
                    </option>
                    <option value="attributes" <?php echo ( ! empty( $values ) && in_array( 'attributes', $values ) ) ? 'selected' : ''; ?>>
                        Atrybuty
                    </option>
                    <option value="price" <?php echo ( ! empty( $values ) && in_array( 'price', $values ) ) ? 'selected' : ''; ?>>
                        Cena
                    </option>
                </select>
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'form' ) ); ?>">
                    <input type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'form' ) ); ?>" value="1" <?php echo ($form) ? 'checked' : ''; ?>/> Zatwierdzanie przyciskiem
                </label>
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'always_show' ) ); ?>">
                    <input type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'always_show' ) ); ?>" value="1" <?php echo ($always_show) ? 'checked' : ''; ?>/> Zawsze pokazuj
                </label>
            </p>
			<?php
		} else {
			echo '<p>Aby włączyć filtry produktrowe, musisz mieć aktywną wtyczkę WooCommerce.</p>';
		}
	}

	/**
	 * Zapisuje ustawienia widgetu.
	 *
	 * @param array $new_instance Nowa instancja z ustawieniami widgetu.
	 * @param array $old_instance Stara instancja z ustawieniami widgetu.
	 *
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$instance            = $old_instance;
		$instance['filters'] = $new_instance['filters'];
		$instance['form'] = ($new_instance['form'] == 1);
		$instance['always_show'] = ($new_instance['always_show'] == 1);

		return $instance;
	}

	/**
	 * Output widget.
	 *
	 * @param array $args Arguments.
	 * @param array $instance Widget instance.
	 *
	 * @see WP_Widget
	 *
	 */
	public function widget( $args, $instance ) {
		global $wp;
		if ( empty( $instance['filters'] ) ) {
			return;
		}

        $form = (!empty($instance['form']));
        $always_show = (!empty($instance['always_show']));


		$show_categories   = in_array( 'category', $instance['filters'] );
		$show_attributes   = in_array( 'attributes', $instance['filters'] );
		$show_availability = in_array( 'availability', $instance['filters'] );
		$show_promotion    = in_array( 'promotion', $instance['filters'] );
		$show_price        = in_array( 'price', $instance['filters'] );
		$show_brand        = in_array( 'brand', $instance['filters'] );

		if ( ! $show_categories && ! $show_attributes && ! $show_availability && ! $show_promotion && ! $show_price && ! $show_brand ) {
			return;
		}

		if ( ! function_exists( 'WC' ) ) {
			return;
		}

        if( ! $always_show ) {
            if ( ! is_shop() && ! is_product_taxonomy() && ! is_product_category() ) {
			    return;
		    }
        }

		?>
        <?php if($form) : ?>
            <?php
                 global $wp;
                $form_action =  home_url( $wp->request );
                $position = strpos( $form_action , '/page' );
                $form_action = ( $position ) ? substr( $form_action, 0, $position ) : $form_action;
            ?>
            <form method="get" class="netivo-filters js-filter-box" action="<?php echo $form_action; ?>">
        <?php else : ?>
            <div class="netivo-filters js-filter-box">
        <?php endif; ?>
			<?php if ( $show_categories ) : ?>
				<?php $this->print_category_filter(); ?>
			<?php endif; ?>
			<?php if ( $show_brand ) : ?>
				<?php $this->print_brand_filter( $form ); ?>
			<?php endif; ?>
			<?php if ( $show_availability ) : ?>
				<?php $this->print_availability_filter($form); ?>
			<?php endif; ?>
			<?php if ( $show_promotion ) : ?>
				<?php $this->print_promotion_filter($form); ?>
			<?php endif; ?>
			<?php if ( $show_attributes ) : ?>
				<?php $this->print_attributes_filter($form); ?>
			<?php endif; ?>
			<?php if ( $show_price ) : ?>
				<?php $this->print_price_filter(); ?>
			<?php endif; ?>
		<?php if($form) : ?>
		    <?php if(!empty($_GET['s'])) : ?>
                <input type="hidden" name="s" value="<?= $_GET['s']; ?>"/>
            <?php endif; ?>
            <button type="submit" class="netivo-filters__button js-filters-submit">
                <?php echo __('Filtruj', 'netivo'); ?>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.0001 20C10.7167 20 10.4792 19.9042 10.2876 19.7125C10.0959 19.5208 10.0001 19.2833 10.0001 19V13L4.20008 5.6C3.95008 5.26667 3.91258 4.91667 4.08758 4.55C4.26258 4.18333 4.56675 4 5.00008 4H19.0001C19.4334 4 19.7376 4.18333 19.9126 4.55C20.0876 4.91667 20.0501 5.26667 19.8001 5.6L14.0001 13V19C14.0001 19.2833 13.9042 19.5208 13.7126 19.7125C13.5209 19.9042 13.2834 20 13.0001 20H11.0001ZM12.0001 12.3L16.9501 6H7.05008L12.0001 12.3Z" fill="white"/>
                </svg>
            </button>
            </form>
        <?php else : ?>
            </div>
        <?php endif; ?>
		<?php
	}

	public function print_category_filter() {
		$parent     = 0;
		$current_id = 0;
		$current    = null;
		if ( is_product_category() ) {
			$current    = get_queried_object();
			$current_id = $current->term_id;
			$parent     = $current->parent;
		}

		$category_query = new WP_Term_Query( [
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'     => $parent,
			'pad_counts' => false,
			'exclude'    => [ get_option( 'default_product_cat' ) ]
		] );
		$categories     = array();
		foreach ( $category_query->get_terms() as $category ) {
			$hide = get_term_meta( $category->term_id, '_hide_category', true );
			if ( empty( $hide ) ) {
				$count             = $this->get_term_count( $category->term_id );
                $t_link = get_term_link($category->term_id, 'product_cat');
                if(is_search()) {
                    $t_link = add_query_arg('s', get_search_query(), $t_link);
                }
				$tmp               = [
					'id'            => $category->term_id,
					'count'         => 0,
					'name'          => $category->name,
					'active'        => ( ! empty( $current ) && $current->term_id == $category->term_id ),
					'link' => $t_link,
					'subcategories' => []
				];

                if($current_id === $category->term_id){
                    $subcategories     = [];
                    $subcategory_query = new WP_Term_Query( [
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => false,
                        'parent'     => $category->term_id,
                        'pad_counts' => false,
                        'exclude'    => [ get_option( 'default_product_cat' ) ]
                    ] );
                    foreach ( $subcategory_query->get_terms() as $subcategory ) {
                        $sub_hide = get_term_meta( $subcategory->term_id, '_hide_category', true );
                        if ( empty( $sub_hide ) ) {
                            $st_link = get_term_link($subcategory->term_id, 'product_cat');
                            if(is_search()) {
                                $st_link = add_query_arg('s', get_search_query(), $st_link);
                            }
                            $stmp = [
                                'id'    => $subcategory->term_id,
                                'count' => $this->get_term_count( $subcategory->term_id ),
                                'name'  => $subcategory->name,
                                'link'  => $st_link,
                            ];
                            if ( $stmp['count'] > 0 ) {
                                $subcategories[] = $stmp;
                            }
                        }
                    }
                    $tmp['subcategories'] = $subcategories;
                }
				$tmp['count']         = $count;
				if ( $count > 0 ) {
					$categories[] = $tmp;
				}
			}
		}
        $parent_obj = null;
		if ( ! empty( $parent ) ) {
			$pt = get_term( $parent );
            $p_link = get_term_link($parent, 'product_cat');
            if(is_search()) {
                $p_link = add_query_arg('s', get_search_query(), $p_link);
            }
            $parent_obj = [
                'id' => $parent,
                'link' => $p_link,
                'name' => $pt->name
            ];
		}

        if( apply_filters('netivo/widget/filters/alternate-tree', $this->is_alternate_category) ) {
            $manufacturer = null;
            if(is_tax('product_brand')){
                $manufacturer = get_queried_object();
            } elseif(is_product_category()){
                $manufacturer = get_query_var('manufacturer');
                if(!empty($manufacturer)){
                    $manufacturer = get_term_by('slug', $manufacturer, 'product_brand');
                }
            }
            if(!empty($manufacturer)){
                foreach($categories as $key => &$category) {
                    $category['link'] = Product::replace_home_with_manufacturer($category['link'], $manufacturer->slug);
                    $category['name'] = $category['name'] . ' ' . $manufacturer->name;
                    if(!empty($category['subcategories'])){
                        foreach($category['subcategories'] as $subcat_key => &$subcat) {
                            $subcat['link'] = Product::replace_home_with_manufacturer($subcat['link'], $manufacturer->slug);
                            $subcat['name'] = $subcat['name'] . ' ' . $manufacturer->name;
                        }
                    }
                }
                if($parent_obj == null){
                    $parent_obj = [
                        'id' => 0,
                        'link' => get_term_link($manufacturer->term_id, 'product_brand'),
                        'name' => $manufacturer->name
                    ];
                } else {
                    $parent_obj['link'] = Product::replace_home_with_manufacturer($parent_obj['link'], $manufacturer->slug);
                    $parent_obj['name'] = $parent_obj['name'] . ' ' . $manufacturer->name;
                }
            }
        }

        $categories = apply_filters( 'netivo/widget/filters/categories', $categories );
        $parent_obj = apply_filters( 'netivo/widget/filters/parent', $parent_obj );

		if ( ! empty( $categories ) ) {
			wc_get_template( 'widget/filters-category.php', [ 'categories' => $categories, 'parent' => $parent_obj ] );
		}
	}

	public function print_attributes_filter( $form ): void {
		$enabled_filters = get_option( '_nt_filters', [] );

		if ( is_product_category() ) {
			$category = get_queried_object();
			$filters = $this->get_term_filters($category, $enabled_filters);
			if ( empty( $filters ) && ! empty( $_GET['s'] ) ) {
				$filters = ( array_key_exists( 'search', $enabled_filters ) ) ? $enabled_filters['search'] : [];
			}
			$atr     = get_query_var( 'atr' );
			$atr_val = get_query_var( 'atr_val' );
			if ( ! empty( $atr ) && ! empty( $atr_val ) ) {
				$term = get_term_by( 'slug', $atr_val, wc_attribute_taxonomy_name( $atr ) );
				if ( ! empty( $term ) ) {
					$id = array_search( $atr, $filters );
					if ( $id !== false ) {
						unset( $filters[ $id ] );
					}
				}
			}
		} else {
			if ( ! empty( $_GET['s'] ) ) {
				$filters = ( array_key_exists( 'search', $enabled_filters ) ) ? $enabled_filters['search'] : [];
			}
		}

		if ( ! empty( $filters ) ) {
			$final_filters = [];
			foreach ( $filters as $filter ) {
				$tmp = $this->get_attribute_filter( $filter );
				if ( ! empty( $tmp ) ) {
					$final_filters[] = $tmp;
				}
			}
			if ( ! empty( $final_filters ) ) {
				wc_get_template( 'widget/filters-attributes.php', [ 'filters' => $final_filters, 'form' => $form ] );
			}
		}
	}

	public function get_attribute_filter( $attribute ): ?array {
		$attribute_array      = array();
		$attribute_taxonomies = wc_get_attribute_taxonomies();

		if ( ! empty( $attribute_taxonomies ) ) {
			foreach ( $attribute_taxonomies as $tax ) {
				if ( taxonomy_exists( wc_attribute_taxonomy_name( $tax->attribute_name ) ) ) {
					$attribute_array[ $tax->attribute_name ] = $tax->attribute_label;
				}
			}
		}

		$taxonomy = wc_attribute_taxonomy_name( $attribute );
		$terms    = get_terms( $taxonomy, [
			'hide_empty' => '1',
			'orderby'    => 'name',
			'order'      => 'ASC',
		] );

		$term_counts = $this->get_filtered_term_product_counts( wp_list_pluck( $terms, 'term_id' ), $taxonomy, 'or' );

		$_chosen_attributes = WC_Query::get_layered_nav_chosen_attributes();

		$result_array            = [];
		$tmp_option_count        = 0;
		$tmp_option_active_count = 0;
		$tmp_options_active      = [];
		$tmp_options_all         = [];

		$current_values     = isset( $_chosen_attributes[ $taxonomy ]['terms'] ) ? $_chosen_attributes[ $taxonomy ]['terms'] : array();
		$filter_name        = 'filter_' . str_replace( 'pa_', '', $taxonomy );
		$base_page_url      = $this->get_current_page_url();
		$base_filter_link   = remove_query_arg( $filter_name, $base_page_url );
		$current_term_slug  = $this->get_current_term_slug();
		$base_filter_values = isset( $_GET[ $filter_name ] ) ? explode( ',', wc_clean( wp_unslash( $_GET[ $filter_name ] ) ) ) : array(); // WPCS: input var ok, CSRF ok.
		$base_filter_values = array_map( 'sanitize_title', $base_filter_values );
		$query_type_key     = 'query_type_' . sanitize_title( str_replace( 'pa_', '', $taxonomy ) );

		arsort( $term_counts );

		$slice = 5;

		$maxes = array_slice( $term_counts, 0, $slice, true );

		foreach ( $terms as $term ) {

			$option_is_set = in_array( $term->slug, $current_values, true );

			$current_filter = $base_filter_values;

			if ( ! in_array( $term->slug, $current_filter, true ) ) {
				$current_filter[] = $term->slug;
			}

			$link = $base_filter_link;

			// Add current filters to URL.
			foreach ( $current_filter as $key => $value ) {
				// Exclude query arg for current term archive term.
				if ( $value === $current_term_slug ) {
					unset( $current_filter[ $key ] );
				}

				// Exclude self so filter can be unset on click.
				if ( $option_is_set && $value === $term->slug ) {
					unset( $current_filter[ $key ] );
				}
			}

			if ( ! empty( $current_filter ) ) {
				asort( $current_filter );
				$link = add_query_arg( $filter_name, implode( ',', $current_filter ), $link );

				// Add Query type Arg to URL.
				if ( ! ( 1 === count( $current_filter ) && $option_is_set ) ) {
					$link = add_query_arg( $query_type_key, 'or', $link );
				}
				$link = str_replace( '%2C', ',', $link );
			}
			$link = esc_url( apply_filters( 'woocommerce_layered_nav_link', $link, $term, $taxonomy ) );

			$tmp_option = [];

			if ( array_key_exists( $term->term_id, $term_counts ) && $term_counts[ $term->term_id ] > 0 ) {
				$tmp_option_count ++;

				$tmp_option['id']     = $term->term_id;
				$tmp_option['slug']   = $term->slug;
				$tmp_option['link']   = $link;
				$tmp_option['is_set'] = $option_is_set;
				$tmp_option['name']   = $term->name;
				$tmp_option['count']  = $term_counts[ $term->term_id ];
				$tmp_option['active'] = ( $option_is_set || array_key_exists( $term->term_id, $maxes ) );

				$tmp_options_all[] = $tmp_option;

				if ( $option_is_set ) {
					$tmp_option_active_count ++;
					$tmp_options_active[] = $tmp_option;
				}
			}
		}
		$result_array['filter_name']         = $attribute_array[ $attribute ];
		$result_array['input_name']          = $filter_name;
		$result_array['taxonomy']            = $taxonomy;
		$result_array['filter_option_count'] = $tmp_option_count;
		$result_array['count_show']          = ( $tmp_option_active_count < 5 ) ? 5 : 8;
		$result_array['options_active']      = $tmp_options_active;
		$result_array['options_all']         = $tmp_options_all;

		if ( ! empty( $result_array['filter_option_count'] ) ) {
			return $result_array;
		}

		return null;
	}

	public function print_availability_filter( $form ): void {

		$availabilities = [
			'yes' => 'Dostępne',
			'no'  => 'Niedostępne'
		];

		$options = [];

		foreach ( $availabilities as $key => $value ) {
			$cf   = ! empty( $_GET['filter_availability'] ) ? explode( ',', wc_clean( wp_unslash( $_GET['filter_availability'] ) ) ) : array();
			$link = remove_query_arg( 'filter_availability', $this->get_current_page_url() );

			$is_set = false;
			if ( in_array( $key, $cf ) ) {
				$is_set = true;
			}

			if ( ! in_array( $key, $cf ) ) {
				$cf[] = $key;
			}

			foreach ( $cf as $k => $v ) {
				if ( $is_set && $key == $v ) {
					unset( $cf[ $k ] );
				}
			}
			if ( ! empty( $cf ) ) {
				$link = add_query_arg( 'filter_availability', implode( ',', $cf ), $link );
			}

			$option    = [
				'id'     => $key,
				'name'   => $value,
				'link'   => $link,
				'active' => $is_set,
				'is_set' => true,
				'count'  => $this->get_availability_count( $key ),
			];
			$options[] = $option;
		}

        $options = apply_filters('netivo/widget/filters/availability-options', $options);

		wc_get_template( 'widget/filters-availability.php', [
			'filters' => [
				'filters'             => $options,
				'filter_option_count' => count( $options ),
				'count_show'          => count( $options ),
			],
			'form'    => $form,
		] );
	}

	/**
	 * Counts published products by stock status for the availability filter's
	 * per-option counter. Not scoped to the current category/search context
	 * (unlike attribute term counts) — a lightweight global count is enough
	 * here since availability only ever has the two fixed yes/no options.
	 */
	protected function get_availability_count( string $key ): int {
		static $counts = [];

		$stock_status = ( 'yes' === $key ) ? 'instock' : 'outofstock';

		if ( isset( $counts[ $stock_status ] ) ) {
			return $counts[ $stock_status ];
		}

		$cache_key = 'nt_filters_availability_' . $stock_status;
		$cached    = wp_cache_get( $cache_key, 'netivo_filters' );

		if ( false !== $cached ) {
			$counts[ $stock_status ] = (int) $cached;
			return $counts[ $stock_status ];
		}

		global $wpdb;

		$count = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->prefix}wc_product_meta_lookup l ON l.product_id = p.ID
				WHERE p.post_type = 'product' AND p.post_status = 'publish' AND l.stock_status = %s",
				$stock_status
			)
		);

		wp_cache_set( $cache_key, $count, 'netivo_filters', 5 * MINUTE_IN_SECONDS );
		$counts[ $stock_status ] = $count;

		return $count;
	}

	public function print_promotion_filter( $form ): void {

		$promotions = [
			'yes' => 'Tak',
			'no'  => 'Nie'
		];

		$options = [];

        $active_filters = ! empty( $_GET['filter_promotion'] ) ? explode( ',', wc_clean( wp_unslash( $_GET['filter_promotion'] ) ) ) : array();

		foreach ( $promotions as $key => $value ) {
			$cf   = $active_filters;
			$link = remove_query_arg( 'filter_promotion', $this->get_current_page_url() );

			$is_set = false;
			if ( in_array( $key, $cf ) ) {
				$is_set = true;
			}

			if ( ! in_array( $key, $cf ) ) {
				$cf[] = $key;
			}

			foreach ( $cf as $k => $v ) {
				if ( $is_set && $key == $v ) {
					unset( $cf[ $k ] );
				}
			}
			if ( ! empty( $cf ) ) {
				$link = add_query_arg( 'filter_promotion', implode( ',', $cf ), $link );
			}

			$option    = [
				'id'     => $key,
				'name'   => $value,
				'link'   => $link,
				'active' => $is_set
			];
			$options[] = $option;
		}

		wc_get_template( 'widget/filters-promotion.php', [ 'filters' => $options, 'active_filters' => $active_filters, 'form' => $form ] );
	}

	/**
	 * Prints the brand (product_brand) filter.
	 *
	 * Filtering itself is done by WooCommerce core Brands, which reads the
	 * `filter_product_brand` query arg (comma separated term IDs) and adds it to the
	 * main product tax query — this method only builds the options and links.
	 *
	 * @param bool $form Whether the widget works in submit-button mode.
	 *
	 * @return void
	 */
	public function print_brand_filter( $form ): void {
		$taxonomy = 'product_brand';

		if ( ! taxonomy_exists( $taxonomy ) ) {
			return;
		}

		// On a brand archive the listing is already narrowed to a single brand.
		if ( is_tax( $taxonomy ) ) {
			return;
		}

		// Same for AlternateCategories "category + manufacturer" pages.
		if ( apply_filters( 'netivo/widget/filters/alternate-tree', $this->is_alternate_category ) && is_product_category() && ! empty( get_query_var( 'manufacturer' ) ) ) {
			return;
		}

		$terms = get_terms( [
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		] );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return;
		}

		$term_counts    = $this->get_brand_term_counts( wp_list_pluck( $terms, 'term_id' ) );
		$current_values = $this->get_chosen_brands();
		$base_link      = remove_query_arg( 'filter_product_brand', $this->get_current_page_url() );

		// The most popular brands are visible by default, the rest is behind "show more".
		$visible_count = (int) apply_filters( 'netivo/widget/filters/brand-visible-count', 5 );
		$sorted_counts = $term_counts;
		arsort( $sorted_counts );
		$top_brands = array_slice( $sorted_counts, 0, $visible_count, true );

		$options = [];
		foreach ( $terms as $term ) {
			if ( empty( $term_counts[ $term->term_id ] ) ) {
				continue;
			}

			$option_is_set = in_array( $term->term_id, $current_values, true );

			// Toggle the current term in the list of chosen brands.
			$new_values = $option_is_set ? array_diff( $current_values, [ $term->term_id ] ) : array_merge( $current_values, [ $term->term_id ] );
			sort( $new_values );

			$link = $base_link;
			if ( ! empty( $new_values ) ) {
				$link = add_query_arg( 'filter_product_brand', implode( ',', $new_values ), $link );
				$link = str_replace( '%2C', ',', $link );
			}

			$options[] = [
				'id'     => $term->term_id,
				'slug'   => $term->slug,
				'name'   => $term->name,
				'link'   => esc_url( $link ),
				'count'  => $term_counts[ $term->term_id ],
				'is_set' => $option_is_set,
				'active' => ( $option_is_set || array_key_exists( $term->term_id, $top_brands ) ),
			];
		}

		$options = apply_filters( 'netivo/widget/filters/brand-options', $options );

		if ( empty( $options ) ) {
			return;
		}

		wc_get_template( 'widget/filters-brand.php', [
			'filters' => [
				'options'        => $options,
				'options_active' => array_values( array_filter( $options, fn( $o ) => $o['is_set'] ) ),
				'has_hidden'     => ! empty( array_filter( $options, fn( $o ) => ! $o['active'] ) ),
			],
			'form'    => $form,
		] );
	}

	/**
	 * Returns brand term IDs chosen in the `filter_product_brand` query arg.
	 *
	 * @return int[]
	 */
	protected function get_chosen_brands(): array {
		if ( empty( $_GET['filter_product_brand'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return [];
		}

		$values = array_map( 'absint', explode( ',', wc_clean( wp_unslash( $_GET['filter_product_brand'] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		return array_values( array_unique( array_filter( $values ) ) );
	}

	/**
	 * Counts products per brand in the current listing context (category, search,
	 * other tax/meta filters). The brand clause itself is removed from the main tax
	 * query, so brands combine with OR — the count shows what you get after adding
	 * the brand to the selection.
	 *
	 * Based on WC_Widget_Brand_Nav::get_filtered_term_product_counts().
	 *
	 * @param int[] $term_ids Brand term IDs.
	 *
	 * @return array<int,int> Map of term_id => product count.
	 */
	protected function get_brand_term_counts( array $term_ids ): array {
		global $wpdb;

		if ( empty( $term_ids ) ) {
			return [];
		}

		$tax_query = WC_Query::get_main_tax_query();
		foreach ( $tax_query as $key => $query ) {
			if ( is_array( $query ) && isset( $query['taxonomy'] ) && 'product_brand' === $query['taxonomy'] ) {
				unset( $tax_query[ $key ] );
			}
		}

		$meta_query     = new WP_Meta_Query( WC_Query::get_main_meta_query() );
		$tax_query      = new WP_Tax_Query( $tax_query );
		$meta_query_sql = $meta_query->get_sql( 'post', $wpdb->posts, 'ID' );
		$tax_query_sql  = $tax_query->get_sql( $wpdb->posts, 'ID' );
		$search_sql     = WC_Query::get_main_search_query_sql();

		$query             = [];
		$query['select']   = "SELECT COUNT( DISTINCT {$wpdb->posts}.ID ) AS term_count, brand_tt.term_id AS term_count_id";
		$query['from']     = "FROM {$wpdb->posts}";
		$query['join']     = "
			INNER JOIN {$wpdb->term_relationships} AS brand_tr ON {$wpdb->posts}.ID = brand_tr.object_id
			INNER JOIN {$wpdb->term_taxonomy} AS brand_tt ON brand_tr.term_taxonomy_id = brand_tt.term_taxonomy_id AND brand_tt.taxonomy = 'product_brand'
			" . $tax_query_sql['join'] . $meta_query_sql['join'];
		$query['where']    = "
			WHERE {$wpdb->posts}.post_type IN ( 'product' )
			AND {$wpdb->posts}.post_status = 'publish'
			" . $tax_query_sql['where'] . $meta_query_sql['where'] . '
			AND brand_tt.term_id IN (' . implode( ',', array_map( 'absint', $term_ids ) ) . ')
		';
		if ( $search_sql ) {
			$query['where'] .= ' AND ' . $search_sql;
		}
		$query['group_by'] = 'GROUP BY brand_tt.term_id';

		$sql       = implode( ' ', $query );
		$cache_key = 'nt_filters_brand_counts_' . md5( $sql );
		$cached    = wp_cache_get( $cache_key, 'netivo_filters' );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		$results = $wpdb->get_results( $sql, ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$counts  = array_map( 'absint', wp_list_pluck( $results, 'term_count', 'term_count_id' ) );

		wp_cache_set( $cache_key, $counts, 'netivo_filters', 5 * MINUTE_IN_SECONDS );

		return $counts;
	}

    public function print_price_filter(): void {
        $prices = $this->get_filtered_price();
        if( ! empty( $prices->min_price ) && ! empty( $prices->max_price ) ) {
            $min    = floor( $prices->min_price );
            $max    = ceil( $prices->max_price );

            $min_price = isset( $_GET['min_price'] ) ? wc_clean( wp_unslash( $_GET['min_price'] ) ) : apply_filters( 'woocommerce_price_filter_widget_min_amount', $min ); // WPCS: input var ok, CSRF ok.
            $max_price = isset( $_GET['max_price'] ) ? wc_clean( wp_unslash( $_GET['max_price'] ) ) : apply_filters( 'woocommerce_price_filter_widget_max_amount', $max ); // WPCS: input var ok, CSRF ok.

            $ignore = ['min_price', 'max_price'];
            foreach(get_option('_nt_attributes', []) as $att){
                $ignore[] = 'query_type_'.$att;
                $ignore[] = 'filter_'.$att;
                $ignore[] = 'min_'.$att;
                $ignore[] = 'max_'.$att;
            }

            $min_price_val = esc_attr( $min_price );
            $max_price_val = esc_attr( $max_price );

            $min_val = esc_attr( apply_filters( 'woocommerce_price_filter_widget_min_amount', $min ) );
            $max_val = esc_attr( apply_filters( 'woocommerce_price_filter_widget_max_amount', $max ) );

            $options = array(
                'min' => $min,
                'max' => $max,
                'min_price' => $min_price,
                'max_price' => $max_price,
                'min_price_val' => $min_price_val,
                'max_price_val' => $max_price_val,
                'min_val' => $min_val,
                'max_val' => $max_val
            );

            wc_get_template( 'widget/filters-price.php', [ 'options' => $options ] );
        }
    }

    protected function get_term_filters($term, $enabled_filters): array
    {
        $filters  = ( array_key_exists( $term->term_id, $enabled_filters ) ) ? $enabled_filters[ $term->term_id ] : [];
        if( ! empty( $filters ) ) {
            return $filters;
        }
        if ( $term->parent != 0 ) {
            $parent = get_term($term->parent);
            return $this->get_term_filters($parent, $enabled_filters);
        }
        return [];
    }

	protected function get_filtered_term_product_counts( $term_ids, $taxonomy, $query_type ) {
		return wc_get_container()->get( Filterer::class )->get_filtered_term_product_counts( $term_ids, $taxonomy, $query_type );
	}

	protected function get_term_count( $term_id, $alt_id = null ): int {
		global $wpdb, $wp_query;

		$children = get_term_children( $term_id, 'product_cat' );
		if ( empty( $children ) ) {
			$children = [ $term_id ];
		} else {
			$children[] = $term_id;
		}

        $is_man = false;
        $man_id = 0;
        if(apply_filters('netivo/widget/filters/alternate-tree', $this->is_alternate_category)){
            if ( is_product_category() ) {
                $kpr = get_query_var('manufacturer');
                if(!empty($kpr)){
                    $term = get_term_by('slug', $kpr, 'product_brand');
                    if(!empty($term)){
                        $is_man = true;
                        $man_id = $term->term_id;
                    }
                }
            } elseif (is_tax('product_brand')){
                $is_man = true;
                $man_id = get_queried_object_id();
            }
        }


        if( ! empty( WC_Query::get_main_query() ) ) {
            $meta_query = WC_Query::get_main_meta_query();
        } else {
            $meta_query = false;
        }
		$meta_query     = new WP_Meta_Query( $meta_query );
		$meta_query_sql = $meta_query->get_sql( 'post', $wpdb->posts, 'ID' );

		$query           = array();
		$query['select'] = "SELECT COUNT(DISTINCT {$wpdb->posts}.ID)";
		$query['from']   = "FROM {$wpdb->posts}";
		$query['join']   = "LEFT JOIN {$wpdb->term_relationships} AS term_relationships ON {$wpdb->posts}.ID = term_relationships.object_id ";


		$query['where'] = "WHERE {$wpdb->posts}.post_type IN ( 'product' ) 
		                   AND {$wpdb->posts}.post_status = 'publish' 
		                   AND term_relationships.term_taxonomy_id IN (" . implode( ',', $children ) . ") ";

        if( $is_man ) {
            $query['join'] .= " LEFT JOIN {$wpdb->term_relationships} AS term_relationships_manufacturer ON {$wpdb->posts}.ID = term_relationships_manufacturer.object_id ";
			$query['where'] .= " AND term_relationships_manufacturer.term_taxonomy_id IN (".$man_id.") ";
        }

		if ( ! empty( $alt_id ) ) {
			$query['join']  .= "LEFT JOIN {$wpdb->term_relationships} AS term_relationships_alt ON {$wpdb->posts}.ID = term_relationships_alt.object_id ";
			$query['where'] .= "AND term_relationships_alt.term_taxonomy_id IN ({$alt_id}) ";
		}
		$query['join']  .= $meta_query_sql['join'];
		$query['where'] .= $meta_query_sql['where'];

		// Respect WooCommerce catalog visibility (Catalog visibility -> "Hidden"/"Search results
		// only"), mirroring WC_Query::get_main_tax_query() — otherwise counts here would include
		// products that don't actually show up in the shop/category listing being counted.
		$visibility_term_ids       = wc_get_product_visibility_term_ids();
		$product_visibility_not_in = [
			( ! empty( $_GET['s'] ) || is_search() ) ? $visibility_term_ids['exclude-from-search'] : $visibility_term_ids['exclude-from-catalog'], // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		];
		if ( ! empty( $visibility_term_ids['outofstock'] ) && 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
			$product_visibility_not_in[] = $visibility_term_ids['outofstock'];
		}
		$product_visibility_not_in = array_filter( $product_visibility_not_in );

		if ( ! empty( $product_visibility_not_in ) ) {
			$visibility_tax_query = new WP_Tax_Query( [
				[
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => $product_visibility_not_in,
					'operator' => 'NOT IN',
				],
			] );
			$visibility_sql  = $visibility_tax_query->get_sql( $wpdb->posts, 'ID' );
			$query['join']  .= $visibility_sql['join'];
			$query['where'] .= $visibility_sql['where'];
		}

		$query['group_by'] = "GROUP BY {$wpdb->posts}.ID";

		if ( ! empty( $_GET['s'] ) ) {
			$search = $this->parse_search( $wp_query->query_vars );
			if ( $search ) {
				$query['where'] .= $search;
			}
		}

		unset( $query['group_by'] );
		$sql = implode( ' ', $query );

		$cache_key = 'nt_filters_term_count_' . md5( $sql );
		$cached    = wp_cache_get( $cache_key, 'netivo_filters' );

		if ( false !== $cached ) {
			return (int) $cached;
		}

		$count = (int) $wpdb->get_var( $sql );
		wp_cache_set( $cache_key, $count, 'netivo_filters', 5 * MINUTE_IN_SECONDS );

		return $count;
	}

	/**
	 * Generates SQL for the WHERE clause based on passed search terms.
	 *
	 * @param array $q Query variables.
	 *
	 * @return string WHERE clause.
	 * @since 3.7.0
	 *
	 * @global wpdb $wpdb WordPress database abstraction object.
	 *
	 */
	protected function parse_search( &$q ): string {
		global $wpdb;

		$search = '';

		// added slashes screw with quote grouping when done early, so done later
		$q['s'] = stripslashes( $q['s'] );
		// there are no line breaks in <input /> fields
		$q['s']                  = str_replace( array( "\r", "\n" ), '', $q['s'] );
		$q['search_terms_count'] = 1;
		if ( ! empty( $q['sentence'] ) ) {
			$q['search_terms'] = array( $q['s'] );
		} else {
			if ( preg_match_all( '/".*?("|$)|((?<=[\t ",+])|^)[^\t ",+]+/', $q['s'], $matches ) ) {
				$q['search_terms_count'] = count( $matches[0] );
				$q['search_terms']       = $this->parse_search_terms( $matches[0] );
				// if the search string has only short terms or stopwords, or is 10+ terms long, match it as sentence
				if ( empty( $q['search_terms'] ) || count( $q['search_terms'] ) > 9 ) {
					$q['search_terms'] = array( $q['s'] );
				}
			} else {
				$q['search_terms'] = array( $q['s'] );
			}
		}

		$n                         = ! empty( $q['exact'] ) ? '' : '%';
		$searchand                 = '';
		$q['search_orderby_title'] = array();

		/**
		 * Filters the prefix that indicates that a search term should be excluded from results.
		 *
		 * @param string $exclusion_prefix The prefix. Default '-'. Returning
		 *                                 an empty value disables exclusions.
		 *
		 * @since 4.7.0
		 *
		 */
		$exclusion_prefix = apply_filters( 'wp_query_search_exclusion_prefix', '-' );

		foreach ( $q['search_terms'] as $term ) {
			// If there is an $exclusion_prefix, terms prefixed with it should be excluded.
			$exclude = $exclusion_prefix && ( $exclusion_prefix === substr( $term, 0, 1 ) );
			if ( $exclude ) {
				$like_op  = 'NOT LIKE';
				$andor_op = 'AND';
				$term     = substr( $term, 1 );
			} else {
				$like_op  = 'LIKE';
				$andor_op = 'OR';
			}

			if ( $n && ! $exclude ) {
				$like                        = '%' . $wpdb->esc_like( $term ) . '%';
				$q['search_orderby_title'][] = $wpdb->prepare( "{$wpdb->posts}.post_title LIKE %s", $like );
			}

			$like      = $n . $wpdb->esc_like( $term ) . $n;
			$search    .= $wpdb->prepare( "{$searchand}(({$wpdb->posts}.post_title $like_op %s) $andor_op ({$wpdb->posts}.post_excerpt $like_op %s) $andor_op ({$wpdb->posts}.post_content $like_op %s))", $like, $like, $like );
			$searchand = ' AND ';
		}

		if ( ! empty( $search ) ) {
			$search = " AND ({$search}) ";
			if ( ! is_user_logged_in() ) {
				$search .= " AND ({$wpdb->posts}.post_password = '') ";
			}
		}

		return $search;
	}

	/**
	 * Check if the terms are suitable for searching.
	 *
	 * Uses an array of stopwords (terms) that are excluded from the separate
	 * term matching when searching for posts. The list of English stopwords is
	 * the approximate search engines list, and is translatable.
	 *
	 * @param array $terms Terms to check.
	 *
	 * @return array Terms that are not stopwords.
	 * @since 3.7.0
	 *
	 */
	protected function parse_search_terms( $terms ): array {
		$strtolower = function_exists( 'mb_strtolower' ) ? 'mb_strtolower' : 'strtolower';
		$checked    = array();

		$stopwords = $this->get_search_stopwords();

		foreach ( $terms as $term ) {
			// keep before/after spaces when term is for exact match
			if ( preg_match( '/^".+"$/', $term ) ) {
				$term = trim( $term, "\"'" );
			} else {
				$term = trim( $term, "\"' " );
			}

			// Avoid single A-Z and single dashes.
			if ( ! $term || ( 1 === strlen( $term ) && preg_match( '/^[a-z\-]$/i', $term ) ) ) {
				continue;
			}

			if ( in_array( strtolower( $term ), $stopwords, true ) ) {
				continue;
			}

			$checked[] = $term;
		}

		return $checked;
	}

	/**
	 * Retrieve stopwords used when parsing search terms.
	 *
	 * @return array Stopwords.
	 * @since 3.7.0
	 *
	 */
	protected function get_search_stopwords(): array {
		/* translators: This is a comma-separated list of very common words that should be excluded from a search,
		 * like a, an, and the. These are usually called "stopwords". You should not simply translate these individual
		 * words into your language. Instead, look for and provide commonly accepted stopwords in your language.
		 */
		$words = explode( ',', _x( 'about,an,are,as,at,be,by,com,for,from,how,in,is,it,of,on,or,that,the,this,to,was,what,when,where,who,will,with,www',
			'Comma-separated list of search stopwords in your language' ) );

		$stopwords = array();
		foreach ( $words as $word ) {
			$word = trim( $word, "\r\n\t " );
			if ( $word ) {
				$stopwords[] = $word;
			}
		}

		return $stopwords;
	}

	/**
	 * Get current page URL with various filtering props supported by WC.
	 *
	 * @return string
	 * @since  3.3.0
	 */
	protected function get_current_page_url(): string {
		if ( defined( 'SHOP_IS_ON_FRONT' ) ) {
			$link = home_url();
		} elseif ( is_shop() ) {
			$link = get_permalink( wc_get_page_id( 'shop' ) );
		} elseif ( is_product_category() ) {
			$link    = get_term_link( get_query_var( 'product_cat' ), 'product_cat' );
			$atr     = get_query_var( 'atr' );
			$atr_val = get_query_var( 'atr_val' );
			if ( ! empty( $atr ) && ! empty( $atr_val ) ) {
				$term = get_term_by( 'slug', $atr_val, wc_attribute_taxonomy_name( $atr ) );
				if ( ! empty( $term ) ) {
					$link .= '/' . $atr . ':' . $atr_val . '/';
				}
			}
		} elseif ( is_product_tag() ) {
			$link = get_term_link( get_query_var( 'product_tag' ), 'product_tag' );
		} else {
			$queried_object = get_queried_object();
			$link           = get_term_link( $queried_object->slug, $queried_object->taxonomy );
		}

		// Min/Max.
		if ( isset( $_GET['min_price'] ) ) {
			$link = add_query_arg( 'min_price', wc_clean( wp_unslash( $_GET['min_price'] ) ), $link );
		}

		if ( isset( $_GET['max_price'] ) ) {
			$link = add_query_arg( 'max_price', wc_clean( wp_unslash( $_GET['max_price'] ) ), $link );
		}

		// Order by.
		if ( isset( $_GET['orderby'] ) ) {
			$link = add_query_arg( 'orderby', wc_clean( wp_unslash( $_GET['orderby'] ) ), $link );
		}

		/**
		 * Search Arg.
		 * To support quote characters, first they are decoded from &quot; entities, then URL encoded.
		 */
		if ( get_search_query() ) {
			$link = add_query_arg( 's', rawurlencode( htmlspecialchars_decode( get_search_query() ) ), $link );
		}

		// Post Type Arg.
		if ( isset( $_GET['post_type'] ) ) {
			$link = add_query_arg( 'post_type', wc_clean( wp_unslash( $_GET['post_type'] ) ), $link );
		}

		// Min Rating Arg.
		if ( isset( $_GET['rating_filter'] ) ) {
			$link = add_query_arg( 'rating_filter', wc_clean( wp_unslash( $_GET['rating_filter'] ) ), $link );
		}

		if ( isset( $_GET['filter_availability'] ) ) {
			$link = add_query_arg( 'filter_availability', wc_clean( wp_unslash( $_GET['filter_availability'] ) ), $link );
		}
		if ( isset( $_GET['filter_promotion'] ) ) {
			$link = add_query_arg( 'filter_promotion', wc_clean( wp_unslash( $_GET['filter_promotion'] ) ), $link );
		}
		// Brand filter (applied to the product query by WooCommerce core Brands).
		$chosen_brands = $this->get_chosen_brands();
		if ( ! empty( $chosen_brands ) ) {
			$link = add_query_arg( 'filter_product_brand', implode( ',', $chosen_brands ), $link );
		}

		// All current filters.
		if ( $_chosen_attributes = WC_Query::get_layered_nav_chosen_attributes() ) { // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments.Found, WordPress.CodeAnalysis.AssignmentInCondition.Found
			foreach ( $_chosen_attributes as $name => $data ) {
				$filter_name = sanitize_title( str_replace( 'pa_', '', $name ) );
				if ( ! empty( $data['terms'] ) ) {
					$link = add_query_arg( 'filter_' . $filter_name, implode( ',', $data['terms'] ), $link );
				}
				if ( 'or' === $data['query_type'] ) {
					$link = add_query_arg( 'query_type_' . $filter_name, 'or', $link );
				}
			}
		}

		return $link;
	}

    protected function get_filtered_price() {
		global $wpdb;

        $args       = WC()->query->get_main_query()->query_vars;
        $tax_query  = isset( $args['tax_query'] ) ? $args['tax_query'] : array();
        $meta_query = isset( $args['meta_query'] ) ? $args['meta_query'] : array();

        if ( ! is_post_type_archive( 'product' ) && ! empty( $args['taxonomy'] ) && ! empty( $args['term'] ) ) {
            $tax_query[] = WC()->query->get_main_tax_query();
        }

        foreach ( $meta_query + $tax_query as $key => $query ) {
            if ( ! empty( $query['price_filter'] ) || ! empty( $query['rating_filter'] ) ) {
                unset( $meta_query[ $key ] );
            }
        }

        $meta_query = new WP_Meta_Query( $meta_query );
        $tax_query  = new WP_Tax_Query( $tax_query );
        $search     = WC_Query::get_main_search_query_sql();

        $meta_query_sql   = $meta_query->get_sql( 'post', $wpdb->posts, 'ID' );
        $tax_query_sql    = $tax_query->get_sql( $wpdb->posts, 'ID' );
        $search_query_sql = $search ? ' AND ' . $search : '';

        $sql = "
			SELECT min( min_price ) as min_price, MAX( max_price ) as max_price
			FROM {$wpdb->wc_product_meta_lookup}
			WHERE product_id IN (
				SELECT ID FROM {$wpdb->posts}
				" . $tax_query_sql['join'] . $meta_query_sql['join'] . "
				WHERE {$wpdb->posts}.post_type IN ('" . implode( "','", array_map( 'esc_sql', apply_filters( 'woocommerce_price_filter_post_type', array( 'product' ) ) ) ) . "')
				AND {$wpdb->posts}.post_status = 'publish'
				" . $tax_query_sql['where'] . $meta_query_sql['where'] . $search_query_sql . '
			)';

        $sql = apply_filters( 'woocommerce_price_filter_sql', $sql, $meta_query_sql, $tax_query_sql );

        $cache_key = 'nt_filters_price_' . md5( $sql );
        $cached    = wp_cache_get( $cache_key, 'netivo_filters' );

        if ( is_object( $cached ) ) {
            return $cached;
        }

        $row = $wpdb->get_row( $sql ); // WPCS: unprepared SQL ok.

        if ( is_object( $row ) ) {
            wp_cache_set( $cache_key, $row, 'netivo_filters', 5 * MINUTE_IN_SECONDS );
        }

        return $row;
	}

	/**
	 * Return the currently viewed term slug.
	 *
	 * @return int|string
	 */
	protected function get_current_term_slug(): int|string {
		return is_tax() ? get_queried_object()->slug : 0;
	}

}