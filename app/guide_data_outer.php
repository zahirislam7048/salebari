<?php
/* Outer-section guides for the sections other than property (see docs/SEMANTIC-SEO.md, section 5).

   Each guide explains one attribute that the matching category page asks buyers to compare, so the
   category page (core) can link to it and it can link back. Same shape as guide_pages(), plus:
     'section' : the category path the guide belongs to (sets the breadcrumb and the hub group)
     'links'   : 'cat:<category path>' codes for the listing pages it leads to.
   Briefs: docs/briefs/. Figures are stable rules of thumb and are labelled as approximate; anything
   set by an authority (fees, procedures) is described, not quoted. */

function guide_pages_outer(): array
{
    return array_merge([

        /* ------------------------------------------------------------------ */
        'ac-tonnage-for-room-size' => [
            'section' => 'electronics/cooling-heating',
            'short' => ['AC size for your room', 'রুমের জন্য AC-র মাপ'],
            'title' => 'How Many Tons of AC Do You Need for Your Room?',
            'h1' => ['How Many Tons of AC Do You Need for Your Room?', 'আপনার রুমে কত টনের AC লাগবে?'],
            'descr' => 'Choose 1, 1.5 or 2 ton AC by room size, sun, floor and people, and decide between inverter and non-inverter, with a size table for rooms in Bangladesh.',
            'lead' => ['For an average bedroom in Bangladesh, a 1 ton AC suits up to about 120 sq ft, 1.5 ton about 120–180 sq ft and 2 ton about 180–250 sq ft. Go one size up for a top-floor or sunny room, a room with many people, or a kitchen-facing wall.',
                       'বাংলাদেশের সাধারণ বেডরুমে ১ টন AC প্রায় ১২০ বর্গফুট পর্যন্ত, ১.৫ টন প্রায় ১২০–১৮০ বর্গফুট আর ২ টন প্রায় ১৮০–২৫০ বর্গফুটের জন্য উপযুক্ত। ছাদের নিচের বা রোদ পড়া রুম, বেশি মানুষ থাকা রুম, বা রান্নাঘরের পাশের দেয়াল হলে এক মাপ বড় নিন।'],
            'sections' => [
                ['id' => 'size-table', 'h' => ['Which AC size fits which room?', 'কোন রুমে কোন মাপের AC?'], 'kind' => 'table',
                 'cols' => [['Room size (approx.)', 'রুমের আকার (আনুমানিক)'], ['AC capacity', 'AC-র ক্ষমতা'], ['Cooling (BTU per hour)', 'শীতলীকরণ (BTU প্রতি ঘণ্টা)']],
                 'rows' => [
                    [['Up to 120 sq ft', '১২০ বর্গফুট পর্যন্ত'], ['1 ton', '১ টন'], ['About 12,000', 'প্রায় ১২,০০০']],
                    [['120–180 sq ft', '১২০–১৮০ বর্গফুট'], ['1.5 ton', '১.৫ টন'], ['About 18,000', 'প্রায় ১৮,০০০']],
                    [['180–250 sq ft', '১৮০–২৫০ বর্গফুট'], ['2 ton', '২ টন'], ['About 24,000', 'প্রায় ২৪,০০০']],
                    [['Above 250 sq ft', '২৫০ বর্গফুটের বেশি'], ['2.5 ton or two units', '২.৫ টন বা দুটি ইউনিট'], ['30,000 or more', '৩০,০০০ বা বেশি']],
                 ]],
                ['id' => 'adjust', 'h' => ['When should you choose a bigger AC?', 'কখন বড় AC নেবেন?'], 'kind' => 'list', 'items' => [
                    ['Top floor or a roof above the room: the roof heats the room all afternoon, so go one size up.', 'রুমের ওপরে ছাদ বা সর্বোচ্চ তলা: দুপুর জুড়ে ছাদ রুম গরম করে, তাই এক মাপ বড় নিন।'],
                    ['West or south-facing windows and glass walls let in sun, which adds heat the AC must remove.', 'পশ্চিম বা দক্ষিণমুখী জানালা আর কাচের দেয়াল দিয়ে রোদ ঢোকে, যা AC-কে বাড়তি সরাতে হয়।'],
                    ['Each person and each appliance (TV, computer, fridge) adds heat. A drawing room or office with many people needs more capacity than a bedroom of the same size.', 'প্রতিটি মানুষ ও যন্ত্র (TV, কম্পিউটার, ফ্রিজ) তাপ যোগ করে। একই আকারের বেডরুমের চেয়ে বেশি মানুষের ড্রয়িং রুম বা অফিসে বেশি ক্ষমতা লাগে।'],
                    ['A ceiling higher than about 10 ft means more air to cool.', 'প্রায় ১০ ফুটের বেশি উঁচু সিলিং মানে বেশি বাতাস ঠান্ডা করতে হবে।'],
                ]],
                ['id' => 'wrong-size', 'h' => ['What happens if the AC is the wrong size?', 'AC-র মাপ ভুল হলে কী হয়?'], 'kind' => 'text', 'items' => [
                    ['An undersized AC runs at full power without reaching the set temperature, which raises the electricity bill and wears the compressor. An oversized AC cools the air quickly and switches off before it removes humidity, so the room feels cold and damp.',
                     'ছোট মাপের AC পুরো শক্তিতে চলেও নির্ধারিত তাপমাত্রায় পৌঁছায় না, ফলে বিদ্যুৎ বিল বাড়ে আর কম্প্রেসর ক্ষয় হয়। বড় মাপের AC দ্রুত বাতাস ঠান্ডা করে আর্দ্রতা সরানোর আগেই বন্ধ হয়ে যায়, তাই রুম ঠান্ডা কিন্তু স্যাঁতসেঁতে লাগে।'],
                ]],
                ['id' => 'inverter', 'h' => ['Inverter or non-inverter: which uses less electricity?', 'ইনভার্টার না নন-ইনভার্টার: কোনটিতে বিদ্যুৎ কম লাগে?'], 'kind' => 'table',
                 'cols' => [['', ''], ['Inverter', 'ইনভার্টার'], ['Non-inverter', 'নন-ইনভার্টার']],
                 'rows' => [
                    [['How the compressor runs', 'কম্প্রেসর কীভাবে চলে'], ['Changes speed to hold the temperature', 'তাপমাত্রা ধরে রাখতে গতি বদলায়'], ['Switches fully on and off', 'পুরোপুরি চালু ও বন্ধ হয়']],
                    [['Electricity use', 'বিদ্যুৎ খরচ'], ['Lower over long daily use', 'দীর্ঘ দৈনিক ব্যবহারে কম'], ['Higher over long daily use', 'দীর্ঘ দৈনিক ব্যবহারে বেশি']],
                    [['Purchase price', 'কেনার দাম'], ['Higher', 'বেশি'], ['Lower', 'কম']],
                    [['Best for', 'যাদের জন্য ভালো'], ['Rooms cooled many hours a day', 'দিনে অনেক ঘণ্টা চলা রুম'], ['Rooms cooled a few hours, or a tight budget', 'অল্প ঘণ্টা চলা রুম বা সীমিত বাজেট']],
                 ]],
                ['id' => 'before-buying', 'h' => ['What should you confirm before buying an AC?', 'AC কেনার আগে কী নিশ্চিত করবেন?'], 'kind' => 'steps', 'items' => [
                    ['Measure the room (length × width in feet) and note the sun, the floor and how many people use it.', 'রুম মাপুন (দৈর্ঘ্য × প্রস্থ, ফুটে) আর রোদ, তলা ও কতজন ব্যবহার করে তা লিখে রাখুন।'],
                    ['Ask whether installation, the copper pipe, the outdoor stand and the first gas charge are included, and how many feet of pipe are covered.', 'ইনস্টলেশন, কপার পাইপ, আউটডোর স্ট্যান্ড ও প্রথম গ্যাস চার্জ দামে আছে কি না, আর কত ফুট পাইপ ধরা আছে জিজ্ঞাসা করুন।'],
                    ['Get the compressor warranty and the parts and service warranty in writing, as separate terms.', 'কম্প্রেসর ওয়ারেন্টি আর যন্ত্রাংশ ও সার্ভিস ওয়ারেন্টি আলাদা করে লিখিত নিন।'],
                    ['Check that your wiring and circuit breaker can carry the AC; a 2 ton unit usually needs its own circuit.', 'আপনার ওয়্যারিং ও সার্কিট ব্রেকার AC-র লোড নিতে পারে কি না দেখুন; ২ টনের ইউনিটে সাধারণত আলাদা সার্কিট লাগে।'],
                ]],
            ],
            'faq' => [
                ['Is a 1.5 ton AC enough for a 150 sq ft room?', 'Usually yes for a bedroom on a middle floor. Choose 2 ton if the room is on the top floor, gets afternoon sun or is used by several people.', '১৫০ বর্গফুটের রুমে কি ১.৫ টন AC যথেষ্ট?', 'মাঝের তলার বেডরুমে সাধারণত হ্যাঁ। রুম সর্বোচ্চ তলায় হলে, বিকেলের রোদ পড়লে বা কয়েকজন ব্যবহার করলে ২ টন নিন।'],
                ['What does "1 ton" mean for an AC?', 'It is the cooling capacity: 1 ton removes about 12,000 BTU of heat per hour. It is not the weight of the machine.', 'AC-র "১ টন" মানে কী?', 'এটি শীতলীকরণ ক্ষমতা: ১ টন প্রতি ঘণ্টায় প্রায় ১২,০০০ BTU তাপ সরায়। এটি যন্ত্রের ওজন নয়।'],
                ['Does an inverter AC always save money?', 'It saves the most when the AC runs many hours a day. For a few hours of use, the saving may not cover the higher price for a long time.', 'ইনভার্টার AC কি সবসময় টাকা বাঁচায়?', 'AC দিনে অনেক ঘণ্টা চললে সবচেয়ে বেশি বাঁচায়। অল্প ঘণ্টা ব্যবহারে বাড়তি দাম উঠে আসতে অনেক সময় লাগতে পারে।'],
            ],
            'related' => ['check-phone-imei-bangladesh'],
            'tools' => [],
            'links' => ['cat:electronics/cooling-heating', 'cat:electronics/home-appliance'],
        ],

        /* ------------------------------------------------------------------ */
        'check-phone-imei-bangladesh' => [
            'section' => 'electronics/mobile',
            'short' => ['Check a phone\'s IMEI', 'ফোনের IMEI যাচাই'],
            'title' => 'How to Check a Phone\'s IMEI Registration in Bangladesh',
            'h1' => ['How to Check a Phone\'s IMEI Registration in Bangladesh', 'বাংলাদেশে ফোনের IMEI রেজিস্ট্রেশন কীভাবে যাচাই করবেন'],
            'descr' => 'Find a phone\'s IMEI with *#06#, check whether it is registered with BTRC\'s NEIR system before you buy, and what to do if a used or unofficial phone is not registered.',
            'lead' => ['Dial *#06# to show the phone\'s IMEI, then check it with BTRC by sending KYD <space> the 15-digit IMEI by SMS to 16002, or on the NEIR website. A phone whose IMEI is not registered can be blocked from mobile networks in Bangladesh, so check before you pay.',
                       '*#06# ডায়াল করলে ফোনের IMEI দেখাবে। তারপর KYD <স্পেস> ১৫ অঙ্কের IMEI লিখে ১৬০০২ নম্বরে SMS করে, অথবা NEIR ওয়েবসাইটে BTRC-র কাছে যাচাই করুন। IMEI রেজিস্টার্ড না হলে বাংলাদেশে ফোনটি মোবাইল নেটওয়ার্ক থেকে বন্ধ হয়ে যেতে পারে, তাই টাকা দেওয়ার আগে যাচাই করুন।'],
            'sections' => [
                ['id' => 'what-is-imei', 'h' => ['What is an IMEI and why does registration matter?', 'IMEI কী, আর রেজিস্ট্রেশন কেন জরুরি?'], 'kind' => 'text', 'items' => [
                    ['The IMEI (International Mobile Equipment Identity) is a 15-digit number that identifies one phone. A dual-SIM phone has two. BTRC\'s National Equipment Identity Register (NEIR) records which IMEIs are legally imported or made in Bangladesh, and operators can refuse service to phones that are not on it.',
                     'IMEI (ইন্টারন্যাশনাল মোবাইল ইকুইপমেন্ট আইডেন্টিটি) হলো একটি ফোনকে চেনানোর ১৫ অঙ্কের নম্বর। ডুয়াল-সিম ফোনে দুটি থাকে। BTRC-র ন্যাশনাল ইকুইপমেন্ট আইডেন্টিটি রেজিস্টার (NEIR) রাখে কোন IMEI বৈধভাবে আমদানি বা বাংলাদেশে তৈরি, এবং অপারেটর এর বাইরের ফোনে সেবা বন্ধ করতে পারে।'],
                ]],
                ['id' => 'how-to-check', 'h' => ['How do you check an IMEI?', 'IMEI কীভাবে যাচাই করবেন?'], 'kind' => 'steps', 'items' => [
                    ['Dial *#06# on the phone. Note every IMEI shown (two on a dual-SIM phone).', 'ফোনে *#06# ডায়াল করুন। যতগুলো IMEI দেখায় সব লিখে রাখুন (ডুয়াল-সিমে দুটি)।'],
                    ['Compare them with the IMEI printed on the box and in the phone\'s settings (About phone). All three must match.', 'বাক্সে ছাপা IMEI আর ফোনের সেটিংসে (About phone) থাকা IMEI-র সাথে মিলিয়ে দেখুন। তিনটিই মিলতে হবে।'],
                    ['Send an SMS: KYD, a space, then the 15-digit IMEI, to 16002. Or check on BTRC\'s NEIR website.', 'SMS পাঠান: KYD, একটি স্পেস, তারপর ১৫ অঙ্কের IMEI, ১৬০০২ নম্বরে। অথবা BTRC-র NEIR ওয়েবসাইটে যাচাই করুন।'],
                    ['Check each IMEI of a dual-SIM phone separately.', 'ডুয়াল-সিম ফোনের প্রতিটি IMEI আলাদাভাবে যাচাই করুন।'],
                ]],
                ['id' => 'by-condition', 'h' => ['What should you check for each type of phone?', 'কোন ধরনের ফোনে কী দেখবেন?'], 'kind' => 'table',
                 'cols' => [['Phone', 'ফোন'], ['What to check', 'কী যাচাই করবেন']],
                 'rows' => [
                    [['New, official', 'নতুন, অফিসিয়াল'], ['Registered IMEI, the brand\'s local warranty card and an invoice', 'রেজিস্টার্ড IMEI, ব্র্যান্ডের স্থানীয় ওয়ারেন্টি কার্ড ও ইনভয়েস']],
                    [['New, unofficial', 'নতুন, আনঅফিসিয়াল'], ['Whether the IMEI is registered; the warranty is usually the seller\'s own, not the brand\'s', 'IMEI রেজিস্টার্ড কি না; ওয়ারেন্টি সাধারণত বিক্রেতার নিজের, ব্র্যান্ডের নয়']],
                    [['Used', 'ব্যবহৃত'], ['Registered IMEI, that the phone is not reported lost or stolen, the original box and receipt, and that it is signed out of the owner\'s accounts', 'রেজিস্টার্ড IMEI, ফোনটি হারানো বা চুরি হিসেবে রিপোর্ট করা নয়, আসল বাক্স ও রসিদ, এবং মালিকের অ্যাকাউন্ট থেকে সাইন আউট করা']],
                    [['Refurbished', 'রিফার্বিশড'], ['Registered IMEI, who refurbished it, which parts were replaced and the warranty in writing', 'রেজিস্টার্ড IMEI, কে রিফার্বিশ করেছে, কোন যন্ত্রাংশ বদলানো হয়েছে এবং লিখিত ওয়ারেন্টি']],
                 ]],
            ],
            'faq' => [
                ['What happens if my phone\'s IMEI is not registered?', 'The phone may be blocked from Bangladeshi mobile networks, so it cannot make calls or use mobile data. Ask the seller to take it back, and do not buy a phone that fails the check.', 'ফোনের IMEI রেজিস্টার্ড না হলে কী হবে?', 'ফোনটি বাংলাদেশের মোবাইল নেটওয়ার্ক থেকে বন্ধ হয়ে যেতে পারে, ফলে কল বা মোবাইল ডেটা চলবে না। বিক্রেতাকে ফেরত নিতে বলুন, আর যাচাইয়ে ব্যর্থ ফোন কিনবেন না।'],
                ['Can I check an IMEI before meeting the seller?', 'Yes. Ask the seller to send a photo of the *#06# screen and the box, and check the IMEI by SMS. Check again on the phone itself when you meet.', 'বিক্রেতার সাথে দেখা করার আগে কি IMEI যাচাই করা যায়?', 'হ্যাঁ। বিক্রেতাকে *#06# স্ক্রিন ও বাক্সের ছবি পাঠাতে বলুন এবং SMS করে IMEI যাচাই করুন। দেখা হলে ফোনেই আবার যাচাই করুন।'],
                ['Does an unofficial phone have a warranty?', 'Usually not the brand\'s local warranty. Any warranty comes from the seller, so get its terms in writing.', 'আনঅফিসিয়াল ফোনে কি ওয়ারেন্টি থাকে?', 'সাধারণত ব্র্যান্ডের স্থানীয় ওয়ারেন্টি থাকে না। যেকোনো ওয়ারেন্টি বিক্রেতার দেওয়া, তাই শর্ত লিখিত নিন।'],
            ],
            'related' => ['ac-tonnage-for-room-size'],
            'tools' => [],
            'links' => ['cat:electronics/mobile', 'cat:electronics/mobile-accessories'],
        ],

        /* ------------------------------------------------------------------ */
        'used-vehicle-papers-bangladesh' => [
            'section' => 'car-bike/three-wheeler',
            'short' => ['Used vehicle papers', 'পুরনো গাড়ির কাগজ'],
            'title' => 'Papers to Check Before Buying a Used Vehicle in Bangladesh',
            'h1' => ['Papers to Check Before Buying a Used Vehicle in Bangladesh', 'বাংলাদেশে পুরনো গাড়ি কেনার আগে যে কাগজ দেখবেন'],
            'descr' => 'The papers to check before buying a used car, motorcycle, CNG auto or commercial vehicle in Bangladesh: registration, fitness, tax token, insurance and route permit, and how ownership transfer works.',
            'lead' => ['Before you pay for a used vehicle, see the original registration certificate, fitness certificate, tax token and insurance, and match the engine and chassis numbers on the papers with the vehicle. Commercial vehicles also need a valid route permit. The sale is complete only when BRTA records you as the owner.',
                       'পুরনো গাড়ির টাকা দেওয়ার আগে আসল রেজিস্ট্রেশন সনদ, ফিটনেস সনদ, ট্যাক্স টোকেন ও বিমা দেখুন, আর কাগজের ইঞ্জিন ও চেসিস নম্বর গাড়ির সাথে মিলিয়ে নিন। বাণিজ্যিক গাড়িতে বৈধ রুট পারমিটও লাগে। BRTA আপনাকে মালিক হিসেবে লিপিবদ্ধ করলেই কেনা সম্পূর্ণ হয়।'],
            'sections' => [
                ['id' => 'papers', 'h' => ['Which papers must a used vehicle have?', 'পুরনো গাড়ির কোন কাগজ থাকতেই হবে?'], 'kind' => 'table',
                 'cols' => [['Paper', 'কাগজ'], ['What it proves', 'কী প্রমাণ করে'], ['What to check', 'কী যাচাই করবেন']],
                 'rows' => [
                    [['Registration certificate', 'রেজিস্ট্রেশন সনদ'], ['Who owns the vehicle', 'গাড়ির মালিক কে'], ['The owner\'s name matches the seller\'s ID; engine and chassis numbers match the vehicle', 'মালিকের নাম বিক্রেতার পরিচয়পত্রের সাথে মেলে; ইঞ্জিন ও চেসিস নম্বর গাড়ির সাথে মেলে']],
                    [['Fitness certificate', 'ফিটনেস সনদ'], ['The vehicle passed BRTA\'s roadworthiness check', 'গাড়িটি BRTA-র চলাচলযোগ্যতা পরীক্ষায় উত্তীর্ণ'], ['The expiry date', 'মেয়াদ শেষের তারিখ']],
                    [['Tax token', 'ট্যাক্স টোকেন'], ['Road tax is paid', 'সড়ক কর পরিশোধিত'], ['The expiry date; unpaid tax becomes the buyer\'s cost', 'মেয়াদ শেষের তারিখ; বকেয়া কর ক্রেতার খরচ হয়ে যায়']],
                    [['Insurance', 'বিমা'], ['Third-party cover required by law', 'আইনে বাধ্যতামূলক থার্ড-পার্টি কভার'], ['The expiry date and the vehicle number on it', 'মেয়াদ ও তাতে লেখা গাড়ির নম্বর']],
                    [['Route permit', 'রুট পারমিট'], ['A commercial vehicle may run on a route', 'বাণিজ্যিক গাড়ি নির্দিষ্ট রুটে চলতে পারে'], ['The route, the expiry and whether it can move to the new owner', 'রুট, মেয়াদ এবং নতুন মালিকের নামে নেওয়া যায় কি না']],
                 ]],
                ['id' => 'numbers', 'h' => ['How do you match the vehicle with its papers?', 'গাড়ির সাথে কাগজ কীভাবে মেলাবেন?'], 'kind' => 'steps', 'items' => [
                    ['Find the engine number on the engine block and the chassis number on the frame. On a motorcycle the chassis number is usually on the steering head.', 'ইঞ্জিন ব্লকে ইঞ্জিন নম্বর আর ফ্রেমে চেসিস নম্বর খুঁজুন। মোটরসাইকেলে চেসিস নম্বর সাধারণত স্টিয়ারিং হেডে থাকে।'],
                    ['Compare both, character by character, with the registration certificate.', 'দুটিই রেজিস্ট্রেশন সনদের সাথে অক্ষর ধরে ধরে মিলিয়ে দেখুন।'],
                    ['Look for scratched, re-stamped or painted-over numbers. Do not buy if the numbers are unclear or do not match.', 'ঘষা, নতুন করে খোদাই করা বা রং দিয়ে ঢাকা নম্বর আছে কি না দেখুন। নম্বর অস্পষ্ট বা না মিললে কিনবেন না।'],
                    ['Check the vehicle\'s registration details on BRTA\'s official service portal or at a BRTA office.', 'BRTA-র অফিসিয়াল সার্ভিস পোর্টালে বা BRTA অফিসে গাড়ির রেজিস্ট্রেশনের তথ্য যাচাই করুন।'],
                ]],
                ['id' => 'transfer', 'h' => ['How does ownership transfer work?', 'মালিকানা হস্তান্তর কীভাবে হয়?'], 'kind' => 'text', 'items' => [
                    ['The seller and buyer apply to BRTA for a change of ownership with the original papers, both parties\' IDs and a signed sale document. Until BRTA records the change, the vehicle stays in the seller\'s name, including for fines and accidents. Ask BRTA for the current fee and documents, and agree in writing who pays it.',
                     'বিক্রেতা ও ক্রেতা আসল কাগজ, দুজনের পরিচয়পত্র ও স্বাক্ষরিত বিক্রয় দলিল নিয়ে BRTA-তে মালিকানা পরিবর্তনের আবেদন করেন। BRTA পরিবর্তন লিপিবদ্ধ না করা পর্যন্ত জরিমানা ও দুর্ঘটনাসহ গাড়িটি বিক্রেতার নামেই থাকে। বর্তমান ফি ও কাগজের তালিকা BRTA-র কাছে জেনে নিন এবং কে দেবে তা লিখিত ঠিক করুন।'],
                ]],
            ],
            'faq' => [
                ['Can I buy a vehicle whose tax token has expired?', 'You can, but the unpaid tax and any late fee must be paid before the vehicle can be used or transferred. Agree a lower price or ask the seller to pay it first.', 'ট্যাক্স টোকেনের মেয়াদ শেষ এমন গাড়ি কি কেনা যায়?', 'যায়, কিন্তু গাড়ি চালানো বা হস্তান্তরের আগে বকেয়া কর ও বিলম্ব ফি দিতে হবে। দাম কমিয়ে নিন অথবা বিক্রেতাকে আগে পরিশোধ করতে বলুন।'],
                ['Is a photocopy of the registration enough?', 'No. See the original papers, and check the details with BRTA, before you pay.', 'রেজিস্ট্রেশনের ফটোকপি কি যথেষ্ট?', 'না। টাকা দেওয়ার আগে আসল কাগজ দেখুন এবং BRTA-তে তথ্য যাচাই করুন।'],
                ['Who is responsible for the vehicle before the transfer is done?', 'The person BRTA records as the owner. Complete the transfer promptly so fines and liability move to you only from that date.', 'হস্তান্তর শেষ হওয়ার আগে গাড়ির দায় কার?', 'BRTA যাকে মালিক হিসেবে লিপিবদ্ধ রেখেছে তার। দ্রুত হস্তান্তর শেষ করুন, যাতে জরিমানা ও দায় সেই তারিখ থেকেই আপনার হয়।'],
            ],
            'related' => ['engine-oil-grades-explained', 'renting-a-car-or-pickup'],
            'tools' => [],
            'links' => ['cat:car-bike/three-wheeler', 'cat:car-bike/commercial-vehicle', 'cat:car-bike/bike-accessories'],
        ],

        /* ------------------------------------------------------------------ */
        'livestock-age-by-teeth' => [
            'section' => 'agro/livestock',
            'short' => ['Age of cattle and goats by teeth', 'দাঁত দেখে গরু-ছাগলের বয়স'],
            'title' => 'How to Tell the Age of Cattle and Goats by Their Teeth',
            'h1' => ['How to Tell the Age of Cattle and Goats by Their Teeth', 'দাঁত দেখে গরু ও ছাগলের বয়স বোঝার উপায়'],
            'descr' => 'Estimate the age of cattle and goats from their permanent front teeth, check whether an animal meets the minimum age for qurbani, and what else to check before buying livestock.',
            'lead' => ['Count the permanent front teeth on the lower jaw: they are larger and wider than milk teeth and come in pairs. In cattle, the first pair usually appears at about 2 years and a full set of 8 by about 4 years. A goat\'s first pair usually appears at about 1 to 1.5 years.',
                       'নিচের চোয়ালের স্থায়ী সামনের দাঁত গুনুন: এগুলো দুধদাঁতের চেয়ে বড় ও চওড়া এবং জোড়ায় জোড়ায় ওঠে। গরুর প্রথম জোড়া সাধারণত প্রায় ২ বছরে আর ৮টির পুরো সেট প্রায় ৪ বছরে ওঠে। ছাগলের প্রথম জোড়া সাধারণত প্রায় ১ থেকে ১.৫ বছরে ওঠে।'],
            'sections' => [
                ['id' => 'cattle', 'h' => ['How old is a cow by its teeth?', 'দাঁত দেখে গরুর বয়স কত?'], 'kind' => 'table',
                 'cols' => [['Permanent front teeth', 'স্থায়ী সামনের দাঁত'], ['Approximate age', 'আনুমানিক বয়স']],
                 'rows' => [
                    [['None (milk teeth only)', 'নেই (শুধু দুধদাঁত)'], ['Under about 2 years', 'প্রায় ২ বছরের কম']],
                    [['2 (one pair)', '২টি (এক জোড়া)'], ['About 2 years', 'প্রায় ২ বছর']],
                    [['4', '৪টি'], ['About 2.5 to 3 years', 'প্রায় ২.৫ থেকে ৩ বছর']],
                    [['6', '৬টি'], ['About 3 to 3.5 years', 'প্রায় ৩ থেকে ৩.৫ বছর']],
                    [['8 (full set)', '৮টি (পুরো সেট)'], ['About 4 years or older', 'প্রায় ৪ বছর বা বেশি']],
                 ]],
                ['id' => 'goats', 'h' => ['How old is a goat by its teeth?', 'দাঁত দেখে ছাগলের বয়স কত?'], 'kind' => 'table',
                 'cols' => [['Permanent front teeth', 'স্থায়ী সামনের দাঁত'], ['Approximate age', 'আনুমানিক বয়স']],
                 'rows' => [
                    [['None (milk teeth only)', 'নেই (শুধু দুধদাঁত)'], ['Under about 1 year', 'প্রায় ১ বছরের কম']],
                    [['2', '২টি'], ['About 1 to 1.5 years', 'প্রায় ১ থেকে ১.৫ বছর']],
                    [['4', '৪টি'], ['About 1.5 to 2 years', 'প্রায় ১.৫ থেকে ২ বছর']],
                    [['6', '৬টি'], ['About 2.5 to 3 years', 'প্রায় ২.৫ থেকে ৩ বছর']],
                    [['8 (full set)', '৮টি (পুরো সেট)'], ['About 3 years or older', 'প্রায় ৩ বছর বা বেশি']],
                 ]],
                ['id' => 'qurbani', 'h' => ['Does the animal meet the minimum age for qurbani?', 'পশুটি কি কোরবানির ন্যূনতম বয়স পূরণ করে?'], 'kind' => 'text', 'items' => [
                    ['The commonly followed rule is at least 2 years for cattle and buffalo and at least 1 year for goats and sheep. Because teeth show age only approximately, a cow with one pair of permanent teeth or a goat with its first pair is the usual sign that the animal has reached that age. Ask your local religious scholar if you are unsure.',
                     'প্রচলিত নিয়ম হলো গরু ও মহিষের বয়স অন্তত ২ বছর আর ছাগল ও ভেড়ার অন্তত ১ বছর। দাঁত বয়স আনুমানিকভাবেই দেখায়, তাই এক জোড়া স্থায়ী দাঁতের গরু বা প্রথম জোড়া দাঁতের ছাগলই সাধারণত সেই বয়সে পৌঁছানোর লক্ষণ। নিশ্চিত না হলে স্থানীয় আলেমের কাছে জেনে নিন।'],
                ]],
                ['id' => 'health', 'h' => ['What else should you check besides age?', 'বয়স ছাড়া আর কী দেখবেন?'], 'kind' => 'list', 'items' => [
                    ['Clear eyes, a moist nose, a smooth coat and a steady walk without limping.', 'পরিষ্কার চোখ, ভেজা নাক, মসৃণ লোম আর না খুঁড়িয়ে স্বাভাবিক হাঁটা।'],
                    ['A good appetite and normal dung. Diarrhoea, coughing or a swollen belly are warning signs.', 'ভালো খিদে আর স্বাভাবিক গোবর। ডায়রিয়া, কাশি বা ফোলা পেট সতর্কসংকেত।'],
                    ['Ask for the vaccination record and how the animal was fed. Very fast weight gain can come from steroids or other growth drugs, which are banned and harmful.', 'টিকার রেকর্ড আর কী খাওয়ানো হয়েছে জিজ্ঞাসা করুন। খুব দ্রুত ওজন বাড়া স্টেরয়েড বা অন্য গ্রোথ ওষুধের কারণে হতে পারে, যা নিষিদ্ধ ও ক্ষতিকর।'],
                    ['Agree whether the price is per head or by live weight, and how the weight will be measured.', 'দাম মাথাপিছু না জীবিত ওজন অনুযায়ী, আর ওজন কীভাবে মাপা হবে তা ঠিক করে নিন।'],
                ]],
            ],
            'faq' => [
                ['How can I tell milk teeth from permanent teeth?', 'Milk teeth are small, narrow and spaced apart. Permanent teeth are larger, wider and sit close together, and they come in pairs from the middle outwards.', 'দুধদাঁত আর স্থায়ী দাঁত কীভাবে আলাদা করব?', 'দুধদাঁত ছোট, সরু ও ফাঁক ফাঁক। স্থায়ী দাঁত বড়, চওড়া ও কাছাকাছি থাকে, আর মাঝখান থেকে বাইরের দিকে জোড়ায় জোড়ায় ওঠে।'],
                ['Is age by teeth exact?', 'No. Breed, feed and health shift the timing by months, so treat the tables as a guide and ask the seller for the birth record if there is one.', 'দাঁত দেখে বয়স কি নিখুঁত?', 'না। জাত, খাবার ও স্বাস্থ্যের কারণে সময় কয়েক মাস এদিক-ওদিক হয়, তাই টেবিলকে নির্দেশনা হিসেবে ধরুন আর থাকলে বিক্রেতার কাছে জন্মের রেকর্ড চান।'],
                ['Should a vet check an expensive animal?', 'Yes. A vet can confirm health, pregnancy and signs of growth drugs before you pay.', 'দামি পশু কি ভেটেরিনারি ডাক্তার দিয়ে দেখানো উচিত?', 'হ্যাঁ। টাকা দেওয়ার আগে ডাক্তার স্বাস্থ্য, গর্ভাবস্থা ও গ্রোথ ওষুধের লক্ষণ নিশ্চিত করতে পারেন।'],
            ],
            'related' => ['poultry-vaccination-schedule', 'how-to-tell-fresh-fish'],
            'tools' => [],
            'links' => ['cat:agro/livestock'],
        ],

        /* ------------------------------------------------------------------ */
        'verify-hajj-umrah-agency' => [
            'section' => 'travels/umrah-package',
            'short' => ['Verify a Hajj or Umrah agency', 'হজ-উমরাহ এজেন্সি যাচাই'],
            'title' => 'How to Verify a Hajj or Umrah Agency in Bangladesh',
            'h1' => ['How to Verify a Hajj or Umrah Agency in Bangladesh', 'বাংলাদেশে হজ বা উমরাহ এজেন্সি কীভাবে যাচাই করবেন'],
            'descr' => 'Check that a Hajj or Umrah agency is licensed by the Ministry of Religious Affairs, compare packages on the same inclusions, and protect your payment with a written agreement.',
            'lead' => ['Ask for the agency\'s Hajj or Umrah licence number and check it on the official Hajj portal of the Ministry of Religious Affairs before paying anything. Then compare packages on the same inclusions, pay through a bank, and get a written agreement that lists the hotel, its distance from the Haram and every service.',
                       'কিছু দেওয়ার আগে এজেন্সির হজ বা উমরাহ লাইসেন্স নম্বর চান এবং ধর্ম বিষয়ক মন্ত্রণালয়ের অফিসিয়াল হজ পোর্টালে যাচাই করুন। তারপর একই সুবিধার ভিত্তিতে প্যাকেজ তুলনা করুন, ব্যাংকের মাধ্যমে টাকা দিন, এবং হোটেল, হারাম থেকে তার দূরত্ব ও প্রতিটি সেবা লেখা লিখিত চুক্তি নিন।'],
            'sections' => [
                ['id' => 'licence', 'h' => ['How do you check that an agency is licensed?', 'এজেন্সি লাইসেন্সপ্রাপ্ত কি না কীভাবে দেখবেন?'], 'kind' => 'steps', 'items' => [
                    ['Ask for the licence number and the agency\'s registered name and address.', 'লাইসেন্স নম্বর এবং এজেন্সির নিবন্ধিত নাম ও ঠিকানা চান।'],
                    ['Look the agency up on the official Hajj portal run by the Ministry of Religious Affairs, and check that the name and licence match.', 'ধর্ম বিষয়ক মন্ত্রণালয়ের অফিসিয়াল হজ পোর্টালে এজেন্সি খুঁজুন এবং নাম ও লাইসেন্স মেলে কি না দেখুন।'],
                    ['Visit the office listed with the licence, not only a meeting point or a phone number.', 'শুধু কোনো সাক্ষাতের জায়গা বা ফোন নম্বর নয়, লাইসেন্সে দেওয়া অফিসে যান।'],
                    ['Ask past pilgrims about the agency, and be careful with sub-agents who collect money on behalf of another agency.', 'আগের হাজিদের কাছে এজেন্সি সম্পর্কে জানুন, আর অন্য এজেন্সির পক্ষে টাকা তোলা সাব-এজেন্টের ব্যাপারে সতর্ক থাকুন।'],
                ]],
                ['id' => 'compare', 'h' => ['How should you compare packages?', 'প্যাকেজ কীভাবে তুলনা করবেন?'], 'kind' => 'table',
                 'cols' => [['Item', 'বিষয়'], ['What to ask', 'কী জিজ্ঞাসা করবেন']],
                 'rows' => [
                    [['Hotel distance', 'হোটেলের দূরত্ব'], ['Walking distance in metres from the Haram in Makkah and from Masjid an-Nabawi in Madinah, and the hotel\'s name', 'মক্কায় হারাম ও মদিনায় মসজিদে নববী থেকে হাঁটার দূরত্ব (মিটারে) এবং হোটেলের নাম']],
                    [['Room sharing', 'রুম শেয়ার'], ['How many people share a room', 'এক রুমে কতজন থাকবেন']],
                    [['Flights', 'ফ্লাইট'], ['Airline, direct or with a stop, and the dates', 'এয়ারলাইন, সরাসরি না ট্রানজিটসহ, এবং তারিখ']],
                    [['Meals and transport', 'খাবার ও যাতায়াত'], ['Which meals are included, and transport between cities and to the holy sites', 'কোন বেলার খাবার আছে, আর শহরগুলোর মধ্যে ও পবিত্র স্থানে যাতায়াত']],
                    [['Guide and ziyarah', 'গাইড ও জিয়ারত'], ['Whether a guide travels with the group and which visits are included', 'দলের সাথে গাইড যাবেন কি না এবং কোন জিয়ারত অন্তর্ভুক্ত']],
                 ]],
                ['id' => 'payment', 'h' => ['How do you protect your payment?', 'কীভাবে টাকা নিরাপদ রাখবেন?'], 'kind' => 'list', 'items' => [
                    ['Pay into the agency\'s bank account, not in cash to an individual, and keep every receipt.', 'কোনো ব্যক্তিকে নগদ নয়, এজেন্সির ব্যাংক অ্যাকাউন্টে টাকা দিন এবং প্রতিটি রসিদ রাখুন।'],
                    ['Get a written agreement with the full price, every inclusion and the refund terms if the trip is cancelled.', 'পূর্ণ দাম, প্রতিটি সুবিধা ও যাত্রা বাতিল হলে টাকা ফেরতের শর্তসহ লিখিত চুক্তি নিন।'],
                    ['For Hajj, make sure your registration is completed through the official system; a package without it cannot travel.', 'হজের জন্য অফিসিয়াল ব্যবস্থায় আপনার নিবন্ধন সম্পন্ন হয়েছে কি না নিশ্চিত করুন; নিবন্ধন ছাড়া প্যাকেজে যাওয়া যায় না।'],
                ]],
            ],
            'faq' => [
                ['Can any travel agency sell an Umrah package?', 'No. Umrah and Hajj must be arranged by agencies licensed for them by the Ministry of Religious Affairs. Check the licence before you pay.', 'যেকোনো ট্রাভেল এজেন্সি কি উমরাহ প্যাকেজ বিক্রি করতে পারে?', 'না। ধর্ম বিষয়ক মন্ত্রণালয় থেকে লাইসেন্সপ্রাপ্ত এজেন্সিকেই হজ ও উমরাহর ব্যবস্থা করতে হয়। টাকা দেওয়ার আগে লাইসেন্স যাচাই করুন।'],
                ['Why do Umrah package prices differ so much?', 'Mostly because of the hotel\'s distance from the Haram, the number of people per room, the season (Ramadan costs more) and the flight. Compare packages only on the same inclusions.', 'উমরাহ প্যাকেজের দামে এত পার্থক্য কেন?', 'মূলত হারাম থেকে হোটেলের দূরত্ব, রুমপ্রতি মানুষের সংখ্যা, মৌসুম (রমজানে দাম বেশি) আর ফ্লাইটের কারণে। একই সুবিধার ভিত্তিতেই প্যাকেজ তুলনা করুন।'],
                ['What if the agency cancels after I pay?', 'Your written agreement and bank receipts are your proof. If the agency does not refund, you can complain to the Ministry of Religious Affairs about a licensed agency.', 'টাকা দেওয়ার পর এজেন্সি বাতিল করলে কী করব?', 'আপনার লিখিত চুক্তি ও ব্যাংক রসিদই প্রমাণ। এজেন্সি টাকা ফেরত না দিলে লাইসেন্সপ্রাপ্ত এজেন্সির বিরুদ্ধে ধর্ম বিষয়ক মন্ত্রণালয়ে অভিযোগ করতে পারেন।'],
            ],
            'related' => ['visa-document-checklist', 'air-ticket-fare-rules'],
            'tools' => [],
            'links' => ['cat:travels/umrah-package', 'cat:travels/hajj-package'],
        ],

        /* ------------------------------------------------------------------ */
        'tv-size-by-viewing-distance' => [
            'section' => 'electronics/tv-video',
            'short' => ['TV size for your room', 'রুমের জন্য TV-র মাপ'],
            'title' => 'What Size TV Should You Buy for Your Viewing Distance?',
            'h1' => ['What Size TV Should You Buy for Your Viewing Distance?', 'বসার দূরত্ব অনুযায়ী কত ইঞ্চির TV কিনবেন?'],
            'descr' => 'Pick a 32, 43, 50, 55 or 65 inch TV by how far you sit, and see why a 4K screen can be bigger than a Full HD one at the same distance.',
            'lead' => ['For a 4K TV, sit about 1 to 1.5 times the screen size away; for a Full HD TV, about 1.5 to 2.5 times. In practice, a 43 inch TV suits a seat about 5–8 ft away, a 55 inch about 7–10 ft and a 65 inch about 8–11 ft.',
                       '4K TV-র ক্ষেত্রে স্ক্রিনের মাপের প্রায় ১ থেকে ১.৫ গুণ দূরে বসুন; Full HD TV-তে প্রায় ১.৫ থেকে ২.৫ গুণ। বাস্তবে ৪৩ ইঞ্চি TV প্রায় ৫–৮ ফুট, ৫৫ ইঞ্চি প্রায় ৭–১০ ফুট আর ৬৫ ইঞ্চি প্রায় ৮–১১ ফুট দূরের আসনের জন্য উপযুক্ত।'],
            'sections' => [
                ['id' => 'size-table', 'h' => ['Which TV size fits which distance?', 'কোন দূরত্বে কোন মাপের TV?'], 'kind' => 'table',
                 'cols' => [['Seat distance (approx.)', 'বসার দূরত্ব (আনুমানিক)'], ['Full HD TV', 'Full HD TV'], ['4K TV', '4K TV']],
                 'rows' => [
                    [['4–5 ft', '৪–৫ ফুট'], ['32 inch', '৩২ ইঞ্চি'], ['43 inch', '৪৩ ইঞ্চি']],
                    [['5–7 ft', '৫–৭ ফুট'], ['40–43 inch', '৪০–৪৩ ইঞ্চি'], ['50–55 inch', '৫০–৫৫ ইঞ্চি']],
                    [['7–9 ft', '৭–৯ ফুট'], ['50 inch', '৫০ ইঞ্চি'], ['55–65 inch', '৫৫–৬৫ ইঞ্চি']],
                    [['9–11 ft', '৯–১১ ফুট'], ['55 inch', '৫৫ ইঞ্চি'], ['65–75 inch', '৬৫–৭৫ ইঞ্চি']],
                 ]],
                ['id' => 'resolution', 'h' => ['Why can a 4K TV be bigger at the same distance?', 'একই দূরত্বে 4K TV কেন বড় নেওয়া যায়?'], 'kind' => 'text', 'items' => [
                    ['A 4K screen has four times the pixels of Full HD. Sit close to a large Full HD screen and you start to see the dots; a 4K screen of the same size still looks sharp. That is why the 4K column above allows a bigger screen for each distance. Below about 40 inches, 4K makes little visible difference.',
                     '4K স্ক্রিনে Full HD-র চার গুণ পিক্সেল থাকে। বড় Full HD স্ক্রিনের কাছে বসলে বিন্দুগুলো চোখে পড়ে; একই মাপের 4K স্ক্রিন তখনও পরিষ্কার দেখায়। তাই ওপরের টেবিলে 4K-তে প্রতি দূরত্বে বড় স্ক্রিন ধরা হয়েছে। প্রায় ৪০ ইঞ্চির নিচে 4K-র পার্থক্য খুব একটা চোখে পড়ে না।'],
                ]],
                ['id' => 'room-checks', 'h' => ['What else in the room decides the size?', 'রুমের আর কী মাপ ঠিক করে?'], 'kind' => 'list', 'items' => [
                    ['Wall or stand width: a 55 inch TV is about 4 ft wide and a 65 inch about 4.75 ft. Measure the wall or cabinet first.', 'দেয়াল বা স্ট্যান্ডের প্রস্থ: ৫৫ ইঞ্চি TV প্রায় ৪ ফুট আর ৬৫ ইঞ্চি প্রায় ৪.৭৫ ফুট চওড়া। আগে দেয়াল বা কেবিনেট মাপুন।'],
                    ['Screen height: the middle of the screen should be close to eye level when seated, so a wall bracket is usually mounted lower than people expect.', 'স্ক্রিনের উচ্চতা: বসা অবস্থায় স্ক্রিনের মাঝখান চোখের উচ্চতার কাছাকাছি থাকা উচিত, তাই ওয়াল ব্র্যাকেট সাধারণত ধারণার চেয়ে নিচে লাগে।'],
                    ['Windows opposite the screen cause glare; a brighter panel or curtains help more than a bigger size.', 'স্ক্রিনের উল্টো দিকে জানালা থাকলে প্রতিফলন হয়; বড় মাপের চেয়ে উজ্জ্বল প্যানেল বা পর্দা বেশি কাজে দেয়।'],
                ]],
                ['id' => 'before-buying', 'h' => ['What should you confirm before buying a TV?', 'TV কেনার আগে কী নিশ্চিত করবেন?'], 'kind' => 'steps', 'items' => [
                    ['Measure from your main seat to the wall in feet and pick the size from the table.', 'মূল আসন থেকে দেয়াল পর্যন্ত ফুটে মাপুন আর টেবিল থেকে মাপ বেছে নিন।'],
                    ['Check whether the price includes the wall bracket and installation.', 'দামে ওয়াল ব্র্যাকেট আর ইনস্টলেশন আছে কি না দেখুন।'],
                    ['Get the panel warranty in writing; the panel is the most expensive part to replace.', 'প্যানেলের ওয়ারেন্টি লিখিত নিন; প্যানেল বদলানোই সবচেয়ে ব্যয়বহুল।'],
                ]],
            ],
            'faq' => [
                ['Is a 55 inch TV too big for a bedroom?', 'Not if you sit about 7 ft or more away and the TV is 4K. Closer than that, a 43 or 50 inch is more comfortable.', 'বেডরুমের জন্য কি ৫৫ ইঞ্চি TV বেশি বড়?', 'প্রায় ৭ ফুট বা বেশি দূরে বসলে আর TV 4K হলে না। এর চেয়ে কাছে হলে ৪৩ বা ৫০ ইঞ্চি বেশি আরামদায়ক।'],
                ['How is TV size measured?', 'Diagonally, from one corner of the screen to the opposite corner, in inches. It does not include the frame.', 'TV-র মাপ কীভাবে মাপা হয়?', 'স্ক্রিনের এক কোণ থেকে উল্টো কোণ পর্যন্ত কোনাকুনি, ইঞ্চিতে। ফ্রেম এর মধ্যে ধরা হয় না।'],
            ],
            'related' => ['ac-tonnage-for-room-size'],
            'tools' => [],
            'links' => ['cat:electronics/tv-video'],
        ],

        /* ------------------------------------------------------------------ */
        'refrigerator-size-for-family' => [
            'section' => 'electronics/home-appliance',
            'short' => ['Fridge size for your family', 'পরিবারের জন্য ফ্রিজের মাপ'],
            'title' => 'What Size Refrigerator Does Your Family Need?',
            'h1' => ['What Size Refrigerator Does Your Family Need?', 'আপনার পরিবারের জন্য কত লিটারের ফ্রিজ লাগবে?'],
            'descr' => 'Choose a refrigerator in litres by family size and shopping habits, and decide between direct-cool (frost) and frost-free (non-frost) and an inverter compressor.',
            'lead' => ['Plan on roughly 50–75 litres per person: about 150–200 litres for 1–2 people, 200–300 litres for 3–4, and 300–400 litres for 5–6. Go bigger if you buy fish and meat in bulk or store food for a week, because the freezer fills first.',
                       'প্রতি জনে মোটামুটি ৫০–৭৫ লিটার ধরুন: ১–২ জনে প্রায় ১৫০–২০০ লিটার, ৩–৪ জনে ২০০–৩০০ লিটার, আর ৫–৬ জনে ৩০০–৪০০ লিটার। একসাথে মাছ-মাংস কিনলে বা সপ্তাহের খাবার রাখলে বড় নিন, কারণ আগে ফ্রিজার ভরে যায়।'],
            'sections' => [
                ['id' => 'size-table', 'h' => ['Which fridge size fits which family?', 'কোন পরিবারে কত লিটার?'], 'kind' => 'table',
                 'cols' => [['People at home', 'বাসার মানুষ'], ['Total capacity (approx.)', 'মোট ধারণক্ষমতা (আনুমানিক)'], ['Usual type', 'সাধারণ ধরন']],
                 'rows' => [
                    [['1–2', '১–২'], ['150–200 L', '১৫০–২০০ লিটার'], ['Single or small double door', 'সিঙ্গেল বা ছোট ডাবল ডোর']],
                    [['3–4', '৩–৪'], ['200–300 L', '২০০–৩০০ লিটার'], ['Double door', 'ডাবল ডোর']],
                    [['5–6', '৫–৬'], ['300–400 L', '৩০০–৪০০ লিটার'], ['Double door, large freezer', 'ডাবল ডোর, বড় ফ্রিজার']],
                    [['7 or more', '৭ বা বেশি'], ['400 L or more, or a separate deep freezer', '৪০০ লিটার বা বেশি, অথবা আলাদা ডিপ ফ্রিজ'], ['Side-by-side or two units', 'সাইড-বাই-সাইড বা দুটি ইউনিট']],
                 ]],
                ['id' => 'frost', 'h' => ['Frost or non-frost: which should you buy?', 'ফ্রস্ট না নন-ফ্রস্ট: কোনটি কিনবেন?'], 'kind' => 'table',
                 'cols' => [['', ''], ['Frost (direct cool)', 'ফ্রস্ট (ডাইরেক্ট কুল)'], ['Non-frost (frost free)', 'নন-ফ্রস্ট (ফ্রস্ট ফ্রি)']],
                 'rows' => [
                    [['Ice in the freezer', 'ফ্রিজারে বরফ'], ['Builds up; defrost by hand', 'জমে; হাতে গলাতে হয়'], ['Does not build up', 'জমে না']],
                    [['Price', 'দাম'], ['Lower', 'কম'], ['Higher', 'বেশি']],
                    [['Electricity use', 'বিদ্যুৎ খরচ'], ['Usually lower', 'সাধারণত কম'], ['Usually a little higher (fan and defrost heater)', 'সাধারণত একটু বেশি (ফ্যান ও ডিফ্রস্ট হিটার)']],
                    [['Best for', 'যাদের জন্য ভালো'], ['Small budget, frequent load-shedding', 'সীমিত বাজেট, ঘন ঘন লোডশেডিং'], ['Families who keep a full freezer', 'যারা ফ্রিজার ভরা রাখেন']],
                 ]],
                ['id' => 'checks', 'h' => ['What else should you check?', 'আর কী দেখবেন?'], 'kind' => 'list', 'items' => [
                    ['Freezer share: if you store a lot of fish and meat, compare the freezer litres, not only the total.', 'ফ্রিজারের ভাগ: বেশি মাছ-মাংস রাখলে শুধু মোট নয়, ফ্রিজারের লিটার মিলিয়ে দেখুন।'],
                    ['An inverter compressor runs more quietly and uses less electricity, and handles voltage swings better.', 'ইনভার্টার কম্প্রেসর কম শব্দে চলে, বিদ্যুৎ কম খরচ করে আর ভোল্টেজের ওঠানামা ভালো সামলায়।'],
                    ['Leave a few inches of space at the back and sides for air; measure the kitchen spot and the door width.', 'পেছনে আর পাশে বাতাসের জন্য কয়েক ইঞ্চি জায়গা রাখুন; রান্নাঘরের জায়গা আর দরজার প্রস্থ মেপে নিন।'],
                    ['Get the compressor warranty in writing, separately from the general warranty.', 'সাধারণ ওয়ারেন্টি থেকে আলাদা করে কম্প্রেসর ওয়ারেন্টি লিখিত নিন।'],
                ]],
            ],
            'faq' => [
                ['Is a 250 litre fridge enough for 4 people?', 'Usually yes if you shop every few days. If you buy in bulk for a week or more, choose 300 litres or more.', '৪ জনের জন্য কি ২৫০ লিটার ফ্রিজ যথেষ্ট?', 'কয়েক দিন পরপর বাজার করলে সাধারণত হ্যাঁ। এক সপ্তাহ বা বেশির বাজার একসাথে করলে ৩০০ লিটার বা বেশি নিন।'],
                ['Do I need a voltage stabilizer?', 'An inverter fridge usually works across a wide voltage range. For a non-inverter fridge in an area with frequent voltage drops, a stabilizer protects the compressor.', 'ভোল্টেজ স্ট্যাবিলাইজার কি লাগবে?', 'ইনভার্টার ফ্রিজ সাধারণত বড় ভোল্টেজ সীমায় চলে। ঘন ঘন ভোল্টেজ কমে এমন এলাকায় নন-ইনভার্টার ফ্রিজে স্ট্যাবিলাইজার কম্প্রেসর রক্ষা করে।'],
            ],
            'related' => ['ac-tonnage-for-room-size'],
            'tools' => [],
            'links' => ['cat:electronics/home-appliance'],
        ],

        /* ------------------------------------------------------------------ */
        'solid-wood-vs-board-furniture' => [
            'section' => 'household/furniture',
            'short' => ['Solid wood or board furniture', 'কাঠ না বোর্ডের ফার্নিচার'],
            'title' => 'Solid Wood vs Board Furniture: Which Should You Buy?',
            'h1' => ['Solid Wood vs Board Furniture: Which Should You Buy?', 'কাঠ না বোর্ডের ফার্নিচার: কোনটি কিনবেন?'],
            'descr' => 'Compare segun, mahogany and gamari wood with particle board, MDF and plywood on price, strength, damp and termites, and learn how to tell them apart in a shop.',
            'lead' => ['Solid wood (segun/teak, mahogany, gamari) costs more but lasts for decades and can be repaired and repolished. Board furniture (particle board, MDF, plywood with laminate) is cheaper and lighter but swells with damp and is hard to repair. For a bed or dining table you will keep, choose solid wood; for a rented flat or a short-term need, board is reasonable.',
                       'কাঠের ফার্নিচার (সেগুন, মেহগনি, গামারি) দামি হলেও কয়েক দশক টেকে, মেরামত আর নতুন পালিশ করা যায়। বোর্ডের ফার্নিচার (পার্টিকেল বোর্ড, MDF, ল্যামিনেটসহ প্লাইউড) সস্তা আর হালকা, কিন্তু স্যাঁতসেঁতে হলে ফুলে যায় আর মেরামত কঠিন। দীর্ঘদিন রাখবেন এমন খাট বা ডাইনিং টেবিলে কাঠ নিন; ভাড়া বাসা বা অল্প সময়ের প্রয়োজনে বোর্ড চলে।'],
            'sections' => [
                ['id' => 'compare', 'h' => ['How do the materials compare?', 'উপকরণগুলোর তুলনা কেমন?'], 'kind' => 'table',
                 'cols' => [['Material', 'উপকরণ'], ['Strength and life', 'মজবুতি ও আয়ু'], ['Damp and termites', 'স্যাঁতসেঁতে ও উইপোকা'], ['Price', 'দাম']],
                 'rows' => [
                    [['Segun (teak)', 'সেগুন'], ['Very strong, decades', 'খুব মজবুত, কয়েক দশক'], ['Resists both well', 'দুটোই ভালো প্রতিরোধ করে'], ['Highest', 'সবচেয়ে বেশি']],
                    [['Mahogany, gamari', 'মেহগনি, গামারি'], ['Strong, long life', 'মজবুত, দীর্ঘ আয়ু'], ['Good if seasoned and treated', 'শুকানো ও ট্রিটমেন্ট করা হলে ভালো'], ['High', 'বেশি']],
                    [['Plywood', 'প্লাইউড'], ['Good, holds screws', 'ভালো, স্ক্রু ধরে রাখে'], ['Fair; marine grade is better', 'মাঝারি; মেরিন গ্রেড ভালো'], ['Medium', 'মাঝারি']],
                    [['MDF', 'MDF'], ['Fair, smooth for paint', 'মাঝারি, রঙের জন্য মসৃণ'], ['Swells with water', 'পানিতে ফুলে যায়'], ['Low–medium', 'কম–মাঝারি']],
                    [['Particle board', 'পার্টিকেল বোর্ড'], ['Weakest, screws loosen', 'সবচেয়ে দুর্বল, স্ক্রু ঢিলা হয়'], ['Swells and crumbles with damp', 'স্যাঁতসেঁতে হলে ফুলে ভেঙে যায়'], ['Lowest', 'সবচেয়ে কম']],
                 ]],
                ['id' => 'tell-apart', 'h' => ['How can you tell solid wood from board in a shop?', 'দোকানে কাঠ আর বোর্ড কীভাবে চিনবেন?'], 'kind' => 'list', 'items' => [
                    ['Look at an unfinished edge or the back panel: solid wood shows grain running through; board shows compressed chips or layers under a thin sheet.', 'রং না করা কিনারা বা পেছনের প্যানেল দেখুন: কাঠে আঁশ ভেতর পর্যন্ত চলে যায়; বোর্ডে পাতলা শিটের নিচে চাপা গুঁড়া বা স্তর দেখা যায়।'],
                    ['Lift one side: solid wood of the same size is noticeably heavier.', 'এক পাশ তুলে দেখুন: একই মাপের কাঠের ফার্নিচার স্পষ্টভাবে বেশি ভারী।'],
                    ['A repeating identical grain pattern on every panel usually means a printed laminate, not real wood.', 'প্রতিটি প্যানেলে হুবহু একই নকশার আঁশ মানে সাধারণত ছাপানো ল্যামিনেট, আসল কাঠ নয়।'],
                    ['Ask the seller to write the wood type in the bill; "wood finish" or "wooden look" is not wood.', 'বিক্রেতাকে বিলে কাঠের নাম লিখে দিতে বলুন; "উড ফিনিশ" বা "কাঠের মতো" মানে কাঠ নয়।'],
                ]],
                ['id' => 'before-buying', 'h' => ['What should you check before buying?', 'কেনার আগে কী দেখবেন?'], 'kind' => 'steps', 'items' => [
                    ['Ask whether the wood is seasoned (dried) and treated against termites; unseasoned wood cracks and warps.', 'কাঠ শুকানো (সিজনড) আর উইপোকা প্রতিরোধী ট্রিটমেন্ট করা কি না জিজ্ঞাসা করুন; কাঁচা কাঠ ফেটে বেঁকে যায়।'],
                    ['Check the joints: dowels or mortise-and-tenon joints last longer than staples and glue.', 'জোড়া দেখুন: ডোয়েল বা খাঁজ-জোড়া স্ট্যাপল আর আঠার চেয়ে বেশি টেকে।'],
                    ['Measure the room, the doors and the stairs before ordering a large piece.', 'বড় ফার্নিচার অর্ডারের আগে রুম, দরজা আর সিঁড়ি মাপুন।'],
                ]],
            ],
            'faq' => [
                ['Is board furniture bad?', 'Not for light use in a dry room. It is a poor choice for kitchens, bathrooms, ground floors that get damp, or anything that carries heavy weight.', 'বোর্ডের ফার্নিচার কি খারাপ?', 'শুকনো রুমে হালকা ব্যবহারে না। রান্নাঘর, বাথরুম, স্যাঁতসেঁতে নিচতলা বা ভারী জিনিস রাখার জন্য এটি ভালো পছন্দ নয়।'],
                ['Which wood is best for a bed in Bangladesh?', 'Segun is the most durable. Mahogany and gamari cost less and last well if the wood is seasoned and treated.', 'বাংলাদেশে খাটের জন্য কোন কাঠ ভালো?', 'সেগুন সবচেয়ে টেকসই। কাঠ শুকানো ও ট্রিটমেন্ট করা হলে মেহগনি আর গামারি কম দামে ভালো টেকে।'],
            ],
            'related' => ['how-to-choose-a-mattress'],
            'tools' => [],
            'links' => ['cat:household/furniture', 'cat:household/office-furniture'],
        ],

        /* ------------------------------------------------------------------ */
        'how-to-choose-a-mattress' => [
            'section' => 'household/bedding',
            'short' => ['Choosing a mattress', 'ম্যাট্রেস বাছাই'],
            'title' => 'How to Choose a Mattress: Size, Material and Firmness',
            'h1' => ['How to Choose a Mattress: Size, Material and Firmness', 'ম্যাট্রেস কীভাবে বাছবেন: মাপ, উপকরণ আর শক্ত-নরম'],
            'descr' => 'Match the mattress to your bed size, pick coir, foam or spring for Bangladesh\'s heat, and choose the firmness for how you sleep.',
            'lead' => ['Measure the inside of the bed frame first, then choose the material and firmness. Coir (narikel chobra) and firm foam suit people who sleep on their back or have back pain; softer foam or a spring mattress suits side sleepers. In hot, humid weather, coir and spring mattresses stay cooler than thick memory foam.',
                       'আগে খাটের ভেতরের মাপ নিন, তারপর উপকরণ আর শক্ত-নরম বাছুন। নারিকেলের ছোবড়া আর শক্ত ফোম চিত হয়ে ঘুমানো বা পিঠে ব্যথা আছে এমনদের জন্য ভালো; কাত হয়ে ঘুমালে নরম ফোম বা স্প্রিং ম্যাট্রেস ভালো। গরম ও আর্দ্র আবহাওয়ায় মোটা মেমরি ফোমের চেয়ে ছোবড়া আর স্প্রিং ম্যাট্রেস ঠান্ডা থাকে।'],
            'sections' => [
                ['id' => 'sizes', 'h' => ['What are the common mattress sizes?', 'ম্যাট্রেসের সাধারণ মাপ কী কী?'], 'kind' => 'table',
                 'cols' => [['Name', 'নাম'], ['Usual size (approx.)', 'সাধারণ মাপ (আনুমানিক)'], ['For', 'কার জন্য']],
                 'rows' => [
                    [['Single', 'সিঙ্গেল'], ['3 × 6.5 ft', '৩ × ৬.৫ ফুট'], ['One person, children', 'একজন, শিশু']],
                    [['Semi-double', 'সেমি-ডাবল'], ['4 × 6.5 ft', '৪ × ৬.৫ ফুট'], ['One adult with room to spare', 'একজন প্রাপ্তবয়স্ক, বাড়তি জায়গাসহ']],
                    [['Double / queen', 'ডাবল / কুইন'], ['5 × 7 ft', '৫ × ৭ ফুট'], ['Two adults', 'দুজন প্রাপ্তবয়স্ক']],
                    [['King', 'কিং'], ['6 × 7 ft', '৬ × ৭ ফুট'], ['Two adults and a child', 'দুজন প্রাপ্তবয়স্ক ও একটি শিশু']],
                 ]],
                ['id' => 'materials', 'h' => ['Which mattress material should you choose?', 'কোন উপকরণের ম্যাট্রেস নেবেন?'], 'kind' => 'table',
                 'cols' => [['Material', 'উপকরণ'], ['Feel', 'অনুভূতি'], ['In heat', 'গরমে'], ['Watch for', 'খেয়াল রাখুন']],
                 'rows' => [
                    [['Coir (rubberised)', 'ছোবড়া (রাবারাইজড)'], ['Firm', 'শক্ত'], ['Cool, breathes well', 'ঠান্ডা, বাতাস চলে'], ['Can sag if low density', 'কম ঘনত্বের হলে বসে যেতে পারে']],
                    [['Foam', 'ফোম'], ['Firm to soft (by density)', 'শক্ত থেকে নরম (ঘনত্ব অনুযায়ী)'], ['Warmer', 'বেশি গরম'], ['Low density foam dips in a year or two', 'কম ঘনত্বের ফোম এক-দুই বছরে দেবে যায়']],
                    [['Memory foam', 'মেমরি ফোম'], ['Soft, shapes to the body', 'নরম, শরীরের আকার নেয়'], ['Warmest', 'সবচেয়ে গরম'], ['Choose a cooling top layer', 'ঠান্ডা রাখার ওপরের স্তর নিন']],
                    [['Spring', 'স্প্রিং'], ['Medium, bouncy', 'মাঝারি, স্প্রিংয়ের মতো'], ['Cool', 'ঠান্ডা'], ['Pocket springs move less when a partner turns', 'পকেট স্প্রিংয়ে সঙ্গী নড়লে কম দোলে']],
                 ]],
                ['id' => 'firmness', 'h' => ['How firm should your mattress be?', 'ম্যাট্রেস কতটা শক্ত হওয়া উচিত?'], 'kind' => 'list', 'items' => [
                    ['Back sleepers and people with lower back pain: medium-firm to firm, so the hips do not sink.', 'চিত হয়ে ঘুমালে আর কোমরে ব্যথা থাকলে: মাঝারি-শক্ত থেকে শক্ত, যাতে কোমর ডুবে না যায়।'],
                    ['Side sleepers: medium, so the shoulder and hip can sink a little and the spine stays straight.', 'কাত হয়ে ঘুমালে: মাঝারি, যাতে কাঁধ আর কোমর একটু ডোবে আর মেরুদণ্ড সোজা থাকে।'],
                    ['Heavier people: higher-density foam or coir, which keeps its shape longer.', 'বেশি ওজনের মানুষ: বেশি ঘনত্বের ফোম বা ছোবড়া, যা বেশিদিন আকার ধরে রাখে।'],
                ]],
                ['id' => 'before-buying', 'h' => ['What should you check before buying?', 'কেনার আগে কী দেখবেন?'], 'kind' => 'steps', 'items' => [
                    ['Measure the inside of the bed frame in inches; a mattress that is too big will bend at the edges.', 'খাটের ভেতরের মাপ ইঞ্চিতে নিন; বড় ম্যাট্রেস কিনারায় বেঁকে যায়।'],
                    ['Ask for the foam density or the coir thickness, and the warranty against sagging.', 'ফোমের ঘনত্ব বা ছোবড়ার পুরুত্ব, আর দেবে যাওয়ার বিরুদ্ধে ওয়ারেন্টি জিজ্ঞাসা করুন।'],
                    ['Lie on it in your usual sleeping position for a few minutes before you pay.', 'টাকা দেওয়ার আগে কয়েক মিনিট আপনার স্বাভাবিক ঘুমের ভঙ্গিতে শুয়ে দেখুন।'],
                ]],
            ],
            'faq' => [
                ['How thick should a mattress be?', 'About 5–6 inches is common for foam and coir; 8 inches or more for spring and memory foam. Thicker is not always firmer.', 'ম্যাট্রেস কত ইঞ্চি পুরু হওয়া উচিত?', 'ফোম আর ছোবড়ায় প্রায় ৫–৬ ইঞ্চি সাধারণ; স্প্রিং আর মেমরি ফোমে ৮ ইঞ্চি বা বেশি। বেশি পুরু মানেই বেশি শক্ত নয়।'],
                ['How long does a mattress last?', 'A good one lasts about 7–10 years. Replace it when it dips in the middle or you wake up stiff.', 'ম্যাট্রেস কতদিন টেকে?', 'ভালো ম্যাট্রেস প্রায় ৭–১০ বছর টেকে। মাঝখানে দেবে গেলে বা ঘুম থেকে উঠে শরীর শক্ত লাগলে বদলান।'],
            ],
            'related' => ['solid-wood-vs-board-furniture'],
            'tools' => [],
            'links' => ['cat:household/bedding', 'cat:household/furniture'],
        ],

        /* ------------------------------------------------------------------ */
        'motorcycle-helmet-size-and-safety' => [
            'section' => 'car-bike/bike-accessories',
            'short' => ['Helmet size and safety', 'হেলমেটের মাপ ও নিরাপত্তা'],
            'title' => 'How to Choose a Motorcycle Helmet: Size and Safety Marks',
            'h1' => ['How to Choose a Motorcycle Helmet: Size and Safety Marks', 'মোটরসাইকেলের হেলমেট কীভাবে বাছবেন: মাপ ও নিরাপত্তা চিহ্ন'],
            'descr' => 'Measure your head for the right helmet size, choose full face, modular or open face, and check for a recognised safety certification before you buy.',
            'lead' => ['Measure around your head just above the eyebrows and ears, then pick the size from the maker\'s chart. A helmet that fits stays put when you shake your head and presses evenly without a sore spot. Buy one with a recognised safety certification such as ECE 22.06, DOT or ISI, and replace any helmet that has taken a hard hit.',
                       'ভ্রু আর কানের ঠিক ওপর দিয়ে মাথার চারপাশ মাপুন, তারপর নির্মাতার চার্ট থেকে মাপ বাছুন। ঠিক মাপের হেলমেট মাথা নাড়ালে নড়ে না আর কোথাও ব্যথা না দিয়ে সমানভাবে চাপ দেয়। ECE 22.06, DOT বা ISI-র মতো স্বীকৃত নিরাপত্তা সনদের হেলমেট কিনুন, আর জোরে আঘাত লাগা হেলমেট বদলে ফেলুন।'],
            'sections' => [
                ['id' => 'size-table', 'h' => ['Which helmet size fits your head?', 'আপনার মাথায় কোন মাপের হেলমেট?'], 'kind' => 'table',
                 'cols' => [['Head circumference', 'মাথার পরিধি'], ['Usual size', 'সাধারণ মাপ']],
                 'rows' => [
                    [['55–56 cm', '৫৫–৫৬ সেমি'], ['S', 'S']],
                    [['57–58 cm', '৫৭–৫৮ সেমি'], ['M', 'M']],
                    [['59–60 cm', '৫৯–৬০ সেমি'], ['L', 'L']],
                    [['61–62 cm', '৬১–৬২ সেমি'], ['XL', 'XL']],
                 ]],
                ['id' => 'types', 'h' => ['Full face, modular or open face?', 'ফুল ফেস, মডুলার না ওপেন ফেস?'], 'kind' => 'table',
                 'cols' => [['Type', 'ধরন'], ['Protection', 'সুরক্ষা'], ['Comfort in heat', 'গরমে আরাম']],
                 'rows' => [
                    [['Full face', 'ফুল ফেস'], ['Highest: covers chin and jaw', 'সবচেয়ে বেশি: থুতনি ও চোয়াল ঢাকে'], ['Warmest', 'সবচেয়ে গরম']],
                    [['Modular (flip-up)', 'মডুলার (ফ্লিপ-আপ)'], ['High when the chin bar is locked', 'থুতনির অংশ লক করা থাকলে বেশি'], ['Middle', 'মাঝারি']],
                    [['Open face', 'ওপেন ফেস'], ['Less: chin and face open', 'কম: থুতনি আর মুখ খোলা'], ['Coolest', 'সবচেয়ে ঠান্ডা']],
                 ]],
                ['id' => 'fit-check', 'h' => ['How do you check the fit?', 'মাপ ঠিক কি না কীভাবে বুঝবেন?'], 'kind' => 'steps', 'items' => [
                    ['Put it on and fasten the strap so only two fingers fit under the chin.', 'পরে স্ট্র্যাপ এমনভাবে বাঁধুন যাতে থুতনির নিচে শুধু দুই আঙুল ঢোকে।'],
                    ['Shake your head side to side: the helmet should move your skin with it, not slide.', 'মাথা দুই পাশে নাড়ান: হেলমেট পিছলাবে না, ত্বকসহ নড়বে।'],
                    ['Wear it for a few minutes: a pressure spot on the forehead means the shape or size is wrong.', 'কয়েক মিনিট পরে থাকুন: কপালে চাপ লাগলে আকার বা মাপ ভুল।'],
                ]],
                ['id' => 'safety', 'h' => ['How do you spot a fake or unsafe helmet?', 'নকল বা অনিরাপদ হেলমেট কীভাবে চিনবেন?'], 'kind' => 'list', 'items' => [
                    ['Look for a certification label sewn or printed inside, not only a sticker on the back.', 'শুধু পেছনের স্টিকার নয়, ভেতরে সেলাই বা ছাপা সনদের লেবেল খুঁজুন।'],
                    ['Press the inner foam: a safety helmet has a thick, hard foam liner (EPS), not just soft padding.', 'ভেতরের ফোম চাপ দিন: নিরাপদ হেলমেটে শুধু নরম প্যাড নয়, পুরু শক্ত ফোম স্তর (EPS) থাকে।'],
                    ['A very light helmet at a very low price is often a "cap" helmet that will not protect in a crash.', 'খুব হালকা আর খুব কম দামের হেলমেট প্রায়ই "ক্যাপ" হেলমেট, দুর্ঘটনায় রক্ষা করে না।'],
                ]],
            ],
            'faq' => [
                ['Is a helmet required for the pillion rider in Bangladesh?', 'Yes. The law requires both the rider and the passenger to wear a helmet.', 'বাংলাদেশে কি পেছনের আরোহীরও হেলমেট লাগে?', 'হ্যাঁ। আইন অনুযায়ী চালক আর আরোহী দুজনেরই হেলমেট পরা বাধ্যতামূলক।'],
                ['When should I replace my helmet?', 'After any crash or hard drop, even with no visible damage, and roughly every five years because the foam liner ages.', 'হেলমেট কখন বদলাব?', 'যেকোনো দুর্ঘটনা বা জোরে পড়ে যাওয়ার পর, দাগ না দেখা গেলেও; আর ফোম স্তর পুরোনো হয় বলে মোটামুটি পাঁচ বছর পরপর।'],
            ],
            'related' => ['used-vehicle-papers-bangladesh'],
            'tools' => [],
            'links' => ['cat:car-bike/bike-accessories', 'cat:car-bike/accessories'],
        ],
    ], guide_pages_outer2());
}
