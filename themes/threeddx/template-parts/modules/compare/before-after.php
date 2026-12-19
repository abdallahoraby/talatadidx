<?php
/**
 * Compare: Before & After Cards (compare_before-after).
 *
 * Figma "Band - Before & After (Our solutions, your success)" 9923:11044 on
 * Home (Final): white band, 96/80 padding, 44px gap. A two-column header
 * (580px title, 120px gap, 580px description), then two 628 x 420 before/after
 * sliders with 24px corners, 24px apart, each with a bold caption 16px below.
 *
 * Both photos cover the full slider. Moving the handle clips the Before
 * layer at the divider to reveal the After layer underneath. The shared
 * compare-slider.js updates the divider for pointer and keyboard input.
 *
 * Styles live in this file so the module carries no build dependency.
 *
 * @package threeddx
 */

$heading     = (string) get_sub_field( 'heading' );
$description = (string) get_sub_field( 'description' );
$cases       = get_sub_field( 'cases' );

$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $heading ) ) ) );

if ( ! $lines && ! $cases ) {
	return;
}
?>
<section class="hf-section bac">
  <div class="bac__head">
    <?php if ( $lines ) : ?>
    <h2 class="bac__title">
      <?php foreach ( $lines as $i => $line ) : ?>
      <span class="bac__line<?php echo $i > 0 ? ' bac__line--accent' : ''; ?>"><?php echo esc_html( $line ); ?></span>
      <?php endforeach; ?>
    </h2>
    <?php endif; ?>
    <?php if ( $description ) : ?>
    <p class="bac__desc"><?php echo esc_html( $description ); ?></p>
    <?php endif; ?>
  </div>

  <?php if ( $cases ) : ?>
  <div class="bac__cards">
    <?php
			foreach ( $cases as $case ) :
				$before  = $case['before'] ?? null;
				$after   = $case['after'] ?? null;
				$caption = (string) ( $case['caption'] ?? '' );
				if ( empty( $before['url'] ) || empty( $after['url'] ) ) {
					continue;
				}
				?>
    <figure class="bac__card">
      <?php
      get_template_part(
        'template-parts/components/compare-slider',
        null,
        array(
          'before'     => $before,
          'after'      => $after,
          'before_alt' => $caption . ': before',
          'after_alt'  => $caption . ': after',
          'aria_label' => $caption ? $caption . ': before/after position' : 'Before/after position',
        )
      );
      ?>
      <?php if ( $caption ) : ?>
      <figcaption class="bac__caption"><?php echo esc_html( $caption ); ?></figcaption>
      <?php endif; ?>
    </figure>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<style>
.bac {
  display: flex;
  flex-direction: column;
  gap: 32px;
  padding: 56px 16px;
  background: #fff;
  color: #032b3c;
  font-family: 'Inter', sans-serif;
}

.bac__head {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.bac__title {
  margin: 0;
  font-size: 32px;
  font-weight: 700;
  line-height: 1.2;
  letter-spacing: -0.03em;
  color: #282828;
}

.bac__line {
  display: block;
}

.bac__line--accent {
  color: #00a1d5;
}

.bac__desc {
  margin: 0;
  font-size: 16px;
  font-weight: 500;
  line-height: 1.4;
  color: #282828;
}

.bac__cards {
  display: grid;
  gap: 32px;
}

.bac__card {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin: 0;
}

.bac__card > .bac__slider {
  height: 280px;
}

.bac__caption {
  font-size: 16px;
  font-weight: 700;
  line-height: 22.4px;
  letter-spacing: -0.16px;
  color: #032b3c;
}

@media (min-width: 768px) {
  .bac {
    gap: clamp(32px, calc(32px + 12 * (100vw - 768px) / 672), 44px);
    padding: clamp(64px, calc(64px + 32 * (100vw - 768px) / 672), 96px) clamp(32px, calc(32px + 48 * (100vw - 768px) / 672), 80px);
  }

  .bac__head {
    flex-direction: row;
    align-items: flex-start;
    justify-content: space-between;
    gap: clamp(32px, calc(32px + 88 * (100vw - 768px) / 672), 120px);
  }

  .bac__title,
  .bac__desc {
    flex: 0 1 580px;
  }

  .bac__title {
    font-size: clamp(36px, calc(36px + 12 * (100vw - 768px) / 672), 48px);
    line-height: 1.2;
  }

  .bac__desc {
    font-size: clamp(17px, calc(17px + 3 * (100vw - 768px) / 672), 20px);
  }

  .bac__cards {
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }

  .bac__card > .bac__slider {
    height: clamp(300px, calc(400px + 120 * (100vw - 768px) / 672), 420px);
  }
}

@media (min-width: 1440px) {
  .bac {
    padding-inline: calc(80px + (100vw - 1440px) / 2);
  }
}
</style>
