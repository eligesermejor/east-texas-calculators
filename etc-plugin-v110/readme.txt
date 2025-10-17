
=== East Texas Calculators ===
Contributors: etc-team
Tags: calculator, concrete, paint, drywall, remodeling
Requires at least: 5.8
Tested up to: 6.x
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Modular calculators for construction and remodeling: Concrete (with rebar), Paint, Drywall. Each calculator is inserted via shortcode. Includes a Settings page to control defaults.

== Description ==
- Shortcodes: [etc_concrete], [etc_paint], [etc_drywall]
- Settings page: Defaults for waste, rebar, spacing, paint coats, coverage, drywall sheet size, studs, waste; toggle to disable plugin CSS.
- Loads CSS/JS only when a shortcode is present.
- Works with common caching/security settings.

== Installation ==
1. Upload the ZIP via Plugins → Add New → Upload Plugin.
2. Activate "East Texas Calculators".
3. Configure defaults in Settings → Calculators.
4. Add shortcodes to any page/post.

== Shortcodes ==
[etc_concrete title="Concrete Calculator" waste="10" rebar="#4" spacing="18"]
[etc_paint title="Paint Calculator" coats="2" coverage_gal="350"]
[etc_drywall title="Drywall Calculator" sheet="4x12" studs="16" waste="10"]

== Changelog ==
= 1.1.0 =
* New: Settings page under Settings → Calculators (defaults + CSS toggle).
* Shortcodes now read defaults from settings.
= 1.0.0 =
* Initial release: concrete (volume + rebar), paint, drywall.
