<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Starters
            [
                'name' => 'Smoked Paneer Tikka',
                'description' => 'Char-grilled cottage cheese cubes marinated in hung curd, Kashmiri chilli, and aromatic tandoori spices.',
                'price' => 310.00,
                'category' => 'Starters',
                'image_url' => 'https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Tandoori Murgh Malai Kebab',
                'description' => 'Melt-in-the-mouth chicken morsels infused with cream cheese, green cardamom, and charred butter.',
                'price' => 360.00,
                'category' => 'Starters',
                'image_url' => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?auto=format&fit=crop&w=800&q=80',
                'is_veg' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Crispy Lotus Stem Honey Chilli',
                'description' => 'Thinly sliced lotus stem wok-tossed with roasted sesame, spring onions, and burnt garlic glaze.',
                'price' => 275.00,
                'category' => 'Starters',
                'image_url' => 'https://images.unsplash.com/photo-1541529086526-db283c563270?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Amritsari Fish Fry',
                'description' => 'Crispy ajwain-scented river sole fillets served with zesty mint-coriander chutney.',
                'price' => 390.00,
                'category' => 'Starters',
                'image_url' => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?auto=format&fit=crop&w=800&q=80',
                'is_veg' => false,
                'is_available' => true,
            ],

            // Mains
            [
                'name' => 'Old Delhi Butter Chicken',
                'description' => 'Tandoor-roasted chicken simmered in velvety tomato-fenugreek makhani gravy finished with white butter.',
                'price' => 440.00,
                'category' => 'Mains',
                'image_url' => 'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=800&q=80',
                'is_veg' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Royal Dal Bukhara',
                'description' => 'Slow-simmered whole black lentils cooked overnight over charcoal with tomato puree and fresh cream.',
                'price' => 320.00,
                'category' => 'Mains',
                'image_url' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Paneer Lababdar',
                'description' => 'Soft paneer batons folded into a rich, spiced onion-tomato cashew gravy with roasted bell peppers.',
                'price' => 350.00,
                'category' => 'Mains',
                'image_url' => 'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Rajasthani Laal Maas',
                'description' => 'Fiery slow-braised mutton curry prepared with Mathania red chillies, garlic, and smoked cloves.',
                'price' => 520.00,
                'category' => 'Mains',
                'image_url' => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=800&q=80',
                'is_veg' => false,
                'is_available' => true,
            ],

            // Biryani & Rice
            [
                'name' => 'Hyderabadi Chicken Dum Biryani',
                'description' => 'Long-grain saffron basmati layered with spiced chicken, caramelized onions, and mint; served with mirchi ka salan.',
                'price' => 420.00,
                'category' => 'Biryani & Rice',
                'image_url' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=800&q=80',
                'is_veg' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Subz Nizami Tarkari Biryani',
                'description' => 'Fragrant basmati rice steamed on dum with seasonal vegetables, rose water, saffron, and burani raita.',
                'price' => 340.00,
                'category' => 'Biryani & Rice',
                'image_url' => 'https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Jeera & Roasted Cashew Pulao',
                'description' => 'Fluffy aged basmati tempered with toasted cumin seeds, desi ghee, and golden cashews.',
                'price' => 230.00,
                'category' => 'Biryani & Rice',
                'image_url' => 'https://images.unsplash.com/photo-1596797038530-2c107229654b?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],

            // Breads
            [
                'name' => 'Truffle Butter Garlic Naan',
                'description' => 'Blistered clay-oven flatbread brushed with roasted garlic confit, truffle butter, and sea salt.',
                'price' => 95.00,
                'category' => 'Breads',
                'image_url' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Flaky Lachha Paratha',
                'description' => 'Multi-layered whole wheat tandoori bread crisp on the outside and soft inside.',
                'price' => 75.00,
                'category' => 'Breads',
                'image_url' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Cheese & Chilli Kulcha',
                'description' => 'Stuffed leavened bread baked crisp in the tandoor with aged cheddar, green chillies, and coriander.',
                'price' => 130.00,
                'category' => 'Breads',
                'image_url' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],

            // Beverages
            [
                'name' => 'Alphonso Mango Lassi',
                'description' => 'Chilled probiotic yogurt smoothie blended with Ratnagiri Alphonso mango pulp and crushed pistachios.',
                'price' => 160.00,
                'category' => 'Beverages',
                'image_url' => 'https://images.unsplash.com/photo-1527661591475-527312dd65f5?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Smoked Masala Shikanji',
                'description' => 'Sparkling limeade spiced with roasted cumin, black salt, mint leaves, and a hint of ginger.',
                'price' => 120.00,
                'category' => 'Beverages',
                'image_url' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],

            // Desserts
            [
                'name' => 'Warm Gulab Jamun Cheesecake',
                'description' => 'Cardamom-infused baked cheesecake topped with syrup-soaked gulab jamun and saffron dust.',
                'price' => 240.00,
                'category' => 'Desserts',
                'image_url' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Saffron Pistachio Rasmalai',
                'description' => 'Delicate cottage cheese dumplings soaked in chilled saffron-cardamom reduced milk.',
                'price' => 195.00,
                'category' => 'Desserts',
                'image_url' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=800&q=80',
                'is_veg' => true,
                'is_available' => true,
            ],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
