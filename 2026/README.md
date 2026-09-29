# communitycoins.org

## Structure

- `index.html` contains all page content, links, navigation, and native
  Case/Challenge drawers.
- `styles.css` contains the full visual design and responsive layout.
- `assets/` contains the logos, favicon, root photograph, coin markers, and two
  frozen map illustrations.

There is no framework, package manager, build command, iframe, JavaScript,
Tailwind runtime, analytics code, or external font dependency.

## Editing

Edit prose and links directly in `index.html`. Search for a visible heading,
such as `Why the monetary absence matters`, to find its section.

Edit colors and typography at the top of `styles.css`. The rest of the
stylesheet is grouped by visible page component.

The two maps are ordinary SVG assets. Their paths and markers are fixed
snapshots, so no mapping library is needed in production. The initiative list
below the world map remains the primary accessible set of links.

## Running

For local review, open `index.html` directly in a browser. For production,
serve this directory with any ordinary web server.

A minimal Caddy site block is:

```caddy
communitycoins.org {
    root * /var/www/communitycoins
    file_server
}
```
