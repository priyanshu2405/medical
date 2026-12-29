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
        'name'         => 'Arogya Seva Medical Store',          // Proposal sample firm name
        'tagline'      => 'Licensed Retail Chemist & Druggist',
        'website'      => 'https://medical-six-beta.vercel.app',

        // Set true to display "Dummy website for proposal only" watermark (set false for live launch)
        'proposal_watermark' => true,

        // Hero & store summary
        'hero_title'   => 'Genuine medicines, transparent prices, and a pharmacist you can speak with.',
        'hero_lead'    => 'Your neighbourhood licensed retail chemist & druggist in Gomti Nagar, Lucknow. Publicly viewable with no login required — verify our Form 20 & Form 21 drug licences, registered pharmacist details, and weekly medicine stock.',
        'hero_image'   => 'images/hero-pharmacy.jpg',

        // Drug licence (sample UP FSDA proposal data)
        'licences'     => [
            ['type' => 'Drug License No. (Form 20)', 'number' => 'UP-LKO-20-2026-04182', 'valid_till' => '31/12/2030'],
            ['type' => 'Drug License No. (Form 21)', 'number' => 'UP-LKO-21-2026-04183', 'valid_till' => '31/12/2030'],
            ['type' => 'Schedule H1 / Narcotics License', 'number' => 'UP-LKO-H1-2026-01944', 'valid_till' => '31/12/2030'],
        ],
        'holder'       => 'Rajesh Kumar Verma',
        'gstin'        => '09AABCA4829L1Z5',

        // Appointed / Registered pharmacist (UP Pharmacy Council)
        'pharmacist'              => 'Dr. Arvind Mishra (B.Pharm)',
        'qualification'           => 'Registered Pharmacist (UPSPC)',
        'registration'            => 'UPSPC-118492',
        'registration_valid_till' => '31/12/2029',
        'photo'                   => 'pharmacist.jpg',
        'pharmacist_note'         => 'Available on duty daily to verify prescriptions, explain dosage instructions, check drug interactions, and advise on safe storage and generic alternatives.',

        // Licensed premises
        'address'      => 'Shop No. 14, Ground Floor, Vivek Khand Market, Gomti Nagar, Lucknow, Uttar Pradesh - 226010',
        'phone'        => '+91 98390 45120',
        'whatsapp'     => '919839045120',
        'email'        => 'care@arogyasevamedical.in',
        'hours'        => 'Monday to Sunday, 8:00 am to 10:00 pm',
        'delivery_note'=> 'Free pickup in 20 minutes; doorstep delivery within 4 km.',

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
        'updated_on'        => '29/12/2026',
        'update_schedule'   => 'Updated every Monday',
        'stock_report_url'  => '/weekly-stock-report.csv',
        'counter_qr_notice' => 'Scan QR Code to View Pharmacy License, Registered Pharmacist Details & Weekly Medicine Stock',

        // brand, generic/salt, manufacturer, dosage form / pack size, MRP, PTR, PTC, in stock, category
        'medicines'    => [
            ['Dolo 650', 'Paracetamol 650 mg', 'Micro Labs Ltd', '15 tablets strip', 33.60, 24.00, 33.60, true, 'Fever & pain'],
            ['Augmentin 625 Duo', 'Amoxicillin 500 mg + Clavulanic Acid 125 mg', 'GlaxoSmithKline (GSK)', '10 tablets strip', 223.00, 165.00, 223.00, true, 'Antibiotics'],
            ['Pan 40', 'Pantoprazole 40 mg', 'Alkem Laboratories Ltd', '15 tablets strip', 155.00, 112.00, 155.00, true, 'Digestive'],
            ['Electral ORS', 'Oral Rehydration Salts (WHO Formula)', 'FDC Limited', '21.8 g sachet', 22.00, 16.00, 22.00, true, 'Hydration'],
            ['Allegra 120', 'Fexofenadine 120 mg', 'Sanofi India Ltd', '10 tablets strip', 218.50, 158.00, 218.50, true, 'Allergy'],
            ['Montair LC', 'Montelukast 10 mg + Levocetirizine 5 mg', 'Cipla Ltd', '15 tablets strip', 310.00, 228.00, 310.00, false, 'Allergy'],
            ['Shelcal 500', 'Calcium 500 mg + Vitamin D3 250 IU', 'Torrent Pharmaceuticals', '15 tablets strip', 144.00, 104.00, 144.00, true, 'Vitamins'],
            ['Benadryl Cough Formula', 'Diphenhydramine + Ammonium Chloride', 'Johnson & Johnson', '150 ml bottle', 129.00, 94.00, 129.00, true, 'Cold & cough'],
            ['Betadine 5% Solution', 'Povidone-Iodine 5% w/v', 'Win-Medicare Pvt Ltd', '100 ml bottle', 96.00, 69.00, 96.00, true, 'First aid'],
            ['Amlong 5', 'Amlodipine Besylate 5 mg', 'Micro Labs Ltd', '15 tablets strip', 48.50, 34.00, 48.50, true, 'Chronic care'],
            ['Glycomet 500 SR', 'Metformin Hydrochloride 500 mg SR', 'USV Private Ltd', '20 tablets strip', 44.20, 31.00, 44.20, true, 'Chronic care'],
            ['Volini Pain Relief Gel', 'Diclofenac Diethylamine + Menthol', 'Sun Pharma', '30 g tube', 132.00, 96.00, 132.00, false, 'Fever & pain'],
            ['Hansaplast Crepe Bandage', 'Sterile Cotton Crepe Bandage', 'Beiersdorf India', '6 cm x 4 m roll', 125.00, 89.00, 125.00, true, 'First aid'],
            ['Becosules Z', 'B-Complex + Vitamin C + Zinc', 'Pfizer Ltd', '20 capsules strip', 54.80, 39.00, 54.80, true, 'Vitamins'],
            ['Crocin Advance', 'Paracetamol 500 mg (Optizorb)', 'Haleon (GSK Consumer)', '15 tablets strip', 20.00, 14.50, 20.00, true, 'Fever & pain'],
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
