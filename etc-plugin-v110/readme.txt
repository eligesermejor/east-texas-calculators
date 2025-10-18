
=== East Texas Calculators ===
Contributors: Top Rank Mission
Tags: calculator, concrete, paint, drywall, remodeling
Requires at least: 5.8
Tested up to: 6.x
Stable tag: 1.2.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Modular calculators for construction and remodeling: Concrete (with rebar), Paint, Drywall. Each calculator is inserted via shortcode. Settings page with defaults and help panel.

== Description ==
- Concrete calculator: volume, rebar (edge-inclusive grid + steel waste), PSI + recommended use, and print.
- Paint calculator: gallons estimate with coats/coverage and print.
- Drywall calculator: sheets, screws, compound estimates and print.
- Settings page: defaults for each calculator + 'Shortcodes & Help' panel.
- Loads CSS/JS only when a shortcode is present.

== Installation ==
1. Upload the ZIP via Plugins → Add New → Upload Plugin.
2. Activate "East Texas Calculators".
3. Configure defaults in Settings → Calculators, and insert shortcodes into any page/post.

== Shortcodes ==
[etc_concrete title="Concrete Calculator" waste="10" rebar_waste="10" rebar="#3" spacing="18" psi="3000"]
[etc_paint title="Paint Calculator" coats="2" coverage_gal="350"]
[etc_drywall title="Drywall Calculator" sheet="4x12" studs="16" waste="10"]

== Changelog ==
= 1.2.0 =
* Concrete: Added PSI + recommended use, corrected rebar grid (edge-inclusive) and steel waste setting, Print button.
* All calculators: Print Result button.
* Settings: Shortcodes & Help panel; added Rebar Waste % and default PSI.
* Author/Contributors updated to Top Rank Mission.

= 1.1.0 =
* Settings page under Settings → Calculators (defaults + CSS toggle).
* Shortcodes now read defaults from settings.

= 1.0.0 =
* Initial release: concrete (volume + rebar), paint, drywall.
