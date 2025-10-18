<?php
namespace ETC\Calculators;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shortcodes {

  private function opts(){
    $defaults = Settings::defaults();
    $saved = get_option( 'etc_options', [] );
    if ( ! is_array($saved) ) { $saved = []; }
    return array_merge( $defaults, $saved );
  }

  public function register() {
    add_shortcode( 'etc_concrete', [ $this, 'render_concrete' ] );
    add_shortcode( 'etc_paint', [ $this, 'render_paint' ] );
    add_shortcode( 'etc_drywall', [ $this, 'render_drywall' ] );
  }

  private function attr( $atts, $map, $tag ){
    return shortcode_atts( $map, $atts, $tag );
  }

  public function render_concrete( $atts = [] ) {
    $o = $this->opts();
    $a = $this->attr( $atts, [
      'use' => 'driveway',
      'units' => 'imperial',
      'show_rebar' => 'yes',
      'waste' => (string)$o['concrete_waste'],
      'rebar_waste' => (string)$o['rebar_waste'],
      'rebar' => (string)$o['rebar_size'],
      'spacing' => (string)$o['rebar_spacing'],
      'psi' => (string)$o['concrete_psi'],
      'class' => '',
      'title' => 'Concrete Calculator'
    ], 'etc_concrete' );

    ob_start(); ?>
    <form class="etc-form etc-concrete <?php echo esc_attr($a['class']); ?>" aria-label="<?php echo esc_attr($a['title']); ?>">
      <?php if ( ! empty( $a['title'] ) ): ?>
        <h3 class="etc-title"><?php echo esc_html( $a['title'] ); ?></h3>
      <?php endif; ?>

      <div class="etc-grid">
        <div class="etc-field">
          <label for="etc-l"><?php echo esc_html__( 'Length (ft)', 'etc' ); ?></label>
          <input id="etc-l" name="length" type="number" min="0" step="0.01" required />
        </div>

        <div class="etc-field">
          <label for="etc-w"><?php echo esc_html__( 'Width (ft)', 'etc' ); ?></label>
          <input id="etc-w" name="width" type="number" min="0" step="0.01" required />
        </div>

        <div class="etc-field">
          <label for="etc-d"><?php echo esc_html__( 'Depth (in)', 'etc' ); ?></label>
          <input id="etc-d" name="depth" type="number" min="0" step="0.01" required />
          <small class="etc-hint"><?php echo esc_html__( '1 yd³ = 27 ft³. Depth in inches will be converted to feet.', 'etc' ); ?></small>
        </div>
      </div>

      <div class="etc-grid">
        <div class="etc-field">
          <label><?php echo esc_html__( 'Concrete Waste (%)', 'etc' ); ?></label>
          <input name="waste" type="number" min="0" step="1" value="<?php echo esc_attr($a['waste']); ?>" />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Rebar Waste (%)', 'etc' ); ?></label>
          <input name="rebar_waste" type="number" min="0" step="1" value="<?php echo esc_attr($a['rebar_waste']); ?>" />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Compressive strength (PSI)', 'etc' ); ?></label>
          <select name="psi">
            <option value="2500" <?php selected($a['psi'],'2500'); ?>>2500</option>
            <option value="3000" <?php selected($a['psi'],'3000'); ?>>3000</option>
            <option value="3500" <?php selected($a['psi'],'3500'); ?>>3500</option>
            <option value="4000" <?php selected($a['psi'],'4000'); ?>>4000</option>
            <option value="4500" <?php selected($a['psi'],'4500'); ?>>4500</option>
            <option value="5000" <?php selected($a['psi'],'5000'); ?>>5000</option>
          </select>
        </div>
      </div>

      <?php if ( $a['show_rebar'] === 'yes' ): ?>
      <div class="etc-grid">
        <div class="etc-field">
          <label><?php echo esc_html__( 'Rebar size', 'etc' ); ?></label>
          <select name="rebar">
            <option value="#3" <?php selected($a['rebar'], '#3'); ?>>#3</option>
            <option value="#4" <?php selected($a['rebar'], '#4'); ?>>#4</option>
          </select>
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Grid spacing (in)', 'etc' ); ?></label>
          <input name="spacing" type="number" min="6" step="1" value="<?php echo esc_attr($a['spacing']); ?>" />
        </div>
      </div>
      <?php endif; ?>

      <div class="etc-actions">
        <button type="button" class="etc-btn etc-calc"><?php echo esc_html__( 'Calculate', 'etc' ); ?></button>
        <button type="reset" class="etc-btn secondary"><?php echo esc_html__( 'Reset', 'etc' ); ?></button>
        <button type="button" class="etc-btn print"><?php echo esc_html__( 'Print Result', 'etc' ); ?></button>
      </div>

      <div class="etc-result" aria-live="polite"></div>
    </form>
    <?php
    return ob_get_clean();
  }

