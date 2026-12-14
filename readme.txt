=== Beaumont ===
Contributors: Anlino
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_donations&business=anders%40andersnoren%2ese&lc=US&item_name=Free%20WordPress%20Themes%20from%20Anders%20Noren&currency_code=USD&bn=PP%2dDonationsBF%3abtn_donateCC_LG%2egif%3aNonHosted
Requires at least: 6.6
Requires PHP: 7.2
Tested up to: 7.2
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A simple block theme for your words.


== Description ==

Beaumont is a simple block theme for your words. It includes a handful of block patterns to help you create beautiful layouts, eight color palettes and two font settings to mix and match, and seven different layouts for the blog archive. Demo: https://beaumont.andersnoren.se


== Installation ==

1. Make sure you’re running WordPress 6.6 or later.
2. Upload the theme.
3. Activate the theme.


== Frequently Asked Questions ==

= Where can I get support? =
Post your question in the Beaumont support forum on WordPress.org: https://wordpress.org/support/theme/beaumont/

= Where can I request a feature or report a bug? =
Open an issue in the Beaumont GitHub repository: https://github.com/andersnoren/beaumont


== Copyright ==

Beaumont WordPress Theme, Copyright 2022-2026 Anders Norén
Beaumont is distributed under the terms of the GNU GPL.


== Licenses ==

Beaumont is derived from the Davis Blocks theme, Copyright (c) 2022 Anders Norén.
Davis Blocks is distributed under the terms of the GNU GPL version 2.0.

Beaumont bundles the following third-party resources:

Albert Sans font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Albert+Sans

STIX Two Text font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/STIX+Two+Text

author.png skull with crown image
License: Public Domain
Source: https://svgsilh.com/image/1299051.html


== Changelog ==

Version 1.1.0 (2026-12-14)
-------------------------
- Beaumont now requires WordPress 6.6 and PHP 7.2, and is tested with WordPress 7.2.
- Split the style variations into eight color palettes and two font settings that can be mixed and matched in the Site Editor. Sites that have already chosen a style keep it.
- Fixed the Only Serif font setting, which used the browser’s default font instead of STIX Two Text, and made it show up with the typography presets in the Site Editor.
- Added the seven blog layouts as patterns for the Query Loop block, so you can switch layouts with “Change design”.
- Reworked the block patterns with original copy, translatable text and descriptions. The résumé links to Bluesky instead of Twitter, and the short author bio has a border instead of a white background, so it works with the dark color palettes.
- Reduced the largest size of Heading 3, which was larger than Heading 2 on wider screens, and matched the base size of Heading 2 to its largest size.
- Restored the search field’s even background color, after a change in WordPress added a white background to it.
- Changes to templates and template parts, on sites where they haven’t been modified in the Site Editor:
	- Made the text in the front page, the 404 page, the search form, the footer and the post categories translatable, with no visual change.
	- The copyright year in the footer now updates automatically, through a block binding.
	- Removed the placeholder links in the header menu, so it shows the site’s own menu or pages.
	- Added a “Search results” heading above the search field on the search results page.
	- The blog page, when the front page is static, now has a heading with the page’s title and a main landmark.
	- The Excerpt blog layout uses H2s for post titles, at the same size as before, and the Grid with Cover Images layout no longer adds a second main landmark.
- Registered the real weight range of STIX Two Text, with no visual change.
- Added the block-patterns, style-variations, template-editing and full-width-template tags.
- Updated the license header and the stylesheet version.

Version 1.0.0 (2026-11-03)
-------------------------
- Beaumont is now version 1.0.0, reflecting its status as a stable theme. No breaking changes.
- Tested with WordPress 7.1.
- Bumped the copyright year in the footer to 2026.
- Added the Requires at least header to style.css.
- Added Description, FAQ, Copyright and Upgrade Notice sections to the readme.

Version 0.2.5 (2024-05-03)
-------------------------
- Updated stylesheet enqueue to make sure the parent theme stylesheet is loaded even when a child theme is active.

