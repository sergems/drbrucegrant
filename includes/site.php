<?php
$site = [
    'name' => 'Dr Bruce Grant',
    'identity' => 'Chiropractor, Durban North',
    'description' => 'Twenty years treating Durban North — from elite hockey squads to first-time mums. Precise, hands-on chiropractic care that treats the whole body, not just the complaint.',
    'booking' => 'https://compasshealthcentre.au1.cliniko.com/bookings?practitioner_id=34637',
    'whatsapp' => '27716211924',
    'whatsapp_message' => "Hi, I'd like to book a first consultation with Dr Grant for ",
    'email' => 'reception@compasshc.co.za',
    'phone' => '031 563 1314',
    'phoneHref' => '+27315631314',
    'cell' => '071 621 1924',
    'cellHref' => '+27716211924',
    'fax' => '086 516 7370',
    'facebook' => 'https://www.facebook.com/CompassHealthCentre',
    'instagram' => 'https://www.instagram.com/CompassHealthCentre/',
    'googleSearch' => 'https://www.google.com/search?q=Dr+Bruce+Grant+Durban+North+reviews',
];

$locations = [
    [
        'name' => 'Private practice',
        'address' => '75 Adelaide Tambo Drive / Kensington Drive, Durban North, 4051',
        'phone' => $site['phone'],
        'phoneHref' => $site['phoneHref'],
        'email' => $site['email'],
        'hours' => ['Monday, Wednesday & Thursday' => '8:00am – 5:00pm', 'Tuesday & Friday' => '7:00am – 5:00pm'],
        'hoursStructured' => [
            ['days' => ['Monday', 'Wednesday', 'Thursday'], 'opens' => '08:00', 'closes' => '17:00'],
            ['days' => ['Tuesday', 'Friday'], 'opens' => '07:00', 'closes' => '17:00'],
        ],
        'note' => 'The main private practice and first point of contact for bookings.',
        'map' => 'https://www.google.com/maps/search/?api=1&query=75+Adelaide+Tambo+Drive+Durban+North+4051',
    ],
    [
        'name' => 'Northwood Sports Medicine Centre',
        'address' => '47 Mackeurtan Drive, c/o Northwood Boys High School, Durban North',
        'phone' => '031 564 7675',
        'phoneHref' => '+27315647675',
        'email' => 'medicalcentrenorthwood@gmail.com',
        'hours' => [],
        'note' => 'Sports-medicine consulting location. Please contact the clinic to confirm the current consulting day before travelling.',
        'map' => 'https://www.google.com/maps/search/?api=1&query=47+Mackeurtan+Drive+Durban+North',
    ],
];

$conditions = [
    ['slug' => 'back-pain-sciatica.php', 'name' => 'Back pain & sciatica', 'short' => 'Lower back pain, disc-related pain, sciatica and recurring stiffness.'],
    ['slug' => 'neck-pain-headaches.php', 'name' => 'Neck pain & headaches', 'short' => 'Neck tension, headaches, desk-related pain and restricted movement.'],
    ['slug' => 'sports-injuries.php', 'name' => 'Sports injuries', 'short' => 'Assessment and rehabilitation for athletes, runners and active people.'],
    ['slug' => 'pregnancy-care.php', 'name' => 'Pregnancy care', 'short' => 'Gentle, adapted care for changing bodies and pregnancy-related discomfort.'],
    ['slug' => 'babies-children.php', 'name' => 'Babies & children', 'short' => 'Age-appropriate, gentle care for children, young athletes and families.'],
    ['slug' => 'car-accident-whiplash.php', 'name' => 'Car accident & whiplash', 'short' => 'A careful plan for whiplash, neck pain and the wider impact of a collision.'],
    ['slug' => 'joint-pain.php', 'name' => 'Joint pain', 'short' => 'Shoulder, hip, knee, wrist, ankle and other extremity concerns.'],
];

$treatments = [
    ['slug' => 'chiropractic-adjustments.php', 'name' => 'Chiropractic adjustments'],
    ['slug' => 'corrective-spinal-care.php', 'name' => 'Corrective spinal care'],
    ['slug' => 'rehabilitation.php', 'name' => 'Rehabilitation'],
    ['slug' => 'soft-tissue.php', 'name' => 'Soft tissue & education'],
    ['slug' => 'shockwave-therapy.php', 'name' => 'Shockwave therapy'],
];

