=== Pumpmedya Sites ===
Contributors: pumpmedya
Tags: starter sites, block patterns, full site editing, import, block theme
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ready-made starter sites for the PumpPress theme, imported in one click and built entirely with core blocks.

== Description ==

Pumpmedya Sites adds a library of starter sites to the PumpPress block theme. Pick a site under Appearance > Pumpmedya Sites and click Import. Before anything is written, a confirmation screen lists what the import will create, update and keep: your front page, header, footer, styles and menu. After you confirm, the plugin:

* copies the site's images to wp-content/uploads/pumpmedya-sites/{site}/,
* if you ticked "Use photographs", downloads the site's photographs to the same folder,
* creates the site's pages from block patterns,
* sets the front page, unless you already chose one yourself,
* builds a navigation menu with those pages,
* writes the header and footer template parts,
* applies the site's colors, type sizes and element styles to Global Styles.

Everything is made of core blocks. After the import you edit the pages in the block editor and the header, footer and styles in the Site Editor, like any other content. The sections of the imported site are also available as block patterns in a pattern category named after the site, so you can insert them on other pages.

= Credit link, only if you want it =

The confirmation screen has an unchecked option to add a small "PumpPress by Pumpmedya" link (to pumpmedya.com/pumppress, rel="nofollow") to the imported footer. Without it the footer has no credit link. In WP-CLI the same option is `--credit`.

= Photographs, only if you want them =

Every starter site comes with illustrations bundled in the plugin. Most sites also have a set of photographs. They are too large to ship inside the plugin, so the confirmation screen offers an unchecked option, "Use photographs instead of illustrations", with the download size (usually 1 to 5 MB). When you tick it, the photos are downloaded from pumpmedya.com into your uploads folder, checked against a fingerprint shipped with the plugin, and used in the imported pages. If a download fails, the illustrations stay in place and you can import again later. In WP-CLI the same option is `--photos`.

= Importing again is safe =

The plugin marks what it creates and remembers a fingerprint of the content it wrote.

* Importing the same site again updates the pages, menu, header, footer and styles it created. Nothing is duplicated.
* Anything you changed after the last import is left exactly as you made it and is listed as skipped in the import report.
* A header or footer you customized in the Site Editor before installing the plugin is never overwritten.
* A front page you set in Settings > Reading is never replaced.

= Privacy and external requests =

By default the plugin makes no requests to other servers: fonts and illustrations are bundled with the plugin and served from your own site.

The only exception is the optional photographs. When you tick "Use photographs instead of illustrations" on the import screen (or pass `--photos` in WP-CLI), your site downloads the photos of that one starter site from https://pumpmedya.com/downloads/pumppress/photos/. No data about you, your site or its visitors is sent; like any web request, pumpmedya.com sees your server's IP address and the WordPress user agent, which are kept in its access logs. Pumpmedya's privacy policy: https://pumpmedya.com/privacy-policy. Nothing is requested if you leave the option unticked, and nothing is requested by your visitors: the photos are served from your own uploads folder.

The plugin collects no data and adds no links to your site unless you opt in to the credit link.

= Command line =

With WP-CLI:

* `wp pumpmedya-sites list` lists the starter sites.
* `wp pumpmedya-sites import <slug> --dry-run` lists what an import would create, update and skip, without writing anything.
* `wp pumpmedya-sites import <slug>` imports a site. Add `--photos` to download the site's photographs, `--credit` for the footer credit link, `--format=json` for a machine readable report. Run it with `--user=<admin>` so the content is saved with an administrator's permissions.
* The import needs the PumpPress theme. `--force` runs the import while another theme is active; see the FAQ for what that changes.

== Installation ==

1. Install and activate the PumpPress theme.
2. In your admin, go to Plugins > Add New Plugin, search for Pumpmedya Sites, then install and activate it.
3. Go to Appearance > Pumpmedya Sites and click Import on the site you like.

== Frequently Asked Questions ==

= Does it work with other themes? =

The starter sites are designed for the PumpPress theme: they write its header and footer template parts and use its color and font roles. In the admin screen the Import buttons are disabled while another theme is active, with a link to activate PumpPress.

Developers can still import into another block theme with WP-CLI and the `--force` flag. The pages, menu and images are created as usual, but the active theme's header, footer, colors and fonts are replaced by the starter site's, and the result may not look as intended. Use it on a test site first.

