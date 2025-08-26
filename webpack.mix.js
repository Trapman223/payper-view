const mix = require('laravel-mix');
const esbuild = require('esbuild');

mix.js('resources/js/app.js', 'public/js')
   .react()
   .webpackConfig({
      module: {
         rules: [
            {
               test: /\.js$/,
               exclude: /node_modules/,
               use: {
                  loader: 'esbuild-loader',
                  options: {
                     loader: 'jsx', // Or 'tsx' if you use TypeScript
                     target: 'es2015'
                  }
               }
            }
         ]
      }
   })
   .sass('resources/sass/app.scss', 'public/css');
