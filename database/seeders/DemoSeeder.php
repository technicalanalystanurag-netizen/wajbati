<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Favourite;
use App\Models\Image;
use App\Models\Meal;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('DemoSeeder cannot be executed in production environment.');
        }

        // Clean old dummy data safely via Eloquent forceDelete
        OrderItem::query()->delete();
        OrderStatusHistory::query()->delete();
        Order::query()->delete();
        Rating::query()->delete();
        Favourite::query()->delete();
        Image::where('imageable_type', Meal::class)->delete();
        Meal::withTrashed()->forceDelete();
        User::withTrashed()->where('role', 'chef')->whereNotIn('email', [
            'khalil@wajbati.com',
            'ahmed@wajbati.com',
            'sarah@wajbati.com',
            'mohammed@wajbati.com',
        ])->forceDelete();

        // Standard categories
        $traditionalCat = Category::firstOrCreate(['name' => 'पारंपरिक']);
        $orientalCat = Category::firstOrCreate(['name' => 'पूर्वी']);
        $sweetsCat = Category::firstOrCreate(['name' => 'मिठाई']);
        $fastFoodCat = Category::firstOrCreate(['name' => 'फास्ट फूड']);
        $westernCat = Category::firstOrCreate(['name' => 'पश्चिमी']);

        $demoPassword = env('DEMO_PASSWORD', 'Password123!');

        // 4 Authentic Palestinian Home Chefs & 7 Handcrafted Meals
        $chefsData = [
            [
                'name' => 'खलील',
                'email' => 'khalil@wajbati.com',
                'kitchen_name' => 'खलील की पारंपरिक रसोई',
                'phone' => '0599111222',
                'address' => 'यरूशलम - पुराना शहर',
                'bio' => 'पारंपरिक व्यंजन और ताऊन ईंट की रोटी पर बनी देसी रोटियों की विशेषज्ञ शेफ, प्रामाणिक फ़िलिस्तीनी जैतून तेल और विरासत की मसालों के साथ।',
                'meals' => [
                    [
                        'name' => 'फ़िलिस्तीनी मुसखन ताऊन की रोटी पर',
                        'category_id' => $traditionalCat->id,
                        'description' => 'लाल प्याज़ में मरने का मसाला और जैतून तेल में मसला हुआ मुर्ग़ा, ताज़ी ताऊन की रोटी पर, पूरी तरह भुना हुआ प्याज़, भुने हुए बादाम और पिस्ता तथा तह जमी हुई मलाई के साथ।',
                        'price' => 45.00,
                        'number_persons' => 4,
                        'prep_time_minutes' => 60,
                        'is_available' => true,
                        'image_path' => 'meals/musakhan.jpg',
                        'review' => 'मुसखन अपने असली स्वाद में - सुमैक, जैतून तेल और ताऊन की रोटी की खुशबू कमाल की है!',
                    ],
                    [
                        'name' => 'घर के तरीके से मिश्रित महशी',
                        'category_id' => $traditionalCat->id,
                        'description' => 'एक शानदार घरेलू सामग्री - कच्चा लोकी, बैंगन, प्याज़ और शिमला मिर्च जो मसालेदार चावल और ताज़ा कीमी मीट से भरे हैं, तथा पुदीना और लहसन वाली स्वादिष्ट टमाटर सॉस में पकाए गए हैं।',
                        'price' => 38.00,
                        'number_persons' => 3,
                        'prep_time_minutes' => 75,
                        'is_available' => true,
                        'image_path' => 'meals/mahshi.jpg',
                        'review' => 'महशी एकदम गले लगने वाले हैं, सॉस बनाने का तरीका कमाल का है और घर का काम साफ़-सुथरा है।',
                    ],
                ],
            ],
            [
                'name' => 'अहमद',
                'email' => 'ahmed@wajbati.com',
                'kitchen_name' => 'अहमद शेफ की शावर्नी और रसोई',
                'phone' => '0599222333',
                'address' => 'नाब्लस - रफ़ीदिया स्ट्रीट',
                'bio' => 'कच्चे कोयले पर तैयार बारबेक्यू और तेज़ पूर्वी व्यंजनों के विशेषज्ञ, गुप्त मसालों और रोज़ ताज़ा देसी मीट के साथ।',
                'meals' => [
                    [
                        'name' => 'ताज़ी सब्ज़ियों के साथ शिश कबाब',
                        'category_id' => $orientalCat->id,
                        'description' => 'मसालेदार बारीक लाम का ताज़ा मीट, कोयले पर भुना हुआ, और भुनी हुई सब्ज़ियों का चुनाव - कच्चा लोकी, शिमला मिर्च, प्याज़ और नींबू के टुकड़े।',
                        'price' => 50.00,
                        'number_persons' => 2,
                        'prep_time_minutes' => 35,
                        'is_available' => true,
                        'image_path' => 'meals/shish-kebab.png',
                        'review' => 'कबाब बिल्कुल नरम और बेहतरीन मसालेदार है, कोयले की बारबेक्यू की खुशबू साफ़ दिख रही है।',
                    ],
                    [
                        'name' => 'मसालेदार कुरकुरे ग्रिल्ड चिकन विंग्स',
                        'category_id' => $fastFoodCat->id,
                        'description' => 'आँच पर भुने गए चिकन विंग्स, तीखी सॉस और धुएँ वाले मसालों के साथ, हाउस सॉस, नींबू के टुकड़े और कुरकुरे आलू के साथ।',
                        'price' => 28.00,
                        'number_persons' => 2,
                        'prep_time_minutes' => 30,
                        'is_available' => true,
                        'image_path' => 'meals/spicy-wings.jpg',
                        'review' => 'विंग्स बहुत तीखे और कुरकुरे हैं, हॉट सॉस एकदम सही बना है।',
                    ],
                ],
            ],
            [
                'name' => 'सारा',
                'email' => 'sarah@wajbati.com',
                'kitchen_name' => 'सारा का बेक हाउस किचन',
                'phone' => '0599333444',
                'address' => 'रामल्लाह - अल-तैरा',
                'bio' => 'आधुनिक रसोई जो पत्थर की भट्ठी पर पकी इतालवी ब्रेड और पिज़्ज़ा, स्वस्थ सलाद और ताज़ा हल्के व्यंजन परोसती है।',
                'meals' => [
                    [
                        'name' => 'पत्थर पर बनी इतालवी मार्गेरिटा पिज़्ज़ा',
                        'category_id' => $fastFoodCat->id,
                        'description' => 'प्राकृतिक रूप से खमीर उठाया गया इतालवी नेआपोलिटन डो, पत्थर पर बना हुआ, ताज़ी टमाटर सॉस, मोत्ज़ारेला चीज़ और ताज़ी बेसिल के साथ, तथा एक्स्ट्रा वर्जिन जैतून तेल के साथ।',
                        'price' => 32.00,
                        'number_persons' => 2,
                        'prep_time_minutes' => 25,
                        'is_available' => true,
                        'image_path' => 'meals/margherita-pizza.jpg',
                        'review' => 'असली नेआपोलिटन पिज़्ज़ा! किनारे पतले और हल्के कुरकुरे हैं और चीज़ बहुत बढ़िया है।',
                    ],
                    [
                        'name' => 'ग्रिल्ड चिकन सीज़र सलाद',
                        'category_id' => $westernCat->id,
                        'description' => 'मसालेदार और ग्रिल्ड चिकन ब्रेस्ट के टुकड़े, कुरकुरे लेटस, इतालवी पार्मेज़ान चीज़, चेरी टमाटर और टोस्टेड ब्रेड के साथ, हाउस सीज़र ड्रेसिंग के साथ।',
                        'price' => 26.00,
                        'number_persons' => 1,
                        'prep_time_minutes' => 20,
                        'is_available' => true,
                        'image_path' => 'meals/caesar-salad.jpg',
                        'review' => 'ताज़ी सलाद और ग्रिल्ड चिकन बहुत नरम है, ड्रेसिंग हल्की और स्वादिष्ट है।',
                    ],
                ],
            ],
            [
                'name' => 'मोहम्मद',
                'email' => 'mohammed@wajbati.com',
                'kitchen_name' => 'शेफ मोहम्मद की मिठाइयाँ',
                'phone' => '0599444555',
                'address' => 'नाब्लस - मुख्य चौराहा',
                'bio' => 'पूर्वी मिठाइयों के निर्माता, विशेष रूप से नाबलूसी कनाफे, देसी घी और मूल नाबलूसी चीज़ के साथ, तथा शानदार चीनी में डुबे मीठे पकवान।',
                'meals' => [
                    [
                        'name' => 'देसी चीज़ वाली नाबलूसी कनाफे',
                        'category_id' => $sweetsCat->id,
                        'description' => 'सुनहरी और कुरकुरी नाबलूसी कनाफे, पिघली मीठी अक्कावी देसी चीज़ से भरी, गुलाब जल की खुशबूदार चीनी में डूबी और बारीक पिस्ता से सजी।',
                        'price' => 22.00,
                        'number_persons' => 2,
                        'prep_time_minutes' => 25,
                        'is_available' => true,
                        'image_path' => 'meals/knafeh.jpg',
                        'review' => 'असली नाबलूसी कनाफे, जिसे देने से नहीं लगता! चीज़ खींचती है, कुरकुरी है और चीनी संतुलित है।',
                    ],
                ],
            ],
        ];

        // Seed a verified customer for initial authentic reviews
        $customer = User::firstOrCreate(
            ['email' => 'customer@wajbati.local'],
            [
                'name' => 'ग्राहक उमर',
                'password' => Hash::make($demoPassword),
                'phone' => '0599000111',
                'email_verified_at' => now(),
            ]
        );

        foreach ($chefsData as $cData) {
            $chef = User::firstOrNew(['email' => $cData['email']]);
            $chef->name = $cData['name'];
            $chef->password = Hash::make($demoPassword);
            $chef->phone = $cData['phone'];
            $chef->kitchen_name = $cData['kitchen_name'];
            $chef->address = $cData['address'];
            $chef->bio = $cData['bio'];
            $chef->email_verified_at = now();
            $chef->role = 'chef';
            $chef->save();

            foreach ($cData['meals'] as $mData) {
                $meal = Meal::updateOrCreate(
                    [
                        'name' => $mData['name'],
                        'chef_id' => $chef->id,
                    ],
                    [
                        'category_id' => $mData['category_id'],
                        'description' => $mData['description'],
                        'price' => $mData['price'],
                        'number_persons' => $mData['number_persons'],
                        'prep_time_minutes' => $mData['prep_time_minutes'],
                        'is_available' => $mData['is_available'],
                    ]
                );

                // Attach exact meal image
                Image::updateOrCreate(
                    [
                        'imageable_id' => $meal->id,
                        'imageable_type' => Meal::class,
                    ],
                    [
                        'image_path' => $mData['image_path'],
                    ]
                );

                // Attach realistic rating & review
                Rating::updateOrCreate(
                    [
                        'user_id' => $customer->id,
                        'meal_id' => $meal->id,
                    ],
                    [
                        'chef_id' => $chef->id,
                        'star' => 5,
                        'body' => $mData['review'],
                    ]
                );
            }
        }
    }
}