= Can I add the photographs after importing without them? =

Yes. Import the same site again and tick "Use photographs instead of illustrations". Pages you have not edited switch to the photos; pages you edited are kept as they are, as with any import.

= Will an import overwrite my changes? =

No. Pages, the menu, the header, the footer and styles you edited since the last import are skipped and listed in the report, and so is a front page you chose yourself. The confirmation screen shows all of this before the import runs.

= Can I import a different site later? =

Yes. The new site's pages are created next to the existing ones; the menu, header, footer and styles switch to the new site, and so does the front page when it was set by the earlier import. Pages of the earlier site stay as they are, so you can delete the ones you do not need.

= What happens when I delete the plugin? =

Deleting the plugin removes only its own settings. The pages, menus, header, footer and styles it created belong to you and stay on your site, and so do the images and photographs in wp-content/uploads/pumpmedya-sites/, which the imported pages use. The site's fonts and its small stylesheet are served by the plugin, so after deactivating it the theme's own fonts and styles are used again.

== Screenshots ==

1. Harbour, a starter site for a restaurant.
2. Bramble Dental, a starter site for a dental practice.
3. Arden & Rowe, a starter site for an accountancy firm.
4. Fenwick Autos, a starter site for a car garage.
5. Pint, a starter site for a brewery and taproom.
6. Riverside Physio, a starter site for a physiotherapy clinic.

== Changelog ==

= 1.1.1 =
* Preview images on the Pumpmedya Sites screen show each starter site with its photographs; Belgrave Executive Cars and Tyne Fabrications get a preview image.

= 1.1.0 =
* Optional photographs for 32 starter sites: tick "Use photographs instead of illustrations" on the import screen (or `--photos` in WP-CLI) to download them from pumpmedya.com into your uploads folder. Off by default; see Privacy and external requests.
* 8 new starter sites: Kestrel Precision (precision engineering), Northline (removals and courier), Belgrave Executive Cars (chauffeur and airport transfers), Lantern (inn), Calder Precision (precision machining), The Aldwick (boutique hotel and spa), Tyne Fabrications (steel fabrication), GreenLight (driving school).
* Showroom and Belgrave Executive Cars describe their cars by type instead of make and model.
* Eight more fonts in the shared font library.

= 1.0.1 =
* Preview images of four starter sites (Practice, Keyring, Harvest, Crumb) now show the business name instead of "My WordPress Website".

= 1.0.0 =
* Initial release: starter site registry, importer, Appearance > Pumpmedya Sites screen, block patterns and WP-CLI commands.
* 24 starter sites, five pages each: Harbour (restaurant), Foreman (builders and trades), Practice (dental practice), Ledger (accountancy), Spanner (plumbing and heating), Quill (law firm), Keyring (estate agent), Pitstop (car garage), Ridge (roofing and scaffolding), Bloom (physiotherapy clinic), Counter (bakery and cafe), Haven (care home), Trowel (landscaping and gardens), Lease (letting agent), Molar (dental practice), Studio (architecture and interiors), Beacon (it services), Ratio (accountancy), Mortar (house builder), Harvest (farm shop), Crumb (bakery), Ember (restaurant), Showroom (car dealership), Pint (brewery and taproom).
* Confirmation screen and `--dry-run` before every import; the owner's front page is kept; imports need the PumpPress theme (`--force` in WP-CLI).
* Images are copied to uploads, so imported content does not depend on the plugin.
* Optional footer credit link (off by default, `--credit` in WP-CLI).
* Site texts and pattern titles are translatable; shared font library and block markup library for all starter sites.

== Copyright ==

Pumpmedya Sites, (C) 2026 Pumpmedya.
Pumpmedya Sites is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Starter site fonts are licensed under the SIL Open Font License 1.1; each folder of the shared font library (sites/_fonts) holds the license text. Starter site illustrations are original placeholder graphics made for this plugin and licensed under the GPLv2 or later. The optional photographs are not part of the plugin; they were generated with AI for these starter sites, show no real people or businesses, and may be used on any site under the same terms as the illustrations.

Bundled resources:

