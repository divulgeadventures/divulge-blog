# Site fixes

Small website fixes applied by the "Divulge Site Fixes" WPCode snippet (`wpcode/divulge-site-fixes.php`), so changes can be made without wp-admin or Chrome.

- One JSON file per batch: `fixes/YYYY-MM-DD-NN-short-name.json` with a `"changes"` list. Each file is applied once, in name order, within about an hour.
- Never edit a file that has already been applied: add a new file instead.
- Supported change types and their fields are listed at the top of the snippet. Always include the `expect...` value so nothing is changed if the site differs.
- Results: https://divulgeadventures.com/wp-json/dvg/v1/fixes-log (or Tools > Divulge Site Fixes in wp-admin).