  public function render_paint( $atts = [] ) {
    $o = $this->opts();
    $a = $this->attr( $atts, [
      'coats' => (string)$o['paint_coats'],
      'coverage_gal' => (string)$o['paint_coverage'],
      'class' => '',
      'title' => 'Paint Calculator'
    ], 'etc_paint' );

    ob_start(); ?>
    <form class="etc-form etc-paint <?php echo esc_attr($a['class']); ?>" aria-label="<?php echo esc_attr($a['title']); ?>">
      <?php if ( ! empty( $a['title'] ) ): ?>
        <h3 class="etc-title"><?php echo esc_html( $a['title'] ); ?></h3>
      <?php endif; ?>

      <div class="etc-grid">
        <div class="etc-field">
          <label><?php echo esc_html__( 'Length (ft)', 'etc' ); ?></label>
          <input name="length" type="number" min="0" step="0.01" required />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Width (ft)', 'etc' ); ?></label>
          <input name="width" type="number" min="0" step="0.01" required />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Height (ft)', 'etc' ); ?></label>
          <input name="height" type="number" min="0" step="0.01" required />
        </div>
      </div>

      <div class="etc-grid">
        <div class="etc-field">
          <label><?php echo esc_html__( 'Doors (#)', 'etc' ); ?></label>
          <input name="doors" type="number" min="0" step="1" value="0" />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Windows (#)', 'etc' ); ?></label>
          <input name="windows" type="number" min="0" step="1" value="0" />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Coats', 'etc' ); ?></label>
          <input name="coats" type="number" min="1" step="1" value="<?php echo esc_attr($a['coats']); ?>" />
        </div>
      </div>

      <div class="etc-field">
        <label><?php echo esc_html__( 'Coverage (ft² per gallon)', 'etc' ); ?></label>
        <input name="coverage" type="number" min="1" step="1" value="<?php echo esc_attr($a['coverage_gal']); ?>" />
      </div>

      <div class="etc-actions">
        <button type="button" class="etc-btn etc-calc"><?php echo esc_html__( 'Calculate', 'etc' ); ?></button>
        <button type="reset" class="etc-btn secondary"><?php echo esc_html__( 'Reset', 'etc' ); ?></button>
        <button type="button" class="etc-btn print"><?php echo esc_html__( 'Print Result', 'etc' ); ?></button>
      </div>

      <div class="etc-result" aria-live="polite"></div>
    </form>
    <?php
    return ob_get_clean();
  }

  public function render_drywall( $atts = [] ) {
    $o = $this->opts();
    $a = $this->attr( $atts, [
      'sheet' => (string)$o['drywall_sheet'],
      'studs' => (string)$o['drywall_studs'],
      'waste' => (string)$o['drywall_waste'],
      'class' => '',
      'title' => 'Drywall Calculator'
    ], 'etc_drywall' );

    ob_start(); ?>
    <form class="etc-form etc-drywall <?php echo esc_attr($a['class']); ?>" aria-label="<?php echo esc_attr($a['title']); ?>">
      <?php if ( ! empty( $a['title'] ) ): ?>
        <h3 class="etc-title"><?php echo esc_html( $a['title'] ); ?></h3>
      <?php endif; ?>

      <div class="etc-grid">
        <div class="etc-field">
          <label><?php echo esc_html__( 'Length (ft)', 'etc' ); ?></label>
          <input name="length" type="number" min="0" step="0.01" required />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Width (ft)', 'etc' ); ?></label>
          <input name="width" type="number" min="0" step="0.01" required />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Height (ft)', 'etc' ); ?></label>
          <input name="height" type="number" min="0" step="0.01" required />
        </div>
      </div>

      <div class="etc-grid">
        <div class="etc-field">
          <label><?php echo esc_html__( 'Openings (#)', 'etc' ); ?></label>
          <input name="openings" type="number" min="0" step="1" value="0" />
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Sheet Size', 'etc' ); ?></label>
          <select name="sheet">
            <option value="4x8" <?php selected($a['sheet'],'4x8'); ?>>4×8</option>
            <option value="4x10" <?php selected($a['sheet'],'4x10'); ?>>4×10</option>
            <option value="4x12" <?php selected($a['sheet'],'4x12'); ?>>4×12</option>
          </select>
        </div>
        <div class="etc-field">
          <label><?php echo esc_html__( 'Stud Spacing (in)', 'etc' ); ?></label>
          <select name="studs">
            <option value="16" <?php selected($a['studs'],'16'); ?>>16"</option>
            <option value="24" <?php selected($a['studs'],'24'); ?>>24"</option>
          </select>
        </div>
      </div>

      <div class="etc-field">
        <label><?php echo esc_html__( 'Waste (%)', 'etc' ); ?></label>
        <input name="waste" type="number" min="0" step="1" value="<?php echo esc_attr($a['waste']); ?>" />
      </div>

      <div class="etc-actions">
        <button type="button" class="etc-btn etc-calc"><?php echo esc_html__( 'Calculate', 'etc' ); ?></button>
        <button type="reset" class="etc-btn secondary"><?php echo esc_html__( 'Reset', 'etc' ); ?></button>
        <button type="button" class="etc-btn print"><?php echo esc_html__( 'Print Result', 'etc' ); ?></button>
      </div>

      <div class="etc-result" aria-live="polite"></div>
    </form>
    <?php
    return ob_get_clean();
  }
}
