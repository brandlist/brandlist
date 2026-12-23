<?php
// BrandList - ALL BRANDS UPDATE (update-brands.php)
// Ye file brandlist folder mein copy karo aur browser mein ek dafa kholo:
//   http://localhost/brandlist/update-brands.php
// Ye Pakistan ke 177 aur brands add kar deti hai (LAMA समेत) taake
// search mein har brand mile. Jin brands par abhi sale nahi hai, un par
// website par "No Sale" likha aayega. Purane brands, deals,
// users aur admin account ko kuch nahi hota. Dobara chalana bhi safe hai
// (duplicate brands nahi bante).

$newBrands = [
    ['Limelight', 'limelight', 'clothing-fashion', 'https://www.limelight.pk', 'Lahore', 'Pakistani fashion brand for women, men and kids - pret, unstitched and western wear.'],
    ['Sapphire', 'sapphire', 'clothing-fashion', 'https://pk.sapphireonline.pk', 'Lahore', 'Ready-to-wear, unstitched fabric and home textiles.'],
    ['Khaadi', 'khaadi', 'clothing-fashion', 'https://pk.khaadi.com', 'Karachi', 'Hand-woven inspired ready-to-wear, unstitched and home collections.'],
    ['Alkaram Studio', 'alkaram-studio', 'clothing-fashion', 'https://www.alkaramstudio.com', 'Karachi', 'Unstitched fabric, ready-to-wear and home textiles.'],
    ['Edenrobe', 'edenrobe', 'clothing-fashion', 'https://edenrobe.com', 'Karachi', 'Ready-to-wear and unstitched collections for women and men.'],
    ['Gul Ahmed', 'gul-ahmed', 'clothing-fashion', 'https://www.gulahmedshop.com', 'Karachi', 'Unstitched fabric, ready-to-wear and home textiles.'],
    ['Nishat Linen', 'nishat-linen', 'clothing-fashion', 'https://nishatlinen.com', 'Lahore', 'Ready-to-wear, unstitched and home linen collections.'],
    ['Sana Safinaz', 'sana-safinaz', 'clothing-fashion', 'https://www.sanasafinaz.com', 'Karachi', 'Luxury pret, unstitched and formal collections for women.'],
    ['LAMA', 'lama', 'clothing-fashion', 'https://www.lamaretail.com', 'Lahore', 'High-street western and eastern apparel, footwear and accessories for women, men and children.'],
    ['Bareeze', 'bareeze', 'clothing-fashion', 'https://www.bareeze.com', 'Lahore', 'Premium embroidered unstitched fabric and ready-to-wear for women and men.'],
    ['Asim Jofa', 'asim-jofa', 'clothing-fashion', 'https://www.asimjofa.com', 'Karachi', 'Embroidered festive, luxury and unstitched collections for women and men.'],
    ['Ethnic', 'ethnic', 'clothing-fashion', 'https://ethnic.pk', 'Pakistan', 'Eastern ready-to-wear and unstitched clothing for women.'],
    ['Cross Stitch', 'cross-stitch', 'clothing-fashion', 'https://crossstitch.pk', 'Pakistan', 'Women\'s unstitched, stitched pret, kurtas and bottoms.'],
    ['Rang Ja', 'rang-ja', 'clothing-fashion', 'https://www.myrangja.com', 'Karachi', 'Colourful ethnic ready-to-wear and unstitched clothing for women.'],
    ['Beechtree', 'beechtree', 'clothing-fashion', 'https://beechtree.pk', 'Pakistan', 'Contemporary ready-to-wear, unstitched and western tops for women and kids.'],
    ['Breakout', 'breakout', 'clothing-fashion', 'https://breakout.com.pk', 'Lahore', 'Western street-style clothing for men, women and kids.'],
    ['Diners', 'diners', 'clothing-fashion', 'https://diners.com.pk', 'Pakistan', 'Formal, casual and eastern clothing for men, women and kids.'],
    ['Cambridge', 'cambridge', 'clothing-fashion', 'https://thecambridgeshop.com', 'Pakistan', 'Men\'s formal, casual, eastern and junior clothing.'],
    ['Charcoal', 'charcoal', 'clothing-fashion', 'https://charcoal.com.pk', 'Pakistan', 'Men\'s formal and smart-casual western wear.'],
    ['Amir Adnan', 'amir-adnan', 'clothing-fashion', 'https://www.amiradnan.com', 'Karachi', 'Luxury men\'s eastern wear including sherwanis, kurtas and waistcoats.'],
    ['Deepak Perwani', 'deepak-perwani', 'clothing-fashion', 'https://www.deepakperwani.com', 'Karachi', 'Designer luxury, bridal, formal and menswear collections.'],
    ['HSY', 'hsy', 'clothing-fashion', 'https://theworldofhsy.com', 'Lahore', 'Luxury bridal couture, formal wear and groomswear.'],
    ['Élan', 'elan', 'clothing-fashion', 'https://www.elan.pk', 'Lahore', 'Luxury couture, pret, lawn and silk collections for women.'],
    ['Crimson', 'crimson', 'clothing-fashion', 'https://www.crimson.com.pk', 'Pakistan', 'Premium embroidered lawn, formal and festive wear for women.'],
    ['Afrozeh', 'afrozeh', 'clothing-fashion', 'https://www.afrozeh.com', 'Lahore', 'Premium embroidered unstitched and ready-to-wear collections for women.'],
    ['Baroque', 'baroque', 'clothing-fashion', 'https://baroque.pk', 'Lahore', 'Embroidered lawn, chiffon, unstitched and ready-to-wear for women.'],
    ['Mushq', 'mushq', 'clothing-fashion', 'https://www.mushq.pk', 'Faisalabad', 'Luxury embroidered unstitched, pret and bridal collections for women.'],
    ['Republic Womenswear', 'republic-womenswear', 'clothing-fashion', 'https://republicwomenswear.com', 'Pakistan', 'Women\'s stitched suits, unstitched fabric, couture and bridal wear.'],
    ['Suffuse', 'suffuse', 'clothing-fashion', 'https://suffuse.pk', 'Pakistan', 'Designer luxury pret, formal and festive wear for women.'],
    ['Farah Talib Aziz', 'farah-talib-aziz', 'clothing-fashion', 'https://www.farahtalibaziz.com.pk', 'Pakistan', 'Designer formal, wedding couture and ready-to-wear for women.'],
    ['Zainab Chottani', 'zainab-chottani', 'clothing-fashion', 'https://www.zainabchottani.com', 'Karachi', 'Luxury pret, unstitched, formal and bridal collections for women.'],
    ['Nomi Ansari', 'nomi-ansari', 'clothing-fashion', 'https://www.nomiansari.com.pk', 'Karachi', 'Designer bridal, luxury pret and formal wear.'],
    ['Karma Collection', 'karma-collection', 'clothing-fashion', 'https://karmacollectionpk.com', 'Pakistan', 'Women\'s formal and festive embroidered ready-to-wear.'],
    ['Kayseria', 'kayseria', 'clothing-fashion', 'https://kayseria.com', 'Pakistan', 'Women\'s printed and embroidered unstitched and pret collections.'],
    ['Firdous', 'firdous', 'clothing-fashion', 'https://firdouscloth.com', 'Pakistan', 'Women\'s unstitched and ready-to-wear clothing.'],
    ['Lala', 'lala', 'clothing-fashion', 'https://lala.com.pk', 'Pakistan', 'Seasonal unstitched fabric collections for women.'],
    ['So Kamal', 'so-kamal', 'clothing-fashion', 'https://www.sokamal.com', 'Lahore', 'Women\'s eastern unstitched and ready-to-wear, plus menswear and home linen.'],
    ['Warda', 'warda', 'clothing-fashion', 'https://www.warda.com.pk', 'Lahore', 'Affordable women\'s eastern ready-to-wear and unstitched collections.'],
    ['Jazmin', 'jazmin', 'clothing-fashion', 'https://jazmin.pk', 'Lahore', 'Women\'s embroidered chiffon, lawn and velvet unstitched and ready-to-wear.'],
    ['Ramsha', 'ramsha', 'clothing-fashion', 'https://ramsha.pk', 'Pakistan', 'Women\'s unstitched and ready-to-wear seasonal collections.'],
    ['Iznik', 'iznik', 'clothing-fashion', 'https://iznikfashions.com', 'Pakistan', 'Luxury women\'s lawn, embroidered chiffon and linen collections.'],
    ['Maryam Hussain', 'maryam-hussain', 'clothing-fashion', 'https://maryamhussain.pk', 'Pakistan', 'Women\'s luxury pret, formal, lawn and unstitched collections.'],
    ['Saira Rizwan', 'saira-rizwan', 'clothing-fashion', 'https://www.sairarizwan.pk', 'Lahore', 'Luxury bridal, formal, pret and unstitched collections for women.'],
    ['Ansab Jahangir', 'ansab-jahangir', 'clothing-fashion', 'https://www.ansabjahangirstudio.com', 'Karachi', 'Luxury pret, formal, bridal and unstitched collections for women.'],
    ['Agha Noor', 'agha-noor', 'clothing-fashion', 'https://www.aghanoorofficial.com', 'Karachi', 'Women\'s pret, formal, lawn and bridal ready-to-wear.'],
    ['Motifz', 'motifz', 'clothing-fashion', 'https://www.motifz.com.pk', 'Lahore', 'Women\'s embroidered and printed unstitched and ready-to-wear.'],
    ['Charizma', 'charizma', 'clothing-fashion', 'https://www.houseofcharizma.com', 'Lahore', 'Embroidered unstitched lawn, pret, formal and festive wear for women.'],
    ['Tawakkal Fabrics', 'tawakkal-fabrics', 'clothing-fashion', 'https://www.tawakkalfabrics.co', 'Karachi', 'Women\'s unstitched and ready-to-wear textile collections.'],
    ['Engine', 'engine', 'clothing-fashion', 'https://www.engine.com.pk', 'Pakistan', 'Western clothing, shoes and accessories for men, women and kids.'],
    ['Zara Shahjahan', 'zara-shahjahan', 'clothing-fashion', 'https://zarashahjahan.com', 'Lahore', 'Luxury pret, formal, bridal and unstitched collections for women.'],
    ['Faiza Saqlain', 'faiza-saqlain', 'clothing-fashion', 'https://www.faizasaqlain.pk', 'Lahore', 'Luxury bridal, formal and designer collections for women and men.'],
    ['Saya', 'saya', 'clothing-fashion', 'https://saya.pk', 'Karachi', 'Unstitched and ready-to-wear clothing for women, men and kids.'],
    ['Hussain Rehar', 'hussain-rehar', 'clothing-fashion', 'https://www.hussainrehar.com', 'Lahore', 'Bridal, formal, luxury pret, unstitched and menswear collections.'],
    ['WalkEaze', 'walkeaze', 'shoes-footwear', 'https://walkeaze.com', 'Karachi', 'Pakistani women\'s footwear, handbags and fashion accessories brand.'],
    ['Urbansole', 'urbansole', 'shoes-footwear', 'https://www.urbansole.com.pk', 'Lahore', 'Pakistani footwear brand making leather, casual and sport shoes for men, women and kids.'],
    ['Starlet', 'starlet', 'shoes-footwear', 'https://starlet.pk', 'Lahore', 'Pakistani premium leather footwear brand for men, women and kids.'],
    ['Sputnik Footwear', 'sputnik-footwear', 'shoes-footwear', 'https://www.sputnikfootwear.com', 'Karachi', 'Pakistani family footwear brand known for men\'s formal and casual shoes.'],
    ['LOGO', 'logo', 'shoes-footwear', 'https://www.logoofficial.com', 'Lahore', 'Pakistani luxury leather footwear and leather-goods brand.'],
    ['Mocciani', 'mocciani', 'shoes-footwear', 'https://mocciani.com.pk', 'Pakistan', 'Pakistani footwear and accessories retailer for men\'s and women\'s shoes and bags.'],
    ['Shoe Planet', 'shoe-planet', 'shoes-footwear', 'https://www.shoeplanet.pk', 'Lahore', 'Pakistani footwear retail brand under Service Sales Corporation.'],
    ['Calza', 'calza', 'shoes-footwear', 'https://www.calza.com.pk', 'Lahore', 'Pakistani footwear brand for men\'s, women\'s and kids\' shoes.'],
    ['1st Step Shoes & Bags', '1st-step-shoes-bags', 'shoes-footwear', 'https://www.1ststep.pk', 'Karachi', 'Pakistani shoes and bags retailer with nationwide outlets.'],
    ['Mochari', 'mochari', 'shoes-footwear', 'https://www.mochari.pk', 'Lahore', 'Pakistani handcrafted khussa and artisanal sandal brand.'],
    ['English Boot House', 'english-boot-house', 'shoes-footwear', 'https://ebhshoe.com', 'Pakistan', 'Pakistani footwear retailer operating since 1947.'],
    ['Arino Shoes', 'arino-shoes', 'shoes-footwear', 'https://arinoshoes.com', 'Pakistan', 'Pakistani men\'s leather formal, casual, sandal and Peshawari chappal brand.'],
    ['Hemani Herbals', 'hemani-herbals', 'beauty-skincare', 'https://pk.hemaniherbals.com', 'Karachi', 'Pakistani herbal wellness and personal-care brand founded in 1949.'],
    ['WB by Hemani', 'wb-by-hemani', 'beauty-skincare', 'https://wbhemani.com', 'Karachi', 'Pakistani herbal beauty, skincare and fragrance brand.'],
    ['Olivia Cosmetics', 'olivia-cosmetics', 'beauty-skincare', 'https://www.olivia.com.pk', 'Karachi', 'Pakistani beauty and skincare brand known for hair colour, bleach and skincare.'],
    ['Golden Pearl Cosmetics', 'golden-pearl-cosmetics', 'beauty-skincare', 'https://www.goldenpearl.com.pk', 'Lahore', 'Pakistani skin, hair and personal-care manufacturer.'],
    ['Faiza Beauty Cream', 'faiza-beauty-cream', 'beauty-skincare', 'https://faizabeautycream.com', 'Gujranwala', 'Pakistani beauty-cream and skincare brand.'],
    ['Stillman\'s Beauty', 'stillmans-beauty', 'beauty-skincare', 'https://www.stillmansbeauty.com', 'Karachi', 'Pakistani skincare company known for freckle, fairness and beauty creams.'],
    ['SkinWhite', 'skinwhite', 'beauty-skincare', 'https://skincarepakistan.com', 'Karachi', 'Pakistani skincare brand for face washes, creams, beauty bars and sun care.'],
    ['BBA by Suleman', 'bba-by-suleman', 'beauty-skincare', 'https://bbabysuleman.com', 'Pakistan', 'Pakistani makeup and skincare brand selling nationwide online.'],
    ['AccuFix Cosmetics', 'accufix-cosmetics', 'beauty-skincare', 'https://accufixcosmetics.com', 'Lahore', 'Pakistani science-based skincare brand for acne and problematic skin.'],
    ['Jenpharm', 'jenpharm', 'beauty-skincare', 'https://www.jenpharm.com', 'Lahore', 'Pakistani dermatology and cosmetology brand for skincare and hair care.'],
    ['VINCÉ', 'vince', 'beauty-skincare', 'https://www.vincecare.com', 'Faisalabad', 'Pakistani premium skincare, haircare and personal-care brand.'],
    ['Organic Traveller', 'organic-traveller', 'beauty-skincare', 'https://organictraveller.store', 'Lahore', 'Pakistani skincare brand known for sunscreen, serums and moisturisers.'],
    ['Aura Crafts', 'aura-crafts', 'beauty-skincare', 'https://www.aura-crafts.com', 'Lahore', 'Pakistani natural, chemical-free skin, body and hair care brand.'],
    ['Mana Beauty & Spirit', 'mana-beauty-spirit', 'beauty-skincare', 'https://www.manabeautyspirit.com', 'Lahore', 'Pakistani organic skincare, haircare and makeup brand.'],
    ['B&B Derma', 'b-b-derma', 'beauty-skincare', 'https://www.bnbderma.com', 'Karachi', 'Pakistani dermatologist-guided skincare, haircare and body-care brand.'],
    ['Color Studio Professional', 'color-studio-professional', 'beauty-skincare', 'https://www.colorstudiopro.com', 'Karachi', 'Pakistani makeup and skincare brand.'],
    ['Christine Cosmetics', 'christine-cosmetics', 'beauty-skincare', 'https://www.christine.com.pk', 'Pakistan', 'Pakistani colour-cosmetics and skincare brand.'],
    ['J. Fragrances', 'j-fragrances', 'beauty-skincare', 'https://www.junaidjamshed.com/fragrances.html', 'Karachi', 'Pakistani fragrance and cosmetics line of J. Junaid Jamshed.'],
    ['Glamorous Face', 'glamorous-face', 'beauty-skincare', 'https://www.glamorousfacestudio.com', 'Karachi', 'Pakistani colour-cosmetics, skincare and haircare brand.'],
    ['Golden Girl Cosmetics', 'golden-girl-cosmetics', 'beauty-skincare', 'https://www.goldengirlcosmetics.com', 'Lahore', 'Pakistani organic skincare and salon-products brand.'],
    ['Alezem Beauty', 'alezem-beauty', 'beauty-skincare', 'https://www.alezem.com', 'Pakistan', 'Pakistani vegan, cruelty-free makeup and skincare brand.'],
    ['Nexton', 'nexton', 'beauty-skincare', 'https://nexton.com.pk', 'Lahore', 'Pakistani baby, kids and family personal-care brand.'],
    ['Jafferjees', 'jafferjees', 'accessories', 'https://jafferjees.com', 'Karachi', 'Pakistani heritage leather-goods brand for handbags, wallets and belts.'],
    ['HUB', 'hub', 'accessories', 'https://www.hub.com.pk', 'Karachi', 'Pakistani premium leather handbags, wallets and executive bags brand.'],
    ['ARY Jewellers', 'ary-jewellers', 'accessories', 'https://aryjewellers.com.pk', 'Karachi', 'Pakistani gold jewellery retailer with stores in major cities.'],
    ['Hanif Jewellers', 'hanif-jewellers', 'accessories', 'https://www.hanifjewellers.pk', 'Lahore', 'Pakistani luxury gold and diamond jewellery and watches house.'],
    ['Tesoro', 'tesoro', 'accessories', 'https://www.tesoro.pk', 'Lahore', 'Pakistani fashion-jewellery and women\'s accessories brand.'],
    ['Almas Jewellers', 'almas-jewellers', 'accessories', 'https://almasjewellers.com.pk', 'Lahore', 'Pakistani jeweller for gold, diamond and silver jewellery.'],
    ['Allure by MHT', 'allure-by-mht', 'accessories', 'https://allurebymht.com', 'Pakistan', 'Pakistani designer bridal and formal jewellery label.'],
    ['Rema Luxe', 'rema-luxe', 'accessories', 'https://www.remaluxe.com', 'Pakistan', 'Pakistani designer gold-plated bridal and contemporary jewellery label.'],
    ['Zohra Rahman', 'zohra-rahman', 'accessories', 'https://www.zohrarahman.com', 'Lahore', 'Pakistani contemporary handcrafted sterling-silver jewellery label.'],
    ['Patiala Diamonds', 'patiala-diamonds', 'accessories', 'https://www.patialadiamonds.com', 'Islamabad', 'Pakistani diamond-jewellery brand based in Islamabad.'],
    ['Dastaan Jewellery', 'dastaan-jewellery', 'accessories', 'https://dastaanjewellery.com', 'Lahore', 'Pakistani online designer and artificial jewellery brand.'],
    ['Optic Class', 'optic-class', 'accessories', 'https://opticclass.com', 'Lahore', 'Pakistani eyewear retailer for sunglasses and optical frames.'],
    ['Hardee\'s Pakistan', 'hardees-pakistan', 'food-restaurants', 'https://www.hardees.com.pk', 'Lahore', 'Fast-food chain serving burgers, fried chicken and shakes in Pakistan.'],
    ['Johnny & Jugnu', 'johnny-jugnu', 'food-restaurants', 'https://johnnyjugnu.pk', 'Lahore', 'Homegrown fast-food chain known for burgers, wraps, wings and signature sauces.'],
    ['Howdy', 'howdy', 'food-restaurants', 'https://www.howdy.pk', 'Lahore', 'Cowboy-themed burger chain known for charcoal-grilled burgers.'],
    ['Ranchers', 'ranchers', 'food-restaurants', 'https://www.rancherscafe.com', 'Pakistan', 'Fast-food cafe chain serving burgers, pizza, pasta and fried chicken.'],
    ['Fri-Chiks', 'fri-chiks', 'food-restaurants', 'https://www.fri-chicks.com', 'Lahore', 'Fried-chicken and burger chain with outlets across Pakistan.'],
    ['Kababjees', 'kababjees', 'food-restaurants', 'https://www.kababjees.com', 'Karachi', 'Restaurant group serving BBQ, continental, Chinese and fried chicken.'],
    ['BBQ Tonight', 'bbq-tonight', 'food-restaurants', 'https://bbqtonight.com', 'Karachi', 'Pakistani and Afghani BBQ restaurant chain founded in Karachi.'],
    ['Lal Qila', 'lal-qila', 'food-restaurants', 'https://www.lalqila.com', 'Karachi', 'Mughal-themed buffet restaurant serving Pakistani, BBQ and Chinese food.'],
    ['Salt\'n Pepper', 'saltn-pepper', 'food-restaurants', 'https://www.saltnpepper.com.pk', 'Lahore', 'Long-running restaurant chain serving Pakistani and continental cuisine.'],
    ['Bundu Khan', 'bundu-khan', 'food-restaurants', 'http://www.bundukhan.pk', 'Lahore', 'Traditional Pakistani restaurant chain known for kebabs, BBQ and karahi.'],
    ['Student Biryani', 'student-biryani', 'food-restaurants', 'https://www.studentbiryani.com', 'Karachi', 'Iconic Karachi biryani restaurant chain serving biryani, BBQ and rolls.'],
    ['Pizza Max', 'pizza-max', 'food-restaurants', 'https://pizzamax.com.pk', 'Karachi', 'Pakistani pizza chain serving pizzas, burgers, pasta and deals nationwide.'],
    ['Broadway Pizza', 'broadway-pizza', 'food-restaurants', 'http://broadwaypizza.com.pk', 'Pakistan', 'Pakistani pizza chain serving pizzas, pasta and appetizers.'],
    ['California Pizza', 'california-pizza', 'food-restaurants', 'https://www.californiapizza.com.pk', 'Karachi', 'Homegrown Pakistani pizza chain with stores in multiple cities.'],
    ['Gourmet Bakers', 'gourmet-bakers', 'food-restaurants', 'https://gourmetpakistan.com', 'Lahore', 'Bakery, sweets and food group with a large retail network in Punjab.'],
    ['Kitchen Cuisine', 'kitchen-cuisine', 'food-restaurants', 'http://www.kitchencuisine.com.pk', 'Islamabad', 'Bakery, patisserie and grill restaurant brand known for cakes and savouries.'],
    ['Tehzeeb Bakers', 'tehzeeb-bakers', 'food-restaurants', 'http://www.tehzeeb.com', 'Rawalpindi', 'Twin-cities bakery chain serving cakes, mithai, bread and snacks.'],
    ['Rahat Bakers', 'rahat-bakers', 'food-restaurants', 'https://rahatsince1950.com', 'Lahore', 'Heritage bakery and confectionery chain founded in Lahore in 1950.'],
    ['United King', 'united-king', 'food-restaurants', 'https://www.unitedkingonline.com', 'Karachi', 'Bakery, mithai, nimco and fast-food chain founded in Karachi.'],
    ['Pie in the Sky', 'pie-in-the-sky', 'food-restaurants', 'https://www.pieinthesky.com.pk', 'Karachi', 'Bakery chain serving cakes, desserts, biscuits and savouries.'],
    ['Hobnob', 'hobnob', 'food-restaurants', 'https://hobnob.pk', 'Karachi', 'Artisanal bakery serving customised cakes and fresh baked goods.'],
    ['Delizia', 'delizia', 'food-restaurants', 'https://delizia.pk', 'Karachi', 'Bakery serving hand-crafted cakes, cheesecakes, pies and savoury items.'],
    ['Red Apple', 'red-apple', 'food-restaurants', 'https://www.redapple.com.pk', 'Karachi', 'Pakistani restaurant chain serving biryani, BBQ, Chinese and continental dishes.'],
    ['Hot N Spicy', 'hot-n-spicy', 'food-restaurants', 'https://www.hot-nspicy.com', 'Karachi', 'Fast-food and Pakistani restaurant chain known for rolls, BBQ and broast.'],
    ['Espresso', 'espresso', 'food-restaurants', 'https://www.espresso.com.pk', 'Karachi', 'Pakistani coffee-house chain serving coffee, sandwiches, pasta and desserts.'],
    ['Gloria Jean\'s Pakistan', 'gloria-jeans-pakistan', 'food-restaurants', 'https://gloriajeanscoffees.com.pk', 'Karachi', 'Specialty coffeehouse chain operating in Pakistan.'],
    ['Second Cup Pakistan', 'second-cup-pakistan', 'food-restaurants', 'https://www.secondcup.pk', 'Islamabad', 'Premium coffee cafe chain present in many Pakistani cities.'],
    ['Metro Cash & Carry Pakistan', 'metro-cash-carry-pakistan', 'grocery-supermarkets', 'https://www.metro.pk', 'Lahore', 'Wholesale cash-and-carry hypermarket chain.'],
    ['Carrefour Pakistan', 'carrefour-pakistan', 'grocery-supermarkets', 'https://www.carrefour.pk', 'Lahore', 'Hypermarket and online grocery chain operating in Pakistan.'],
    ['Al-Fatah', 'al-fatah', 'grocery-supermarkets', 'https://www.alfatah.pk', 'Lahore', 'Departmental store chain selling groceries, electronics and household goods.'],
    ['Jalal Sons', 'jalal-sons', 'grocery-supermarkets', 'http://www.jalalsons.com.pk', 'Lahore', 'Supermarket and bakery chain selling groceries and household essentials.'],
    ['Greenvalley', 'greenvalley', 'grocery-supermarkets', 'https://greenvalley.pk', 'Rawalpindi', 'Premium hypermarket chain selling grocery, bakery and electronics.'],
    ['Springs', 'springs', 'grocery-supermarkets', 'https://www.springs.com.pk', 'Karachi', 'Premium grocery and lifestyle store chain in Karachi.'],
    ['Naheed', 'naheed', 'grocery-supermarkets', 'https://www.naheed.pk', 'Karachi', 'Supermarket and online store selling groceries and household goods.'],
    ['Bin Hashim', 'bin-hashim', 'grocery-supermarkets', 'https://www.binhashimsupermarket.com.pk', 'Karachi', 'Pharmacy and supermarket chain selling groceries and cosmetics.'],
    ['Rainbow Cash & Carry', 'rainbow-cash-carry', 'grocery-supermarkets', 'https://www.rainbowcc.com.pk', 'Lahore', 'Supermarket chain across Punjab selling groceries and household goods.'],
    ['Diamond Supermarket', 'diamond-supermarket', 'grocery-supermarkets', 'https://www.dsmonline.pk', 'Karachi', 'Karachi supermarket chain with online ordering.'],
    ['Canteen Stores Department', 'canteen-stores-department', 'grocery-supermarkets', 'https://csd.gov.pk', 'Rawalpindi', 'State-owned discount supermarket chain in cantonments across Pakistan.'],
    ['HBK Hypermarket', 'hbk-hypermarket', 'grocery-supermarkets', 'https://www.hbkhypermarket.com', 'Peshawar', 'Hypermarket chain in Peshawar and Islamabad.'],
    ['Waves', 'waves', 'electronics', 'https://waves.com.pk', 'Lahore', 'Pakistani home-appliance brand making refrigerators, ACs and washing machines.'],
    ['Homage', 'homage', 'electronics', 'https://homage.pk', 'Karachi', 'Pakistani power and home-appliance brand selling inverters, ACs and refrigerators.'],
    ['Anex', 'anex', 'electronics', 'https://www.anex.pk', 'Karachi', 'Pakistani home and kitchen appliance brand.'],
    ['Westpoint Pakistan', 'westpoint-pakistan', 'electronics', 'https://westpoint.pk', 'Karachi', 'Home-appliance brand in Pakistan selling kitchen appliances and irons.'],
    ['Gree Pakistan', 'gree-pakistan', 'electronics', 'https://dwphome.pk/products/gree', 'Lahore', 'Air-conditioning brand distributed in Pakistan by DWP Group.'],
    ['Kenwood Pakistan', 'kenwood-pakistan', 'electronics', 'https://www.kenwoodpakistan.com', 'Karachi', 'Appliance brand sold in Pakistan with ACs, refrigerators and washing machines.'],
    ['TCL Pakistan', 'tcl-pakistan', 'electronics', 'https://www.tclpakistan.com', 'Pakistan', 'Consumer-electronics brand with Pakistan operations selling TVs and ACs.'],
    ['EcoStar', 'ecostar', 'electronics', 'https://dwphome.pk', 'Lahore', 'Pakistani consumer-electronics brand by DWP selling ACs and smart TVs.'],
    ['Super Asia', 'super-asia', 'electronics', 'https://www.superasiastore.com', 'Gujranwala', 'Pakistani home-appliance manufacturer selling washing machines and air coolers.'],
    ['Nasgas', 'nasgas', 'electronics', 'https://www.nasgasofficial.com', 'Gujranwala', 'Pakistani home-appliance manufacturer selling geysers and cooking ranges.'],
    ['Canon Home Appliances', 'canon-home-appliances', 'electronics', 'https://www.canonpk.com', 'Lahore', 'Pakistani home-appliance brand selling cookers, coolers and heaters.'],
    ['Philips Pakistan', 'philips-pakistan', 'electronics', 'https://www.philips.com.pk', 'Pakistan', 'Philips Pakistan operation selling personal-care and household products.'],
    ['Changhong Ruba', 'changhong-ruba', 'electronics', 'https://changhongruba.com.pk', 'Lahore', 'Appliance brand manufacturing TVs, ACs and refrigerators in Pakistan.'],
    ['Hisense Pakistan', 'hisense-pakistan', 'electronics', 'https://www.hisense.com/pk', 'Karachi', 'Electronics brand in Pakistan selling TVs, ACs and home appliances.'],
    ['GFC Fans', 'gfc-fans', 'electronics', 'https://www.gfcfans.com', 'Gujrat', 'Pakistani electric-fan manufacturer and exporter.'],
    ['Royal Fans', 'royal-fans', 'electronics', 'https://www.royalfans.com', 'Gujrat', 'Pakistani manufacturer of ceiling, pedestal and inverter fans.'],
    ['QMobile', 'qmobile', 'tech-gadgets', 'https://www.qmobile.com.pk', 'Karachi', 'Pakistani consumer-electronics and mobile-phone brand.'],
    ['itel Pakistan', 'itel-pakistan', 'tech-gadgets', 'https://www.itel-pk.com', 'Karachi', 'Smartphone brand selling affordable phones and accessories in Pakistan.'],
    ['vivo Pakistan', 'vivo-pakistan', 'tech-gadgets', 'https://www.vivo.com/pk', 'Pakistan', 'Smartphone brand with Pakistan sales, service and production.'],
    ['OPPO Pakistan', 'oppo-pakistan', 'tech-gadgets', 'https://www.oppo.com/pk', 'Pakistan', 'Smartphone brand selling phones, tablets, audio and wearables in Pakistan.'],
    ['realme Pakistan', 'realme-pakistan', 'tech-gadgets', 'https://www.realme.com/pk', 'Pakistan', 'Smartphone brand selling phones and audio products in Pakistan.'],
    ['HMD Nokia Pakistan', 'hmd-nokia-pakistan', 'tech-gadgets', 'https://www.hmd.com/en_pk', 'Karachi', 'Maker of Nokia and HMD smartphones and feature phones in Pakistan.'],
    ['Ronin', 'ronin', 'tech-gadgets', 'https://www.ronin.pk', 'Karachi', 'Pakistani smart-wearables brand selling earbuds, smartwatches and speakers.'],
    ['Zero Lifestyle', 'zero-lifestyle', 'tech-gadgets', 'https://zerolifestyle.co', 'Karachi', 'Pakistani fashion-tech brand selling smartwatches and earbuds.'],
    ['Dany', 'dany', 'tech-gadgets', 'https://danytech.com.pk', 'Karachi', 'Pakistani tech brand selling smartwatches, earbuds, tablets and TV boxes.'],
    ['Faster', 'faster', 'tech-gadgets', 'https://pk.hellofaster.com', 'Pakistan', 'Mobile-accessories brand in Pakistan selling earbuds, chargers and power banks.'],
    ['Sparx', 'sparx', 'tech-gadgets', 'https://www.sparx.pk', 'Karachi', 'Pakistani smartphone brand selling budget and mid-range Android phones.'],
    ['Login Smart Technology', 'login-smart-technology', 'tech-gadgets', 'https://www.login.com.pk', 'Karachi', 'Pakistani mobile-accessories brand selling earbuds, smartwatches and speakers.'],
    ['Baseus Pakistan', 'baseus-pakistan', 'tech-gadgets', 'https://www.baseuspak.com', 'Lahore', 'Tech-accessories brand with a flagship store in Pakistan.'],
    ['Anker Pakistan', 'anker-pakistan', 'tech-gadgets', 'https://ankershop.pk', 'Lahore', 'Charging and audio brand sold in Pakistan through a local store.'],
    ['SoundPEATS Pakistan', 'soundpeats-pakistan', 'tech-gadgets', 'https://soundpeats.com.pk', 'Karachi', 'Wireless-audio brand sold in Pakistan through a local store.'],
    ['Master MoltyFoam', 'master-moltyfoam', 'home-lifestyle', 'https://moltyfoam.com.pk', 'Lahore', 'Pakistani bedding brand selling foam mattresses and pillows.'],
    ['Diamond Supreme Foam', 'diamond-supreme-foam', 'home-lifestyle', 'https://www.diamondfoam.com', 'Lahore', 'Pakistani mattress and home-comfort brand.'],
    ['DuraFoam', 'durafoam', 'home-lifestyle', 'https://durafoam.com.pk', 'Pakistan', 'Pakistani mattress brand selling foam and spring mattresses.'],
    ['Cannon Primax Foam', 'cannon-primax-foam', 'home-lifestyle', 'https://cannonfoam.com', 'Lahore', 'Pakistani foam-mattress brand.'],
    ['Khas Stores', 'khas-stores', 'home-lifestyle', 'https://www.khasstores.com', 'Faisalabad', 'Pakistani textile and lifestyle retailer selling bedding and home linen.'],
    ['Bed & Bath', 'bed-bath', 'home-lifestyle', 'https://bedandbath.pk', 'Karachi', 'Pakistani home-lifestyle brand selling bedding, towels and bath products.'],
    ['CHEF Cookware', 'chef-cookware', 'home-lifestyle', 'https://www.majesticchef.pk', 'Wazirabad', 'Pakistani cookware brand selling pressure cookers and non-stick cookware.'],
    ['Sonex Nonstick', 'sonex-nonstick', 'home-lifestyle', 'https://www.sonex-nonstick.com', 'Gujranwala', 'Pakistani cookware manufacturer selling non-stick pots and pans.'],
    ['Master Celeste', 'master-celeste', 'home-lifestyle', 'https://www.celeste.com.pk', 'Lahore', 'Pakistani luxury mattress brand from Master Group.'],
    ['The Linen Company', 'the-linen-company', 'home-lifestyle', 'https://pk.thelinen.company', 'Pakistan', 'Bedding brand with Pakistan stores selling sheets, duvets and towels.'],
    ['Kitchen King', 'kitchen-king', 'home-lifestyle', 'https://www.kitchenking.com', 'Pakistan', 'Pakistani cookware manufacturer selling pressure cookers and non-stick cookware.'],
    ['Dolce Vita', 'dolce-vita', 'home-lifestyle', 'https://www.dolcevitamattresses.com', 'Lahore', 'Pakistani luxury mattress brand from Diamond Group.'],
    ['Citifom', 'citifom', 'home-lifestyle', 'https://www.citifoam.com', 'Pakistan', 'Pakistani foam-mattress brand from Diamond Group.'],
    ['Kalamkaar', 'kalamkaar', 'home-lifestyle', 'https://www.kalamkaar.com', 'Lahore', 'Pakistani furniture manufacturer selling handcrafted home furniture.'],
    ['YOCA', 'yoca', 'home-lifestyle', 'https://www.yocainc.com', 'Karachi', 'Pakistani luxury handcrafted furniture and home-furnishing brand.'],
    ['Unifoam', 'unifoam', 'home-lifestyle', 'https://unifoam.pk', 'Pakistan', 'Pakistani foam brand for mattresses, furniture and bedding.']
];

