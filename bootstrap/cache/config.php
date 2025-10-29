<?php return array (
  'activitylog' => 
  array (
    'enabled' => true,
    'delete_records_older_than_days' => 365,
    'default_log_name' => 'default',
    'default_auth_driver' => NULL,
    'subject_returns_soft_deleted_models' => false,
    'activity_model' => 'Spatie\\Activitylog\\Models\\Activity',
    'table_name' => 'activity_log',
    'database_connection' => NULL,
  ),
  'app' => 
  array (
    'name' => 'Laravel',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://localhost/newsadminv2/',
    'asset_url' => NULL,
    'timezone' => 'UTC',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'key' => 'base64:ZG2alaSyn4xnJUwfCwqn8u1AzXqX/Nu/fmQ8pJPaFUI=',
    'cipher' => 'AES-256-CBC',
    'providers' => 
    array (
      0 => 'Laravel\\Sanctum\\SanctumServiceProvider',
      1 => 'Illuminate\\Auth\\AuthServiceProvider',
      2 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      3 => 'Illuminate\\Bus\\BusServiceProvider',
      4 => 'Illuminate\\Cache\\CacheServiceProvider',
      5 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      6 => 'Illuminate\\Cookie\\CookieServiceProvider',
      7 => 'Illuminate\\Database\\DatabaseServiceProvider',
      8 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      9 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      10 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      11 => 'Illuminate\\Hashing\\HashServiceProvider',
      12 => 'Illuminate\\Mail\\MailServiceProvider',
      13 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      14 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      15 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      16 => 'Illuminate\\Queue\\QueueServiceProvider',
      17 => 'Illuminate\\Redis\\RedisServiceProvider',
      18 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      19 => 'Illuminate\\Session\\SessionServiceProvider',
      20 => 'Illuminate\\Translation\\TranslationServiceProvider',
      21 => 'Illuminate\\Validation\\ValidationServiceProvider',
      22 => 'Illuminate\\View\\ViewServiceProvider',
      23 => 'App\\Providers\\AppServiceProvider',
      24 => 'App\\Providers\\AuthServiceProvider',
      25 => 'App\\Providers\\EventServiceProvider',
      26 => 'App\\Providers\\RouteServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Http' => 'Illuminate\\Support\\Facades\\Http',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'Str' => 'Illuminate\\Support\\Str',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'api' => 
      array (
        'driver' => 'sanctum',
        'provider' => 'users',
      ),
      'sanctum' => 
      array (
        'driver' => 'sanctum',
        'provider' => NULL,
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
        'throttle' => 60,
      ),
    ),
    'password_timeout' => 10800,
  ),
  'broadcasting' => 
  array (
    'default' => 'log',
    'connections' => 
    array (
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => '',
        'secret' => '',
        'app_id' => '',
        'options' => 
        array (
          'cluster' => 'mt1',
          'useTLS' => true,
        ),
      ),
      'ably' => 
      array (
        'driver' => 'ably',
        'key' => NULL,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'array' => 
      array (
        'driver' => 'array',
        'serialize' => false,
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
        'lock_connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\framework/cache/data',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'cache',
        'lock_connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
    ),
    'prefix' => 'laravel_cache',
  ),
  'changelog' => 
  array (
    'v8.1.6' => 
    array (
      'date' => '22 November, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Add a feature to remove the demo from the asset path. <a href="https://preview.keenthemes.com/metronic8/laravel/documentation/getting-started/multi-demo/build">See documentation</a>',
        ),
        'update' => 
        array (
          0 => 'Synchronize the base version update - <a href="https://preview.keenthemes.com/html/metronic/docs/getting-started/changelog" class="fw-bold" target="_blank">Changelog</a>.',
          1 => 'Rename function in <code>app/helpers.php</code> from <code>assetCustom()</code> to <code>getAsset()</code>',
          2 => 'Update the Bootstrap version.',
        ),
        'fix' => 
        array (
          0 => 'Fix reset password form action url.',
          1 => 'Remove duplicated app.js file.',
          2 => 'Fix missing JS file error <code>init.js</code>',
          3 => 'Fix <code>demo3</code> aside option in the config file.',
        ),
      ),
    ),
    'v8.1.5' => 
    array (
      'date' => '6 October, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Synchronize the base version update - <a href="https://preview.keenthemes.com/html/metronic/docs/getting-started/changelog" class="fw-bold" target="_blank">Changelog</a>.',
          1 => 'Update plugin <code>yajra/laravel-datatables-buttons</code> version.',
          2 => 'Update plugin <code>yajra/laravel-datatables-oracle</code> version.',
          3 => 'Sync layout with the Metronic HTML version',
          4 => 'Improve the sidebar light/dark layout initialization.',
        ),
        'fix' => 
        array (
          0 => 'Fix latest datatable version <code>yajra/laravel-datatables</code> compatibility.',
        ),
      ),
    ),
    'v8.1.4' => 
    array (
      'date' => '12 September, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'No changes',
        ),
        'fix' => 
        array (
        ),
      ),
    ),
    'v8.1.3' => 
    array (
      'date' => '9 September, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Update and sync core assets from the HTML version.',
          1 => 'Documentation updates.',
        ),
        'fix' => 
        array (
          0 => 'Fix logo switch in the dark mode.',
          1 => 'Fix laravel build error. <code>Base table or view not found: 1146 Table \'laravel_template.settings\' doesn\'t exist</code>',
          2 => 'Fix default layout setting value with <code>dark-sidebar</code>.',
          3 => 'Fix navbar icon cursor on hover.',
        ),
      ),
    ),
    'v8.1.2' => 
    array (
      'date' => '18 August, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'New dark sidebar layout for demo1. <a href="https://preview.keenthemes.com/metronic8/laravel">Preview</a>',
          1 => 'New dashboard widgets. <a href="https://preview.keenthemes.com/metronic8/laravel">Preview</a>',
          2 => 'New error page - 404 Not Found page. <a href="https://preview.keenthemes.com/metronic8/laravel/error/error-404">Preview</a>',
          3 => 'New error page - 500 Server Error page. <a href="https://preview.keenthemes.com/metronic8/laravel/error/error-500">Preview</a>',
          4 => 'New layout customizer for Theme Mode, RTL demo and Sidebar Layout.',
        ),
        'update' => 
        array (
          0 => 'Update and sync core assets from the HTML version.',
          1 => 'Centralize <code>vendors</code> list from config.',
          2 => 'Remove <code>barryvdh/laravel-debugbar</code> plugin.',
          3 => 'Change global <code>Google Font</code> to <code>Inter</code>. <a href="https://preview.keenthemes.com/metronic8/laravel">Preview</a>',
          4 => 'Documentation improvements.',
        ),
        'fix' => 
        array (
          0 => 'Fix <code>webpack mix</code> to include widgets javascript files in the build.',
          1 => 'Fix checkbox',
          2 => 'Removed unused loader component.',
          3 => 'Removed unused 3rd party plugins.',
        ),
      ),
    ),
    'v8.1.1' => 
    array (
      'date' => '14 July, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Remove dark params',
          1 => 'Update <code>webpack.mix.js</code> to remove unused plugins.',
        ),
        'fix' => 
        array (
          0 => 'Fixed all demos logo path.',
        ),
      ),
    ),
    'v8.1.0' => 
    array (
      'date' => '5 July, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => '<code class="ms-0">Dark Mode</code> dynamic switch support.',
        ),
        'update' => 
        array (
          0 => 'Update and sync core assets from the HTML version.',
          1 => '<code>Bootstrap v5.2.0</code> framework update.',
          2 => '<code class="ms-0">Dark Mode</code> code refactoring to enable dynamic theme mode switch.',
          3 => '<code>Font Awesome v6.1.1</code> icon set update.',
          4 => '<code>Datatables.net v1.12.1</code> plugin update.',
          5 => '<code>CKEditor v34.0.0</code> plugin update.',
          6 => '<code>Popperjs v2.11.5</code> update.',
        ),
        'fix' => 
        array (
          0 => 'Fix missing <code>fonticons</code>.',
          1 => 'Fix config load for nested URLs.',
          2 => 'Fix error on the log page (LogReader plugin).',
        ),
      ),
    ),
    'v8.0.38' => 
    array (
      'date' => '30 March, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Update and sync core assets from the HTML version.',
          1 => 'Documentation improvement.',
          2 => 'Upgrade <code>LogReader</code> plugin to work with Laravel 9',
        ),
        'fix' => 
        array (
          0 => 'Fix dark mode for demo7.',
          1 => 'Fix <code>jstree</code> missing image.',
          2 => 'Remove <code>jquery</code> autoload in the webpack mix.',
          3 => 'Fix datatable spacing.',
          4 => 'Fix <code>LogReader</code> plugin error for datatable demo page.',
        ),
      ),
    ),
    'v8.0.37' => 
    array (
      'date' => '4 March, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Improve Laravel version 9 integration.',
          1 => 'Update and sync core assets from the HTML version.',
          2 => 'Improve README file documentation.',
        ),
        'fix' => 
        array (
          0 => 'Fix Laravel 9 installation error.',
          1 => 'Remove <code>fideloper/proxy</code> old library to support Laravel 9.',
          2 => 'Remove <code>laravel-page-speed</code> old library to support Laravel 9.',
        ),
      ),
    ),
    'v8.0.36' => 
    array (
      'date' => '12 February, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added a new icons set - <code>fonticons</code>.',
          1 => 'Added a new <code>dark mode</code> dropdown menu.',
        ),
        'update' => 
        array (
          0 => 'Upgrade Laravel version 9',
          1 => 'Update core assets from the HTML version.',
          2 => 'Improve setup documentations.',
        ),
        'fix' => 
        array (
          0 => 'Fixed the dropdown in Datatable. Use <code>KTMenu.createInstances();</code> to reinitialize the dropdown.',
          1 => 'Fixed the authorization error after a long inactivity.',
          2 => 'Fixed code error when running <code>php artisan optimize</code> command.',
          3 => 'Fixed undefined route page and redirect to home page.',
          4 => 'Fixed missing vendor files <code>resources/views/vendor</code>',
        ),
      ),
    ),
    'v8.0.35' => 
    array (
      'date' => '12 January, 2022',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added chat drawer component.',
        ),
        'update' => 
        array (
          0 => 'Update package.json <code>@popperjs/core</code> version with <code>~2.10.1</code>',
          1 => 'Update core assets from the HTML version.',
        ),
        'fix' => 
        array (
          0 => 'Fixed <code>popper</code> plugin dependency warning during <code>npm install</code>.',
          1 => 'Fixed <code>toastr</code> path using custom plugin <code>resources/assets/core/plugins/toastr/build/toastr.css</code>.',
          2 => 'Fixed <code>webpack-rtl-plugin</code> compilation error by updating its version to 2.0.0',
        ),
      ),
    ),
    'v8.0.34' => 
    array (
      'date' => '31 December, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added engage toolbar.',
          1 => 'Added main menu toggle button in mobile view mode.',
        ),
        'update' => 
        array (
          0 => 'Exclude pre-compiled assets.',
          1 => 'Update core assets from the HTML version.',
          2 => 'Update documentation.',
        ),
        'fix' => 
        array (
          0 => 'Fixed active menu highlight for home page.',
        ),
      ),
    ),
    'v8.0.33' => 
    array (
      'date' => '17 December, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Update core assets from the HTML version.',
          1 => 'Improved Webpack Mix integration to fix undefined jQuery plugin issues.',
          2 => 'Restrict <code>Popper</code> version to <code>v2.10.1</code> in <code>packages.json</code>.',
        ),
        'fix' => 
        array (
          0 => 'Fixed <code>select2</code> dropdown position in the RTL mode and in the minified build.',
          1 => 'Fixed <code>select2</code> event <code>change.select2</code> not trigger',
          2 => 'Fixed undefined <code>select2</code> jquery plugin',
          3 => 'Fixed undefined <code>DataTables</code> jquery plugin when initialized multiple tables.',
          4 => 'Fixed missing <code>flatpickr</code> plugin CSS.',
          5 => 'Fixed missing <code>CSRF token</code> in the reset password page.',
          6 => '<code>KTMenu</code> dropdown position issue caused by <code>Popper v2.11.0</code> auto update. Requires packages update with <code>Yarn</code>.',
        ),
      ),
    ),
    'v8.0.30' => 
    array (
      'date' => '11 November, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Update core assets from HTML version.',
        ),
        'fix' => 
        array (
        ),
      ),
    ),
    'v8.0.29' => 
    array (
      'date' => '29 October, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Menu title can render in the translation function <code>__(\'Title Text\')</code> via <code>config/global/menu.php</code> file.',
        ),
        'fix' => 
        array (
          0 => 'Fixed null error in the menu permission function.',
        ),
      ),
    ),
    'v8.0.28' => 
    array (
      'date' => '14 October, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 9</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo9">preview</a>.',
          1 => 'Added new <code>Demo 9 Dark Mode</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo9&mode=dark">preview</a>.',
        ),
        'update' => 
        array (
          0 => 'Removed <code>index</code> from default home page URL.',
          1 => 'Use <code>preload</code> CSS files to improve application performance.',
        ),
        'fix' => 
        array (
          0 => 'Fixed documentation file reference paths.',
          1 => 'Fixed <code>demo7</code> sample tabs menu.',
        ),
      ),
    ),
    'v8.0.27' => 
    array (
      'date' => '5 October, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 8</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo8">preview</a>.',
          1 => 'Added new <code>Demo 8 Dark Mode</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo8&mode=dark">preview</a>.',
        ),
        'update' => 
        array (
        ),
        'fix' => 
        array (
          0 => 'Removed and replaced PHP tags <code>&lt;?php ?&gt;</code> with Laravel blade tags.',
        ),
      ),
    ),
    'v8.0.26' => 
    array (
      'date' => '30 September, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 6</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo6">preview</a>.',
        ),
        'update' => 
        array (
          0 => 'Docs improvements to add new plugins and integrate within webpack mix.',
        ),
        'fix' => 
        array (
          0 => 'Fixed RTL issue for <code>select2</code> dropdown plugin.',
          1 => 'Fixed token error in reset password page.',
          2 => 'Fixed demo5 webpack mix build error.',
          3 => 'Fixed demo5 login page missing images.',
        ),
      ),
    ),
    'v8.0.25' => 
    array (
      'date' => '20 September, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 5</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo5">preview</a>.',
          1 => 'Added new <code>Demo 7 Dark mode</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo7&rtl=1">preview</a>.',
        ),
        'update' => 
        array (
          0 => 'Update documentation for removing unused demos.',
          1 => '<code>Bootstrap v5.1.1</code>update - <a href="https://blog.getbootstrap.com/2021/09/07/bootstrap-5-1-1/" class="fw-bold" target="_blank">Preview</a>.',
        ),
        'fix' => 
        array (
          0 => 'Fixed null variable error <code>$info</code> in profile setting page.',
          1 => '<code>KTMenu</code>dropdown alignment issue on mobile mode',
        ),
      ),
    ),
    'v8.0.24' => 
    array (
      'date' => '1 September, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Integrated demo dashboard charts (ApexCharts) with demo API calls. See <a href="https://preview.keenthemes.com/metronic8/laravel/index">preview</a>.',
        ),
        'update' => 
        array (
          0 => 'Removed <code>data-kt-menu-flip</code> attributes from the HTML code of <code>KTMenu</code> instances to automatically handle the responsive and parent overflow modes.',
        ),
        'fix' => 
        array (
          0 => 'Fixed <code>Overview</code> route page error.',
          1 => 'Fixed missing icons for RTL mode.',
          2 => 'Fixed <code>KTMenu</code> responsive and parent overflow issues.',
        ),
      ),
    ),
    'v8.0.23' => 
    array (
      'date' => '21 August, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 3</code> layout. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo3">preview</a>.',
          1 => 'Added new <code>Demo 3</code> dark layout. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo3&mode=dark">preview</a>.',
        ),
        'update' => 
        array (
          0 => '<code>Duotone</code> SVG icons replaced with in-house designed <code>Duotune</code> icons',
          1 => 'Update illustration images.',
          2 => 'Improve core layout HTML classes for all demos.',
          3 => 'Support pages config for dynamic routes. Eg. <code>/users/{id}/edit</code>. See example in <code>app/Http/Controllers/UsersController.php</code>.',
        ),
        'fix' => 
        array (
          0 => 'Fixed dropdown close when click on the input inside dropdown.',
          1 => 'Fixed webpack mix build for RTL with command. Use this command to build RTL <code>npm run dev --demo1 --rtl</code>.',
          2 => 'Fixed missing bootstrap icon files in webpack mix build.',
          3 => '<code>.container</code> class changed to <code>.container-xxl</code> in demos layouts for better responsiveness in small to medium desktops.',
        ),
      ),
    ),
    'v8.0.22' => 
    array (
      'date' => '06 August, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 4</code> layout. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo4">preview</a>.',
        ),
        'update' => 
        array (
          0 => 'Enable dark mode for <code>Demo 2</code>. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo2&mode=dark">preview</a>.',
          1 => 'Move <code>Demo 3</code> to <code>Demo 7</code>.',
        ),
        'fix' => 
        array (
          0 => 'Fixed menu icon path in demo1 was imported from different demo assets.',
          1 => 'Use Laravel helper function <code>asset()</code> for images.',
          2 => 'Use Laravel helper function <code>@php ... @endphp</code> for additional PHP code in the blade file.',
          3 => 'Show 404 page for non-exist demo.',
        ),
      ),
    ),
    'v8.0.21' => 
    array (
      'date' => '30 July, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 3</code> layout. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo3">preview</a>.',
        ),
        'update' => 
        array (
          0 => 'Avatar image URL path with <code>subdir</code> option',
        ),
        'fix' => 
        array (
        ),
      ),
    ),
    'v8.0.20' => 
    array (
      'date' => '26 July, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Webpack mix enhancement for <code>Datatable</code> plugin.',
          1 => 'Rename function name <code>skin</code> to <code>mode</code> globally.',
        ),
        'fix' => 
        array (
          0 => 'Fixed redirect <code>demo2</code> after login for preview.',
        ),
      ),
    ),
    'v8.0.19' => 
    array (
      'date' => '21 July, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'Rename <code>dark-skin</code> to <code>dark-mode</code> globally.',
        ),
        'fix' => 
        array (
          0 => 'Fixed change password using wrong variable name.',
          1 => 'Error handling if <code>Spatie Permission</code> plugin exist.',
        ),
      ),
    ),
    'v8.0.18' => 
    array (
      'date' => '16 July, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added new <code>Demo 2</code> layout. Updated <code>webpack.mix.js</code> to build <code>Demo 2</code> asset files. See <a href="https://preview.keenthemes.com/metronic8/laravel/login?demo=demo2">preview</a>.',
          1 => 'Added <code>Demo 1 Dark Mode</code>. Updated <code>webpack.mix.js</code> to build dark CSS files. See <a href="https://preview.keenthemes.com/metronic8/laravel/index?mode=dark">preview</a>',
        ),
        'update' => 
        array (
          0 => 'Folder restructure of <code>view</code> and <code>assets</code> to support multi demos.',
          1 => 'Rename helper function <code>assetIfHasRTL()</code> to <code>assetCustom()</code>.',
          2 => 'Moved shared config for demos to global config <code>config/global</code>',
          3 => 'Update <code>package.json</code> plugin packages version.',
          4 => 'Update <code>composer.json</code> plugin packages version.',
          5 => 'Update <code>webpack.mix.js</code> file to rename output CSS file name <code>plugins/global/extend.bundle.css</code> to <code>plugins/global/plugins-custom.bundle.css</code>',
          6 => 'Update <code>datatable</code> plugin in <code>webpack.mix.js</code> file.',
        ),
        'fix' => 
        array (
          0 => 'Fixed missing breadcrumb in the documentation page.',
        ),
      ),
    ),
    'v8.0.17' => 
    array (
      'date' => '06 July, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
        ),
        'update' => 
        array (
          0 => 'New documentation layout integration.',
          1 => 'Update <code>webpack.mix.js</code> to move reusable assets to global.',
        ),
        'fix' => 
        array (
          0 => 'Fixed page configuration with asterisk (<code>*</code>) path.',
        ),
      ),
    ),
    'v8.0.16' => 
    array (
      'date' => '29 June, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added <code>Account Overview</code> demo page.',
          1 => 'Added <code>Change Password</code> feature on profile page.',
          2 => 'Added <code>Change Email</code> feature on profile page.',
          3 => 'Added <code>Audit Log</code> listing page. The logs are automatically created by the user\'s activity in the user Model. Eg. Registering, reset password, update email, update user information, etc.',
          4 => 'Added <code>Laravel Socialite</code> plugin package and demo Google login integration.',
        ),
        'update' => 
        array (
          0 => 'Update Laravel <code>Breeze</code> package version.',
        ),
        'fix' => 
        array (
          0 => 'Fixed page redirect to login page after successfully reset password.',
          1 => 'Fixed <code>Datatables</code> loading spinner.',
          2 => 'Fixed avatar image for internal image path and external image path registered by Google login.',
          3 => 'Fixed sample code formatting in the documentation pages.',
        ),
      ),
    ),
    'v8.0.15' => 
    array (
      'date' => '17 June, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added <code>Account Settings</code> demo page with ajax form.',
          1 => 'Added <code>avatar</code> image upload and view.',
        ),
        'update' => 
        array (
          0 => 'Separated <code>name</code> into two fields; <code>first_name</code> and <code>last_name</code>.',
        ),
        'fix' => 
        array (
          0 => 'Fixed <code>reference</code> page to list all plugins from <code>composer.json</code>.',
          1 => 'Fixed <code>datatable</code> listing demo column width.',
        ),
      ),
    ),
    'v8.0.14' => 
    array (
      'date' => '8 June, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added <code>System Error Log</code> demo page.',
        ),
        'update' => 
        array (
        ),
        'fix' => 
        array (
        ),
      ),
    ),
    'v8.0.13' => 
    array (
      'date' => '4 June, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => 'Added <code>PHPUnit Test</code> for basic pages.',
        ),
        'update' => 
        array (
          0 => 'Synced with the latest Metronic 8 HTML version core assets.',
        ),
        'fix' => 
        array (
          0 => 'Fixed <code>@else</code> code in <code>master.blade.php</code>.',
          1 => 'Fixed SVG icon display',
        ),
      ),
    ),
    'v8.0.12' => 
    array (
      'date' => '31 May, 2021',
      'changelog' => 
      array (
        'new' => 
        array (
          0 => '<code>Demo 1 Laravel 8</code> version - <a href="https://preview.keenthemes.com/metronic8/laravel/" class="fw-bold" target="_blank">Preview</a>.',
        ),
        'update' => 
        array (
        ),
        'fix' => 
        array (
        ),
      ),
    ),
  ),
  'cors' => 
  array (
    'paths' => 
    array (
      0 => 'api/*',
      1 => 'sanctum/csrf-cookie',
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => false,
  ),
  'database' => 
  array (
    'default' => 'mysql',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'url' => NULL,
        'database' => 'bug_tracker_db',
        'prefix' => '',
        'foreign_key_constraints' => true,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'bug_tracker_db',
        'username' => 'root',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => 'InnoDB ROW_FORMAT=DYNAMIC',
        'options' => 
        array (
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'bug_tracker_db',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'schema' => 'public',
        'sslmode' => 'prefer',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'bug_tracker_db',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'client' => 'phpredis',
      'options' => 
      array (
        'cluster' => 'redis',
        'prefix' => 'laravel_database_',
      ),
      'default' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => '0',
      ),
      'cache' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => '1',
      ),
    ),
  ),
  'datatables' => 
  array (
    'search' => 
    array (
      'smart' => true,
      'multi_term' => true,
      'case_insensitive' => true,
      'use_wildcards' => false,
      'starts_with' => false,
    ),
    'index_column' => 'DT_RowIndex',
    'engines' => 
    array (
      'eloquent' => 'Yajra\\DataTables\\EloquentDataTable',
      'query' => 'Yajra\\DataTables\\QueryDataTable',
      'collection' => 'Yajra\\DataTables\\CollectionDataTable',
      'resource' => 'Yajra\\DataTables\\ApiResourceDataTable',
    ),
    'builders' => 
    array (
    ),
    'nulls_last_sql' => ':column :direction NULLS LAST',
    'error' => NULL,
    'columns' => 
    array (
      'excess' => 
      array (
        0 => 'rn',
        1 => 'row_num',
      ),
      'escape' => '*',
      'raw' => 
      array (
        0 => 'action',
      ),
      'blacklist' => 
      array (
        0 => 'password',
        1 => 'remember_token',
      ),
      'whitelist' => '*',
    ),
    'json' => 
    array (
      'header' => 
      array (
      ),
      'options' => 0,
    ),
    'callback' => 
    array (
      0 => '$',
      1 => '$.',
      2 => 'function',
    ),
  ),
  'datatables-buttons' => 
  array (
    'namespace' => 
    array (
      'base' => 'DataTables',
      'model' => '',
    ),
    'pdf_generator' => 'snappy',
    'snappy' => 
    array (
      'options' => 
      array (
        'no-outline' => true,
        'margin-left' => '0',
        'margin-right' => '0',
        'margin-top' => '10mm',
        'margin-bottom' => '10mm',
      ),
      'orientation' => 'landscape',
    ),
    'parameters' => 
    array (
      'dom' => 'Bfrtip',
      'order' => 
      array (
        0 => 
        array (
          0 => 0,
          1 => 'desc',
        ),
      ),
      'buttons' => 
      array (
        0 => 'create',
        1 => 'export',
        2 => 'print',
        3 => 'reset',
        4 => 'reload',
      ),
    ),
    'generator' => 
    array (
      'columns' => 'id,add your columns,created_at,updated_at',
      'buttons' => 'create,export,print,reset,reload',
      'dom' => 'Bfrtip',
    ),
  ),
  'datatables-html' => 
  array (
    'namespace' => 'LaravelDataTables',
    'table' => 
    array (
      'class' => 'table',
      'id' => 'dataTableBuilder',
    ),
    'script' => 'datatables::script',
    'editor' => 'datatables::editor',
    'callback' => 
    array (
      0 => '$',
      1 => '$.',
      2 => 'function',
    ),
  ),
  'demo1' => 
  array (
    'general' => 
    array (
      'use_demo' => true,
      'product' => 
      array (
        'name' => 'Metronic',
        'description' => 'Metronic - Bootstrap 5 HTML, VueJS, React, Angular & Laravel Admin Dashboard Theme',
        'preview' => 'https://preview.keenthemes.com/metronic8/laravel',
        'home' => 'https://keenthemes.com/metronic',
        'purchase' => 'https://1.envato.market/EA4JP',
        'licenses' => 
        array (
          'terms' => 'https://themeforest.net/licenses/standard',
          'types' => 
          array (
            0 => 
            array (
              'title' => 'Regular License',
              'description' => 'For single end product used by you or one client',
              'tooltip' => 'Use, by you or one client in a single end product which end users are not charged for',
              'price' => '39',
            ),
            1 => 
            array (
              'title' => 'Extended License',
              'description' => 'For single SaaS app with paying users',
              'tooltip' => 'Use, by you or one client, in a single end product which end users can be charged for.',
              'price' => '939',
            ),
          ),
        ),
        'demos' => 
        array (
          'demo1' => 
          array (
            'title' => 'Demo 1',
            'description' => 'Default Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo1.png',
          ),
          'demo2' => 
          array (
            'title' => 'Demo 2',
            'description' => 'SaaS Application',
            'published' => true,
            'thumbnail' => 'demos/demo2.png',
          ),
          'demo3' => 
          array (
            'title' => 'Demo 3',
            'description' => 'New Trend',
            'published' => true,
            'thumbnail' => 'demos/demo3.png',
          ),
          'demo4' => 
          array (
            'title' => 'Demo 4',
            'description' => 'Intranet Application',
            'published' => true,
            'thumbnail' => 'demos/demo4.png',
          ),
          'demo5' => 
          array (
            'title' => 'Demo 5',
            'description' => 'Support Forum',
            'published' => true,
            'thumbnail' => 'demos/demo5.png',
          ),
          'demo6' => 
          array (
            'title' => 'Demo 6',
            'description' => 'Admin Backend',
            'published' => true,
            'thumbnail' => 'demos/demo6.png',
          ),
          'demo7' => 
          array (
            'title' => 'Demo 7',
            'description' => 'CRM Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo7.png',
          ),
          'demo8' => 
          array (
            'title' => 'Demo 8',
            'description' => 'Core Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo8.png',
          ),
          'demo9' => 
          array (
            'title' => 'Demo 9',
            'description' => 'Fancy Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo9.png',
          ),
          'demo10' => 
          array (
            'title' => 'Demo 10',
            'description' => 'Project Grid',
            'published' => false,
            'thumbnail' => 'demos/demo10.png',
          ),
          'demo11' => 
          array (
            'title' => 'Demo 11',
            'description' => 'Light Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo11.png',
          ),
          'demo12' => 
          array (
            'title' => 'Demo 12',
            'description' => 'Creative Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo12.png',
          ),
          'demo13' => 
          array (
            'title' => 'Demo 13',
            'description' => 'Classic Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo13.png',
          ),
          'demo14' => 
          array (
            'title' => 'Demo 14',
            'description' => 'Interactive Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo14.png',
          ),
          'demo15' => 
          array (
            'title' => 'Demo 15',
            'description' => 'Member Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo15.png',
          ),
          'demo16' => 
          array (
            'title' => 'Demo 16',
            'description' => 'Modern Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo16.png',
          ),
          'demo17' => 
          array (
            'title' => 'Demo 17',
            'description' => 'Fancy Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo17.png',
          ),
          'demo18' => 
          array (
            'title' => 'Demo 18',
            'description' => 'Minimalistic Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo18.png',
          ),
          'demo19' => 
          array (
            'title' => 'Demo 19',
            'description' => 'Futuristic Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo19.png',
          ),
          'demo20' => 
          array (
            'title' => 'Demo 20',
            'description' => 'Advanced Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo20.png',
          ),
          'demo21' => 
          array (
            'title' => 'Demo 21',
            'description' => 'Monochrome Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo21.png',
          ),
          'demo22' => 
          array (
            'title' => 'Demo 22',
            'description' => 'Social Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo22.png',
          ),
          'demo23' => 
          array (
            'title' => 'Demo 23',
            'description' => 'SaaS Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo23.png',
          ),
          'demo24' => 
          array (
            'title' => 'Demo 24',
            'description' => 'Compact Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo24.png',
          ),
        ),
      ),
      'meta' => 
      array (
        'title' => 'Metronic - the world\'s #1 selling Bootstrap Admin Theme Ecosystem for HTML, Vue, React, Angular & Laravel',
        'description' => 'The most advanced Bootstrap Admin Theme on Themeforest trusted by 94,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue & Laravel versions. Grab your copy now and get life-time updates for free.',
        'keywords' => 'Metronic, bootstrap, bootstrap 5, Angular, VueJs, React, Laravel, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon',
        'canonical' => 'https://preview.keenthemes.com/metronic8',
      ),
      'general' => 
      array (
        'website' => 'https://keenthemes.com',
        'about' => 'https://keenthemes.com',
        'contact' => 'mailto:support@keenthemes.com',
        'support' => 'https://keenthemes.com/support',
        'bootstrap-docs-link' => 'https://getbootstrap.com/docs/5.0',
        'licenses' => 'https://keenthemes.com/licensing',
        'social-accounts' => 
        array (
          0 => 
          array (
            'name' => 'Youtube',
            'url' => 'https://www.youtube.com/c/KeenThemesTuts/videos',
            'logo' => 'svg/social-logos/youtube.svg',
            'class' => 'h-20px',
          ),
          1 => 
          array (
            'name' => 'Github',
            'url' => 'https://github.com/KeenthemesHub',
            'logo' => 'svg/social-logos/github.svg',
            'class' => 'h-20px',
          ),
          2 => 
          array (
            'name' => 'Twitter',
            'url' => 'https://twitter.com/keenthemes',
            'logo' => 'svg/social-logos/twitter.svg',
            'class' => 'h-20px',
          ),
          3 => 
          array (
            'name' => 'Instagram',
            'url' => 'https://www.instagram.com/keenthemes',
            'logo' => 'svg/social-logos/instagram.svg',
            'class' => 'h-20px',
          ),
          4 => 
          array (
            'name' => 'Facebook',
            'url' => 'https://www.facebook.com/keenthemes',
            'logo' => 'svg/social-logos/facebook.svg',
            'class' => 'h-20px',
          ),
          5 => 
          array (
            'name' => 'Dribbble',
            'url' => 'https://dribbble.com/keenthemes',
            'logo' => 'svg/social-logos/dribbble.svg',
            'class' => 'h-20px',
          ),
        ),
      ),
      'layout' => 
      array (
        'docs' => 
        array (
          'logo-path' => 
          array (
            'default' => 'logos/logo-1.svg',
            'dark' => 'logos/logo-1-dark.svg',
          ),
          'logo-class' => 'h-25px',
        ),
        'illustrations' => 
        array (
          'set' => 'sketchy-1',
        ),
        'main' => 
        array (
          'type' => 'default',
        ),
        'loader' => 
        array (
          'display' => false,
        ),
        'header' => 
        array (
          'width' => 'fluid',
          'left' => 'menu',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => true,
          ),
          'menu-icon' => 'svg',
        ),
        'toolbar' => 
        array (
          'display' => true,
          'width' => 'fluid',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => false,
          ),
          'layout' => 'toolbar-1',
          'layouts' => 
          array (
            'toolbar-1' => 
            array (
              'height' => '55px',
              'height-tablet-and-mobile' => '55px',
            ),
            'toolbar-2' => 
            array (
              'height' => '75px',
              'height-tablet-and-mobile' => '65px',
            ),
            'toolbar-3' => 
            array (
              'height' => '55px',
              'height-tablet-and-mobile' => '55px',
            ),
            'toolbar-4' => 
            array (
              'height' => '65px',
              'height-tablet-and-mobile' => '65px',
            ),
            'toolbar-5' => 
            array (
              'height' => '75px',
              'height-tablet-and-mobile' => '65px',
            ),
          ),
        ),
        'page-title' => 
        array (
          'display' => true,
          'breadcrumb' => true,
          'description' => false,
          'layout' => 'default',
          'direction' => 'row',
          'responsive' => true,
          'responsive-breakpoint' => 'lg',
          'responsive-target' => '#kt_toolbar_container',
        ),
        'aside' => 
        array (
          'display' => true,
          'theme' => 'dark',
          'menu' => 'main',
          'fixed' => true,
          'minimized' => false,
          'minimize' => true,
          'hoverable' => true,
          'menu-icon' => 'svg',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
      ),
      'vendors' => 
      array (
        'datatables' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/datatables/datatables.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/datatables/datatables.bundle.js',
          ),
        ),
        'formrepeater' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/formrepeater/formrepeater.bundle.js',
          ),
        ),
        'fullcalendar' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/fullcalendar/fullcalendar.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/fullcalendar/fullcalendar.bundle.js',
          ),
        ),
        'flotcharts' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/flotcharts/flotcharts.bundle.js',
          ),
        ),
        'google-jsapi' => 
        array (
          'js' => 
          array (
            0 => '//www.google.com/jsapi',
          ),
        ),
        'tinymce' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/tinymce/tinymce.bundle.js',
          ),
        ),
        'ckeditor-classic' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-classic.bundle.js',
          ),
        ),
        'ckeditor-inline' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-inline.bundle.js',
          ),
        ),
        'ckeditor-balloon' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-balloon.bundle.js',
          ),
        ),
        'ckeditor-balloon-block' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-balloon-block.bundle.js',
          ),
        ),
        'ckeditor-document' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-document.bundle.js',
          ),
        ),
        'draggable' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/draggable/draggable.bundle.js',
          ),
        ),
        'fslightbox' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/fslightbox/fslightbox.bundle.js',
          ),
        ),
        'jkanban' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/jkanban/jkanban.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/jkanban/jkanban.bundle.js',
          ),
        ),
        'typedjs' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/typedjs/typedjs.bundle.js',
          ),
        ),
        'cookiealert' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/cookiealert/cookiealert.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/cookiealert/cookiealert.bundle.js',
          ),
        ),
        'cropper' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/cropper/cropper.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/cropper/cropper.bundle.js',
          ),
        ),
        'vis-timeline' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/vis-timeline/vis-timeline.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/vis-timeline/vis-timeline.bundle.js',
          ),
        ),
        'jstree' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/jstree/jstree.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/jstree/jstree.bundle.js',
          ),
        ),
        'prismjs' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/prismjs/prismjs.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/prismjs/prismjs.bundle.js',
          ),
        ),
        'leaflet' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/leaflet/leaflet.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/leaflet/leaflet.bundle.js',
          ),
        ),
        'amcharts' => 
        array (
          'js' => 
          array (
            0 => 'https://cdn.amcharts.com/lib/5/index.js',
            1 => 'https://cdn.amcharts.com/lib/5/xy.js',
            2 => 'https://cdn.amcharts.com/lib/5/percent.js',
            3 => 'https://cdn.amcharts.com/lib/5/radar.js',
            4 => 'https://cdn.amcharts.com/lib/5/themes/Animated.js',
          ),
        ),
        'amcharts-maps' => 
        array (
          'js' => 
          array (
            0 => 'https://cdn.amcharts.com/lib/5/index.js',
            1 => 'https://cdn.amcharts.com/lib/5/map.js',
            2 => 'https://cdn.amcharts.com/lib/5/geodata/worldLow.js',
            3 => 'https://cdn.amcharts.com/lib/5/geodata/continentsLow.js',
            4 => 'https://cdn.amcharts.com/lib/5/geodata/usaLow.js',
            5 => 'https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js',
            6 => 'https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js',
            7 => 'https://cdn.amcharts.com/lib/5/themes/Animated.js',
          ),
        ),
        'amcharts-stock' => 
        array (
          'js' => 
          array (
            0 => 'https://cdn.amcharts.com/lib/5/index.js',
            1 => 'https://cdn.amcharts.com/lib/5/xy.js',
            2 => 'https://cdn.amcharts.com/lib/5/themes/Animated.js',
          ),
        ),
        'bootstrap-select' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/bootstrap-select/bootstrap-select.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/bootstrap-select/bootstrap-select.bundle.js',
          ),
        ),
      ),
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
    ),
    'menu' => 
    array (
      'documentation' => 
      array (
        0 => 
        array (
          'heading' => 'Getting Started',
        ),
        1 => 
        array (
          'title' => 'Overview',
          'path' => 'documentation/getting-started/overview',
        ),
        2 => 
        array (
          'title' => 'Build',
          'path' => 'documentation/getting-started/build',
        ),
        3 => 
        array (
          'title' => 'Multi-demo',
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Overview',
                'path' => 'documentation/getting-started/multi-demo/overview',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Build',
                'path' => 'documentation/getting-started/multi-demo/build',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        4 => 
        array (
          'title' => 'File Structure',
          'path' => 'documentation/getting-started/file-structure',
        ),
        5 => 
        array (
          'title' => 'Customization',
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'SASS',
                'path' => 'documentation/getting-started/customization/sass',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Javascript',
                'path' => 'documentation/getting-started/customization/javascript',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        6 => 
        array (
          'title' => 'Dark Mode Version',
          'path' => 'documentation/getting-started/dark-mode',
        ),
        7 => 
        array (
          'title' => 'RTL Version',
          'path' => 'documentation/getting-started/rtl',
        ),
        8 => 
        array (
          'title' => 'Troubleshoot',
          'path' => 'documentation/getting-started/troubleshoot',
        ),
        9 => 
        array (
          'title' => 'Changelog <span class="badge badge-changelog badge-light-danger bg-hover-danger text-hover-white fw-bold fs-9 px-2 ms-2">v8.1.6</span>',
          'breadcrumb-title' => 'Changelog',
          'path' => 'documentation/getting-started/changelog',
        ),
        10 => 
        array (
          'title' => 'References',
          'path' => 'documentation/getting-started/references',
        ),
        11 => 
        array (
          'custom' => '<div class="h-30px"></div>',
        ),
        12 => 
        array (
          'heading' => 'Configuration',
        ),
        13 => 
        array (
          'title' => 'General',
          'path' => 'documentation/configuration/general',
        ),
        14 => 
        array (
          'title' => 'Menu',
          'path' => 'documentation/configuration/menu',
        ),
        15 => 
        array (
          'title' => 'Page',
          'path' => 'documentation/configuration/page',
        ),
        16 => 
        array (
          'title' => 'Add NPM Plugin',
          'path' => 'documentation/configuration/npm-plugins',
        ),
        17 => 
        array (
          'custom' => '<div class="h-30px"></div>',
        ),
        18 => 
        array (
          'heading' => 'General',
        ),
        19 => 
        array (
          'title' => 'DataTables',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Overview',
                'path' => 'documentation/general/datatables/overview',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        20 => 
        array (
          'title' => 'Remove Demos',
          'path' => 'documentation/general/remove-demos',
        ),
        21 => 
        array (
          'custom' => '<div class="h-30px"></div>',
        ),
        22 => 
        array (
          'heading' => 'HTML Theme',
        ),
        23 => 
        array (
          'title' => 'Components',
          'path' => '//preview.keenthemes.com/metronic8/demo1/documentation/base/utilities.html',
        ),
        24 => 
        array (
          'title' => 'Documentation',
          'path' => '//preview.keenthemes.com/metronic8/demo1/documentation/getting-started.html',
        ),
      ),
      'main' => 
      array (
        0 => 
        array (
          'title' => 'Dashboard',
          'path' => 'dashboard',
          'icon' => '<i class="bi bi-grid-1x2-fill" style="font-weight: 600;font-size: 18px;"></i>',
        ),
        1 => 
        array (
          'title' => 'Users',
          'icon' => '<i class="bi bi-person-circle" style="font-weight: 600;font-size: 18px;"></i>',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion menu-active-bg',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Users details',
                'path' => 'users/details',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Add User',
                'path' => 'user/add',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Issue',
          'icon' => '<i class="bi bi-nut-fill" style="font-weight: 600;font-size: 18px;"></i>',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion menu-active-bg',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Issues',
                'path' => 'issues',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Add Issue',
                'path' => 'add/issue',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        3 => 
        array (
          'title' => 'Status Log',
          'path' => 'statuslog',
          'icon' => '<i class="bi bi-person-circle" style="font-weight: 600;font-size: 18px;"></i>',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
        ),
      ),
      'horizontal' => 
      array (
      ),
    ),
    'pages' => 
    array (
      '' => 
      array (
        'title' => 'Dashboard',
        'description' => '',
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => true,
            'breadcrumb' => false,
          ),
        ),
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/widgets.bundle.js',
            ),
          ),
          'vendors' => 
          array (
            0 => 'fullcalendar',
            1 => 'amcharts',
            2 => 'amcharts-maps',
          ),
        ),
      ),
      'login' => 
      array (
        'title' => 'Login',
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/custom/authentication/sign-in/general.js',
            ),
          ),
        ),
        'layout' => 
        array (
          'main' => 
          array (
            'type' => 'blank',
            'body' => 
            array (
              'class' => 'bg-body',
            ),
          ),
        ),
      ),
      'register' => 
      array (
        'title' => 'Register',
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/custom/authentication/sign-up/general.js',
            ),
          ),
        ),
        'layout' => 
        array (
          'main' => 
          array (
            'type' => 'blank',
            'body' => 
            array (
              'class' => 'bg-body',
            ),
          ),
        ),
      ),
      'forgot-password' => 
      array (
        'title' => 'Forgot Password',
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/custom/authentication/password-reset/password-reset.js',
            ),
          ),
        ),
        'layout' => 
        array (
          'main' => 
          array (
            'type' => 'blank',
            'body' => 
            array (
              'class' => 'bg-body',
            ),
          ),
        ),
      ),
      'log' => 
      array (
        'audit' => 
        array (
          'title' => 'Audit Log',
          'assets' => 
          array (
            'custom' => 
            array (
              'css' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.css',
              ),
              'js' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.js',
              ),
            ),
          ),
        ),
        'system' => 
        array (
          'title' => 'System Log',
          'assets' => 
          array (
            'custom' => 
            array (
              'css' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.css',
              ),
              'js' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.js',
              ),
            ),
          ),
        ),
      ),
      'error' => 
      array (
        'error-404' => 
        array (
          'title' => 'Error 404',
        ),
        'error-500' => 
        array (
          'title' => 'Error 500',
        ),
      ),
      'account' => 
      array (
        'overview' => 
        array (
          'title' => 'Account Overview',
          'view' => 'account/overview/overview',
          'assets' => 
          array (
            'custom' => 
            array (
              'js' => 
              array (
                0 => 'js/custom/widgets.js',
              ),
            ),
          ),
        ),
        'settings' => 
        array (
          'title' => 'Account Settings',
          'assets' => 
          array (
            'custom' => 
            array (
              'js' => 
              array (
                0 => 'js/custom/account/settings/profile-details.js',
                1 => 'js/custom/account/settings/signin-methods.js',
                2 => 'js/custom/modals/two-factor-authentication.js',
              ),
            ),
          ),
        ),
      ),
      'users' => 
      array (
        'title' => 'User List',
        '*' => 
        array (
          'title' => 'Show User',
          'edit' => 
          array (
            'title' => 'Edit User',
          ),
        ),
      ),
      'documentation' => 
      array (
        '*' => 
        array (
          'assets' => 
          array (
            'vendors' => 
            array (
              0 => 'prismjs',
            ),
            'custom' => 
            array (
              'js' => 
              array (
                0 => 'js/custom/documentation/documentation.js',
              ),
            ),
          ),
          'layout' => 
          array (
            'base' => 'docs',
            'content' => 
            array (
              'width' => 'fixed',
              'layout' => 'documentation',
            ),
            'aside' => 
            array (
              'display' => true,
              'theme' => 'light',
              'minimize' => false,
              'menu' => 'documentation',
            ),
            'header' => 
            array (
              'left' => 'page-title',
            ),
            'toolbar' => 
            array (
              'display' => false,
            ),
            'page-title' => 
            array (
              'layout' => 'documentation',
              'description' => false,
              'responsive' => true,
              'responsive-target' => '#kt_header_nav',
            ),
          ),
        ),
        'getting-started' => 
        array (
          'overview' => 
          array (
            'title' => 'Overview',
            'description' => '',
            'view' => 'documentation/getting-started/overview',
          ),
          'build' => 
          array (
            'title' => 'Gulp',
            'description' => '',
            'view' => 'documentation/getting-started/build/build',
          ),
          'multi-demo' => 
          array (
            'overview' => 
            array (
              'title' => 'Overview',
              'description' => '',
              'view' => 'documentation/getting-started/multi-demo/overview',
            ),
            'build' => 
            array (
              'title' => 'Multi-demo Build',
              'description' => '',
              'view' => 'documentation/getting-started/multi-demo/build',
            ),
          ),
          'file-structure' => 
          array (
            'title' => 'File Structure',
            'description' => '',
            'view' => 'documentation/getting-started/file-structure',
          ),
          'customization' => 
          array (
            'sass' => 
            array (
              'title' => 'SASS',
              'description' => '',
              'view' => 'documentation/getting-started/customization/sass',
            ),
            'javascript' => 
            array (
              'title' => 'Javascript',
              'description' => '',
              'view' => 'documentation/getting-started/customization/javascript',
            ),
          ),
          'dark-mode' => 
          array (
            'title' => 'Dark Mode Version',
            'view' => 'documentation/getting-started/dark-mode',
          ),
          'rtl' => 
          array (
            'title' => 'RTL Version',
            'view' => 'documentation/getting-started/rtl',
          ),
          'troubleshoot' => 
          array (
            'title' => 'Troubleshoot',
            'view' => 'documentation/getting-started/troubleshoot',
          ),
          'changelog' => 
          array (
            'title' => 'Changelog',
            'description' => 'version and update info',
            'view' => 'documentation/getting-started/changelog/changelog',
          ),
          'updates' => 
          array (
            'title' => 'Updates',
            'description' => 'components preview and usage',
            'view' => 'documentation/getting-started/updates',
          ),
          'references' => 
          array (
            'title' => 'References',
            'description' => '',
            'view' => 'documentation/getting-started/references',
          ),
        ),
        'general' => 
        array (
          'datatables' => 
          array (
            'overview' => 
            array (
              'title' => 'Overview',
              'description' => 'plugin overview',
              'view' => 'documentation/general/datatables/overview/overview',
            ),
          ),
          'remove-demos' => 
          array (
            'title' => 'Remove Demos',
            'description' => 'How to remove unused demos',
            'view' => 'documentation/general/remove-demos/index',
          ),
        ),
        'configuration' => 
        array (
          'general' => 
          array (
            'title' => 'General Configuration',
            'description' => '',
            'view' => 'documentation/configuration/general',
          ),
          'menu' => 
          array (
            'title' => 'Menu Configuration',
            'description' => '',
            'view' => 'documentation/configuration/menu',
          ),
          'page' => 
          array (
            'title' => 'Page Configuration',
            'description' => '',
            'view' => 'documentation/configuration/page',
          ),
          'npm-plugins' => 
          array (
            'title' => 'Add NPM Plugin',
            'description' => 'Add new NPM plugins and integrate within webpack mix',
            'view' => 'documentation/configuration/npm-plugins',
          ),
        ),
      ),
    ),
  ),
  'demo2' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'type' => 'default',
          'primary-color' => '#009EF7',
          'body' => 
          array (
            'background-image' => 'patterns/header-bg.jpg',
          ),
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'header' => 
        array (
          'display' => true,
          'width' => 'fixed',
          'left' => 'menu',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => true,
          ),
          'menu-icon' => 'svg',
        ),
        'toolbar' => 
        array (
          'display' => true,
          'layout' => 'default',
          'width' => 'fixed',
        ),
        'page-title' => 
        array (
          'display' => true,
          'breadcrumb' => true,
          'description' => false,
        ),
        'aside' => 
        array (
          'display' => false,
          'sticky' => true,
          'menu' => 'main',
          'menu-icon' => 'svg',
        ),
        'content' => 
        array (
          'width' => 'fixed',
          'layout' => 'default',
        ),
        'footer' => 
        array (
          'width' => 'fixed',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
      ),
    ),
    'menu' => 
    array (
    ),
    'pages' => 
    array (
      'login' => 
      array (
        'title' => 'Login',
        'layout' => 
        array (
          'main' => 
          array (
            'body' => 
            array (
              'background-image' => NULL,
            ),
          ),
        ),
      ),
      'register' => 
      array (
        'title' => 'Register',
        'layout' => 
        array (
          'main' => 
          array (
            'body' => 
            array (
              'background-image' => NULL,
            ),
          ),
        ),
      ),
      'forgot-password' => 
      array (
        'title' => 'Forgot Password',
        'layout' => 
        array (
          'main' => 
          array (
            'body' => 
            array (
              'background-image' => NULL,
            ),
          ),
        ),
      ),
    ),
  ),
  'demo3' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'type' => 'default',
          'primary-color' => '#04C8C8',
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
        'header' => 
        array (
          'display' => true,
          'width' => 'fixed',
          'fixed' => 
          array (
            'desktop' => false,
            'tablet-and-mobile' => false,
          ),
        ),
        'page-title' => 
        array (
          'display' => true,
          'breadcrumb' => true,
          'description' => false,
          'responsive' => true,
          'responsive-breakpoint' => 'lg',
          'responsive-target' => '#kt_toolbar_container',
        ),
        'aside' => 
        array (
          'menu-icon' => 'svg',
          'display' => true,
        ),
        'sidebar' => 
        array (
          'display' => true,
        ),
        'content' => 
        array (
          'width' => 'fixed',
        ),
        'footer' => 
        array (
          'width' => 'fixed',
        ),
      ),
    ),
    'menu' => 
    array (
    ),
    'pages' => 
    array (
      '' => 
      array (
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => true,
            'breadcrumb' => false,
          ),
        ),
      ),
    ),
  ),
  'demo4' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'type' => 'default',
          'primary-color' => '#7239EA',
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
        'header' => 
        array (
          'display' => true,
          'width' => 'fluid',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => true,
          ),
          'menu-icon' => 'svg',
          'menu' => true,
        ),
        'page-title' => 
        array (
          'display' => true,
          'description' => false,
          'breadcrumb' => true,
        ),
        'toolbar' => 
        array (
          'display' => false,
        ),
        'aside' => 
        array (
          'fixed' => true,
          'menu-icon' => 'font',
        ),
        'content' => 
        array (
          'width' => 'fixed',
          'layout' => 'default',
        ),
        'footer' => 
        array (
          'width' => 'fixed',
        ),
      ),
    ),
    'menu' => 
    array (
      'compact' => 
      array (
        '' => 
        array (
          'breadcrumb-title' => 'Dashboard',
          'icon' => '<i class="bi bi-house fs-2"></i>',
          'attributes' => 
          array (
            'link' => 
            array (
              'title' => 'Dashboard',
              'data-bs-toggle' => 'tooltip',
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'path' => '',
        ),
        'account' => 
        array (
          'breadcrumb-title' => 'Account',
          'icon' => '<i class="bi bi-shield-check fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
              'data-kt-menu-flip' => 'bottom',
            ),
            'link' => 
            array (
              'title' => 'Account',
              'data-bs-toggle' => 'tooltip',
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">Account</span>',
              ),
              1 => 
              array (
                'title' => 'Overview',
                'path' => 'account/overview',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              2 => 
              array (
                'title' => 'Settings',
                'path' => 'account/settings',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        'system' => 
        array (
          'breadcrumb-title' => 'System',
          'icon' => '<i class="bi bi-file-earmark-lock fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
              'data-kt-menu-flip' => 'bottom',
            ),
            'link' => 
            array (
              'title' => 'Account',
              'data-bs-toggle' => 'tooltip',
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">System</span>',
              ),
              1 => 
              array (
                'title' => 'System Log',
                'path' => 'log/system',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              2 => 
              array (
                'title' => 'Audit Log',
                'path' => 'log/audit',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        'resources' => 
        array (
          'breadcrumb-title' => 'Resources',
          'icon' => '<i class="bi bi-gear fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
              'data-kt-menu-flip' => 'bottom',
            ),
            'link' => 
            array (
              'title' => 'Resources',
              'data-bs-toggle' => 'tooltip',
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">Resources</span>',
              ),
              1 => 
              array (
                'title' => 'Documentation',
                'attributes' => 
                array (
                  'link' => 
                  array (
                    'title' => 'Check out the complete documentation',
                    'data-bs-toggle' => 'tooltip',
                    'data-bs-trigger' => 'hover',
                    'data-bs-dismiss' => 'click',
                    'data-bs-placement' => 'right',
                  ),
                ),
                'icon' => 
                array (
                  'svg' => '',
                  'font' => '<i class="bi bi-box fs-3"></i>',
                ),
                'path' => 'documentation/getting-started',
              ),
              2 => 
              array (
                'title' => 'Changelog v8.1.6',
                'icon' => 
                array (
                  'svg' => '',
                  'font' => '<i class="bi bi-card-text fs-3"></i>',
                ),
                'path' => 'documentation/getting-started/changelog',
              ),
            ),
          ),
        ),
      ),
    ),
    'pages' => 
    array (
      '' => 
      array (
        'title' => 'Dashboard',
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => false,
            'breadcrumb' => true,
          ),
        ),
      ),
    ),
  ),
  'demo5' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'base' => 'default',
          'type' => 'default',
          'primary-color' => '#009EF7',
        ),
        'docs' => 
        array (
          'logo-path' => 
          array (
            'default' => 'logos/logo-1.svg',
            'dark' => 'logos/logo-1-dark.svg',
          ),
          'logo-class' => 'h-25px',
        ),
        'illustrations' => 
        array (
          'set' => 'sketchy-1',
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'header' => 
        array (
          'display' => true,
          'width' => 'fixed',
          'menu' => true,
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => true,
          ),
          'menu-icon' => 'svg',
        ),
        'toolbar' => 
        array (
          'display' => true,
        ),
        'page-title' => 
        array (
          'display' => true,
          'breadcrumb' => true,
          'description' => false,
          'layout' => 'default',
          'direction' => 'row',
          'responsive' => true,
          'responsive-breakpoint' => 'lg',
          'responsive-target' => '#kt_toolbar_container',
        ),
        'aside' => 
        array (
          'display' => true,
        ),
        'sidebar' => 
        array (
          'display' => true,
        ),
        'content' => 
        array (
          'width' => 'fixed',
          'layout' => 'default',
        ),
        'footer' => 
        array (
          'width' => 'fixed',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
      ),
    ),
    'menu' => 
    array (
      'main' => 
      array (
        0 => 
        array (
          'title' => 'Ask Question',
          'path' => 'apps/devs/ask',
        ),
        1 => 
        array (
          'title' => 'Search',
          'path' => 'apps/devs/search',
        ),
        2 => 
        array (
          'title' => 'Tags',
          'path' => 'apps/devs/tag',
        ),
        3 => 
        array (
          'title' => 'Question',
          'path' => 'apps/devs/question',
        ),
      ),
    ),
    'pages' => 
    array (
      '' => 
      array (
        'title' => 'All Questions',
        'description' => '(6,299)',
        'view' => 'apps/devs/index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => true,
            'breadcrumb' => false,
          ),
          'toolbar' => 
          array (
            'primary-button-label' => 'Ask Question',
            'primary-button-url' => 'apps/devs/ask',
          ),
          'sidebar' => 
          array (
            'display' => true,
          ),
        ),
        'assets' => 
        array (
          'vendors' => 
          array (
            0 => 'fullcalendar',
          ),
        ),
      ),
      'apps' => 
      array (
        'devs' => 
        array (
          'ask' => 
          array (
            'title' => 'Ask a Questions',
            'description' => '(or any community post)',
            'view' => 'apps/devs/ask',
            'layout' => 
            array (
              'sidebar' => 
              array (
                'display' => true,
              ),
            ),
            'assets' => 
            array (
              'custom' => 
              array (
                'js' => 
                array (
                ),
              ),
            ),
          ),
          'search' => 
          array (
            'title' => 'Ask a Questions',
            'description' => '(or any community post)',
            'view' => 'apps/devs/search',
            'layout' => 
            array (
              'toolbar' => 
              array (
                'display' => false,
              ),
              'sidebar' => 
              array (
                'display' => true,
                'search' => false,
              ),
            ),
          ),
          'tag' => 
          array (
            'title' => 'Tag: Metronic',
            'description' => '(1,850 questions)',
            'view' => 'apps/devs/tag',
            'layout' => 
            array (
              'toolbar' => 
              array (
                'primary-button-label' => 'Ask Question',
                'primary-button-url' => 'apps/devs/ask',
              ),
              'sidebar' => 
              array (
                'display' => true,
              ),
            ),
          ),
          'question' => 
          array (
            'title' => 'How to use Metronic with Laravel Framework ?',
            'description' => '',
            'view' => 'apps/devs/question',
            'layout' => 
            array (
              'toolbar' => 
              array (
                'display' => false,
              ),
              'sidebar' => 
              array (
                'display' => true,
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  'demo6' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'base' => 'default',
          'type' => 'default',
          'primary-color' => '#009EF7',
        ),
        'docs' => 
        array (
          'logo-path' => 
          array (
            'default' => 'logos/logo-1.svg',
            'dark' => 'logos/logo-1-dark.svg',
          ),
          'logo-class' => 'h-25px',
        ),
        'illustrations' => 
        array (
          'set' => 'sketchy-1',
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'header' => 
        array (
          'display' => true,
          'width' => 'fluid',
          'left' => 'menu',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => true,
          ),
          'menu-icon' => 'font',
        ),
        'toolbar' => 
        array (
          'display' => true,
          'width' => 'fluid',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => false,
          ),
        ),
        'page-title' => 
        array (
          'display' => true,
          'breadcrumb' => true,
          'description' => false,
          'responsive' => true,
          'responsive-breakpoint' => 'lg',
          'responsive-target' => '#kt_toolbar_container',
        ),
        'aside' => 
        array (
          'display' => true,
          'fixed' => true,
          'menu-icon' => 'font',
        ),
        'content' => 
        array (
          'width' => 'fixed',
        ),
        'footer' => 
        array (
          'width' => 'fluid',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
      ),
    ),
    'menu' => 
    array (
      'demo6-aside' => 
      array (
        '' => 
        array (
          'title' => 'Home',
          'icon' => '<i class="bi bi-house fs-2"></i>',
          'attributes' => 
          array (
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'path' => '',
        ),
        'account' => 
        array (
          'title' => 'Account',
          'icon' => '<i class="bi bi-shield-check fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
            ),
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">Account</span>',
              ),
              1 => 
              array (
                'title' => 'Overview',
                'path' => 'account/overview',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              2 => 
              array (
                'title' => 'Settings',
                'path' => 'account/settings',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              3 => 
              array (
                'title' => 'Security',
                'path' => '#',
                'bullet' => '<span class="bullet bullet-dot"></span>',
                'attributes' => 
                array (
                  'link' => 
                  array (
                    'title' => 'Coming soon',
                    'data-bs-toggle' => 'tooltip',
                    'data-bs-trigger' => 'hover',
                    'data-bs-dismiss' => 'click',
                    'data-bs-placement' => 'right',
                  ),
                ),
              ),
            ),
          ),
        ),
        'system' => 
        array (
          'title' => 'System',
          'icon' => '<i class="bi bi-layers fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
            ),
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">System</span>',
              ),
              1 => 
              array (
                'title' => 'Settings',
                'path' => '#',
                'bullet' => '<span class="bullet bullet-dot"></span>',
                'attributes' => 
                array (
                  'link' => 
                  array (
                    'title' => 'Coming soon',
                    'data-bs-toggle' => 'tooltip',
                    'data-bs-trigger' => 'hover',
                    'data-bs-dismiss' => 'click',
                    'data-bs-placement' => 'right',
                  ),
                ),
              ),
              2 => 
              array (
                'title' => 'Audit Log',
                'path' => 'log/audit',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              3 => 
              array (
                'title' => 'System Log',
                'path' => 'log/system',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        'resources' => 
        array (
          'title' => 'More',
          'icon' => '<i class="bi bi-gear fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
            ),
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">Resources</span>',
              ),
              1 => 
              array (
                'title' => 'Documentation',
                'attributes' => 
                array (
                  'link' => 
                  array (
                    'title' => 'Check out the complete documentation',
                    'data-bs-toggle' => 'tooltip',
                    'data-bs-trigger' => 'hover',
                    'data-bs-dismiss' => 'click',
                    'data-bs-placement' => 'right',
                  ),
                ),
                'icon' => 
                array (
                  'svg' => '',
                  'font' => '<i class="bi bi-box fs-3"></i>',
                ),
                'path' => 'documentation/getting-started/overview',
              ),
              2 => 
              array (
                'title' => 'Changelog v8.1.6',
                'icon' => 
                array (
                  'svg' => '',
                  'font' => '<i class="bi bi-card-text fs-3"></i>',
                ),
                'path' => 'documentation/getting-started/changelog',
              ),
            ),
          ),
        ),
      ),
    ),
    'pages' => 
    array (
      '' => 
      array (
        'title' => 'Dashboard',
        'description' => '#XRS-45670',
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => true,
            'breadcrumb' => false,
          ),
        ),
        'assets' => 
        array (
          'vendors' => 
          array (
            0 => 'fullcalendar',
          ),
        ),
      ),
      'dashboards' => 
      array (
        'compact' => 
        array (
          'title' => 'Compact',
          'view' => 'index',
          'layout' => 
          array (
            'header' => 
            array (
              'left' => 'page-title',
            ),
            'page-title' => 
            array (
              'description' => false,
              'breadcrumb' => true,
            ),
            'toolbar' => 
            array (
              'display' => true,
            ),
          ),
          'assets' => 
          array (
            'vendors' => 
            array (
              0 => 'fullcalendar',
            ),
          ),
        ),
        'minimal' => 
        array (
          'title' => 'Minimal',
          'view' => 'index',
          'layout' => 
          array (
            'header' => 
            array (
              'left' => 'page-title',
            ),
            'toolbar' => 
            array (
              'display' => false,
            ),
            'page-title' => 
            array (
              'description' => false,
              'breadcrumb' => true,
            ),
          ),
          'assets' => 
          array (
            'vendors' => 
            array (
              0 => 'fullcalendar',
            ),
          ),
        ),
        'header' => NULL,
      ),
      'layout-builder' => 
      array (
        'title' => 'Layout Builder',
        'description' => 'Real-time layout options preview and export',
        'view' => 'layout-builder',
        'layout' => 
        array (
          'page-title' => 
          array (
            'breadcrumb' => false,
          ),
        ),
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/custom/layout-builder/layout-builder.js',
            ),
          ),
        ),
      ),
    ),
  ),
  'demo7' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Roboto:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'type' => 'default',
          'primary-color' => '#04C8C8',
          'page-bg-white' => false,
        ),
        'docs' => 
        array (
          'logo-path' => 
          array (
            'default' => 'logos/logo-1.svg',
            'dark' => 'logos/logo-1-dark.svg',
          ),
          'logo-path-mobile' => 'logos/logo-2.svg',
          'logo-class' => 'h-25px',
          'logo-class-mobile' => 'h-35px',
        ),
        'illustrations' => 
        array (
          'set' => 'sigma-1',
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
        'header' => 
        array (
          'display' => true,
          'width' => 'fixed',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => true,
          ),
        ),
        'page-title' => 
        array (
          'display' => true,
          'breadcrumb' => true,
          'description' => false,
          'responsive' => true,
          'responsive-breakpoint' => 'lg',
          'responsive-target' => '#kt_toolbar_container',
        ),
        'aside' => 
        array (
          'menu' => 'main',
          'fixed' => true,
          'secondary-display' => true,
          'minimized' => false,
          'minimize' => true,
          'menu-icon' => 'svg',
        ),
        'content' => 
        array (
          'width' => 'fixed',
          'layout' => 'default',
        ),
        'footer' => 
        array (
          'width' => 'fixed',
        ),
        'engage' => 
        array (
          'demos' => 
          array (
            'enabled' => true,
          ),
          'purchase' => 
          array (
            'enabled' => true,
          ),
        ),
      ),
    ),
    'menu' => 
    array (
      'aside_tabs' => 
      array (
        0 => 
        array (
          'link' => 'kt_aside_nav_tab_projects',
          'icon' => 'icons/duotune/general/gen025.svg',
          'tooltip' => 'Projects',
          'view' => 'layout/aside/__tab-contents/__projects',
        ),
        1 => 
        array (
          'link' => 'kt_aside_nav_tab_menu',
          'icon' => 'icons/duotune/finance/fin006.svg',
          'tooltip' => 'Menu',
          'view' => 'layout/aside/__tab-contents/__menu',
        ),
        2 => 
        array (
          'link' => 'kt_aside_nav_tab_subscription',
          'icon' => 'icons/duotune/general/gen032.svg',
          'tooltip' => 'Subscription',
          'view' => 'layout/aside/__tab-contents/__subscription',
        ),
        3 => 
        array (
          'link' => 'kt_aside_nav_tab_tasks',
          'icon' => 'icons/duotune/general/gen048.svg',
          'tooltip' => 'Tasks',
          'view' => 'layout/aside/__tab-contents/__tasks',
        ),
        4 => 
        array (
          'link' => 'kt_aside_nav_tab_notifications',
          'icon' => 'icons/duotune/abstract/abs027.svg',
          'tooltip' => 'Notifications',
          'view' => 'layout/aside/__tab-contents/__notifications',
        ),
        5 => 
        array (
          'link' => 'kt_aside_nav_tab_authors',
          'icon' => 'icons/duotune/files/fil005.svg',
          'tooltip' => 'Authors',
          'view' => 'layout/aside/__tab-contents/__authors',
        ),
      ),
    ),
    'pages' => 
    array (
      'index' => 
      array (
        'title' => 'Dashboard',
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => false,
            'breadcrumb' => true,
          ),
        ),
      ),
    ),
  ),
  'demo8' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'type' => 'default',
          'primary-color' => '#009EF7',
          'page-bg-white' => false,
        ),
        'docs' => 
        array (
          'logo-path' => 
          array (
            'default' => 'logos/logo-1.svg',
            'dark' => 'logos/logo-1-dark.svg',
          ),
          'logo-class' => 'h-25px',
        ),
        'illustrations' => 
        array (
          'set' => 'sketchy-1',
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'header' => 
        array (
          'width' => 'fluid',
          'fixed' => 
          array (
            'tablet-and-mobile' => true,
          ),
        ),
        'aside' => 
        array (
          'minimized' => false,
          'minimize' => true,
        ),
        'content' => 
        array (
          'width' => 'fixed',
        ),
        'footer' => 
        array (
          'width' => 'fluid',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
      ),
    ),
    'menu' => 
    array (
    ),
    'pages' => 
    array (
      '' => 
      array (
        'title' => 'Dashboard',
        'description' => '#XRS-45670',
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => false,
            'breadcrumb' => true,
          ),
        ),
        'assets' => 
        array (
          'vendors' => 
          array (
            0 => 'fullcalendar',
          ),
          'layout' => 
          array (
            'js' => 
            array (
              0 => 'js/layout/toolbar.js',
            ),
          ),
        ),
      ),
    ),
  ),
  'demo9' => 
  array (
    'general' => 
    array (
      'assets' => 
      array (
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => 
        array (
          'google' => 
          array (
            0 => 'Inter:300,400,500,600,700',
          ),
        ),
        'css' => 
        array (
          0 => 'plugins/global/plugins.bundle.css',
          1 => 'plugins/global/plugins-custom.bundle.css',
          2 => 'css/style.bundle.css',
        ),
        'js' => 
        array (
          0 => 'plugins/global/plugins.bundle.js',
          1 => 'js/scripts.bundle.js',
          2 => 'js/custom/widgets.js',
        ),
      ),
      'layout' => 
      array (
        'main' => 
        array (
          'type' => 'default',
          'primary-color' => '#7239EA',
          'page-bg-white' => false,
        ),
        'docs' => 
        array (
          'logo-path' => 
          array (
            'default' => 'logos/logo-1.svg',
            'dark' => 'logos/logo-1-dark.svg',
          ),
          'logo-path-mobile' => 'logos/logo-2.svg',
          'logo-class' => 'h-25px',
          'logo-class-mobile' => 'h-35px',
        ),
        'illustrations' => 
        array (
          'set' => 'sigma-1',
        ),
        'loader' => 
        array (
          'display' => false,
          'type' => 'default',
        ),
        'scrolltop' => 
        array (
          'display' => true,
        ),
        'header' => 
        array (
          'display' => true,
          'width' => 'fixed',
          'fixed' => 
          array (
            'desktop' => true,
            'tablet-and-mobile' => true,
          ),
          'menu-icon' => 'svg',
          'menu' => true,
        ),
        'page-title' => 
        array (
          'display' => true,
          'description' => false,
          'breadcrumb' => true,
        ),
        'toolbar' => 
        array (
          'display' => false,
        ),
        'aside' => 
        array (
          'fixed' => true,
          'menu-icon' => 'svg',
        ),
        'content' => 
        array (
          'width' => 'fixed',
          'layout' => 'default',
        ),
        'footer' => 
        array (
          'width' => 'fixed',
        ),
      ),
    ),
    'menu' => 
    array (
      'demo9-aside' => 
      array (
        '' => 
        array (
          'breadcrumb-title' => 'Home',
          'icon' => '<i class="bi bi-house fs-2"></i>',
          'attributes' => 
          array (
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'path' => '',
        ),
        'account' => 
        array (
          'breadcrumb-title' => 'Account',
          'icon' => '<i class="bi bi-shield-check fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
            ),
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">Account</span>',
              ),
              1 => 
              array (
                'title' => 'Overview',
                'path' => 'account/overview',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              2 => 
              array (
                'title' => 'Settings',
                'path' => 'account/settings',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              3 => 
              array (
                'title' => 'Security',
                'path' => '#',
                'bullet' => '<span class="bullet bullet-dot"></span>',
                'attributes' => 
                array (
                  'link' => 
                  array (
                    'title' => 'Coming soon',
                    'data-bs-toggle' => 'tooltip',
                    'data-bs-trigger' => 'hover',
                    'data-bs-dismiss' => 'click',
                    'data-bs-placement' => 'right',
                  ),
                ),
              ),
            ),
          ),
        ),
        'system' => 
        array (
          'breadcrumb-title' => 'System',
          'icon' => '<i class="bi bi-layers fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
            ),
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">System</span>',
              ),
              1 => 
              array (
                'title' => 'Settings',
                'path' => '#',
                'bullet' => '<span class="bullet bullet-dot"></span>',
                'attributes' => 
                array (
                  'link' => 
                  array (
                    'title' => 'Coming soon',
                    'data-bs-toggle' => 'tooltip',
                    'data-bs-trigger' => 'hover',
                    'data-bs-dismiss' => 'click',
                    'data-bs-placement' => 'right',
                  ),
                ),
              ),
              2 => 
              array (
                'title' => 'Audit Log',
                'path' => 'log/audit',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              3 => 
              array (
                'title' => 'System Log',
                'path' => 'log/system',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        'resources' => 
        array (
          'breadcrumb-title' => 'More',
          'icon' => '<i class="bi bi-gear fs-2"></i>',
          'classes' => 
          array (
            'item' => 'py-2',
            'link' => 'menu-center',
            'icon' => 'me-0',
          ),
          'attributes' => 
          array (
            'item' => 
            array (
              'data-kt-menu-trigger' => 'click',
              'data-kt-menu-placement' => 'right-start',
            ),
            'link' => 
            array (
              'data-bs-trigger' => 'hover',
              'data-bs-dismiss' => 'click',
              'data-bs-placement' => 'right',
            ),
          ),
          'arrow' => false,
          'sub' => 
          array (
            'class' => 'menu-sub-dropdown w-225px px-1 py-4',
            'items' => 
            array (
              0 => 
              array (
                'classes' => 
                array (
                  'content' => '',
                ),
                'content' => '<span class="menu-section fs-5 fw-bolder ps-1 py-1">Resources</span>',
              ),
              1 => 
              array (
                'title' => 'Documentation',
                'attributes' => 
                array (
                  'link' => 
                  array (
                    'title' => 'Check out the complete documentation',
                    'data-bs-toggle' => 'tooltip',
                    'data-bs-trigger' => 'hover',
                    'data-bs-dismiss' => 'click',
                    'data-bs-placement' => 'right',
                  ),
                ),
                'icon' => 
                array (
                  'svg' => '',
                  'font' => '<i class="bi bi-box fs-3"></i>',
                ),
                'path' => 'documentation/getting-started/overview',
              ),
              2 => 
              array (
                'title' => 'Changelog v8.1.6',
                'icon' => 
                array (
                  'svg' => '',
                  'font' => '<i class="bi bi-card-text fs-3"></i>',
                ),
                'path' => 'documentation/getting-started/changelog',
              ),
            ),
          ),
        ),
      ),
    ),
    'pages' => 
    array (
      '' => 
      array (
        'title' => 'Dashboard',
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => true,
            'breadcrumb' => false,
          ),
          'toolbar' => 
          array (
            'display' => true,
          ),
        ),
      ),
    ),
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\app',
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\app/public',
        'url' => 'http://localhost/newsadminv2//storage',
        'visibility' => 'public',
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'bucket' => '',
        'url' => NULL,
        'endpoint' => NULL,
      ),
    ),
    'links' => 
    array (
      'C:\\xampp\\htdocs\\laravel\\newsadminv2\\public\\storage' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\app/public',
    ),
  ),
  'global' => 
  array (
    'general' => 
    array (
      'use_demo' => true,
      'product' => 
      array (
        'name' => 'Metronic',
        'description' => 'Metronic - Bootstrap 5 HTML, VueJS, React, Angular & Laravel Admin Dashboard Theme',
        'preview' => 'https://preview.keenthemes.com/metronic8/laravel',
        'home' => 'https://keenthemes.com/metronic',
        'purchase' => 'https://1.envato.market/EA4JP',
        'licenses' => 
        array (
          'terms' => 'https://themeforest.net/licenses/standard',
          'types' => 
          array (
            0 => 
            array (
              'title' => 'Regular License',
              'description' => 'For single end product used by you or one client',
              'tooltip' => 'Use, by you or one client in a single end product which end users are not charged for',
              'price' => '39',
            ),
            1 => 
            array (
              'title' => 'Extended License',
              'description' => 'For single SaaS app with paying users',
              'tooltip' => 'Use, by you or one client, in a single end product which end users can be charged for.',
              'price' => '939',
            ),
          ),
        ),
        'demos' => 
        array (
          'demo1' => 
          array (
            'title' => 'Demo 1',
            'description' => 'Default Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo1.png',
          ),
          'demo2' => 
          array (
            'title' => 'Demo 2',
            'description' => 'SaaS Application',
            'published' => true,
            'thumbnail' => 'demos/demo2.png',
          ),
          'demo3' => 
          array (
            'title' => 'Demo 3',
            'description' => 'New Trend',
            'published' => true,
            'thumbnail' => 'demos/demo3.png',
          ),
          'demo4' => 
          array (
            'title' => 'Demo 4',
            'description' => 'Intranet Application',
            'published' => true,
            'thumbnail' => 'demos/demo4.png',
          ),
          'demo5' => 
          array (
            'title' => 'Demo 5',
            'description' => 'Support Forum',
            'published' => true,
            'thumbnail' => 'demos/demo5.png',
          ),
          'demo6' => 
          array (
            'title' => 'Demo 6',
            'description' => 'Admin Backend',
            'published' => true,
            'thumbnail' => 'demos/demo6.png',
          ),
          'demo7' => 
          array (
            'title' => 'Demo 7',
            'description' => 'CRM Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo7.png',
          ),
          'demo8' => 
          array (
            'title' => 'Demo 8',
            'description' => 'Core Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo8.png',
          ),
          'demo9' => 
          array (
            'title' => 'Demo 9',
            'description' => 'Fancy Dashboard',
            'published' => true,
            'thumbnail' => 'demos/demo9.png',
          ),
          'demo10' => 
          array (
            'title' => 'Demo 10',
            'description' => 'Project Grid',
            'published' => false,
            'thumbnail' => 'demos/demo10.png',
          ),
          'demo11' => 
          array (
            'title' => 'Demo 11',
            'description' => 'Light Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo11.png',
          ),
          'demo12' => 
          array (
            'title' => 'Demo 12',
            'description' => 'Creative Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo12.png',
          ),
          'demo13' => 
          array (
            'title' => 'Demo 13',
            'description' => 'Classic Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo13.png',
          ),
          'demo14' => 
          array (
            'title' => 'Demo 14',
            'description' => 'Interactive Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo14.png',
          ),
          'demo15' => 
          array (
            'title' => 'Demo 15',
            'description' => 'Member Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo15.png',
          ),
          'demo16' => 
          array (
            'title' => 'Demo 16',
            'description' => 'Modern Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo16.png',
          ),
          'demo17' => 
          array (
            'title' => 'Demo 17',
            'description' => 'Fancy Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo17.png',
          ),
          'demo18' => 
          array (
            'title' => 'Demo 18',
            'description' => 'Minimalistic Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo18.png',
          ),
          'demo19' => 
          array (
            'title' => 'Demo 19',
            'description' => 'Futuristic Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo19.png',
          ),
          'demo20' => 
          array (
            'title' => 'Demo 20',
            'description' => 'Advanced Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo20.png',
          ),
          'demo21' => 
          array (
            'title' => 'Demo 21',
            'description' => 'Monochrome Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo21.png',
          ),
          'demo22' => 
          array (
            'title' => 'Demo 22',
            'description' => 'Social Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo22.png',
          ),
          'demo23' => 
          array (
            'title' => 'Demo 23',
            'description' => 'SaaS Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo23.png',
          ),
          'demo24' => 
          array (
            'title' => 'Demo 24',
            'description' => 'Compact Dashboard',
            'published' => false,
            'thumbnail' => 'demos/demo24.png',
          ),
        ),
      ),
      'meta' => 
      array (
        'title' => 'Metronic - the world\'s #1 selling Bootstrap Admin Theme Ecosystem for HTML, Vue, React, Angular & Laravel',
        'description' => 'The most advanced Bootstrap Admin Theme on Themeforest trusted by 94,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue & Laravel versions. Grab your copy now and get life-time updates for free.',
        'keywords' => 'Metronic, bootstrap, bootstrap 5, Angular, VueJs, React, Laravel, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon',
        'canonical' => 'https://preview.keenthemes.com/metronic8',
      ),
      'general' => 
      array (
        'website' => 'https://keenthemes.com',
        'about' => 'https://keenthemes.com',
        'contact' => 'mailto:support@keenthemes.com',
        'support' => 'https://keenthemes.com/support',
        'bootstrap-docs-link' => 'https://getbootstrap.com/docs/5.0',
        'licenses' => 'https://keenthemes.com/licensing',
        'social-accounts' => 
        array (
          0 => 
          array (
            'name' => 'Youtube',
            'url' => 'https://www.youtube.com/c/KeenThemesTuts/videos',
            'logo' => 'svg/social-logos/youtube.svg',
            'class' => 'h-20px',
          ),
          1 => 
          array (
            'name' => 'Github',
            'url' => 'https://github.com/KeenthemesHub',
            'logo' => 'svg/social-logos/github.svg',
            'class' => 'h-20px',
          ),
          2 => 
          array (
            'name' => 'Twitter',
            'url' => 'https://twitter.com/keenthemes',
            'logo' => 'svg/social-logos/twitter.svg',
            'class' => 'h-20px',
          ),
          3 => 
          array (
            'name' => 'Instagram',
            'url' => 'https://www.instagram.com/keenthemes',
            'logo' => 'svg/social-logos/instagram.svg',
            'class' => 'h-20px',
          ),
          4 => 
          array (
            'name' => 'Facebook',
            'url' => 'https://www.facebook.com/keenthemes',
            'logo' => 'svg/social-logos/facebook.svg',
            'class' => 'h-20px',
          ),
          5 => 
          array (
            'name' => 'Dribbble',
            'url' => 'https://dribbble.com/keenthemes',
            'logo' => 'svg/social-logos/dribbble.svg',
            'class' => 'h-20px',
          ),
        ),
      ),
      'layout' => 
      array (
        'docs' => 
        array (
          'logo-path' => 
          array (
            'default' => 'logos/logo-1.svg',
            'dark' => 'logos/logo-1-dark.svg',
          ),
          'logo-class' => 'h-25px',
        ),
        'illustrations' => 
        array (
          'set' => 'sketchy-1',
        ),
      ),
      'vendors' => 
      array (
        'datatables' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/datatables/datatables.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/datatables/datatables.bundle.js',
          ),
        ),
        'formrepeater' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/formrepeater/formrepeater.bundle.js',
          ),
        ),
        'fullcalendar' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/fullcalendar/fullcalendar.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/fullcalendar/fullcalendar.bundle.js',
          ),
        ),
        'flotcharts' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/flotcharts/flotcharts.bundle.js',
          ),
        ),
        'google-jsapi' => 
        array (
          'js' => 
          array (
            0 => '//www.google.com/jsapi',
          ),
        ),
        'tinymce' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/tinymce/tinymce.bundle.js',
          ),
        ),
        'ckeditor-classic' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-classic.bundle.js',
          ),
        ),
        'ckeditor-inline' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-inline.bundle.js',
          ),
        ),
        'ckeditor-balloon' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-balloon.bundle.js',
          ),
        ),
        'ckeditor-balloon-block' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-balloon-block.bundle.js',
          ),
        ),
        'ckeditor-document' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/ckeditor/ckeditor-document.bundle.js',
          ),
        ),
        'draggable' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/draggable/draggable.bundle.js',
          ),
        ),
        'fslightbox' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/fslightbox/fslightbox.bundle.js',
          ),
        ),
        'jkanban' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/jkanban/jkanban.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/jkanban/jkanban.bundle.js',
          ),
        ),
        'typedjs' => 
        array (
          'js' => 
          array (
            0 => 'plugins/custom/typedjs/typedjs.bundle.js',
          ),
        ),
        'cookiealert' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/cookiealert/cookiealert.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/cookiealert/cookiealert.bundle.js',
          ),
        ),
        'cropper' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/cropper/cropper.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/cropper/cropper.bundle.js',
          ),
        ),
        'vis-timeline' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/vis-timeline/vis-timeline.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/vis-timeline/vis-timeline.bundle.js',
          ),
        ),
        'jstree' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/jstree/jstree.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/jstree/jstree.bundle.js',
          ),
        ),
        'prismjs' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/prismjs/prismjs.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/prismjs/prismjs.bundle.js',
          ),
        ),
        'leaflet' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/leaflet/leaflet.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/leaflet/leaflet.bundle.js',
          ),
        ),
        'amcharts' => 
        array (
          'js' => 
          array (
            0 => 'https://cdn.amcharts.com/lib/5/index.js',
            1 => 'https://cdn.amcharts.com/lib/5/xy.js',
            2 => 'https://cdn.amcharts.com/lib/5/percent.js',
            3 => 'https://cdn.amcharts.com/lib/5/radar.js',
            4 => 'https://cdn.amcharts.com/lib/5/themes/Animated.js',
          ),
        ),
        'amcharts-maps' => 
        array (
          'js' => 
          array (
            0 => 'https://cdn.amcharts.com/lib/5/index.js',
            1 => 'https://cdn.amcharts.com/lib/5/map.js',
            2 => 'https://cdn.amcharts.com/lib/5/geodata/worldLow.js',
            3 => 'https://cdn.amcharts.com/lib/5/geodata/continentsLow.js',
            4 => 'https://cdn.amcharts.com/lib/5/geodata/usaLow.js',
            5 => 'https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js',
            6 => 'https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js',
            7 => 'https://cdn.amcharts.com/lib/5/themes/Animated.js',
          ),
        ),
        'amcharts-stock' => 
        array (
          'js' => 
          array (
            0 => 'https://cdn.amcharts.com/lib/5/index.js',
            1 => 'https://cdn.amcharts.com/lib/5/xy.js',
            2 => 'https://cdn.amcharts.com/lib/5/themes/Animated.js',
          ),
        ),
        'bootstrap-select' => 
        array (
          'css' => 
          array (
            0 => 'plugins/custom/bootstrap-select/bootstrap-select.bundle.css',
          ),
          'js' => 
          array (
            0 => 'plugins/custom/bootstrap-select/bootstrap-select.bundle.js',
          ),
        ),
      ),
    ),
    'menu' => 
    array (
      'documentation' => 
      array (
        0 => 
        array (
          'heading' => 'Getting Started',
        ),
        1 => 
        array (
          'title' => 'Overview',
          'path' => 'documentation/getting-started/overview',
        ),
        2 => 
        array (
          'title' => 'Build',
          'path' => 'documentation/getting-started/build',
        ),
        3 => 
        array (
          'title' => 'Multi-demo',
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Overview',
                'path' => 'documentation/getting-started/multi-demo/overview',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Build',
                'path' => 'documentation/getting-started/multi-demo/build',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        4 => 
        array (
          'title' => 'File Structure',
          'path' => 'documentation/getting-started/file-structure',
        ),
        5 => 
        array (
          'title' => 'Customization',
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'SASS',
                'path' => 'documentation/getting-started/customization/sass',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Javascript',
                'path' => 'documentation/getting-started/customization/javascript',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        6 => 
        array (
          'title' => 'Dark Mode Version',
          'path' => 'documentation/getting-started/dark-mode',
        ),
        7 => 
        array (
          'title' => 'RTL Version',
          'path' => 'documentation/getting-started/rtl',
        ),
        8 => 
        array (
          'title' => 'Troubleshoot',
          'path' => 'documentation/getting-started/troubleshoot',
        ),
        9 => 
        array (
          'title' => 'Changelog <span class="badge badge-changelog badge-light-danger bg-hover-danger text-hover-white fw-bold fs-9 px-2 ms-2">v8.1.6</span>',
          'breadcrumb-title' => 'Changelog',
          'path' => 'documentation/getting-started/changelog',
        ),
        10 => 
        array (
          'title' => 'References',
          'path' => 'documentation/getting-started/references',
        ),
        11 => 
        array (
          'custom' => '<div class="h-30px"></div>',
        ),
        12 => 
        array (
          'heading' => 'Configuration',
        ),
        13 => 
        array (
          'title' => 'General',
          'path' => 'documentation/configuration/general',
        ),
        14 => 
        array (
          'title' => 'Menu',
          'path' => 'documentation/configuration/menu',
        ),
        15 => 
        array (
          'title' => 'Page',
          'path' => 'documentation/configuration/page',
        ),
        16 => 
        array (
          'title' => 'Add NPM Plugin',
          'path' => 'documentation/configuration/npm-plugins',
        ),
        17 => 
        array (
          'custom' => '<div class="h-30px"></div>',
        ),
        18 => 
        array (
          'heading' => 'General',
        ),
        19 => 
        array (
          'title' => 'DataTables',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Overview',
                'path' => 'documentation/general/datatables/overview',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        20 => 
        array (
          'title' => 'Remove Demos',
          'path' => 'documentation/general/remove-demos',
        ),
        21 => 
        array (
          'custom' => '<div class="h-30px"></div>',
        ),
        22 => 
        array (
          'heading' => 'HTML Theme',
        ),
        23 => 
        array (
          'title' => 'Components',
          'path' => '//preview.keenthemes.com/metronic8/demo1/documentation/base/utilities.html',
        ),
        24 => 
        array (
          'title' => 'Documentation',
          'path' => '//preview.keenthemes.com/metronic8/demo1/documentation/getting-started.html',
        ),
      ),
      'main' => 
      array (
        0 => 
        array (
          'title' => 'Dashboard',
          'path' => 'dashboard',
          'icon' => '<i class="bi bi-grid-1x2-fill" style="font-weight: 600;font-size: 18px;"></i>',
        ),
        1 => 
        array (
          'title' => 'Users',
          'icon' => '<i class="bi bi-person-circle" style="font-weight: 600;font-size: 18px;"></i>',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion menu-active-bg',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Users details',
                'path' => 'users/details',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Add User',
                'path' => 'user/add',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Issue',
          'icon' => '<i class="bi bi-nut-fill" style="font-weight: 600;font-size: 18px;"></i>',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
          'attributes' => 
          array (
            'data-kt-menu-trigger' => 'click',
          ),
          'sub' => 
          array (
            'class' => 'menu-sub-accordion menu-active-bg',
            'items' => 
            array (
              0 => 
              array (
                'title' => 'Issues',
                'path' => 'issues',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
              1 => 
              array (
                'title' => 'Add Issue',
                'path' => 'add/issue',
                'bullet' => '<span class="bullet bullet-dot"></span>',
              ),
            ),
          ),
        ),
        3 => 
        array (
          'title' => 'Status Log',
          'path' => 'statuslog',
          'icon' => '<i class="bi bi-person-circle" style="font-weight: 600;font-size: 18px;"></i>',
          'classes' => 
          array (
            'item' => 'menu-accordion',
          ),
        ),
      ),
      'horizontal' => 
      array (
      ),
    ),
    'pages' => 
    array (
      '' => 
      array (
        'title' => 'Dashboard',
        'description' => '',
        'view' => 'index',
        'layout' => 
        array (
          'page-title' => 
          array (
            'description' => true,
            'breadcrumb' => false,
          ),
        ),
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/widgets.bundle.js',
            ),
          ),
          'vendors' => 
          array (
            0 => 'fullcalendar',
            1 => 'amcharts',
            2 => 'amcharts-maps',
          ),
        ),
      ),
      'login' => 
      array (
        'title' => 'Login',
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/custom/authentication/sign-in/general.js',
            ),
          ),
        ),
        'layout' => 
        array (
          'main' => 
          array (
            'type' => 'blank',
            'body' => 
            array (
              'class' => 'bg-body',
            ),
          ),
        ),
      ),
      'register' => 
      array (
        'title' => 'Register',
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/custom/authentication/sign-up/general.js',
            ),
          ),
        ),
        'layout' => 
        array (
          'main' => 
          array (
            'type' => 'blank',
            'body' => 
            array (
              'class' => 'bg-body',
            ),
          ),
        ),
      ),
      'forgot-password' => 
      array (
        'title' => 'Forgot Password',
        'assets' => 
        array (
          'custom' => 
          array (
            'js' => 
            array (
              0 => 'js/custom/authentication/password-reset/password-reset.js',
            ),
          ),
        ),
        'layout' => 
        array (
          'main' => 
          array (
            'type' => 'blank',
            'body' => 
            array (
              'class' => 'bg-body',
            ),
          ),
        ),
      ),
      'log' => 
      array (
        'audit' => 
        array (
          'title' => 'Audit Log',
          'assets' => 
          array (
            'custom' => 
            array (
              'css' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.css',
              ),
              'js' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.js',
              ),
            ),
          ),
        ),
        'system' => 
        array (
          'title' => 'System Log',
          'assets' => 
          array (
            'custom' => 
            array (
              'css' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.css',
              ),
              'js' => 
              array (
                0 => 'plugins/custom/datatables/datatables.bundle.js',
              ),
            ),
          ),
        ),
      ),
      'error' => 
      array (
        'error-404' => 
        array (
          'title' => 'Error 404',
        ),
        'error-500' => 
        array (
          'title' => 'Error 500',
        ),
      ),
      'account' => 
      array (
        'overview' => 
        array (
          'title' => 'Account Overview',
          'view' => 'account/overview/overview',
          'assets' => 
          array (
            'custom' => 
            array (
              'js' => 
              array (
                0 => 'js/custom/widgets.js',
              ),
            ),
          ),
        ),
        'settings' => 
        array (
          'title' => 'Account Settings',
          'assets' => 
          array (
            'custom' => 
            array (
              'js' => 
              array (
                0 => 'js/custom/account/settings/profile-details.js',
                1 => 'js/custom/account/settings/signin-methods.js',
                2 => 'js/custom/modals/two-factor-authentication.js',
              ),
            ),
          ),
        ),
      ),
      'users' => 
      array (
        'title' => 'User List',
        '*' => 
        array (
          'title' => 'Show User',
          'edit' => 
          array (
            'title' => 'Edit User',
          ),
        ),
      ),
      'documentation' => 
      array (
        '*' => 
        array (
          'assets' => 
          array (
            'vendors' => 
            array (
              0 => 'prismjs',
            ),
            'custom' => 
            array (
              'js' => 
              array (
                0 => 'js/custom/documentation/documentation.js',
              ),
            ),
          ),
          'layout' => 
          array (
            'base' => 'docs',
            'content' => 
            array (
              'width' => 'fixed',
              'layout' => 'documentation',
            ),
          ),
        ),
        'getting-started' => 
        array (
          'overview' => 
          array (
            'title' => 'Overview',
            'description' => '',
            'view' => 'documentation/getting-started/overview',
          ),
          'build' => 
          array (
            'title' => 'Gulp',
            'description' => '',
            'view' => 'documentation/getting-started/build/build',
          ),
          'multi-demo' => 
          array (
            'overview' => 
            array (
              'title' => 'Overview',
              'description' => '',
              'view' => 'documentation/getting-started/multi-demo/overview',
            ),
            'build' => 
            array (
              'title' => 'Multi-demo Build',
              'description' => '',
              'view' => 'documentation/getting-started/multi-demo/build',
            ),
          ),
          'file-structure' => 
          array (
            'title' => 'File Structure',
            'description' => '',
            'view' => 'documentation/getting-started/file-structure',
          ),
          'customization' => 
          array (
            'sass' => 
            array (
              'title' => 'SASS',
              'description' => '',
              'view' => 'documentation/getting-started/customization/sass',
            ),
            'javascript' => 
            array (
              'title' => 'Javascript',
              'description' => '',
              'view' => 'documentation/getting-started/customization/javascript',
            ),
          ),
          'dark-mode' => 
          array (
            'title' => 'Dark Mode Version',
            'view' => 'documentation/getting-started/dark-mode',
          ),
          'rtl' => 
          array (
            'title' => 'RTL Version',
            'view' => 'documentation/getting-started/rtl',
          ),
          'troubleshoot' => 
          array (
            'title' => 'Troubleshoot',
            'view' => 'documentation/getting-started/troubleshoot',
          ),
          'changelog' => 
          array (
            'title' => 'Changelog',
            'description' => 'version and update info',
            'view' => 'documentation/getting-started/changelog/changelog',
          ),
          'updates' => 
          array (
            'title' => 'Updates',
            'description' => 'components preview and usage',
            'view' => 'documentation/getting-started/updates',
          ),
          'references' => 
          array (
            'title' => 'References',
            'description' => '',
            'view' => 'documentation/getting-started/references',
          ),
        ),
        'general' => 
        array (
          'datatables' => 
          array (
            'overview' => 
            array (
              'title' => 'Overview',
              'description' => 'plugin overview',
              'view' => 'documentation/general/datatables/overview/overview',
            ),
          ),
          'remove-demos' => 
          array (
            'title' => 'Remove Demos',
            'description' => 'How to remove unused demos',
            'view' => 'documentation/general/remove-demos/index',
          ),
        ),
        'configuration' => 
        array (
          'general' => 
          array (
            'title' => 'General Configuration',
            'description' => '',
            'view' => 'documentation/configuration/general',
          ),
          'menu' => 
          array (
            'title' => 'Menu Configuration',
            'description' => '',
            'view' => 'documentation/configuration/menu',
          ),
          'page' => 
          array (
            'title' => 'Page Configuration',
            'description' => '',
            'view' => 'documentation/configuration/page',
          ),
          'npm-plugins' => 
          array (
            'title' => 'Add NPM Plugin',
            'description' => 'Add new NPM plugins and integrate within webpack mix',
            'view' => 'documentation/configuration/npm-plugins',
          ),
        ),
      ),
    ),
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 10,
    ),
    'argon' => 
    array (
      'memory' => 1024,
      'threads' => 2,
      'time' => 2,
    ),
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'single',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\logs/laravel.log',
        'level' => 'debug',
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'debug',
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'formatter' => NULL,
        'with' => 
        array (
          'stream' => 'php://stderr',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'debug',
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\logs/laravel.log',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'smtp',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'host' => 'smtp.gmail.com',
        'port' => '587',
        'encryption' => 'tls',
        'username' => '',
        'password' => '',
        'timeout' => NULL,
        'auth_mode' => NULL,
      ),
      'ses' => 
      array (
        'transport' => 'ses',
      ),
      'mailgun' => 
      array (
        'transport' => 'mailgun',
      ),
      'postmark' => 
      array (
        'transport' => 'postmark',
      ),
      'sendmail' => 
      array (
        'transport' => 'sendmail',
        'path' => '/usr/sbin/sendmail -bs',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => NULL,
      ),
      'array' => 
      array (
        'transport' => 'array',
      ),
    ),
    'from' => 
    array (
      'address' => '',
      'name' => 'Laravel',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\resources\\views/vendor/mail',
      ),
    ),
  ),
  'passport' => 
  array (
    'guard' => 'web',
    'private_key' => NULL,
    'public_key' => NULL,
    'connection' => NULL,
    'client_uuids' => false,
    'personal_access_client' => 
    array (
      'id' => NULL,
      'secret' => NULL,
    ),
  ),
  'permission' => 
  array (
    'models' => 
    array (
      'permission' => 'Spatie\\Permission\\Models\\Permission',
      'role' => 'Spatie\\Permission\\Models\\Role',
    ),
    'table_names' => 
    array (
      'roles' => 'roles',
      'permissions' => 'permissions',
      'model_has_permissions' => 'model_has_permissions',
      'model_has_roles' => 'model_has_roles',
      'role_has_permissions' => 'role_has_permissions',
    ),
    'column_names' => 
    array (
      'model_morph_key' => 'model_id',
    ),
    'register_permission_check_method' => true,
    'teams' => false,
    'display_permission_in_exception' => false,
    'display_role_in_exception' => false,
    'enable_wildcard_permission' => true,
    'cache' => 
    array (
      'expiration_time' => 
      \DateInterval::__set_state(array(
         'from_string' => true,
         'date_string' => '24 hours',
      )),
      'key' => 'spatie.permission.cache',
      'model_key' => 'name',
      'store' => 'default',
    ),
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => 0,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => '',
        'secret' => '',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'your-queue-name',
        'suffix' => NULL,
        'region' => 'us-east-1',
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
      ),
    ),
    'failed' => 
    array (
      'driver' => 'database-uuids',
      'database' => 'mysql',
      'table' => 'failed_jobs',
    ),
  ),
  'sanctum' => 
  array (
    'stateful' => 
    array (
      0 => 'localhost',
      1 => 'localhost:3000',
      2 => '127.0.0.1',
      3 => '127.0.0.1:8000',
      4 => '::1http://localhost/newsadminv2/',
    ),
    'guard' => 
    array (
      0 => 'web',
    ),
    'expiration' => NULL,
    'token_prefix' => '',
    'middleware' => 
    array (
      'verify_csrf_token' => 'App\\Http\\Middleware\\VerifyCsrfToken',
      'encrypt_cookies' => 'App\\Http\\Middleware\\EncryptCookies',
    ),
  ),
  'services' => 
  array (
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
      'endpoint' => 'api.mailgun.net',
    ),
    'postmark' => 
    array (
      'token' => NULL,
    ),
    'ses' => 
    array (
      'key' => '',
      'secret' => '',
      'region' => 'us-east-1',
    ),
    'google' => 
    array (
      'client_id' => NULL,
      'client_secret' => NULL,
      'redirect' => NULL,
    ),
    'facebook' => 
    array (
      'client_id' => NULL,
      'client_secret' => NULL,
      'redirect' => '/auth/redirect/facebook',
    ),
  ),
  'session' => 
  array (
    'driver' => 'file',
    'lifetime' => '120',
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'laravel_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
  ),
  'settings' => 
  array (
    'store' => 'database',
    'path' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage/settings.json',
    'connection' => NULL,
    'table' => 'settings',
    'keyColumn' => 'key',
    'valueColumn' => 'value',
    'enableCache' => false,
    'forgetCacheByWrite' => true,
    'cacheTtl' => 15,
    'defaults' => 
    array (
      'demo' => 'demo1',
    ),
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\resources\\views',
    ),
    'compiled' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\framework\\views',
  ),
  'inertia' => 
  array (
    'ssr' => 
    array (
      'enabled' => true,
      'url' => 'http://127.0.0.1:13714',
    ),
    'testing' => 
    array (
      'ensure_pages_exist' => true,
      'page_paths' => 
      array (
        0 => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\resources\\js/Pages',
      ),
      'page_extensions' => 
      array (
        0 => 'js',
        1 => 'jsx',
        2 => 'svelte',
        3 => 'ts',
        4 => 'tsx',
        5 => 'vue',
      ),
    ),
  ),
  'flare' => 
  array (
    'key' => NULL,
    'flare_middleware' => 
    array (
      0 => 'Spatie\\FlareClient\\FlareMiddleware\\RemoveRequestIp',
      1 => 'Spatie\\FlareClient\\FlareMiddleware\\AddGitInformation',
      2 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddNotifierName',
      3 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddEnvironmentInformation',
      4 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionInformation',
      5 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddDumps',
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddLogs' => 
      array (
        'maximum_number_of_collected_logs' => 200,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddQueries' => 
      array (
        'maximum_number_of_collected_queries' => 200,
        'report_query_bindings' => true,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddJobs' => 
      array (
        'max_chained_job_reporting_depth' => 5,
      ),
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestBodyFields' => 
      array (
        'censor_fields' => 
        array (
          0 => 'password',
          1 => 'password_confirmation',
        ),
      ),
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestHeaders' => 
      array (
        'headers' => 
        array (
          0 => 'API-KEY',
        ),
      ),
    ),
    'send_logs_as_events' => true,
  ),
  'ignition' => 
  array (
    'editor' => 'phpstorm',
    'theme' => 'auto',
    'enable_share_button' => true,
    'register_commands' => false,
    'solution_providers' => 
    array (
      0 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\BadMethodCallSolutionProvider',
      1 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\MergeConflictSolutionProvider',
      2 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\UndefinedPropertySolutionProvider',
      3 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\IncorrectValetDbCredentialsSolutionProvider',
      4 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingAppKeySolutionProvider',
      5 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\DefaultDbNameSolutionProvider',
      6 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\TableNotFoundSolutionProvider',
      7 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingImportSolutionProvider',
      8 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\InvalidRouteActionSolutionProvider',
      9 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\ViewNotFoundSolutionProvider',
      10 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\RunningLaravelDuskInProductionProvider',
      11 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingColumnSolutionProvider',
      12 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownValidationSolutionProvider',
      13 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingMixManifestSolutionProvider',
      14 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingViteManifestSolutionProvider',
      15 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingLivewireComponentSolutionProvider',
      16 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UndefinedViewVariableSolutionProvider',
      17 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\GenericLaravelExceptionSolutionProvider',
    ),
    'ignored_solution_providers' => 
    array (
    ),
    'enable_runnable_solutions' => NULL,
    'remote_sites_path' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2',
    'local_sites_path' => '',
    'housekeeping_endpoint_prefix' => '_ignition',
    'settings_file_path' => '',
    'recorders' => 
    array (
      0 => 'Spatie\\LaravelIgnition\\Recorders\\DumpRecorder\\DumpRecorder',
      1 => 'Spatie\\LaravelIgnition\\Recorders\\JobRecorder\\JobRecorder',
      2 => 'Spatie\\LaravelIgnition\\Recorders\\LogRecorder\\LogRecorder',
      3 => 'Spatie\\LaravelIgnition\\Recorders\\QueryRecorder\\QueryRecorder',
    ),
  ),
  'ide-helper' => 
  array (
    'filename' => '_ide_helper.php',
    'models_filename' => '_ide_helper_models.php',
    'meta_filename' => '.phpstorm.meta.php',
    'include_fluent' => false,
    'include_factory_builders' => false,
    'write_model_magic_where' => true,
    'write_model_external_builder_methods' => true,
    'write_model_relation_count_properties' => true,
    'write_eloquent_model_mixins' => false,
    'include_helpers' => false,
    'helper_files' => 
    array (
      0 => 'C:\\xampp\\htdocs\\laravel\\newsadminv2/vendor/laravel/framework/src/Illuminate/Support/helpers.php',
    ),
    'model_locations' => 
    array (
      0 => 'app',
    ),
    'ignored_models' => 
    array (
    ),
    'model_hooks' => 
    array (
    ),
    'extra' => 
    array (
      'Eloquent' => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Builder',
        1 => 'Illuminate\\Database\\Query\\Builder',
      ),
      'Session' => 
      array (
        0 => 'Illuminate\\Session\\Store',
      ),
    ),
    'magic' => 
    array (
    ),
    'interfaces' => 
    array (
    ),
    'custom_db_types' => 
    array (
    ),
    'model_camel_case_properties' => false,
    'type_overrides' => 
    array (
      'integer' => 'int',
      'boolean' => 'bool',
    ),
    'include_class_docblocks' => false,
    'force_fqn' => false,
    'additional_relation_types' => 
    array (
    ),
    'post_migrate' => 
    array (
    ),
  ),
  'log-reader' => 
  array (
    'path' => 'C:\\xampp\\htdocs\\laravel\\newsadminv2\\storage\\logs',
    'filename' => NULL,
    'environment' => NULL,
    'level' => NULL,
    'order_by_field' => 'date',
    'order_by_direction' => 'asc',
    'default_log_parser' => NULL,
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
);
