<?php
namespace ETC\Calculators;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Settings {

  public static function defaults() {
    return [
      'concrete_waste' => 10,
      'rebar_size' => '#4',
      'rebar_spacing' => 18,
      'paint_coats' => 2,
      'paint_coverage' => 350,
      'drywall_sheet' => '4x12',
      'drywall_studs' => '16',
      'drywall_waste' => 10,
      'disable_css' => 0,
    ];
  }

  public static function register() {
    register_setting( 'etc_options_group', 'etc_options', [
      'type' => 'array',
      'sanitize_callback' => [ __CLASS__, 'sanitize' ],
      'default' => self::defaults(),
    ]);
  }

  public static function sanitize( $input ) {
    $out = self::defaults();
    if ( ! is_array( $input ) ) { return $out; }
    $out['concrete_waste'] = isset($input['concrete_waste']) ? absint($input['concrete_waste']) : $out['concrete_waste'];
    $out['rebar_size'] = (isset($input['rebar_size']) && in_array($input['rebar_size'], ['#3','#4'], true)) ? $input['rebar_size'] : $out['rebar_size'];
    $out['rebar_spacing'] = isset($input['rebar_spacing']) ? absint($input['rebar_spacing']) : $out['rebar_spacing'];
    $out['paint_coats'] = isset($input['paint_coats']) ? absint($input['paint_coats']) : $out['paint_coats'];
    $out['paint_coverage'] = isset($input['paint_coverage']) ? absint($input['paint_coverage']) : $out['paint_coverage'];
    $out['drywall_sheet'] = (isset($input['drywall_sheet']) && in_array($input['drywall_sheet'], ['4x8','4x10','4x12'], true)) ? $input['drywall_sheet'] : $out['drywall_sheet'];
    $out['drywall_studs'] = (isset($input['drywall_studs']) && in_array($input['drywall_studs'], ['16','24'], true)) ? $input['drywall_studs'] : $out['drywall_studs'];
    $out['drywall_waste'] = isset($input['drywall_waste']) ? absint($input['drywall_waste']) : $out['drywall_waste'];
    $out['disable_css'] = ! empty( $input['disable_css'] ) ? 1 : 0;
    return $out;
  }

  public static function menu() {
    add_options_page(
      __( 'Calculators', 'etc' ),
      __( 'Calculators', 'etc' ),
      'manage_options',
      'etc_settings',
      [ __CLASS__, 'page' ]
    );
  }

  public static function page() {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    $opts = get_option( 'etc_options', self::defaults() );
    ?>
    <div class="wrap">
      <h1><?php echo esc_html__( 'Calculators Settings', 'etc' ); ?></h1>
      <form method="post" action="options.php">
        <?php settings_fields( 'etc_options_group' ); ?>
        <table class="form-table" role="presentation">
          <tbody>
            <tr><th><?php echo esc_html__( 'Concrete Waste (%)', 'etc' ); ?></th><td><input type="number" name="etc_options[concrete_waste]" value="<?php echo esc_attr($opts['concrete_waste']); ?>" min="0" step="1" /></td></tr>
            <tr><th><?php echo esc_html__( 'Rebar Size', 'etc' ); ?></th><td>
              <select name="etc_options[rebar_size]">
                <option value="#3" <?php selected($opts['rebar_size'],'#3'); ?>>#3</option>
                <option value="#4" <?php selected($opts['rebar_size'],'#4'); ?>>#4</option>
              </select>
            </td></tr>
            <tr><th><?php echo esc_html__( 'Rebar Grid Spacing (in)', 'etc' ); ?></th><td><input type="number" name="etc_options[rebar_spacing]" value="<?php echo esc_attr($opts['rebar_spacing']); ?>" min="6" step="1" /></td></tr>

            <tr><th><?php echo esc_html__( 'Paint Coats', 'etc' ); ?></th><td><input type="number" name="etc_options[paint_coats]" value="<?php echo esc_attr($opts['paint_coats']); ?>" min="1" step="1" /></td></tr>
            <tr><th><?php echo esc_html__( 'Coverage (ft²/gal)', 'etc' ); ?></th><td><input type="number" name="etc_options[paint_coverage]" value="<?php echo esc_attr($opts['paint_coverage']); ?>" min="1" step="1" /></td></tr>

            <tr><th><?php echo esc_html__( 'Drywall Sheet Size', 'etc' ); ?></th><td>
              <select name="etc_options[drywall_sheet]">
                <option value="4x8" <?php selected($opts['drywall_sheet'],'4x8'); ?>>4×8</option>
                <option value="4x10" <?php selected($opts['drywall_sheet'],'4x10'); ?>>4×10</option>
                <option value="4x12" <?php selected($opts['drywall_sheet'],'4x12'); ?>>4×12</option>
              </select>
            </td></tr>
            <tr><th><?php echo esc_html__( 'Stud Spacing (in)', 'etc' ); ?></th><td>
              <select name="etc_options[drywall_studs]">
                <option value="16" <?php selected($opts['drywall_studs'],'16'); ?>>16"</option>
                <option value="24" <?php selected($opts['drywall_studs'],'24'); ?>>24"</option>
              </select>
            </td></tr>
            <tr><th><?php echo esc_html__( 'Drywall Waste (%)', 'etc' ); ?></th><td><input type="number" name="etc_options[drywall_waste]" value="<?php echo esc_attr($opts['drywall_waste']); ?>" min="0" step="1" /></td></tr>

            <tr><th><?php echo esc_html__( 'Disable Plugin CSS', 'etc' ); ?></th><td><label><input type="checkbox" name="etc_options[disable_css]" value="1" <?php checked( $opts['disable_css'], 1 ); ?> /> <?php echo esc_html__( 'Do not enqueue calculators.css on the front-end', 'etc' ); ?></label></td></tr>
          </tbody>
        </table>
        <?php submit_button(); ?>
      </form>
    </div>
    <?php
  }
}
