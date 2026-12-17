const path = require('path');
const { Compilation, sources } = require('webpack');
const CopyPlugin = require('copy-webpack-plugin');
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');

const ROOT = __dirname;
const OUTPUT = path.join(ROOT, 'public/assets/webpack');
const VENDORS = path.join(ROOT, 'public/assets/vendors');

/**
 * Menulis manifest.json: nama asli -> nama acak. Dibaca helper webpack_asset() di PHP.
 * Contoh: { "app.js": "3f9c….js", "app/images/favicon.png": "a81b….png" }
 */
class ManifestPlugin {
  apply(compiler) {
    compiler.hooks.thisCompilation.tap('ManifestPlugin', (compilation) => {
      const stage = Compilation.PROCESS_ASSETS_STAGE_REPORT;

      compilation.hooks.processAssets.tap({ name: 'ManifestPlugin', stage }, () => {
        const manifest = {};

        for (const [name, entry] of compilation.entrypoints) {
          for (const file of entry.getFiles()) {
            manifest[`${name}${path.extname(file)}`] = file;
          }
        }

        for (const { name, info } of compilation.getAssets()) {
          if (info.sourceFilename?.startsWith('webpack/')) {
            manifest[info.sourceFilename.slice('webpack/'.length)] = name;
          }
        }

        const sorted = Object.fromEntries(Object.entries(manifest).sort(([a], [b]) => a.localeCompare(b)));
        compilation.emitAsset('manifest.json', new sources.RawSource(`${JSON.stringify(sorted, null, 2)}\n`));
      });
    });
  }
}

const vendor = (from, to) => ({
  from: path.join(ROOT, 'node_modules', from),
  to: path.join(VENDORS, to),
  info: { minimized: true }, // Sudah diminifikasi pembuatnya.
});

module.exports = (env, { mode }) => ({
  context: ROOT,
  entry: {
    app: './webpack/app.js',
    admin: './webpack/admin.js',
  },
  output: {
    path: OUTPUT,
    publicPath: 'auto',
    filename: '[contenthash:20].js',
    assetModuleFilename: '[contenthash:20][ext]',
    clean: true,
  },
  devtool: mode === 'development' ? 'inline-source-map' : false,
  module: {
    rules: [
      {
        test: /\.scss$/,
        use: [
          MiniCssExtractPlugin.loader,
          { loader: 'css-loader', options: { importLoaders: 2 } },
          { loader: 'postcss-loader', options: { postcssOptions: { plugins: ['autoprefixer'] } } },
          {
            loader: 'sass-loader',
            options: {
              sassOptions: {
                // Bootstrap 5.3 masih memakai @import dan fungsi warna versi lama.
                quietDeps: true,
                silenceDeprecations: ['import'],
              },
            },
          },
        ],
      },
      { test: /\.(png|jpe?g|webp|svg)$/, type: 'asset/resource' },
      { test: /\.woff2$/, type: 'asset/resource' },
    ],
  },
  optimization: {
    minimizer: ['...', new CssMinimizerPlugin({ minimizerOptions: { preset: ['default', { svgo: false }] } })],
  },
  plugins: [
    new MiniCssExtractPlugin({ filename: '[contenthash:20].css' }),
    new CopyPlugin({
      patterns: [
        vendor('bootstrap-icons/font/bootstrap-icons.min.css', 'bootstrap-icons/'),
        vendor('bootstrap-icons/font/fonts', 'bootstrap-icons/fonts/'),
        vendor('ckeditor5/dist/browser/ckeditor5.umd.js', 'ckeditor5/'),
        vendor('ckeditor5/dist/browser/ckeditor5.css', 'ckeditor5/'),
        vendor('ckeditor5/dist/browser/ckeditor5-content.css', 'ckeditor5/'),
        vendor('ckeditor5/dist/translations/id.umd.js', 'ckeditor5/translations/'),
      ],
    }),
    new ManifestPlugin(),
  ],
  performance: { hints: false },
});
