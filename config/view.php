
<?php

return [

    // Menentukan lokasi penyimpanan file Blade milik LearnDesk
    'paths' => [
        resource_path('views'),
    ],

    // Menentukan lokasi penyimpanan hasil kompilasi tampilan Blade
    'compiled' => env(
        'VIEW_COMPILED_PATH',
        storage_path('framework/views')
    ),

];
