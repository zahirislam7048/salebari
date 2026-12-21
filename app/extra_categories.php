<?php
/* Categories added after the first release (Travels, Jobs). One definition, used both by the
   installer for new sites and by a one-time update for sites that are already live. */

/** key => [parent key or null, English name, Bangla name, icon, optional URL name] — parents are listed before their children. */
function extra_category_definitions(): array
{
    return [
        'travels'            => [null,      'Travels',                    'ভ্রমণ',                       '✈️'],
        'airTicket'          => ['travels', 'Air Ticket',                 'এয়ার টিকেট',                  '✈️'],
        'busTicket'          => ['travels', 'Bus Ticket',                 'বাস টিকেট',                   '🚌'],
        'tourPackage'        => ['travels', 'Tour Package',               'ট্যুর প্যাকেজ',               '🧳'],
        'umrahPackage'       => ['travels', 'Umrah Package',              'ওমরাহ প্যাকেজ',               '🕋'],
        'hajjPackage'        => ['travels', 'Hajj Package',               'হজ্জ প্যাকেজ',                '🕌'],
        'hotelBooking'       => ['travels', 'Hotel Booking',              'হোটেল বুকিং',                 '🏨'],
        'visaProcessing'     => ['travels', 'Visa Processing',            'ভিসা প্রসেসিং',               '🛂'],
        'doctorAppointment'  => ['travels', 'Doctor Appointment',         'ডাক্তার অ্যাপয়েন্টমেন্ট',     '🩺'],
        'indianDoctorAppointment' => ['doctorAppointment', 'Indian Doctor Appointment', 'ভারতীয় ডাক্তার অ্যাপয়েন্টমেন্ট', '🩺'],
        'trainTicket'        => ['travels', 'Train Ticket',               'ট্রেন টিকেট',                 '🚆'],
        'saintMartinShipTicket' => ['travels', 'Saint Martin Ship Ticket', 'সেন্ট মার্টিন শিপ টিকেট',    '🚢'],
        'jobs'               => [null,      'Jobs',                       'চাকরি',                        '💼'],

        // Household
        'household'          => [null,      'Household',                  'গৃহস্থালি',                    '🏠'],
        'furniture' => ['household', 'Furniture', 'ফার্নিচার', '🛋️'],
        'furnitureBed' => ['furniture', 'Bed', 'খাট', '🛏️'],
        'furnitureBedsideTable' => ['furniture', 'Bedside Table', 'বেডসাইড টেবিল', '🛏️'],
        'furnitureAirBed' => ['furniture', 'Air Bed', 'এয়ার বেড', '🛏️'],
        'furnitureDiningTable' => ['furniture', 'Dining Table', 'ডাইনিং টেবিল', '🍽️'],
        'furnitureDiningChair' => ['furniture', 'Dining Chair', 'ডাইনিং চেয়ার', '🪑'],
        'furnitureSofaSet' => ['furniture', 'Sofa Set', 'সোফা সেট', '🛋️'],
        'furnitureCenterTable' => ['furniture', 'Center Table', 'সেন্টার টেবিল', '🪑'],
        'furnitureDivan' => ['furniture', 'Divan', 'দিওয়ান', '🛋️'],
        'furnitureDressingTable' => ['furniture', 'Dressing Table', 'ড্রেসিং টেবিল', '🪞'],
        'furnitureShowcase' => ['furniture', 'Showcase', 'শোকেস', '🗄️'],
        'furnitureShelf' => ['furniture', 'Shelf', 'শেলফ', '📚'],
        'furnitureWardrobe' => ['furniture', 'Wardrobe', 'ওয়ারড্রব', '🚪'],
        'furnitureAlmirah' => ['furniture', 'Almirah', 'আলমারি', '🗄️'],
        'furnitureTrolley' => ['furniture', 'Trolley', 'ট্রলি', '🛒'],
        'furnitureStool' => ['furniture', 'Stool', 'টুল', '🪑'],
        'furnitureFurnitureSet' => ['furniture', 'Furniture Set', 'ফার্নিচার সেট', '🛋️', 'furniture-set'],
        'furnitureKitchenFurniture' => ['furniture', 'Kitchen Furniture', 'কিচেন ফার্নিচার', '🍳'],
        'furnitureShoeRack' => ['furniture', 'Shoe Rack', 'জুতার র‍্যাক', '👟'],
        'officeFurniture' => ['household', 'Office Furniture', 'অফিস ফার্নিচার', '🏢'],
        'officeFurnitureOfficeTable' => ['officeFurniture', 'Office Table', 'অফিস টেবিল', '🪑', 'office-table'],
        'officeFurnitureChair' => ['officeFurniture', 'Chair', 'চেয়ার', '💺'],
        'officeFurnitureDisplayRack' => ['officeFurniture', 'Display Rack', 'ডিসপ্লে র‍্যাক', '🗄️'],
        'bedding' => ['household', 'Bedding', 'বিছানাপত্র', '🛏️'],
        'beddingBedSheet' => ['bedding', 'Bed Sheet', 'বেডশিট', '🛏️'],
        'beddingMosquitoNet' => ['bedding', 'Mosquito Net', 'মশারি', '🦟'],
        'beddingMattress' => ['bedding', 'Mattress', 'ম্যাট্রেস', '🛏️'],
        'beddingPillow' => ['bedding', 'Pillow', 'বালিশ', '🛌'],
        'beddingCushion' => ['bedding', 'Cushion', 'কুশন', '🛋️'],
        'beddingSofaFoam' => ['bedding', 'Sofa Foam', 'সোফা ফোম', '🛋️'],
        'beddingBlanket' => ['bedding', 'Blanket', 'কম্বল', '🧣'],
        'decoration' => ['household', 'Decoration', 'ডেকোরেশন', '🖼️'],
        'decorationCurtain' => ['decoration', 'Curtain', 'পর্দা', '🪟'],
        'decorationFloorMat' => ['decoration', 'Floor Mat', 'ফ্লোর ম্যাট', '🟫'],
        'decorationInteriorDesign' => ['decoration', 'Interior Design', 'ইন্টেরিয়র ডিজাইন', '🏠'],
        'decorationShowpiece' => ['decoration', 'Showpiece', 'শোপিস', '🏺'],
        'decorationMirror' => ['decoration', 'Mirror', 'আয়না', '🪞'],
        'decorationDoor' => ['decoration', 'Door', 'দরজা', '🚪'],
        'decorationTiles' => ['decoration', 'Tiles', 'টাইলস', '🧱'],
        'decorationDecorAccessories' => ['decoration', 'Decor Accessories', 'ডেকর অ্যাক্সেসরিজ', '🏮'],
        'decorationOrganizer' => ['decoration', 'Organizer', 'অর্গানাইজার', '🗃️'],
        'furnitureAccessories' => ['household', 'Furniture Accessories', 'ফার্নিচার অ্যাক্সেসরিজ', '🔩'],
        'householdCleaner' => ['household', 'Household Cleaner', 'গৃহস্থালি ক্লিনার', '🧹'],
        'householdCleanerMop' => ['householdCleaner', 'Mop', 'মোপ', '🧹'],
        'householdCleanerHosePipe' => ['householdCleaner', 'Hose Pipe', 'হোস পাইপ', '🚿'],
        'householdCleanerFloorCleaner' => ['householdCleaner', 'Floor Cleaner', 'ফ্লোর ক্লিনার', '🧴'],
        'householdCleanerGlassCleaner' => ['householdCleaner', 'Glass Cleaner', 'গ্লাস ক্লিনার', '🧴'],
        'householdCleanerAirFreshener' => ['householdCleaner', 'Air Freshener', 'এয়ার ফ্রেশনার', '🌸'],
        'householdCleanerBasket' => ['householdCleaner', 'Basket', 'ঝুড়ি', '🧺'],
        'pestControl' => ['household', 'Pest Control', 'পেস্ট কন্ট্রোল', '🪲'],
        'pestControlMosquitoKiller' => ['pestControl', 'Mosquito Killer', 'মশা মারার পণ্য', '🦟'],
        'pestControlPestControlService' => ['pestControl', 'Pest Control Service', 'পেস্ট কন্ট্রোল সার্ভিস', '🛠️', 'pest-control-service'],
        'kitchenware' => ['household', 'Kitchenware', 'কিচেনওয়্যার', '🍳'],
        'kitchenwareCrockeries' => ['kitchenware', 'Crockeries', 'ক্রোকারিজ', '🍽️'],
        'kitchenwareVegetableCutter' => ['kitchenware', 'Vegetable Cutter', 'সবজি কাটার যন্ত্র', '🥕'],
        'kitchenwareFryPan' => ['kitchenware', 'Fry Pan', 'ফ্রাই প্যান', '🍳'],
        'kitchenwareKorai' => ['kitchenware', 'Korai', 'কড়াই', '🍲'],
        'kitchenwarePressureCooker' => ['kitchenware', 'Pressure Cooker', 'প্রেসার কুকার', '🍲'],
        'kitchenwareCupMug' => ['kitchenware', 'Cup & Mug', 'কাপ ও মগ', '☕'],
        'kitchenwareWaterBottle' => ['kitchenware', 'Water Bottle', 'পানির বোতল', '🍶'],
        'kitchenwareKitchenKnife' => ['kitchenware', 'Kitchen Knife', 'কিচেন নাইফ', '🔪'],
        'stationeryCraft' => ['household', 'Stationery & Craft', 'স্টেশনারি ও ক্রাফট', '✏️'],
        'stationeryCraftPaperNotebook' => ['stationeryCraft', 'Paper Notebook', 'পেপার নোটবুক', '📓'],
        'stationeryCraftWrappingPaper' => ['stationeryCraft', 'Wrapping Paper', 'র‍্যাপিং পেপার', '🎁'],
        'stationeryCraftStapler' => ['stationeryCraft', 'Stapler', 'স্ট্যাপলার', '📎'],
        'stationeryCraftScotchTape' => ['stationeryCraft', 'Scotch Tape', 'স্কচ টেপ', '📼'],
        'stationeryCraftPen' => ['stationeryCraft', 'Pen', 'কলম', '🖊️'],
        'stationeryCraftMeasuringTape' => ['stationeryCraft', 'Measuring Tape', 'মাপার ফিতা', '📏'],
        'bathroomAccessories' => ['household', 'Bathroom Accessories', 'বাথরুম অ্যাক্সেসরিজ', '🚿'],
        'bathroomAccessoriesToiletSeat' => ['bathroomAccessories', 'Toilet Seat', 'টয়লেট সিট', '🚽'],

        // Electronics
        'electronics'        => [null,      'Electronics',                'ইলেকট্রনিক্স',                 '🔌'],
        'coolingHeating' => ['electronics', 'Cooling & Heating', 'কুলিং ও হিটিং', '❄️'],
        'coolingHeatingAirConditioner' => ['coolingHeating', 'Air Conditioner', 'এয়ার কন্ডিশনার', '❄️'],
        'coolingHeatingAcTonCalculator' => ['coolingHeating', 'AC Ton Calculator', 'এসি টন ক্যালকুলেটর', '🧮'],
        'coolingHeatingAcBillCalculator' => ['coolingHeating', 'AC Bill Calculator', 'এসি বিল ক্যালকুলেটর', '🧾'],
        'coolingHeatingAcAccessories' => ['coolingHeating', 'AC Accessories', 'এসি অ্যাক্সেসরিজ', '🔧'],
        'coolingHeatingAirCurtain' => ['coolingHeating', 'Air Curtain', 'এয়ার কার্টেন', '🌬️'],
        'coolingHeatingAirCooler' => ['coolingHeating', 'Air Cooler', 'এয়ার কুলার', '🧊'],
        'coolingHeatingRoomHeater' => ['coolingHeating', 'Room Heater', 'রুম হিটার', '🔥'],
        'coolingHeatingFan' => ['coolingHeating', 'Fan', 'ফ্যান', '🌀'],
        'coolingHeatingAirPurifier' => ['coolingHeating', 'Air Purifier', 'এয়ার পিউরিফায়ার', '🍃'],
        'coolingHeatingHumidifier' => ['coolingHeating', 'Humidifier', 'হিউমিডিফায়ার', '💧'],
        'coolingHeatingDehumidifier' => ['coolingHeating', 'Dehumidifier', 'ডিহিউমিডিফায়ার', '🏜️'],
        'coolingHeatingWaterHeaterGeyser' => ['coolingHeating', 'Water Heater & Geyser', 'ওয়াটার হিটার ও গিজার', '🚿'],
        'tvVideo' => ['electronics', 'TV & Video', 'টিভি ও ভিডিও', '📺'],
        'tvVideoTelevision' => ['tvVideo', 'Television', 'টেলিভিশন', '📺'],
        'tvVideoTvSizeCalculator' => ['tvVideo', 'TV Size Calculator', 'টিভি সাইজ ক্যালকুলেটর', '📐'],
        'tvVideoAndroidTvBox' => ['tvVideo', 'Android TV Box', 'অ্যান্ড্রয়েড টিভি বক্স', '📦'],
        'tvVideoAirMouse' => ['tvVideo', 'Air Mouse', 'এয়ার মাউস', '🖱️'],
        'tvVideoWirelessDisplayAdapter' => ['tvVideo', 'Wireless Display Adapter', 'ওয়্যারলেস ডিসপ্লে অ্যাডাপ্টার', '📡'],
        'tvVideo3dGlass' => ['tvVideo', '3D Glass', 'থ্রিডি গ্লাস', '🕶️'],
        'tvVideoSatelliteDish' => ['tvVideo', 'Satellite Dish', 'স্যাটেলাইট ডিশ', '🛰️'],
        'tvVideoTvAccessories' => ['tvVideo', 'TV Accessories', 'টিভি অ্যাক্সেসরিজ', '🔌'],
        'tvVideoTvRemote' => ['tvVideo', 'TV Remote', 'টিভি রিমোট', '🎛️'],
        'tvVideoTvBracket' => ['tvVideo', 'TV Bracket', 'টিভি ব্র্যাকেট', '🔩'],
        'tvVideoGameConsole' => ['tvVideo', 'Game Console', 'গেম কনসোল', '🎮'],
        'tvVideoGameController' => ['tvVideo', 'Game Controller', 'গেম কন্ট্রোলার', '🕹️'],
        'tvVideoGameAccessories' => ['tvVideo', 'Game Accessories', 'গেম অ্যাক্সেসরিজ', '🎧'],
        'tvVideoTvRepairService' => ['tvVideo', 'TV Repair Service', 'টিভি রিপেয়ার সার্ভিস', '🛠️'],
        'homeAppliance' => ['electronics', 'Home Appliance', 'হোম অ্যাপ্লায়েন্স', '🏠'],
        'homeApplianceWaterFilter' => ['homeAppliance', 'Water Filter', 'ওয়াটার ফিল্টার', '🚰'],
        'homeApplianceFilterAccessories' => ['homeAppliance', 'Filter Accessories', 'ফিল্টার অ্যাক্সেসরিজ', '🔧'],
        'homeApplianceElectricChula' => ['homeAppliance', 'Electric Chula', 'ইলেকট্রিক চুলা', '♨️'],
        'homeApplianceDishwasher' => ['homeAppliance', 'Dishwasher', 'ডিশওয়াশার', '🍽️'],
        'homeApplianceRefrigerator' => ['homeAppliance', 'Refrigerator', 'রেফ্রিজারেটর', '🧊'],
        'homeApplianceWashingMachine' => ['homeAppliance', 'Washing Machine', 'ওয়াশিং মেশিন', '🧺'],
        'homeApplianceMicrowaveOven' => ['homeAppliance', 'Microwave Oven', 'মাইক্রোওয়েভ ওভেন', '🍲'],
        'homeApplianceBlender' => ['homeAppliance', 'Blender', 'ব্লেন্ডার', '🥤'],
        'homeApplianceAirDiffuser' => ['homeAppliance', 'Air Diffuser', 'এয়ার ডিফিউজার', '🌸'],
        'homeApplianceAirFryer' => ['homeAppliance', 'Air Fryer', 'এয়ার ফ্রায়ার', '🍟'],
        'homeApplianceFoodDehydrator' => ['homeAppliance', 'Food Dehydrator', 'ফুড ডিহাইড্রেটর', '🥭'],
        'homeApplianceCoffeeMachine' => ['homeAppliance', 'Coffee Machine', 'কফি মেশিন', '☕'],
        'homeApplianceToaster' => ['homeAppliance', 'Toaster', 'টোস্টার', '🍞'],
        'homeApplianceIron' => ['homeAppliance', 'Iron', 'আয়রন', '👔'],
        'homeApplianceFoodMaker' => ['homeAppliance', 'Food Maker', 'ফুড মেকার', '🥘'],
        'homeApplianceElectricKettle' => ['homeAppliance', 'Electric Kettle', 'ইলেকট্রিক কেটলি', '🍵'],
        'homeApplianceVacuumCleaner' => ['homeAppliance', 'Vacuum Cleaner', 'ভ্যাকুয়াম ক্লিনার', '🧹'],
        'homeApplianceRiceCooker' => ['homeAppliance', 'Rice Cooker', 'রাইস কুকার', '🍚'],
        'homeApplianceThermosContainer' => ['homeAppliance', 'Thermos Container', 'থার্মোস কন্টেইনার', '🍶'],
        'homeApplianceSewingMachine' => ['homeAppliance', 'Sewing Machine', 'সেলাই মেশিন', '🧵'],
        'homeApplianceDispenser' => ['homeAppliance', 'Dispenser', 'ডিসপেনসার', '💧'],
        'homeApplianceGasStove' => ['homeAppliance', 'Gas Stove', 'গ্যাস স্টোভ', '🔥'],
        'homeApplianceKitchenHood' => ['homeAppliance', 'Kitchen Hood', 'কিচেন হুড', '🌫️'],
        'homeApplianceRotiMaker' => ['homeAppliance', 'Roti Maker', 'রুটি মেকার', '🥙'],
        'homeApplianceBarbequeGrill' => ['homeAppliance', 'Barbeque Grill', 'বারবিকিউ গ্রিল', '🍖'],
        'homeApplianceBathroomSupplies' => ['homeAppliance', 'Bathroom Supplies', 'বাথরুম সাপ্লাইজ', '🛁'],
        'homeApplianceKitchenStorage' => ['homeAppliance', 'Kitchen Storage', 'কিচেন স্টোরেজ', '🗄️'],
        'cameraPhoto' => ['electronics', 'Camera & Photo', 'ক্যামেরা ও ফটো', '📷'],
        'cameraPhotoDrone' => ['cameraPhoto', 'Drone', 'ড্রোন', '🚁'],
        'cameraPhotoDigitalCamera' => ['cameraPhoto', 'Digital Camera', 'ডিজিটাল ক্যামেরা', '📷'],
        'cameraPhotoDslr' => ['cameraPhoto', 'DSLR', 'ডিএসএলআর', '📸'],
        'cameraPhotoActionCamera' => ['cameraPhoto', 'Action Camera', 'অ্যাকশন ক্যামেরা', '🎥'],
        'cameraPhotoMirrorlessCamera' => ['cameraPhoto', 'Mirrorless Camera', 'মিররলেস ক্যামেরা', '📷'],
        'cameraPhotoInstantCamera' => ['cameraPhoto', 'Instant Camera', 'ইনস্ট্যান্ট ক্যামেরা', '🖼️'],
        'cameraPhotoVideoCamera' => ['cameraPhoto', 'Video Camera', 'ভিডিও ক্যামেরা', '📹'],
        'cameraPhotoDigitalPhotoFrame' => ['cameraPhoto', 'Digital Photo Frame', 'ডিজিটাল ফটো ফ্রেম', '🏞️'],
        'cameraPhotoBinocular' => ['cameraPhoto', 'Binocular', 'বাইনোকুলার', '🔭'],
        'cameraPhotoTelescope' => ['cameraPhoto', 'Telescope', 'টেলিস্কোপ', '🌌'],
        'cameraAccessories' => ['electronics', 'Camera Accessories', 'ক্যামেরা অ্যাক্সেসরিজ', '🎒'],
        'cameraAccessoriesCameraLens' => ['cameraAccessories', 'Camera Lens', 'ক্যামেরা লেন্স', '🔍'],
        'cameraAccessoriesCameraFlash' => ['cameraAccessories', 'Camera Flash', 'ক্যামেরা ফ্ল্যাশ', '⚡'],
        'cameraAccessoriesStudioLight' => ['cameraAccessories', 'Studio Light', 'স্টুডিও লাইট', '💡'],
        'cameraAccessoriesCameraBattery' => ['cameraAccessories', 'Camera Battery', 'ক্যামেরা ব্যাটারি', '🔋'],
        'cameraAccessoriesCameraCharger' => ['cameraAccessories', 'Camera Charger', 'ক্যামেরা চার্জার', '🔌'],
        'cameraAccessoriesMemoryCard' => ['cameraAccessories', 'Memory Card', 'মেমোরি কার্ড', '💾'],
        'cameraAccessoriesCameraTripod' => ['cameraAccessories', 'Camera Tripod', 'ক্যামেরা ট্রাইপড', '📐'],
        'cameraAccessoriesLensCleaningKit' => ['cameraAccessories', 'Lens Cleaning Kit', 'লেন্স ক্লিনিং কিট', '🧽'],
        'cameraAccessoriesCameraBag' => ['cameraAccessories', 'Camera Bag', 'ক্যামেরা ব্যাগ', '🎒'],
        'cameraAccessoriesLensHood' => ['cameraAccessories', 'Lens Hood', 'লেন্স হুড', '⭕'],
        'mobile' => ['electronics', 'Mobile', 'মোবাইল', '📱'],
        'mobileAccessories' => ['electronics', 'Mobile Accessories', 'মোবাইল অ্যাক্সেসরিজ', '🎧'],
        'mobileAccessoriesPowerBank' => ['mobileAccessories', 'Power Bank', 'পাওয়ার ব্যাংক', '🔋'],
        'mobileAccessoriesMobileBattery' => ['mobileAccessories', 'Mobile Battery', 'মোবাইল ব্যাটারি', '⚡'],
        'mobileAccessoriesDataCable' => ['mobileAccessories', 'Data Cable', 'ডেটা ক্যাবল', '🔗'],
        'mobileAccessoriesMobilePhoneCharger' => ['mobileAccessories', 'Mobile Phone Charger', 'মোবাইল ফোন চার্জার', '🔌'],
        'mobileAccessoriesWirelessCharger' => ['mobileAccessories', 'Wireless Charger', 'ওয়্যারলেস চার্জার', '📶'],
        'mobileAccessoriesCarCharger' => ['mobileAccessories', 'Car Charger', 'কার চার্জার', '🚗'],
        'mobileAccessoriesSelfieStick' => ['mobileAccessories', 'Selfie Stick', 'সেলফি স্টিক', '🤳'],
        'mobileAccessoriesMobilePhoneCover' => ['mobileAccessories', 'Mobile Phone Cover', 'মোবাইল ফোন কভার', '📱'],
        'mobileAccessoriesMobilePhoneCameraLens' => ['mobileAccessories', 'Mobile Phone Camera Lens', 'মোবাইল ফোন ক্যামেরা লেন্স', '🔍'],
        'mobileAccessoriesMobileSignalBooster' => ['mobileAccessories', 'Mobile Signal Booster', 'মোবাইল সিগন্যাল বুস্টার', '📡'],
        'mobileAccessoriesMobileHolder' => ['mobileAccessories', 'Mobile Holder', 'মোবাইল হোল্ডার', '🧲'],
        'mobileAccessoriesScreenProtector' => ['mobileAccessories', 'Screen Protector', 'স্ক্রিন প্রোটেক্টর', '🛡️'],
        'mobileAccessoriesVrBox' => ['mobileAccessories', 'VR Box', 'ভিআর বক্স', '🥽'],
        'mobileAccessoriesOtherAccessories' => ['mobileAccessories', 'Other Accessories', 'অন্যান্য অ্যাক্সেসরিজ', '🎧'],
        'telephony' => ['electronics', 'Telephony', 'টেলিফোনি', '☎️'],
        'telephonyTelephoneSet' => ['telephony', 'Telephone Set', 'টেলিফোন সেট', '☎️'],
        'telephonyIpPhone' => ['telephony', 'IP Phone', 'আইপি ফোন', '📞'],
        'telephonyPabxSystem' => ['telephony', 'PABX System', 'পিএবিএক্স সিস্টেম', '🏢'],
        'telephonyFaxMachine' => ['telephony', 'Fax Machine', 'ফ্যাক্স মেশিন', '📠'],
        'telephonyTelephoneAccessories' => ['telephony', 'Telephone Accessories', 'টেলিফোন অ্যাক্সেসরিজ', '🎧'],
        'telephonyWalkieTalkie' => ['telephony', 'Walkie Talkie', 'ওয়াকি-টকি', '📻'],
        'homeStageAudio' => ['electronics', 'Home & Stage Audio', 'হোম ও স্টেজ অডিও', '🔊'],
        'portableMedia' => ['electronics', 'Portable Media', 'পোর্টেবল মিডিয়া', '🎵'],
        'portableMediaVoiceRecorder' => ['portableMedia', 'Voice Recorder', 'ভয়েস রেকর্ডার', '🎙️'],
        'portableMediaEbookReader' => ['portableMedia', 'Ebook Reader', 'ইবুক রিডার', '📖'],
        'portableMediaDigitalDictionary' => ['portableMedia', 'Digital Dictionary', 'ডিজিটাল ডিকশনারি', '📚'],
        'portableMediaHdmiSplitter' => ['portableMedia', 'HDMI Splitter', 'এইচডিএমআই স্প্লিটার', '🔀'],
        'portableMediaMp3Player' => ['portableMedia', 'MP3 Player', 'এমপিথ্রি প্লেয়ার', '🎵'],
        'portableMediaIpodPlayer' => ['portableMedia', 'iPod Player', 'আইপড প্লেয়ার', '🎶'],
        'portableMediaCalculator' => ['portableMedia', 'Calculator', 'ক্যালকুলেটর', '🧮'],
        'radio' => ['electronics', 'Radio', 'রেডিও', '📻'],

        // Export
        'export' => [null, 'Export', 'রপ্তানি', '🚢'],
        'exportLeatherItems' => ['export', 'Leather Items', 'চামড়াজাত পণ্য', '👜'],
        'exportJuteItems' => ['export', 'Jute Items', 'পাটজাত পণ্য', '🧺'],
        'exportJuteRugs' => ['exportJuteItems', 'Jute Rugs', 'পাটের রাগ', '🟫'],
        'exportJuteCarpets' => ['exportJuteItems', 'Jute Carpets', 'পাটের কার্পেট', '🧶'],
        'exportJutePlacemats' => ['exportJuteItems', 'Jute Placemats', 'পাটের প্লেসম্যাট', '🍽️'],
        'exportJuteBags' => ['exportJuteItems', 'Jute Bags', 'পাটের ব্যাগ', '👜', 'bags'],
        'exportJuteSacks' => ['exportJuteItems', 'Jute Sacks & Hessian', 'পাটের বস্তা ও চট', '🛍️', 'sacks-hessian'],
        'exportJuteYarn' => ['exportJuteItems', 'Jute Yarn & Twine', 'পাটের সুতা ও দড়ি', '🧵', 'yarn-twine'],
        'exportJuteDecor' => ['exportJuteItems', 'Jute Home Decor', 'পাটের ঘর সাজানোর পণ্য', '🏠', 'home-decor'],
        'exportJuteBaskets' => ['exportJuteItems', 'Jute Baskets & Storage', 'পাটের ঝুড়ি ও স্টোরেজ', '🧺', 'baskets-storage'],
        'exportJuteFashion' => ['exportJuteItems', 'Jute Fashion & Accessories', 'পাটের ফ্যাশন পণ্য', '👡', 'fashion-accessories'],
        'exportJuteFabric' => ['exportJuteItems', 'Jute Fabric & Diversified Products', 'পাটের কাপড় ও বহুমুখী পণ্য', '🧵', 'fabric-diversified'],
        'exportJuteRaw' => ['exportJuteItems', 'Raw Jute & Jute Fiber', 'কাঁচা পাট ও আঁশ', '🌾', 'raw-jute-fiber'],
        'exportLeatherFootwear' => ['exportLeatherItems', 'Leather Footwear', 'চামড়ার জুতা', '👞', 'footwear'],
        'exportLeatherBags' => ['exportLeatherItems', 'Leather Bags', 'চামড়ার ব্যাগ', '👜', 'bags'],
        'exportLeatherWallets' => ['exportLeatherItems', 'Wallets & Small Goods', 'মানিব্যাগ ও ছোট পণ্য', '👛', 'wallets-small-goods'],
        'exportLeatherBelts' => ['exportLeatherItems', 'Leather Belts', 'চামড়ার বেল্ট', '🪢', 'belts'],
        'exportLeatherApparel' => ['exportLeatherItems', 'Leather Jackets & Apparel', 'চামড়ার জ্যাকেট ও পোশাক', '🧥', 'jackets-apparel'],
        'exportLeatherGloves' => ['exportLeatherItems', 'Leather Gloves', 'চামড়ার গ্লাভস', '🧤', 'gloves'],
        'exportLeatherFinished' => ['exportLeatherItems', 'Finished Leather', 'প্রক্রিয়াজাত চামড়া', '🐄', 'finished-leather'],
        'exportLeatherDecor' => ['exportLeatherItems', 'Leather Home Decor', 'চামড়ার ঘর সাজানোর পণ্য', '🏠', 'home-decor'],
        'carbikeCars' => ['carbike', 'Cars', 'গাড়ি', '🚗', 'cars'],
        'carbikeMotorcycles' => ['carbike', 'Motorcycles & Scooters', 'মোটরসাইকেল ও স্কুটার', '🏍️', 'motorcycles-scooters'],
        'carbikeBuses' => ['carbike', 'Buses and Microbuses', 'বাস ও মাইক্রোবাস', '🚌', 'buses-microbuses'],
        'carbikeTrucks' => ['carbike', 'Trucks and Trailers', 'ট্রাক ও ট্রেইলার', '🚚', 'trucks-trailers'],
        'carbikeMachinery' => ['carbike', 'Construction & Heavy Machinery', 'নির্মাণ ও ভারী যন্ত্রপাতি', '🚜', 'construction-heavy-machinery'],
        'carbikeBoats' => ['carbike', 'Watercraft & Boats', 'নৌযান ও নৌকা', '🚤', 'watercraft-boats'],
        'carbikeMobility' => ['carbike', 'Personal Mobility', 'ব্যক্তিগত যানবাহন', '🛴', 'personal-mobility'],
        'carbikeServices' => ['carbike', 'Auto Services', 'অটো সার্ভিস', '🔧', 'auto-services'],
        'carbikeSvcRepair' => ['carbikeServices', 'Car Repair', 'গাড়ি মেরামত', '🛠️', 'car-repair'],
        'carbikeSvcTuning' => ['carbikeServices', 'Tuning Services', 'টিউনিং সার্ভিস', '⚙️', 'tuning-services'],
        'carbikeSvcDetailing' => ['carbikeServices', 'Detailing Services', 'ডিটেইলিং সার্ভিস', '✨', 'detailing-services'],
        'carbikeSvcTaxi' => ['carbikeServices', 'Taxi Services', 'ট্যাক্সি সার্ভিস', '🚕', 'taxi-services'],
        'carbikeSvcWash' => ['carbikeServices', 'Car Wash', 'কার ওয়াশ', '🧽', 'car-wash'],
    ];
}

