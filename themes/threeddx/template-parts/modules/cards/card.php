<?php
/**
 * Cards: Card with Video layout (cards_card).
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$subheading   = get_sub_field( 'subheading' );
$description  = get_sub_field( 'description' );
$video        = get_sub_field( 'video' );
$video_poster = get_sub_field( 'video_poster' );
$button       = get_sub_field( 'button' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<section class="overflow-hidden px-4 mx-auto max-w-7xl sm:px-6 md:px-10 lg:px-20 <?php echo esc_attr( $corner_class ); ?>">

    <div class="mx-auto">

        <!-- Changed grid-cols-2 to grid-cols-1 md:grid-cols-2 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 sm:gap-10 lg:gap-16">

            <!-- Text (Renders First) -->
            <div class="min-w-0 space-y-4 sm:space-y-6">

                <?php if ( $badge ) : ?>
                    <span class="inline-block rounded-full border border-neutral-300 px-2 py-1 text-[10px] text-neutral-700 sm:px-3 sm:py-1 sm:text-caption">
                        <?php echo esc_html( $badge ); ?>
                    </span>
                <?php endif; ?>

                <div class="sm:space-y-4">
                    <?php if ( $heading ) : ?>
                        <h2 class="mb-4 text-3xl md:text-5xl font-bold header-c">
                            <?php echo esc_html( $heading ); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ( $subheading ) : ?>
                        <h3 class="mb-4 text-3xl md:text-5xl font-bold text-primary-500">
                            <?php echo esc_html( $subheading ); ?>
                        </h3>
                    <?php endif; ?>

                    <?php if ( $description ) :
                        $description_paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $description ) );
                    ?>
                        <?php foreach ( $description_paragraphs as $description_paragraph ) :
                            $description_paragraph = trim( $description_paragraph );
                        ?>
                            <?php if ( '' !== $description_paragraph ) : ?>
                                <p class="desc-margin text-xl text-neutral-500 max-w-p font-w-upate">
                                    <?php echo esc_html( $description_paragraph ); ?>
                                </p>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if ( $button ) : ?>
                    <div class="pt-2">
                        <?php threeddx_button( $button ); ?>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Video (Renders Second/Underneath on mobile) -->
            <?php if ( $video ) : ?>
                <div class="w-full overflow-hidden rounded-2xl bg-neutral-100 lg:rounded-[32px]">
                    <video
                        class="h-[280px] w-full object-cover sm:h-[360px] md:h-[450px] lg:h-[600px]"
                        autoplay
                        muted
                        loop
                        playsinline
                        <?php echo $video_poster ? 'poster="' . esc_url( $video_poster['url'] ) . '"' : ''; ?>
                    >
                        <source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
                    </video>
                </div>
            <?php endif; ?>

        </div>

    </div>

</section>
<style>
    .desc-margin{
        margin: 2rem 0rem 3rem;
    }
    .header-c{
        color:#032B3C
    }
    .max-w-p{
    max-width: 35rem;
    padding: 0.3rem;
    }
    .font-w-upate{
        font-weight: 300;
    }
</style>