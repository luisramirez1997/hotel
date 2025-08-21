const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

/*
 |--------------------------------------------------------------------------
 | VENDOR CSS
 |--------------------------------------------------------------------------
*/ 
mix.styles(['resources/admin/app-assets/vendors/css/vendors.min.css'], 'public/css/vendor/vendors.min.css'); 
mix.styles(['resources/admin/app-assets/vendors/css/animate/animate.css'], 'public/css/vendor/animate.css'); 
mix.styles(['resources/admin/app-assets/vendors/css/extensions/sweetalert2.min.css'], 'public/css/vendor/sweetalert2.min.css');
mix.styles(['resources/admin/app-assets/vendors/css/extensions/swiper.min.css'], 'public/css/vendor/swiper.min.css');

/*NUEVOS*/
mix.styles(['resources/admin/app-assets/vendors/css/calendars/tui-time-picker.css'], 'public/css/vendor/calendar/calendars/tui-time-picker.css');
mix.styles(['resources/admin/app-assets/vendors/css/calendars/tui-date-picker.css'], 'public/css/vendor/calendar/calendars/tui-date-picker.css');
mix.styles(['resources/admin/app-assets/vendors/css/calendars/tui-calendar.min.css'], 'public/css/vendor/calendar/calendars/tui-calendar.min.css');

mix.styles(['resources/admin/app-assets/vendors/css/pickers/pickadate/pickadate.css'], 'public/css/vendor/pickadate.css');

{/* <link rel="stylesheet" type="text/css" href="../../../app-assets/vendors/css/charts/apexcharts.css"> */}

mix.styles(['resources/admin/app-assets/vendors/css/charts/apexcharts.css'], 'public/css/vendor/charts/apexcharts.css');

/*
 |--------------------------------------------------------------------------
 | THEME CSS
 |--------------------------------------------------------------------------
*/
mix.styles(['resources/admin/app-assets/css/bootstrap.css'], 'public/css/theme/bootstrap.css');
mix.styles(['resources/admin/app-assets/css/bootstrap-extended.css'], 'public/css/theme/bootstrap-extended.css');
mix.styles(['resources/admin/app-assets/css/colors.css'], 'public/css/theme/colors.css');
mix.styles(['resources/admin/app-assets/css/components.css'], 'public/css/theme/components.css');
mix.styles(['resources/admin/app-assets/css/themes/dark-layout.css'], 'public/css/theme/dark-layout.css');
mix.styles(['resources/admin/app-assets/css/themes/semi-dark-layout.css'], 'public/css/theme/semi-dark-layout.css');
mix.styles(['resources/admin/app-assets/css/plugins/forms/validation/form-validation.css'], 'public/css/theme/form-validation.css');
mix.styles(['resources/admin/app-assets/vendors/css/forms/select/select2.min.css'], 'public/css/theme/select2.min.css');
/*
 |--------------------------------------------------------------------------
 | PAGE CSS
 |--------------------------------------------------------------------------
*/
mix.styles(['resources/admin/app-assets/css/core/menu/menu-types/vertical-menu.css'], 'public/css/page/vertical-menu.css');
mix.styles(['resources/admin/app-assets/css/pages/authentication.css'], 'public/css/page/authentication.css'); 
mix.styles(['resources/admin/app-assets/css/core/menu/menu-types/vertical-menu.css'], 'public/css/page/vertical-menu.css'); 
mix.styles(['resources/admin/app-assets/css/pages/search.css'], 'public/css/page/search.css'); 
mix.styles(['resources/admin/app-assets/css/plugins/extensions/swiper.css'], 'public/css/page/swiper.css'); 

mix.styles(['resources/admin/app-assets/css/plugins/calendars/app-calendar.css'], 'public/css/page/calendar/app-calendar.css'); 

mix.styles(['resources/admin/app-assets/css/pages/app-chat.css'], 'public/css/page/app-chat.css'); 




/*
 |--------------------------------------------------------------------------
 | CUSTOM CSS
 |--------------------------------------------------------------------------
*/
mix.styles(['resources/admin/assets/css/style.css'], 'public/css/custom/style.css');
mix.styles(['resources/admin/app-assets/vendors/css/forms/spinner/jquery.bootstrap-touchspin.css'], 'public/css/custom/jquery.bootstrap-touchspin.css');

mix.styles(['resources/admin/app-assets/vendors/css/pickers/daterange/daterangepicker.css'], 'public/css/custom/daterangepicker.css');

// ------------------------------------------------------------------------------------------------- //

// --------------------------- 
/*
 |--------------------------------------------------------------------------
 | VENDOR JS
 |--------------------------------------------------------------------------
*/
mix.scripts(['resources/js/jquery-3.2.1.min.js'], 'public/js/jquery-3.2.1.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/vendors.min.js'], 'public/js/vendor/vendors.min.js').version();


