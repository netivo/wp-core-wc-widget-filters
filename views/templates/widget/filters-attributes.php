<?php
/**
 * Display the filters for attributes
 *
 * @var $filters array Array of the possible filters
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="netivo-filters__section">
    <div class="netivo-filters__section-content" data-element="content">
        <div class="netivo-filters__attributes">
            <?php foreach ( $filters as $filter ) : ?>
                <div class="netivo-filters__attribute js-hidden-filter-options">
                    <div class="title title--small" id="fi-<?php echo $filter['taxonomy']; ?>">
                        <?= $filter['filter_name'] ?>
                    </div>
                    <div class="netivo-filters__attribute-container <?php echo ( $form ) ? 'js-attribute-filter' : 'js-link-filter'; ?>"
                         tabindex="0" role="menu"
                         aria-labelledby="fi-<?php echo $filter['taxonomy']; ?>">
                        <input type="hidden" name="<?= $filter['input_name']; ?>" data-element="filter"
                               value="<?= implode( ',', array_map( function ( $e ) {
                                   return $e['slug'];
                               }, $filter['options_active'] ) ); ?>"/>
                        <input type="hidden"
                               name="<?= 'query_type_' . sanitize_title( str_replace( 'pa_', '', $filter['taxonomy'] ) ); ?>"
                               value="or"/>
                        <?php
                        $hidden_options = [];
                        foreach ( $filter['options_all'] as $term ) :
                            if ( ! $term['active'] ) {
                                $hidden_options[] = [
                                    'id'    => (int) $term['id'],
                                    'value' => (string) $term['slug'],
                                    'name'  => html_entity_decode( (string) $term['name'], ENT_QUOTES, 'UTF-8' ),
                                    'count' => (int) $term['count'],
                                    'link'  => html_entity_decode( (string) $term['link'], ENT_QUOTES, 'UTF-8' ),
                                    'set'   => ! empty( $term['is_set'] ),
                                ];
                                continue;
                            }
                            ?>
                            <div class="netivo-filters__term" role="none"><input type="checkbox" value="<?= esc_attr( $term['slug'] ); ?>" role="menuitemcheckbox" aria-labelledby="tl-<?= esc_attr( $term['id'] ); ?>" data-link="<?= $term['link']; ?>" id="t-<?= esc_attr( $term['id'] ); ?>" data-element="checkbox" class="form__checkbox" <?= ( $term['is_set'] ) ? 'checked' : ''; ?>/><label class="netivo-filters__term-name" for="t-<?= esc_attr( $term['id'] ); ?>" id="tl-<?= esc_attr( $term['id'] ); ?>"><?= $term['name']; ?> (<?php echo (int) $term['count']; ?>)</label></div>
                        <?php endforeach; ?>
                        <?php if ( ! empty( $hidden_options ) ) : ?>
                            <script type="application/json" data-element="hidden-options-data" data-option-type="attribute"><?= str_replace( '</', '<\/', wp_json_encode( $hidden_options, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); ?></script>
                        <?php endif; ?>
                        <?php if ( ! empty( $hidden_options ) || $filter['count_show'] < $filter['filter_option_count'] ) : ?>
                            <a href="" class="netivo-filters__attributes-show-more"
                               data-element="hidden-options-button"
                               aria-live="polite"
                               aria-label="<?php echo __( 'Pokaż wszystkie opcje', 'netivo' ); ?>" role="button"
                               data-show-more-text="<?php echo __( 'Pokaż więcej', 'netivo' ); ?>"
                               data-show-less-text="<?php echo __( 'Ukryj', 'netivo' ); ?>"
                               data-show-more-aria="<?php echo __( 'Pokaż wszystkie opcje', 'netivo' ); ?>"
                               data-show-less-aria="<?php echo __( 'Ukryj opcje', 'netivo' ); ?>"><?php echo __( 'Pokaż więcej', 'netivo' ); ?></a>
                        <?php endif; ?>

                        <?php if ( $form ) : ?>
                            <a href="" style="text-indent: -999999px" role="button" class="js-filters-go-to-submit">
                                <?php echo __( 'Przejdź do zatwierdzenia filtrów', 'netivo' ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
