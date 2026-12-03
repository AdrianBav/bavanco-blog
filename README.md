# Frontend assets

The compiled CSS and JavaScript and their Mix manifest are included in the repository. After changing frontend source files, install the locked dependencies and rebuild them:

```sh
npm ci --legacy-peer-deps --ignore-scripts
npm run dev
```

Laravel Mix 2 uses an older Webpack version. On Node.js 17 and later, set `NODE_OPTIONS=--openssl-legacy-provider` before running the build (in PowerShell: `$env:NODE_OPTIONS = '--openssl-legacy-provider'`). Use `npm run prod` for versioned production assets.
