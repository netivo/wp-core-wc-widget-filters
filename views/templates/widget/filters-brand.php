<?php
/**
 * Display the filter for brands (product_brand taxonomy).
 *
 * @var $filters array {
 *     @type array $options        All brand options (id, slug, name, link, count, is_set, active).
 *     @type array $options_active Options currently chosen in the filter_product_brand query arg.
 *     @type bool  $has_hidden     Whether some options are hidden behind "show more".
 * }
 * @var $form bool Whether the widget works in submit-button mode.
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="netivo-filters__section">
    <div class="netivo-filters__section-content" data-element="content">
        <div class="netivo-filters__attributes">
            <div class="netivo-filters__attribute js-hidden-filter-options">
                <div class="title title--small" id="filter-brand">
                    <?= apply_filters( 'brand_filter_title', __( 'Marka', 'netivo' ) ); ?>
                </div>
                <div class="netivo-filters__attribute-container <?php echo ( $form ) ? 'js-attribute-filter' : 'js-link-filter'; ?>"
                     tabindex="0" role="menu"
                     aria-labelledby="filter-brand">
                    <?php if ( $form ) : ?>
                        <input type="hidden" name="filter_product_brand" data-element="filter"
                               value="<?= esc_attr( implode( ',', wp_list_pluck( $filters['options_active'], 'id' ) ) ); ?>"/>
                    <?php endif; ?>
                    <?php
                    $hidden_options = [];
                    foreach ( $filters['options'] as $term ) :
                        if ( ! $term['active'] ) {
                            $hidden_options[] = [
                                'id'    => (int) $term['id'],
                                'value' => (string) $term['id'],
                                'name'  => html_entity_decode( (string) $term['name'], ENT_QUOTES, 'UTF-8' ),
                                'count' => (int) $term['count'],
                                'link'  => html_entity_decode( (string) $term['link'], ENT_QUOTES, 'UTF-8' ),
                                'set'   => ! empty( $term['is_set'] ),
                            ];
                            continue;
                        }
                        ?>
                        <div class="netivo-filters__term" role="none"><input type="checkbox" value="<?= esc_attr( $term['id'] ); ?>" role="menuitemcheckbox" aria-labelledby="tlb-<?= esc_attr( $term['id'] ); ?>" data-link="<?= $term['link']; ?>" id="tb-<?= esc_attr( $term['id'] ); ?>" data-element="checkbox" class="form__checkbox" <?= ( $term['is_set'] ) ? 'checked' : ''; ?>/><label class="netivo-filters__term-name" for="tb-<?= esc_attr( $term['id'] ); ?>" id="tlb-<?= esc_attr( $term['id'] ); ?>"><?= esc_html( $term['name'] ); ?> <span class="netivo-filters__term-count">(<?php echo (int) $term['count']; ?>)</span></label></div>
                    <?php endforeach; ?>
                    <?php if ( ! empty( $hidden_options ) ) : ?>
                        <script type="application/json" data-element="hidden-options-data" data-option-type="brand"><?= str_replace( '</', '<\/', wp_json_encode( $hidden_options, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); ?></script>
                    <?php endif; ?>
                    <?php if ( $filters['has_hidden'] ) : ?>
                        <a href="" class="netivo-filters__attributes-show-more"
                           data-element="hidden-options-button"
                           aria-live="polite"
                           aria-label="<?php echo esc_attr__( 'Pokaż wszystkie marki', 'netivo' ); ?>" role="button"
                           data-show-more-text="<?php echo esc_attr__( 'Pokaż więcej', 'netivo' ); ?>"
                           data-show-less-text="<?php echo esc_attr__( 'Ukryj', 'netivo' ); ?>"
                           data-show-more-aria="<?php echo esc_attr__( 'Pokaż wszystkie marki', 'netivo' ); ?>"
                           data-show-less-aria="<?php echo esc_attr__( 'Ukryj marki', 'netivo' ); ?>"><?php echo esc_html__( 'Pokaż więcej', 'netivo' ); ?></a>
                    <?php endif; ?>

                    <?php if ( $form ) : ?>
                        <a href="" style="text-indent: -999999px" role="button" class="js-filters-go-to-submit">
                            <?php echo esc_html__( 'Przejdź do zatwierdzenia filtrów', 'netivo' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
