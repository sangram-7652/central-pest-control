<?php
/**
 * Termite service pages — content for the 4 dedicated termite pages and the
 * homepage "Our Termite Control Services" section. Single source of truth,
 * per termite-services-implementation-plan.md Section 4 & 5.
 */

declare(strict_types=1);

/**
 * @return array<string, array<string, mixed>> keyed by URL slug (no slashes)
 */
function termite_pages(): array
{
    return [
        'pre-construction-anti-termite-treatment-jodhpur' => [
            'slug' => 'pre-construction-anti-termite-treatment-jodhpur',
            'nav_label' => 'Pre-Construction Anti-Termite',
            'service_name' => 'Pre-Construction Anti-Termite Treatment',
            'title' => 'Pre-Construction Anti-Termite Treatment in Jodhpur | Central Pest Control',
            'meta_description' => 'Naya makaan bana rahe hain? Foundation, plinth aur flooring se pehle anti-termite treatment karwayein. Jodhpur me 1993 se bharosemand service. Call 9530347603.',
            'h1' => 'Pre-Construction Anti-Termite Treatment in Jodhpur',
            'intro' => 'Deemak (termite) zameen ke andar se makaan me aati hai. Isliye sabse sahi samay treatment ka wahi hai jab makaan ban raha ho. Hum foundation se lekar flooring tak har stage par soil treatment karte hain, taaki aapke makaan ke neeche ek mazboot chemical barrier ban jaye aur saalon tak deemak andar na aa sake.',
            'hero_image' => 'termite/pre-construction-soil-treatment-jodhpur',
            'hero_alt' => 'Jodhpur me foundation soil anti-termite treatment',
            'card_image' => 'termite/pre-construction-soil-treatment-jodhpur',
            'card_desc' => 'Naya makaan bante samay Foundation aur Soil Treatment.',
            'included_heading' => 'Isme kya-kya shamil hai',
            'included' => [
                ['title' => 'Foundation Soil Treatment', 'desc' => 'Foundation ki khudai ke baad trench ke bottom aur sides me chemical treatment.'],
                ['title' => 'Plinth Filling Treatment', 'desc' => 'Plinth me mitti bharte samay har layer par treatment.'],
                ['title' => 'Wall-Floor Junction Treatment', 'desc' => 'Deewar aur zameen ke jod par barrier, jahan se deemak sabse zyada aati hai.'],
                ['title' => 'Before Flooring Anti-Termite Treatment', 'desc' => 'Flooring / PCC se pehle poori surface par treatment.'],
                ['title' => 'Complete Building Anti-Termite Protection', 'desc' => 'Bahar ki side, plumbing aur electrical pipes ke aas-paas bhi barrier.'],
            ],
            'process' => [
                'Site visit & construction stage check',
                'Har stage ke liye schedule fix (builder / contractor ke saath)',
                'Approved chemical se stage-wise treatment',
                'Treatment record + warranty certificate',
            ],
            'gallery' => [
                ['image' => 'termite/plinth-anti-termite-spray', 'alt' => 'Plinth filling ke samay anti-termite spray'],
                ['image' => 'termite/foundation-termite-treatment-rebar', 'alt' => 'Foundation par anti-termite chemical treatment'],
            ],
            'benefits' => [
                'Makaan ki neev se hi suraksha',
                'Baad me drilling ka kharcha aur tod-phod nahi',
                'Lakdi ke darwaze, chaukhat, furniture surakshit',
                'Builders aur contractors ke liye on-time stage-wise service',
            ],
            'cross_link' => [
                'before' => 'Future me bina drilling ke refill chahiye? Saath me ',
                'link' => 'Termite Piping System',
                'after' => ' lagwayein',
                'target' => 'termite-piping-system-jodhpur',
            ],
            'faqs' => [
                ['q' => 'Pre-construction treatment kab karwana chahiye?', 'a' => 'Foundation ki khudai ke turant baad shuru karein. Plinth filling aur flooring se pehle bhi treatment hota hai, isliye kaam shuru hone se pehle hi humse baat kar lein.'],
                ['q' => 'Kya ye treatment insaan aur bachchon ke liye safe hai?', 'a' => 'Haan, treatment zameen ke andar hota hai aur approved chemicals use hote hain. Treatment ke baad mitti dhak di jaati hai.'],
                ['q' => 'Kitne saal tak suraksha milti hai?', 'a' => 'Sahi stage par poora treatment hone par lambi suraksha milti hai. Warranty ki jaankari site visit ke baad di jaati hai.'],
                ['q' => 'Kya aap builders aur bade projects ka kaam lete hain?', 'a' => 'Haan, ghar, villa, apartment aur commercial building – sabka kaam karte hain.'],
                ['q' => 'Charges kaise tay hote hain?', 'a' => 'Plot ke area aur construction stage par. Free site visit ke liye ' . PHONE_DISPLAY . ' par call karein.'],
            ],
        ],

        'termite-piping-system-jodhpur' => [
            'slug' => 'termite-piping-system-jodhpur',
            'nav_label' => 'Termite Piping System',
            'service_name' => 'Termite Piping System',
            'title' => 'Termite Piping System in Jodhpur | Anti-Termite Pipe Installation & Refill',
            'meta_description' => 'Makaan bante samay anti-termite piping lagwayein aur future me bina drilling chemical refill karwayein. Installation + refill service Jodhpur me. Call 9530347603.',
            'h1' => 'Termite Piping System in Jodhpur',
            'intro' => 'Termite Piping System ek aisa system hai jo makaan bante samay deewaron ke saath zameen me lagaya jaata hai. Isme chhote-chhote holes wale pipes hote hain jo ek central refill point se jude hote hain. Future me jab bhi zaroorat ho, isi point se chemical daal kar poore makaan ke neeche treatment ho jaata hai – bina tile tode, bina drilling ke.',
            'hero_image' => 'termite/termite-piping-system-installation',
            'hero_alt' => 'Makaan bante samay termite piping system installation',
            'card_image' => 'termite/termite-piping-system-installation',
            'card_desc' => 'Makaan bante samay piping installation aur Chemical Refill.',
            'included_heading' => 'Kaise kaam karta hai',
            'included' => [
                ['title' => 'Pipe Network Installation', 'desc' => 'Construction ke samay deewar ke saath-saath pipe network bichhaya jaata hai.'],
                ['title' => 'Refill Box / Injection Point', 'desc' => 'Pipes ek ya zyada refill box / injection point se jude hote hain jo bahar se accessible hota hai.'],
                ['title' => 'Hidden Network', 'desc' => 'Flooring ke baad pipes chhup jaate hain, sirf refill point dikhta hai.'],
                ['title' => 'Periodic Refill', 'desc' => 'Har 2–3 saal me (ya zaroorat par) refill point se chemical pump kiya jaata hai jo pipes ke through poori line me pahunchta hai.'],
            ],
            'included_extra_heading' => 'Isme kya-kya shamil hai',
            'included_extra' => [
                'Site measurement aur piping layout plan',
                'Pipe network installation (wall-floor junction ke saath)',
                'Refill box / injection point fitting',
                'Pehla chemical charge',
                'Chemical Refill Service – future me refill ke liye alag service / AMC',
            ],
            'process' => [],
            'gallery' => [
                ['image' => 'termite/termite-piping-layout-site', 'alt' => 'Construction site par anti-termite piping layout'],
                ['image' => 'termite/termite-pipe-refill-point', 'alt' => 'Termite piping system ka chemical refill point'],
            ],
            'benefits' => [
                'Bina tod-phod ke saalon tak re-treatment',
                'Marble, tiles aur flooring surakshit rehti hai',
                'Har refill par drilling se sasta aur tez',
                'Naye makaan ke liye lambi suraksha ka sabse aasaan tarika',
            ],
            'cross_link' => [
                'before' => 'Piping ke saath ',
                'link' => 'Pre-Construction Soil Treatment',
                'after' => ' bhi karwayein for double protection',
                'target' => 'pre-construction-anti-termite-treatment-jodhpur',
            ],
            'faqs' => [
                ['q' => 'Piping system kab lagta hai?', 'a' => 'Makaan bante samay – plinth aur flooring se pehle. Bane hue makaan me ye lagana mushkil hota hai.'],
                ['q' => 'Refill kitne samay baad karwana padta hai?', 'a' => 'Aam taur par 2–3 saal me, ya jab deemak ke nishaan dikhein. Hamari team inspection karke batati hai.'],
                ['q' => 'Kya aap doosri company ka laga hua piping system refill karte hain?', 'a' => 'Haan, inspection ke baad refill kar sakte hain.'],
                ['q' => 'Refill me kitna samay lagta hai?', 'a' => 'Aam ghar me kuch ghante. Ghar khaali karne ki zaroorat nahi hoti.'],
            ],
        ],

        'post-construction-termite-treatment-jodhpur' => [
            'slug' => 'post-construction-termite-treatment-jodhpur',
            'nav_label' => 'Post-Construction Termite Treatment',
            'service_name' => 'Post-Construction Termite Treatment',
            'title' => 'Post-Construction Termite Treatment in Jodhpur | Drill Treatment for Homes',
            'meta_description' => 'Bane hue makaan me deemak? Drill-fill-seal treatment se deewar aur floor ke jod par barrier. Chaukhat aur furniture treatment bhi. Jodhpur me call 9530347603.',
            'h1' => 'Post-Construction Termite Treatment in Jodhpur',
            'intro' => 'Agar aapke bane hue makaan me deemak dikh rahi hai – deewar par mitti ki lines, khokhli chaukhat, ya furniture me powder – to post-construction treatment zaroori hai. Hum deewar aur floor ke jod par chhote holes drill karke unme chemical bharte hain aur phir holes ko seal kar dete hain, taaki makaan ke neeche ek naya barrier ban jaye.',
            'hero_image' => 'termite/post-construction-drill-treatment',
            'hero_alt' => 'Bane hue ghar me drill anti-termite treatment',
            'card_image' => 'termite/post-construction-drill-treatment',
            'card_desc' => 'Bane hue makaan ka Drill Treatment, Chaukhat aur Furniture Treatment.',
            'included_heading' => 'Isme kya-kya shamil hai',
            'included' => [
                ['title' => 'Complete Inspection', 'desc' => 'Deemak kahan se aa rahi hai, kitna nuksaan hua.'],
                ['title' => 'Drill Treatment', 'desc' => 'Wall-floor junction par fixed gap par drilling.'],
                ['title' => 'Chemical Injection', 'desc' => 'Holes me pressure se chemical.'],
                ['title' => 'Hole Sealing', 'desc' => 'White cement / matching filler se saaf finishing.'],
                ['title' => 'Chaukhat & Furniture Treatment', 'desc' => 'Affected lakdi par spray / injection.'],
            ],
            'process' => [
                'Free inspection',
                'Furniture hatana aur floor par sheet bichhana',
                'Drill → chemical inject → seal',
                'Saaf-safai + follow-up visit',
            ],
            'video_placeholder' => 'post-construction-drill-treatment',
            'gallery' => [
                ['image' => 'termite/wall-floor-junction-chemical-injection', 'alt' => 'Wall-floor junction par chemical injection'],
            ],
            'benefits' => [],
            'cross_link' => null,
            'faqs' => [
                ['q' => 'Kya drilling se floor kharab ho jaata hai?', 'a' => 'Nahi. Chhote holes hote hain jo treatment ke baad seal karke finish kar diye jaate hain.'],
                ['q' => 'Treatment ke time ghar khaali karna padega?', 'a' => 'Nahi, lekin treatment wale kamre me kuch ghante na jayein.'],
                ['q' => 'Kitne din me result dikhta hai?', 'a' => 'Kuch dino me deemak ki activity kam hone lagti hai.'],
                ['q' => 'Warranty milti hai?', 'a' => 'Haan, inspection ke baad warranty ki jaankari di jaati hai.'],
            ],
        ],

        'furniture-chaukhat-termite-treatment-jodhpur' => [
            'slug' => 'furniture-chaukhat-termite-treatment-jodhpur',
            'nav_label' => 'Furniture & Chaukhat Treatment',
            'service_name' => 'Furniture & Chaukhat Termite Treatment',
            'title' => 'Furniture & Chaukhat Termite Treatment in Jodhpur | Wood Termite Control',
            'meta_description' => 'Darwaze, chaukhat, almari aur furniture me deemak? Lakdi ka targeted anti-termite treatment Jodhpur me. Free inspection ke liye call 9530347603.',
            'h1' => 'Furniture & Chaukhat Termite Treatment in Jodhpur',
            'intro' => 'Deemak sabse pehle lakdi ko nishana banati hai – darwaze ki chaukhat, almari, bed, wardrobe aur kitchen cabinets. Hum affected lakdi me injection aur spray se treatment karte hain aur saath me deemak ka raasta bhi band karte hain, taaki dobara na aaye.',
            'hero_image' => 'termite/chaukhat-termite-treatment-jodhpur',
            'hero_alt' => 'Darwaze ki chaukhat ka termite treatment',
            'card_image' => 'termite/chaukhat-termite-treatment-jodhpur',
            'card_desc' => 'Lakdi, darwaze aur chaukhat ka treatment.',
            'included_heading' => 'Isme kya-kya shamil hai',
            'included' => [
                ['title' => 'Darwaze aur Chaukhat (Door Frame) Treatment', 'desc' => ''],
                ['title' => 'Khidki ke Frame', 'desc' => ''],
                ['title' => 'Almari, Wardrobe, Bed, Sofa aur Wooden Furniture', 'desc' => ''],
                ['title' => 'Modular Kitchen aur Cabinets', 'desc' => ''],
                ['title' => 'Wooden Flooring / Paneling', 'desc' => ''],
            ],
            'process' => [
                'Inspection – kaunsi lakdi affected hai',
                'Chaukhat me chhote holes karke injection',
                'Furniture par spray / brush treatment',
                'Holes fill + finishing',
            ],
            'gallery' => [],
            'benefits' => [],
            'cross_link' => [
                'before' => 'Deemak zameen se aa rahi hai? Poore ghar ke liye ',
                'link' => 'Post-Construction Treatment',
                'after' => ' dekhein',
                'target' => 'post-construction-termite-treatment-jodhpur',
            ],
            'faqs' => [
                ['q' => 'Kya furniture ki polish kharab hogi?', 'a' => 'Nahi, treatment ke baad saaf kar diya jaata hai. Polish par asar nahi padta.'],
                ['q' => 'Kya sirf ek darwaze ka treatment ho sakta hai?', 'a' => 'Haan, lekin agar deemak zameen se aa rahi hai to poore ghar ka treatment behtar rehta hai.'],
                ['q' => 'Nayi furniture ka bhi treatment hota hai?', 'a' => 'Haan, preventive treatment se furniture lambe samay tak surakshit rehti hai.'],
            ],
        ],
    ];
}

/** Ordered slugs for the homepage card grid / nav dropdown (plan Section 5). */
const TERMITE_PAGE_ORDER = [
    'post-construction-termite-treatment-jodhpur',
    'pre-construction-anti-termite-treatment-jodhpur',
    'termite-piping-system-jodhpur',
    'furniture-chaukhat-termite-treatment-jodhpur',
];
