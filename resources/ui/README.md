# Estate UI

Run `npm ci --prefix resources/ui && npm --prefix resources/ui run build` from the repository root. Commit the generated `public/estate/{ui.css,solar.svg,charts.js,jalali.js}` alongside the source. The isolated package keeps Tailwind 3 and daisyUI 4 independent of the Laravel Mix / Tailwind 2 bundle. For Vue or shared navigation changes also run `npm ci --legacy-peer-deps` and `npm run production` at the root.

`theme.css` is shared by the public Blade pages, both panels and Vue administration screens. `navigation.json` is shared by the Blade and Vue menus. The dashboard reads server-scoped counts (including `request_consultant` for price consultation requests), not synthetic reservations.

Glass icons: Minimal UI, MIT (`public/estate/glass/LICENSE.md`). Solar icons: 480 Design via Iconify, [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/), packaged as SVG symbols. Charts: ApexCharts 3, MIT.

`jalali.js` defines the `<jalali-picker>` component for the panel. Wrap a labeled `date` or `datetime-local` input in it. The component presents Persian dates and keeps the underlying ISO value (Tehran wall time) for form submission. `jalaali-js` is bundled locally under the MIT license. Do not override daisyUI's `--fallback-p` with an opaque color: it also overrides the alpha channel on tinted backgrounds. Use `--estate-action` for solid buttons instead.
