# Extension:ExternalFileLinks
>![INFO]
>Does not work for MediaWiki 1.47 because no parsoid support or sum
A MediaWiki extension that allows MediaWiki to use externalimages alongside native [[File:imagename|options|caption]] syntax to display external images as though they were local images.

## Installation
1. Enable `$wgExternalImages = true;`
2. Clone the repository into your MediaWiki extensions folder, or add it to your dockerfile.
```
cd extensions/
git clone https://github.com/HEofOttoman/mediawiki-ExternalFileLinks.git extensions/ExternalFilelinks
```
3. Enable the extension. `wfLoadExtension( 'ExternalFileLinks' )`

---

This is a blank extension template. It doesn't really do anything on its own.
It is intended to provide a boiler template for an actual MediaWiki extension.

If you are checking this out from Git and intend to use it, you may use the
following commands to make a clean directory of just this template without the
Git meta-data and other examples.

	cd extensions
	git clone https://gerrit.wikimedia.org/r/mediawiki/extensions/BoilerPlate.git
	cp -r BoilerPlate ./MyExtension
	rm -rf ./MyExtension/.git

This automates the recommended code checkers for PHP and JavaScript code in Wikimedia projects
(see https://www.mediawiki.org/wiki/Continuous_integration/Entry_points).
To take advantage of this automation.

1. install nodejs, npm, and PHP composer
2. change to the extension's directory
3. `npm install`
4. `composer install`

Once set up, running `npm test` and `composer test` will run automated code checks.
