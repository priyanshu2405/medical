<?php

/*
|--------------------------------------------------------------------------
| Medical store website — Laravel
|--------------------------------------------------------------------------
| Edit ONLY the $store array below to update your store details, licences,
| pharmacist information, services, and weekly medicine stock/prices.
| Images live in public/pharmacist.jpg and public/images/*.jpg.
*/

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    // ================= REPLACE FROM HERE =================
    $store = [
        'name'         => 'Shri Demo Medical Store',          // REPLACE (must match Form 20 & Form 21 word-for-word)
        'tagline'      => 'Licensed Retail Chemist & Druggist', // REPLACE
        'website'      => 'https://medical-six-beta.vercel.app', // REPLACE (used for QR code)

        // Hero & store summary
        'hero_title'   => 'Genuine medicines, transparent prices, and a pharmacist you can speak with.',
        'hero_lead'    => 'Your neighbourhood licensed retail chemist & druggist in Uttar Pradesh. Publicly viewable with no login required — verify our Form 20 & Form 21 drug licences, registered pharmacist details, and weekly medicine stock.',
        'hero_image'   => 'images/hero-pharmacy.jpg',

        // Drug licence (must match Form 20 & Form 21 word-for-word)
        'licences'     => [                                   // REPLACE: add or remove rows
            ['type' => 'Drug License No. (Form 20)', 'number' => 'UP-XX-20-000000', 'valid_till' => '31/12/2030'],
            ['type' => 'Drug License No. (Form 21)', 'number' => 'UP-XX-21-000000', 'valid_till' => '31/12/2030'],
            ['type' => 'Schedule H1 / Narcotics License', 'number' => '', 'valid_till' => ''], // Fill if applicable; '' hides it
        ],
        'holder'       => 'Mr. Demo Licence Holder',          // REPLACE: Proprietor / Partner Name(s) as per Drug License
        'gstin'        => '09XXXXX0000X0X0',                  // REPLACE (optional, '' hides it)

        // Appointed / Registered pharmacist (UP Pharmacy Council)
        'pharmacist'       => 'Mr. Demo Pharmacist',          // REPLACE
        'qualification'    => 'Registered Pharmacist (UPSPC)', // REPLACE
        'registration'     => 'UPSPC-000000',                 // REPLACE: UPSPC Registration Number
        'registration_valid_till' => '31/12/2030',            // REPLACE: DD/MM/YYYY
        'photo'            => 'pharmacist.jpg',               // file inside /public
        'pharmacist_note'  => 'Available on duty to verify prescriptions, explain dosage instructions, and advise on safe storage and generic alternatives.',

        // Licensed premises
        'address'      => 'Shop No. 0, Demo Market, Demo Road, Lucknow, Uttar Pradesh - 226000', // REPLACE
        'phone'        => '+91 00000 00000',                  // REPLACE
        'whatsapp'     => '910000000000',                     // REPLACE (digits only with country code, '' hides it)
        'email'        => 'info@example.com',                 // REPLACE
        'hours'        => 'Monday to Sunday, 8 am to 10 pm',  // REPLACE
        'delivery_note'=> 'Free local pickup within 20 minutes; doorstep delivery within 4 km.',

        // Services & featured photography
        'services'     => [
            [
                'title' => 'Prescription dispensing',
                'text'  => 'Every prescription medicine is checked and dispensed by our registered pharmacist against a valid doctor prescription.',
                'image' => 'images/consultation-desk.jpg',
                'alt'   => 'Stethoscope and digital blood pressure monitor on the pharmacy consultation counter',
            ],
            [
                'title' => 'Wellness and first aid',
                'text'  => 'Essential OTC care, sterile dressings, thermometers, oral rehydration salts, and everyday family healthcare supplies.',
                'image' => 'images/wellness-essentials.jpg',
                'alt'   => 'Clean arrangement of sterile bandage roll, amber dropper bottle, thermometer, and gauze on stone counter',
            ],
        ],

        // Set true ONLY for a hospital pharmacy (adds PTR and PTC columns)
        'hospital'     => false,

        // Weekly stock and prices (UP FSDA: update on a fixed day every week)
        'updated_on'        => '29/12/2026',                  // REPLACE (DD/MM/YYYY)
        'update_schedule'   => 'Updated every Monday',        // REPLACE with your fixed weekly day
        'stock_report_url'  => '',                            // Optional: link to PDF/Excel stock report ('' hides button)
        'counter_qr_notice' => 'Scan QR Code to View Pharmacy License, Registered Pharmacist Details & Weekly Medicine Stock',

        // brand, generic/salt, manufacturer, dosage form / pack size, MRP, PTR, PTC, in stock, category
        'medicines'    => [                                   // REPLACE with real stock
            ['Demo-Para 500', 'Paracetamol 500 mg', 'Micro Labs Ltd', '15 tablets strip', 20.00, 14.00, 20.00, true, 'Fever & pain'],
            ['Demo-Ceti 10', 'Cetirizine 10 mg', 'Demo Labs Ltd', '10 tablets strip', 25.00, 17.00, 25.00, true, 'Allergy'],
            ['Demo-Panto 40', 'Pantoprazole 40 mg', 'Sample Healthcare', '10 tablets strip', 95.00, 68.00, 95.00, false, 'Digestive'],
            ['Demo-ORS', 'Oral rehydration salts', 'Sample Healthcare', '1 sachet', 22.00, 16.00, 22.00, true, 'Hydration'],
            ['Demo-Vita D3', 'Cholecalciferol 60000 IU', 'Demo Pharma Ltd', '4 sachets', 120.00, 88.00, 120.00, true, 'Vitamins'],
            ['Demo-Cough Relief', 'Dextromethorphan syrup', 'Demo Labs Ltd', '100 ml bottle', 110.00, 79.00, 110.00, true, 'Cold & cough'],
            ['Demo-Antiseptic', 'Povidone iodine 5% solution', 'Sample Healthcare', '100 ml bottle', 68.00, 48.00, 68.00, true, 'First aid'],
            ['Demo-BP Calm 5', 'Amlodipine 5 mg', 'Demo Pharma Ltd', '10 tablets strip', 42.00, 30.00, 42.00, true, 'Chronic care'],
            ['Demo-Gluco 500', 'Metformin 500 mg SR', 'Demo Labs Ltd', '15 tablets strip', 54.00, 39.00, 54.00, true, 'Chronic care'],
            ['Demo-Pain Gel', 'Diclofenac diethylamine gel', 'Sample Healthcare', '30 g tube', 98.00, 71.00, 98.00, false, 'Fever & pain'],
            ['Demo-Bandage Roll', 'Sterile cotton crepe bandage', 'Demo MedTech', '6 cm x 4 m roll', 45.00, 31.00, 45.00, true, 'First aid'],
            ['Demo-Zinc Multi', 'Multivitamin with zinc', 'Demo Pharma Ltd', '15 tablets strip', 145.00, 106.00, 145.00, true, 'Vitamins'],
        ],
    ];
    // ================= REPLACE TILL HERE =================

    $categories = collect($store['medicines'])
        ->map(fn ($m) => $m[8] ?? 'General')
        ->unique()
        ->values()
        ->all();

    $inStockCount = collect($store['medicines'])->where(7, true)->count();

    return view('store', array_merge($store, [
        'categories'   => $categories,
        'inStockCount' => $inStockCount,
        'totalCount'   => count($store['medicines']),
    ]));
});