/** Insert any of the above that are missing. Safe to run more than once. */
function add_extra_categories(): void
{
    $ids = [];
    foreach (extra_category_definitions() as $key => $def) {
        [$parentKey, $nameEn, $nameBn, $icon] = $def;
        $urlName = $def[4] ?? null;
        $existing = row('SELECT id FROM categories WHERE slug = ?', [$key]);
        if ($existing) {
            $ids[$key] = (int) $existing['id'];
            continue;
        }
        $parentId = $parentKey ? ($ids[$parentKey] ?? null) : null;
        if ($parentKey && !$parentId) {
            $parentId = (int) scalar('SELECT id FROM categories WHERE slug = ?', [$parentKey]) ?: null;
            if ($parentId) { $ids[$parentKey] = $parentId; }
        }
        if ($parentKey && !$parentId) {
            continue;
        }
        $level = $parentKey ? ((int) scalar('SELECT level FROM categories WHERE id = ?', [$parentId]) + 1) : 1;
        $order = (int) scalar('SELECT COUNT(*) FROM categories WHERE ' . ($parentId ? 'parent_id = ?' : 'parent_id IS NULL'), $parentId ? [$parentId] : []);
        $ids[$key] = insert('categories', [
            'parent_id'      => $parentId,
            'level'          => $level,
            'slug'           => $key,
            'name_en'        => $nameEn,
            'name_bn'        => $nameBn,
            'icon'           => $icon,
            'count_label_en' => null,
            'count_label_bn' => null,
            'featured'       => $level === 1 ? 1 : 0,
            'sort_order'     => $order,
            'url_slug'       => $urlName,   // null = made automatically from the name
            'created_at'     => now(),
        ]);
    }
}