mix.scripts(['resources/admin/app-assets/vendors/js/calendar/tui-code-snippet.min.js'], 'public/js/vendor/tui-code-snippet.min.js').version();

mix.scripts(['resources/admin/app-assets/vendors/js/calendar/tui-dom.js'], 'public/js/vendor/tui-dom.js').version();

mix.scripts(['resources/admin/app-assets/vendors/js/calendar/tui-time-picker.min.js'], 'public/js/vendor/tui-time-picker.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/calendar/tui-date-picker.min.js'], 'public/js/vendor/tui-date-picker.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/extensions/moment.min.js'], 'public/js/vendor/moment.min.js').version();

mix.scripts(['resources/admin/app-assets/vendors/js/calendar/chance.min.js'], 'public/js/vendor/chance.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/calendar/tui-calendar.min.js'], 'public/js/vendor/tui-calendar.min.js').version();

mix.scripts(['resources/admin/app-assets/vendors/js/pickers/pickadate/picker.js'], 'public/js/vendor/picker.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/pickers/pickadate/picker.date.js'], 'public/js/vendor/picker.date.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/pickers/pickadate/picker.time.js'], 'public/js/vendor/picker.time.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/pickers/pickadate/legacy.js'], 'public/js/vendor/legacy.js').version();


mix.scripts(['resources/admin/app-assets/vendors/js/charts/apexcharts.min.js'], 'public/js/vendor/apexcharts.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/charts/chart.min.js'], 'public/js/vendor/chart.min.js').version();


//repeater
mix.scripts(['resources/admin/app-assets/vendors/js/forms/repeater/jquery.repeater.min.js'], 'public/js/vendor/js/forms/repeater/jquery.repeater.min.js').version();






/*
 |--------------------------------------------------------------------------
 | THEME JS
 |--------------------------------------------------------------------------
*/
mix.scripts(['resources/admin/app-assets/js/core/app-menu.js'], 'public/js/theme/app-menu.js').version();
mix.scripts(['resources/admin/app-assets/js/core/app.js'], 'public/js/theme/app.js').version();
mix.scripts(['resources/admin/app-assets/js/scripts/components.js'], 'public/js/theme/components.js').version();
mix.scripts(['resources/admin/app-assets/js/scripts/footer.js'], 'public/js/theme/footer.js').version();
/*
 |--------------------------------------------------------------------------
 | PAGE JS
 |--------------------------------------------------------------------------
*/
mix.scripts(['resources/admin/app-assets/vendors/js/forms/select/select2.full.min.js'], 'public/js/page/select2.full.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/extensions/sweetalert2.all.min.js'], 'public/js/page/sweetalert2.all.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/extensions/polyfill.min.js'], 'public/js/page/polyfill.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/extensions/swiper.min.js'], 'public/js/page/swiper.min.js'); 



mix.scripts(['resources/admin/app-assets/js/scripts/extensions/calendar/calendars-data.js'], 'public/js/page/calendar/calendars-data.js'); 
mix.scripts(['resources/admin/app-assets/js/scripts/extensions/calendar/schedules.js'], 'public/js/page/calendar/schedules.js'); 
mix.scripts(['resources/admin/app-assets/js/scripts/extensions/calendar/app-calendar.js'], 'public/js/page/calendar/app-calendar.js'); 

mix.scripts(['resources/admin/app-assets/js/scripts/pages/app-chat.js'], 'public/js/page/app-chat.js'); 



mix.scripts(['resources/admin/app-assets/js/scripts/forms/form-repeater.js'], 'public/js/scripts/forms/form-repeater.js'); 




/*
 |--------------------------------------------------------------------------
 | CUSTOM JS
 |--------------------------------------------------------------------------
*/
mix.scripts(['resources/admin/app-assets/js/scripts/forms/select/form-select2.js'], 'public/js/custom/form-select2.js').version();
mix.scripts(['resources/admin/app-assets/js/scripts/pages/page-search.js'], 'public/js/custom/page-search.js').version();
mix.scripts(['resources/js/select_icon.js'], 'public/js/custom/select_icon.js').version();

mix.scripts(['resources/admin/app-assets/vendors/js/forms/spinner/jquery.bootstrap-touchspin.js'], 'public/js/custom/jquery.bootstrap-touchspin.js').version();

mix.scripts(['resources/admin/app-assets/vendors/js/pickers/daterange/moment.min.js'], 'public/js/custom/moment.min.js').version();
mix.scripts(['resources/admin/app-assets/vendors/js/pickers/daterange/daterangepicker.js'], 'public/js/custom/daterangepicker.js').version();

/*
 |--------------------------------------------------------------------------
 | COPY DIRECTORY
 |--------------------------------------------------------------------------
*/
mix.copyDirectory('resources/admin/app-assets/fonts', 'public/fonts'); 
mix.copyDirectory('resources/admin/app-assets/images', 'public/img'); 
mix.copyDirectory('resources/admin/app-assets/data', 'public/data'); 