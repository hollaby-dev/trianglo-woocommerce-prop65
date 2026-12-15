# Trianglo: Prop 65 Warnings for WooCommerce

Trianglo writes the exact California Prop 65 warning of 27 CCR 25603, with the chemical named, and shows it on your product pages.

This is the free edition of [Trianglo](https://hollaby.com/trianglo/), the WooCommerce plugin by [Hollaby](https://hollaby.com/), exactly as it is packaged for each release.

## What it does

Selling to California? A product that can expose buyers to a listed chemical needs a Prop 65 warning on its product page, in the exact words of the regulation. Trianglo writes those words from your answers.

* In the Prop 65 tab of each product, answer three questions: what the chemical can cause, which chemical, and what the label says. Trianglo writes the full or the short warning of 27 CCR 25603, with the chemical named.
* Chemical names are checked against the OEHHA Proposition 65 list that ships with the plugin. A name that is not on it is refused with the closest names, unless you confirm it.
* The old short warning without a chemical name is used only for products labeled with it and made before 2028.
* An answer that would give a wording the regulation does not allow is refused, and the product keeps the warning it had.
* The tab shows the exact text the product page will show before you update the product.
* The warning shows under the price with the warning symbol, as real text, on classic and block themes.

Trianglo does not decide whether a product needs a warning: that depends on the chemicals the product can expose people to. It writes the exact wording once you know.

The warning text comes from California Code of Regulations, title 27, section 25603, and the chemical names from the OEHHA Proposition 65 list. Both ship inside the plugin and are updated with it. Trianglo sends nothing outside your site.

Admin screens in English and German. Compatible with High-Performance Order Storage (HPOS).

Official warnings and documentation on the Trianglo site:

* The chemicals of the list: https://hollaby.com/trianglo/prop-65-chemicals/
* Short-form warning (2025 rules): https://hollaby.com/trianglo/prop-65-short-form-warning-2025/
* Long-form warning: https://hollaby.com/trianglo/prop-65-long-form-warning/
* Warnings for online sales: https://hollaby.com/trianglo/prop-65-online-warning/
* Help: https://hollaby.com/trianglo/help/
* Which chemical name to use: https://hollaby.com/trianglo/help/which-chemical-name/

Trianglo adds no admin screen: everything is in the Prop 65 tab of each product, and the help is on the Trianglo site, at the links above. It adds no link or credit to your store.

## Installation

1. Install and activate WooCommerce, then install Trianglo from Plugins > Add New and activate it.
2. Open a product and go to its Prop 65 tab (Product data box).
3. Say what the chemical can cause, name the chemical, and say what the label shows.
4. Check the text shown in the tab, then update the product: the warning appears under the price.

Requirements: WordPress 7.0 or later, PHP 7.4 or later, WooCommerce 11.2 or later.

## Frequently asked questions

### Does Trianglo decide whether my product needs a warning?

No. It writes the exact wording once you know which chemical applies, and refuses answers that would give a wording the regulation does not allow.

### Do I type the warning text?

No. You answer three questions and the plugin writes the wording of 27 CCR 25603. Only for the special categories of 27 CCR 25607 (food, furniture, vehicles and others) you paste the text your manufacturer gives you.

### Who sees the warning?

Every visitor of the product page: the product page is where an online warning must be.

### Can I keep the old short warning?

Only for products labeled with it and made before 1 January 2028. Enter the date the product was made and labeled.

### Can a variation have its own warning?

Not yet. A variation shows the warning of its product.

### Does Trianglo send data outside my site?

No. The rules and the OEHHA list are inside the plugin; nothing is sent to us or to anyone else.

## Trianglo Pro

Trianglo Pro is for stores with many products: it sets the warnings of a whole catalogue in one go and shows them at a glance in the product list. It will be sold on https://hollaby.com/trianglo/ with e-mail support.

* Warnings set by group, by category, tag or SKU prefix, with one answer for all the products of the group
* A column in the product list that shows the form of each warning, or why a product has none
* Support by e-mail

## Documentation on hollaby.com

* Trianglo: https://hollaby.com/trianglo/

### English

* [Help](https://hollaby.com/trianglo/help/)
* [Prop 65 chemicals: the list, and those most cited in 60-day notices](https://hollaby.com/trianglo/prop-65-chemicals/)
* [Prop 65 long-form warning: the exact text](https://hollaby.com/trianglo/prop-65-long-form-warning/)
* [Prop 65 old short-form warning: until when it is allowed](https://hollaby.com/trianglo/prop-65-old-short-form-warning/)
* [Prop 65 short-form warning: the 2025 text with the chemical](https://hollaby.com/trianglo/prop-65-short-form-warning/)
* [Prop 65 short-form warning: what changed in 2025 and what ends in 2028](https://hollaby.com/trianglo/prop-65-short-form-warning-2025/)
* [Prop 65 warning generator](https://hollaby.com/trianglo/prop-65-warning-generator/)
* [Prop 65 warning online: where it must appear in your store](https://hollaby.com/trianglo/prop-65-online-warning/)
* [Supplier Prop 65 notices: the 60-day and yearly deadlines](https://hollaby.com/trianglo/prop-65-supplier-notices/)

## Support

Questions, bug reports and requests: write to trianglo@hollaby.com. Issues are turned off on this repository so that every request reaches the same inbox.

## About this repository

This repository holds the files of the free Trianglo zip, unchanged, plus this README, the LICENSE and composer.json. It is updated automatically when a new version is released; the plugin is developed elsewhere, so pull requests are not accepted here. The rules of the obligation (amounts, texts, dates) ship in `rules/` with their official sources.

## License

Trianglo is free software, released under the GNU General Public License, version 2 or (at your option) any later version (GPL-2.0-or-later). See [LICENSE](LICENSE).
