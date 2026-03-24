<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$hero_accent        = fotoprokat24_get_field_value('hero_accent', get_the_ID(), 'Аренда');
$hero_line_1_rest   = fotoprokat24_get_field_value('hero_line_1_rest', get_the_ID(), 'фото');
$hero_line_2        = fotoprokat24_get_field_value('hero_line_2', get_the_ID(), 'и видео');
$hero_line_3        = fotoprokat24_get_field_value('hero_line_3', get_the_ID(), 'оборудования');
$hero_mobile_line_1 = fotoprokat24_get_field_value('hero_mobile_line_1', get_the_ID(), 'Аренда фото и видео');
$hero_mobile_line_2 = fotoprokat24_get_field_value('hero_mobile_line_2', get_the_ID(), 'оборудования');
$hero_background    = fotoprokat24_get_field_value('hero_background', get_the_ID());
$hero_show_decor    = (bool) fotoprokat24_get_field_value('hero_show_decor', get_the_ID(), true);

$hero_style = '';

if (!empty($hero_background['url'])) {
    $hero_style = ' style="background-image: url(\'' . esc_url($hero_background['url']) . '\');"';
}
?>

<main>
    <section class="hero">
        <div class="container hero__inner"<?php echo $hero_style; ?>>
            <div class="hero__content">
                <div class="hero__title display-none">
                    <div class="hero__title-line">
                        <span class="hero__title-line--accent">
                            <?php echo esc_html($hero_accent); ?>
                        </span>
                        <span>
                            <?php echo esc_html($hero_line_1_rest); ?>
                        </span>
                    </div>

                    <span class="hero__title-line">
                        <?php echo esc_html($hero_line_2); ?>
                    </span>

                    <span class="hero__title-line">
                        <?php echo esc_html($hero_line_3); ?>
                    </span>
                </div>

                <div class="hero__title display-none-text">
                    <div class="hero__title-line">
                        <?php echo esc_html($hero_mobile_line_1); ?>
                    </div>

                    <span class="hero__title-line">
                        <?php echo esc_html($hero_mobile_line_2); ?>
                    </span>
                </div>
            </div>

            <?php if ($hero_show_decor): ?>
                <div class="hero__decor"></div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>