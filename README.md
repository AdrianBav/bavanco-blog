# PHP runtime

This application currently supports PHP 8.1 through 8.4. Laravel 10's session handlers are not compatible with PHP 8.6. In Laravel Cloud, select PHP 8.4 under the environment's **General Settings > Runtime** and redeploy; the Composer constraint alone does not change the Cloud runtime.

# Frontend assets

The compiled CSS and JavaScript and their Mix manifest are included in the repository. Install the locked dependencies and rebuild them with:

```sh
npm ci --include=dev
npm run dev
```

Laravel Mix 4 uses an older Webpack version. On Node.js 17 and later, set `NODE_OPTIONS=--openssl-legacy-provider` before running the build (in PowerShell: `$env:NODE_OPTIONS = '--openssl-legacy-provider'`). Use `npm run prod` for versioned production assets, including on Laravel Cloud.