$testimonials = [
    ['quote' => 'Bruce has a great way of explaining his treatment plan in non-medical jargon. I can definitely recommend him if you’re looking for a chiro.', 'name' => 'Gareth Bailey', 'role' => 'Patient'],
    ['quote' => 'I see him regularly to keep my body in line. His expertise and knowledge have helped me reduce my injuries, making it possible to train and race harder.', 'name' => 'Steven Erasmus', 'role' => 'Ultra-distance trail runner'],
    ['quote' => 'He approaches situations with a very academic viewpoint and is extremely accurate in his diagnoses. All round great guy with very safe and precise treatment.', 'name' => 'Daine Smit', 'role' => 'Corrective Exercise Specialist'],
    ['quote' => 'Bruce gives his patients his time, never rushing a treatment but always making sure that he is extremely thorough.', 'name' => 'Trish Steenfeldt-Kristensen', 'role' => 'Patient'],
    ['quote' => 'He goes beyond the level of expected care and treatment. He is a leader in his field and gives his patients an extremely high level of care.', 'name' => 'Garth Halgreen', 'role' => 'Biokineticist · La Lucia'],
    ['quote' => 'Bruce always listens to concerns and makes sure he covers all possible bases so the patient understands the injury, its cause and the outcome.', 'name' => 'Justin Collins', 'role' => 'Head Hockey · Crawford La Lucia'],
];

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function wa_url(array $site, string $message = ''): string {
    $text = $message !== '' ? $message : $site['whatsapp_message'];
    return 'https://wa.me/' . $site['whatsapp'] . '?text=' . rawurlencode($text);
}

function whatsapp_icon(string $class = ''): string {
    $className = trim('whatsapp-icon ' . $class);
    return '<svg class="' . e($className) . '" viewBox="0 0 24 24" role="img" aria-label="WhatsApp"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.66 15L2 22l5.18-1.36A10 10 0 1 0 12 2Zm0 18a8 8 0 0 1-4.08-1.12l-.3-.18-3.08.81.82-3-.2-.31A8 8 0 1 1 12 20Zm4.35-5.97c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1-.37-1.9-1.17-.7-.62-1.17-1.38-1.31-1.62-.14-.24-.02-.37.1-.49.1-.1.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.68 2.56 4.07 3.59 2.39 1.03 2.39.69 2.82.65.43-.04 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28Z"/></svg>';
}

function google_icon(string $class = ''): string {
    $className = trim('google-logo ' . $class);
    return '<svg class="' . e($className) . '" viewBox="0 0 48 48" role="img" aria-label="Google"><path fill="#4285F4" d="M24 9.5c3.54 0 6.72 1.22 9.22 3.6l6.85-6.85C35.9 2.64 30.47.5 24 .5 14.65.5 6.6 5.86 2.67 13.68l7.98 6.2C12.54 13.35 17.85 9.5 24 9.5Z"/><path fill="#34A853" d="M46.5 24.5c0-1.64-.15-3.22-.43-4.75H24v9h12.65c-.54 2.91-2.19 5.38-4.66 7.04l7.53 5.84C44.01 37.55 46.5 31.54 46.5 24.5Z"/><path fill="#FBBC05" d="M10.65 28.12A14.5 14.5 0 0 1 9.5 24c0-1.43.4-2.82 1.15-4.12l-7.98-6.2A23.94 23.94 0 0 0 .5 24c0 3.85.92 7.5 2.5 10.32l7.65-6.2Z"/><path fill="#EA4335" d="M24 47.5c6.48 0 11.92-2.13 15.88-5.87l-7.53-5.84C30.39 37.3 27.48 38.5 24 38.5c-6.15 0-11.46-3.85-13.35-9.38l-7.65 6.2C6.92 43.14 14.65 47.5 24 47.5Z"/><path fill="#4285F4" d="M.5.5h47v47H.5z" opacity="0"/></svg>';
}

function is_active(string $page, array $matches = []): string {
    return in_array($page, $matches, true) ? ' is-active' : '';
}

function page_url(string $page): string {
    return '/' . ltrim($page, '/');
}
