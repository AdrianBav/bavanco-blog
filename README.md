# Frontend assets

The compiled CSS and JavaScript and their Mix manifest are included in the repository. Install the locked dependencies and rebuild them with:

```sh
npm ci --include=dev
npm run dev
```

Laravel Mix 4 uses an older Webpack version. On Node.js 17 and later, set `NODE_OPTIONS=--openssl-legacy-provider` before running the build (in PowerShell: `$env:NODE_OPTIONS = '--openssl-legacy-provider'`). Use `npm run prod` for versioned production assets, including on Laravel Cloud.
