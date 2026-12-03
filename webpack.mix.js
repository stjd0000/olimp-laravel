const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Laravel Mix
 |--------------------------------------------------------------------------
 | Bootstrap, jQuery, Font Awesome и собственные стили собираются в
 | public/css/app.css и public/js/app.js. Команды:
 |   npm run dev      — сборка для разработки;
 |   npm run watch    — сборка с отслеживанием изменений;
 |   npm run build    — production-сборка.
 */

mix
    .js('resources/js/app.js', 'public/js')
    .sass('resources/scss/app.scss', 'public/css', {
        sassOptions: {
            quietDeps: true,
            silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'if-function', 'mixed-decls']
        }
    })
    .options({
        processCssUrls: true
    })
    .sourceMaps();

if (mix.inProduction()) {
    mix.version();
}
