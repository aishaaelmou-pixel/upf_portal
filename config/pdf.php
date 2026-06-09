<?php
return [
    // Path to the university seal image (public storage)
    'seal_path' => env('UNIVERSITY_SEAL_PATH', public_path('images/university_seal.png')),

    // Font used in PDFs (must be installed in DomPDF)
    'font' => 'Inter',

    // Gradient colors for premium header/footer
    'gradient' => ['#2a2a72', '#0099ff'],
];