Version 0.2.4 (2024-03-04)
-------------------------
- Changed the Site Title block in the header to a paragraph element, to avoid having duplicate H1 elements on pages. Props: @tombie
- Updated the demo site URL in the theme description.
- Bumped "Tested up to" to 6.4.
- Bumped copyright year in the footer to 2024.

Version 0.2.3 (2023-08-21)
-------------------------
- Border block: Fixed the Diamond block style in 6.3.
- Removed opt-in of the opinionated wp-block-styles, since it causes issues with pull quote styles in 6.3.
- Updated styles to account for removal of wp-block-styles.

Version 0.2.2 (2023-02-13)
-------------------------
- Fixed the Pull Quote block cite styles.

Version 0.2.1 (2023-02-10)
-------------------------
- Site Title block: Updated the link to be underlined on hover.

Version 0.2 (2023-02-09)
-------------------------
- Added WordPress 6.1 support.
	- Theme.json: Added spacingSizes.
	- Theme.json: Added element styles for button, heading, caption, and link, and removed the CSS it replaces.
	- Enabled fluid font sizes in theme.json.
	- Enabled useRootPaddingAwareAlignments in theme.json, and removed custom alignment styles in CSS.
	- Enabled blockGap in theme.json.
- Reordered theme.json alphabetically.
- Removed some custom styles for the search form and tables from style.css.
- Bumped copyright year in the footer to 2023.

Version 0.1.8 (2022-10-07)
-------------------------
- Query Loop: Better fix for the spacing between list items when running WP 6.1 or the Gutenberg plugin.
- Removed index.php, since it's no longer needed to pass the WordPress.org automatic theme review.

Version 0.1.7 (2022-09-27)
-------------------------
- Included a couple more instances of "theme":"beaumont" that I missed in 0.1.6.
- Query Loop: Fixed the spacing between list items when running WP 6.1 or the Gutenberg plugin.

Version 0.1.6 (2022-09-27)
-------------------------
- Updated <!-- wp:template-part --/> to omit the "theme":"beaumont" code, fixing issues when modifying template parts in child themes (thanks, @janboddez).

Version 0.1.5 (2022-09-15)
-------------------------
- Updated the style.css theme description with mention of the different blog archive designs.
- Added three more designs for the blog archive (loop template part) using the Cover block:
	- Loop (Cover)
	- Loop (Cover Full Width)
	- Loop (Grid with Cover Images)

Version 0.1.4 (2022-09-14)
-------------------------
- Adjusted the default spacing of pull quotes to work better with left/right aligned blocks.
- Set -webkit-appearance to none on inputs and buttons, fixing mobile display.
- Updated style.css with a Theme URI, and the theme description with a link to the demo site.
- Cleaned up style.css.
- Theme.json:
	- Added block settings for core/code.
	- Updated heading margins to match blockGap overrides in style.css.
- New block patterns:
	- Paragraph with a pull quote aligned to the left.
	- Paragraph with a pull quote aligned to the right.
	- Paragraph with drop cap.
	- Wide pullquote with diamond separators.

Version 0.1.3 (2022-09-14)
-------------------------
- Bumped the minimum font size of body text by one pixel, to improve readability on mobile.
- Improved the style of the query pagination style when there's only one link.
- Added a gap between Post Title and Post Date in the Loop template parts, and the front page Query Loop. 
- Fixed the Query Pagination not being hidden when :empty due to extra whitespace in the template part markup.

Version 0.1.2 (2022-09-13)
-------------------------
- Vertically center the timestamp in the "Loop (List with image)" template part.
- Fixed a search and replace gone wrong on the 404 template.

Version 0.1.1 (2022-09-13)
-------------------------
- Added the "no-shrink" classname to the Post Date block in the loop on front-page.html, preventing it from having line breaks.
- CSS cleanup.

Version 0.1 (2022-09-12)
-------------------------


== Upgrade Notice ==

= 1.1.0 =
Requires WordPress 6.6. Separate color palettes and font settings, blog layouts as Query Loop patterns, reworked patterns and translatable templates. Sites keep their chosen style.

= 1.0.0 =
Tested with WordPress 7.1. Beaumont is now version 1.0.0, reflecting its status as a stable theme. No breaking changes.