$palette = ['#7B2230', '#A8556B', '#8C6D5A', '#6B7B5E', '#4A5D6B', '#9C7A3C', '#715C8C'];
$messages = [];
$errors = [];
$done = false;

if (!extension_loaded('mongodb')) {
    $errors[] = 'PHP ki MongoDB extension lagi hui nahi hai. Pehle wo lagao, phir ye page refresh karo.';
} else {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $client = new MongoDB\Client(getenv('MONGO_URI') ?: ($_ENV['MONGO_URI'] ?? 'mongodb://127.0.0.1:27017'), [], ['serverSelectionTimeoutMS' => 3000]);
        $db = $client->selectDatabase(getenv('MONGO_DB') ?: ($_ENV['MONGO_DB'] ?? 'brandlist_db'));
        $db->command(['ping' => 1]);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $catIds = [];
            foreach ($db->categories->find([], ['typeMap' => ['root' => 'array', 'document' => 'array']]) as $cat) {
                $catIds[$cat['slug']] = $cat['_id'];
            }
            // Agar categories database mein hain hi nahi to pehle wo banao,
            // warna brands add nahi hote.
            $allCats = [
                ['Clothing & Fashion','clothing-fashion','shirt'],['Shoes & Footwear','shoes-footwear','shoe'],
                ['Beauty & Skincare','beauty-skincare','sparkles'],['Accessories','accessories','gem'],
                ['Food & Restaurants','food-restaurants','utensils'],['Grocery & Supermarkets','grocery-supermarkets','cart'],['Tech & Gadgets','tech-gadgets','phone'],['Home & Lifestyle','home-lifestyle','home'],
                ['Electronics','electronics','phone'],['Sports & Fitness','sports-fitness','dumbbell'],
                ['Kids & Baby','kids-baby','baby'],['International Brands','international-brands','globe'],
            ];
            foreach ($allCats as [$cname,$cslug,$cicon]) {
                if (!isset($catIds[$cslug])) {
                    $r = $db->categories->insertOne(['category_name'=>$cname,'slug'=>$cslug,'description'=>'','icon'=>$cicon,'created_at'=>new MongoDB\BSON\UTCDateTime(),'updated_at'=>new MongoDB\BSON\UTCDateTime()]);
                    $catIds[$cslug] = $r->getInsertedId();
                }
            }
            $added = 0;
            $already = 0;
            $i = 0;
            foreach ($newBrands as [$name, $slug, $catSlug, $website, $city, $desc]) {
                $i++;
                if (!isset($catIds[$catSlug])) { continue; }
                $existing = $db->brands->findOne(['slug' => $slug]);
                if ($existing && (($existing['source'] ?? '') === 'api')) {
                    // Ghalat API wala record (masalan Belgium wala Limelight)
                    // asal Pakistani brand se badal do.
                    $host = parse_url($website, PHP_URL_HOST);
                    $db->brands->updateOne(['_id' => $existing['_id']], ['$set' => [
                        'brand_name' => $name, 'description' => $desc,
                        'category_id' => $catIds[$catSlug],
                        'logo_url' => 'https://www.google.com/s2/favicons?domain=' . $host . '&sz=128',
                        'website' => $website, 'location' => $city, 'source' => 'local',
                        'updated_at' => new MongoDB\BSON\UTCDateTime(),
                    ], '$unset' => ['is_international' => '']]);
                    $added++; continue;
                }
                if ($existing) { $already++; continue; }
                $host = parse_url($website, PHP_URL_HOST);
                $db->brands->insertOne([
                    'brand_name' => $name,
                    'slug' => $slug,
                    'description' => $desc,
                    'category_id' => $catIds[$catSlug],
                    'logo' => ['initial' => strtoupper(substr($name, 0, 1)), 'color' => $palette[$i % count($palette)]],
                    'logo_url' => 'https://www.google.com/s2/favicons?domain=' . $host . '&sz=128',
                    'website' => $website,
                    'location' => $city,
                    'is_featured' => false,
                    'created_at' => new MongoDB\BSON\UTCDateTime(),
                    'updated_at' => new MongoDB\BSON\UTCDateTime(),
                ]);
                $added++;
            }
            $total = $db->brands->countDocuments();
            $messages[] = 'Naye brands add ho gaye: ' . $added;
            if ($already) { $messages[] = 'Pehle se mojood thay (duplicate nahi banaya): ' . $already; }
            $messages[] = 'Ab total brands: ' . $total;
            $messages[] = 'LAMA bhi add hai - search mein "lama" likh kar check karo.';
            $done = true;
        }
    } catch (Throwable $e) {
        $errors[] = 'MongoDB se connection nahi ho raha. Check karo MongoDB chal raha hai, phir page refresh karo. Asal error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="utf-8">
<title>BrandList - All Brands Update</title>
<style>
body{font-family:sans-serif;max-width:640px;margin:50px auto;padding:0 20px;line-height:1.7;color:#222}
button{background:#7B2230;color:#fff;border:0;padding:14px 28px;font-size:18px;border-radius:10px;cursor:pointer}
.ok{background:#e7f6e7;border:1px solid #8c8;padding:14px 18px;border-radius:10px}
.err{background:#fdeaea;border:1px solid #d88;padding:14px 18px;border-radius:10px}
a{color:#7B2230;font-weight:bold}
</style>
</head>
<body>
<h1>BrandList - All Brands Update</h1>
<?php foreach ($errors as $e): ?>
  <p class="err"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<?php if ($done): ?>
  <div class="ok">
    <p><strong>Mubarak ho! Saare brands add ho gaye.</strong></p>
    <ul><?php foreach ($messages as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?></ul>
  </div>
  <p>Ab website par search karke check karo:</p>
  <p><a href="search.php?q=lama">LAMA search karo</a> &nbsp;|&nbsp; <a href="brands.php">Saare brands dekho</a></p>
<?php elseif (empty($errors)): ?>
  <p>Ye update Pakistan ke <strong>177 aur brands</strong> add kar dega
  (LAMA समेत) taake search mein har brand mile. Jin brands par abhi sale
  nahi hai, un par <strong>"No Sale"</strong> likha aayega.
  Purane brands, deals aur tumhara admin account bilkul mehfooz rahenge.</p>
  <form method="post">
    <button type="submit">Saare Brands Add Karo</button>
  </form>
<?php endif; ?>
</body>
</html>