/** Once, on sites that were installed before these categories existed. */
function ensure_extra_categories(): void
{
    try {
        if (scalar("SELECT COUNT(*) FROM settings WHERE k = 'extra_cats_v8'")) {
            return;
        }
        if ((int) scalar('SELECT COUNT(*) FROM categories') === 0) {
            return; // fresh install: the seeder adds them
        }
        add_extra_categories();
        insert('settings', ['k' => 'extra_cats_v8', 'v_en' => '1', 'v_bn' => null]);
    } catch (Throwable $e) {
        error_log('SaleBari ensure_extra_categories: ' . $e->getMessage());
    }
}

/** One relevant icon per sub category and sub sub category (slug => emoji). */
function category_icon_map(): array
{
    return [
        // --- Car & Bike
        'carAccessories' => '🚘', 'bikeAccessories' => '🏍️', 'threeWheeler' => '🛺', 'commercialVehicle' => '🚛', 'rental' => '🔑',
        'carScratchRemover' => '🧽', 'engineOil' => '🛢️', 'carScanner' => '📟', 'dashcam' => '📹',
        'motorcycleHelmet' => '⛑️', 'motorcycleTyre' => '⭕',
        'cng' => '⛽', 'autoRickshaw' => '🛺',
        'boat' => '🚤', 'truck' => '🚚', 'tractor' => '🚜', 'bus' => '🚌',
        'pickupRental' => '🚙', 'ambulanceService' => '🚑',
        // --- Real Estate
        'apartment' => '🏢', 'land' => '🏞️', 'commercialSpace' => '🏬', 'sanitary' => '🚽', 'constructionMaterial' => '🧱',
        'commode' => '🚽', 'basin' => '🚰', 'waterTap' => '💧',
        'cement' => '📦', 'sand' => '🏖️', 'stone' => '⛰️', 'brick' => '🧱', 'rod' => '📏', 'constructionEquipment' => '🏗️',
        // --- Agro
        'livestock' => '🐄', 'fish' => '🐟', 'poultry' => '🐔', 'birds' => '🕊️',
        'cow' => '🐄', 'goat' => '🐐', 'buffalo' => '🐃',
        'rui' => '🐟', 'katla' => '🐠', 'tilapia' => '🐡', 'pangas' => '🐟', 'otherFish' => '🦐',
        'chicken' => '🐔', 'duck' => '🦆', 'pigeon' => '🕊️', 'otherPermittedBirds' => '🦜',
        // --- Travels
        'airTicket' => '✈️', 'busTicket' => '🚌', 'tourPackage' => '🧳', 'umrahPackage' => '🕋', 'hajjPackage' => '🕌',
        'hotelBooking' => '🏨', 'visaProcessing' => '🛂', 'doctorAppointment' => '🩺', 'trainTicket' => '🚆', 'saintMartinShipTicket' => '🚢',
        'indianDoctorAppointment' => '👨‍⚕️',
        // --- Household
        'furniture' => '🛋️', 'officeFurniture' => '🗄️', 'bedding' => '🛏️', 'decoration' => '🖼️', 'furnitureAccessories' => '🔩',
        'householdCleaner' => '🧹', 'pestControl' => '🐜', 'kitchenware' => '🍳', 'stationeryCraft' => '✏️', 'bathroomAccessories' => '🚿',
        'furnitureBed' => '🛏️', 'furnitureBedsideTable' => '🕯️', 'furnitureAirBed' => '🎈', 'furnitureDiningTable' => '🍽️',
        'furnitureDiningChair' => '🪑', 'furnitureSofaSet' => '🛋️', 'furnitureCenterTable' => '☕', 'furnitureDivan' => '🛌',
        'furnitureDressingTable' => '💄', 'furnitureShowcase' => '🏺', 'furnitureShelf' => '📚', 'furnitureWardrobe' => '👗',
        'furnitureAlmirah' => '🗄️', 'furnitureTrolley' => '🛒', 'furnitureStool' => '🪑', 'furnitureFurnitureSet' => '🏡',
        'furnitureKitchenFurniture' => '🍴', 'furnitureShoeRack' => '👟',
        'officeFurnitureOfficeTable' => '🖥️', 'officeFurnitureChair' => '💺', 'officeFurnitureDisplayRack' => '🛍️',
        'beddingBedSheet' => '🛏️', 'beddingMosquitoNet' => '🦟', 'beddingMattress' => '🛌', 'beddingPillow' => '💤',
        'beddingCushion' => '🟦', 'beddingSofaFoam' => '🧽', 'beddingBlanket' => '🧣',
        'decorationCurtain' => '🎭', 'decorationFloorMat' => '🟫', 'decorationInteriorDesign' => '📐', 'decorationShowpiece' => '🏺',
        'decorationMirror' => '🪞', 'decorationDoor' => '🚪', 'decorationTiles' => '⬜', 'decorationDecorAccessories' => '🏮',
        'decorationOrganizer' => '🗃️',
        'householdCleanerMop' => '🧹', 'householdCleanerHosePipe' => '🚿', 'householdCleanerFloorCleaner' => '🧴',
        'householdCleanerGlassCleaner' => '🧼', 'householdCleanerAirFreshener' => '🌸', 'householdCleanerBasket' => '🧺',
        'pestControlMosquitoKiller' => '🦟', 'pestControlPestControlService' => '🛠️',
        'kitchenwareCrockeries' => '🍽️', 'kitchenwareVegetableCutter' => '🥕', 'kitchenwareFryPan' => '🍳', 'kitchenwareKorai' => '🥘',
        'kitchenwarePressureCooker' => '🍲', 'kitchenwareCupMug' => '☕', 'kitchenwareWaterBottle' => '🥤', 'kitchenwareKitchenKnife' => '🔪',
        'stationeryCraftPaperNotebook' => '📓', 'stationeryCraftWrappingPaper' => '🎁', 'stationeryCraftStapler' => '📎',
        'stationeryCraftScotchTape' => '🩹', 'stationeryCraftPen' => '🖊️', 'stationeryCraftMeasuringTape' => '📏',
        'bathroomAccessoriesToiletSeat' => '🚽',
    ];
}

/** Give every sub / sub sub category its own relevant icon (once; edit icons in Admin afterwards). */
function ensure_category_icons(): void
{
    try {
        if (scalar("SELECT COUNT(*) FROM settings WHERE k = 'cat_icons_v2'")) {
            return;
        }
        if ((int) scalar('SELECT COUNT(*) FROM categories') === 0) {
            return;
        }
        foreach (category_icon_map() as $slug => $icon) {
            update('categories', ['icon' => $icon], 'slug = ?', [$slug]);
        }
        insert('settings', ['k' => 'cat_icons_v2', 'v_en' => '1', 'v_bn' => null]);
    } catch (Throwable $e) {
        error_log('SaleBari ensure_category_icons: ' . $e->getMessage());
    }
}