* Starter site illustrations and logos (sites/{site}/images, sites/{site}/screenshot.webp for harbour, foreman, practice, ledger, spanner, quill, keyring, pitstop, ridge, bloom, counter, haven, trowel, lease, molar, studio, beacon, ratio, mortar, harvest, crumb, ember, showroom, pint, anvil, atlas, chauffeur, lantern, lathe, suite, weld, wheels), (C) 2026 Pumpmedya, GPLv2 or later. The businesses, people, prices and addresses in the starter sites are fictional.
* Anton font (sites/_fonts/anton), (C) 2020 The Anton Project Authors (https://github.com/googlefonts/AntonFont.git), SIL Open Font License 1.1
* Archivo font (sites/_fonts/archivo), (C) 2020 The Archivo Project Authors (https://github.com/Omnibus-Type/Archivo), SIL Open Font License 1.1
* Archivo Black font (sites/_fonts/archivo-black), (C) 2017 The Archivo Black Project Authors (https://github.com/Omnibus-Type/ArchivoBlack), SIL Open Font License 1.1
* Atkinson Hyperlegible font (sites/_fonts/atkinson-hyperlegible), (C) 2020 Braille Institute of America, Inc, SIL Open Font License 1.1
* Baloo 2 font (sites/_fonts/baloo-2), (C) 2019 The Baloo 2 Project Authors (https://github.com/EkType/Baloo2), SIL Open Font License 1.1
* Barlow font (sites/_fonts/barlow), (C) 2017 The Barlow Project Authors (https://github.com/jpt/barlow), SIL Open Font License 1.1
* Barlow Condensed font (sites/_fonts/barlow-condensed), (C) 2017 The Barlow Project Authors (https://github.com/jpt/barlow), SIL Open Font License 1.1
* Bebas Neue font (sites/_fonts/bebas-neue), (C) 2019 The Bebas Neue Project Authors (https://github.com/dharmatype/Bebas-Neue), SIL Open Font License 1.1
* Big Shoulders font (sites/_fonts/big-shoulders), (C) 2019 The Big Shoulders Project Authors (https://github.com/xotypeco/big_shoulders), SIL Open Font License 1.1
* Cormorant font (sites/_fonts/cormorant), (C) 2015 The Cormorant Project Authors (github.com/CatharsisFonts/Cormorant), SIL Open Font License 1.1
* Cormorant Garamond font (sites/_fonts/cormorant-garamond), (C) 2015 The Cormorant Project Authors (github.com/CatharsisFonts/Cormorant), SIL Open Font License 1.1
* DM Sans font (sites/_fonts/dm-sans), (C) 2014 The DM Sans Project Authors (https://github.com/googlefonts/dm-fonts), SIL Open Font License 1.1
* DM Serif Display font (sites/_fonts/dm-serif-display), (C) 2014 - 2017 Adobe Systems Incorporated (http://www.adobe.com/), with Reserved Font Name 'Source', SIL Open Font License 1.1
* Figtree font (sites/_fonts/figtree), (C) 2022 The Figtree Project Authors (https://github.com/erikdkennedy/figtree), SIL Open Font License 1.1
* Fraunces font (sites/_fonts/fraunces), (C) 2020 The Fraunces Project Authors (github.com/undercasetype/Fraunces), SIL Open Font License 1.1
* Fredoka font (sites/_fonts/fredoka), (C) 2016 The Fredoka Project Authors (https://github.com/hafontia/Fredoka-One), SIL Open Font License 1.1
* IBM Plex Mono font (sites/_fonts/ibm-plex-mono), (C) 2017 IBM Corp, SIL Open Font License 1.1
* IBM Plex Sans font (sites/_fonts/ibm-plex-sans), (C) 2019 IBM Corp, SIL Open Font License 1.1
* Instrument Sans font (sites/_fonts/instrument-sans), (C) 2022 The Instrument Sans Project Authors (https://github.com/Instrument/instrument-sans), SIL Open Font License 1.1
* Inter font (sites/_fonts/inter), (C) 2016 The Inter Project Authors (https://github.com/rsms/inter), SIL Open Font License 1.1
* Jost font (sites/_fonts/jost), (C) 2020 The Jost Project Authors (https://github.com/indestructible-type/Jost), SIL Open Font License 1.1
* Karla font (sites/_fonts/karla), (C) 2019 The Karla Project Authors (https://github.com/googlefonts/karla), SIL Open Font License 1.1
* Lato font (sites/_fonts/lato), (C) 2010-2011 by tyPoland Lukasz Dziedzic (team@latofonts.com) with Reserved Font Name "Lato", SIL Open Font License 1.1
* Lexend font (sites/_fonts/lexend), (C) 2019 The Lexend Project Authors (https://github.com/googlefonts/lexend), SIL Open Font License 1.1
* Libre Caslon Text font (sites/_fonts/libre-caslon-text), (C) 2012 The Libre Caslon Text Project Authors (https://github.com/impallari/Libre-Caslon-Text), SIL Open Font License 1.1
* Lora font (sites/_fonts/lora), (C) 2011 The Lora Project Authors (https://github.com/cyrealtype/Lora-Cyrillic), with Reserved Font Name "Lora", SIL Open Font License 1.1
* Manrope font (sites/_fonts/manrope), (C) 2019 The Manrope Project Authors (https://github.com/google/fonts/tree/main/ofl/manrope), SIL Open Font License 1.1
* Newsreader font (sites/_fonts/newsreader), (C) 2020 The Newsreader Project Authors (http://github.com/productiontype/Newsreader), SIL Open Font License 1.1
* Nunito font (sites/_fonts/nunito), (C) 2014 The Nunito Project Authors (https://github.com/googlefonts/nunito), SIL Open Font License 1.1
* Nunito Sans font (sites/_fonts/nunito-sans), (C) 2016 The Nunito Sans Project Authors (https://github.com/Fonthausen/NunitoSans), SIL Open Font License 1.1
* Open Sans font (sites/_fonts/open-sans), (C) 2020 The Open Sans Project Authors (https://github.com/googlefonts/opensans), SIL Open Font License 1.1
* Oswald font (sites/_fonts/oswald), (C) 2016 The Oswald Project Authors (https://github.com/googlefonts/OswaldFont), SIL Open Font License 1.1
* Outfit font (sites/_fonts/outfit), (C) 2021 The Outfit Project Authors (https://github.com/Outfitio/Outfit-Fonts), SIL Open Font License 1.1
* Playfair Display font (sites/_fonts/playfair-display), (C) 2017 The Playfair Display Project Authors (https://github.com/clauseggers/Playfair-Display), SIL Open Font License 1.1
* Plus Jakarta Sans font (sites/_fonts/plus-jakarta-sans), (C) 2020 The Plus Jakarta Sans Project Authors (https://github.com/tokotype/PlusJakartaSans), SIL Open Font License 1.1
* Poppins font (sites/_fonts/poppins), (C) 2020 The Poppins Project Authors (https://github.com/itfoundry/Poppins), SIL Open Font License 1.1
* Roboto font (sites/_fonts/roboto), (C) 2011 The Roboto Project Authors (https://github.com/googlefonts/roboto-classic), SIL Open Font License 1.1
* Rubik font (sites/_fonts/rubik), (C) 2015 The Rubik Project Authors (https://github.com/googlefonts/rubik), SIL Open Font License 1.1
* Saira font (sites/_fonts/saira), (C) 2020 The Saira Project Authors (https://github.com/Omnibus-Type/Saira), SIL Open Font License 1.1
* Saira Condensed font (sites/_fonts/saira-condensed), (C) 2020 The Saira Project Authors (https://github.com/Omnibus-Type/Saira), SIL Open Font License 1.1
* Sora font (sites/_fonts/sora), (C) 2019 The Sora Project Authors (https://github.com/sora-xor/sora-font), SIL Open Font License 1.1
* Source Sans 3 font (sites/_fonts/source-sans-3), (C) 2010-2020 Adobe (http://www.adobe.com/), with Reserved Font Name "Source", SIL Open Font License 1.1
* Source Serif 4 font (sites/_fonts/source-serif-4), (C) 2014-2023 Adobe (http://www.adobe.com/), with Reserved Font Name 'Source', SIL Open Font License 1.1
* Space Grotesk font (sites/_fonts/space-grotesk), (C) 2020 The Space Grotesk Project Authors (https://github.com/floriankarsten/space-grotesk), SIL Open Font License 1.1
* Unbounded font (sites/_fonts/unbounded), (C) 2022 The Unbounded Project Authors (https://github.com/googlefonts/unbounded), SIL Open Font License 1.1
* Work Sans font (sites/_fonts/work-sans), (C) 2019 The Work Sans Project Authors (https://github.com/weiweihuanghuang/Work-Sans), SIL Open Font License 1.1
* Zilla Slab font (sites/_fonts/zilla-slab), (C) 2017 The Mozilla Foundation (https://github.com/mozilla/zilla-slab), SIL Open Font License 1.1
