<?php
// Script to generate and save menu images locally
// Run this once to populate assets/menu/

$menu = [
    "Muhurtha Kaalai (Breakfast)" => [
        ["name"=>"Idli & Vada Sambar", "file"=>"idli_vada.jpg", "prompt"=>"authentic South Indian breakfast Idli Vada Sambar served on banana leaf"],
        ["name"=>"Ven Pongal & Chutney", "file"=>"pongal.jpg", "prompt"=>"South Indian Ven Pongal and Chutney breakfast banana leaf"],
        ["name"=>"Poori Masala", "file"=>"poori.jpg", "prompt"=>"South Indian Poori Masala breakfast"],
        ["name"=>"Filter Coffee", "file"=>"coffee.jpg", "prompt"=>"South Indian Kumbakonam Filter Coffee brass tumbler"],
        ["name"=>"Kesari", "file"=>"kesari.jpg", "prompt"=>"South Indian Rava Kesari sweet dessert orange color"]
    ],
    "Saiva Virundhu (Veg Lunch)" => [
        ["name"=>"Full Meals (Sambar, Rasam, Kootu, Poriyal)", "file"=>"meals.jpg", "prompt"=>"South Indian vegetarian full meals thali banana leaf feast variety rice"],
        ["name"=>"Veg Biryani & Raitha", "file"=>"veg_b.jpg", "prompt"=>"South Indian Veg Biryani and Raitha"],
        ["name"=>"Vatha Kuzhambu & Sutha Annam", "file"=>"vatha_kuzhambu.jpg", "prompt"=>"South Indian Vatha Kuzhambu rice"],
        ["name"=>"Curd Rice & Pickle", "file"=>"curd_rice.jpg", "prompt"=>"South Indian Curd Rice with pomegranate and pickle"],
        ["name"=>"Paal Payasam", "file"=>"payasam.jpg", "prompt"=>"South Indian Paal Payasam kheer in bowl"]
    ],
    "Asaiva Virundhu (Non-Veg)" => [
        ["name"=>"Mutton Biryani (Seeraga Samba)", "file"=>"mutton_b.jpg", "prompt"=>"South Indian Seeraga Samba Mutton Biryani Ambur style"],
        ["name"=>"Mutton Chukka Varuval", "file"=>"mutton_chukka.jpg", "prompt"=>"Chettinad Mutton Chukka Varuval spicy dry fry"],
        ["name"=>"Chicken 65", "file"=>"chicken65.jpg", "prompt"=>"Spicy Red Chicken 65 fried South Indian style"],
        ["name"=>"Nattu Kozhi Kuzhambu", "file"=>"nattu_kozhi.jpg", "prompt"=>"Village style Nattu Kozhi Kulambu spicy chicken curry"],
        ["name"=>"Madurai Parotta & Salna", "file"=>"parotta_salna.jpg", "prompt"=>"Madurai Parotta layered flaky with Salna gravy"],
        ["name"=>"Fish Fry (Vanjaram)", "file"=>"fish_fry.jpg", "prompt"=>"South Indian style Vanjaram Fish Fry spicy slice"]
    ],
    "Maalai Tiffin (Evening)" => [
        ["name"=>"Chilli Parotta", "file"=>"chilli_parotta.jpg", "prompt"=>"Spicy Chilli Parotta street food"],
        ["name"=>"Onion Bajji", "file"=>"bajji.jpg", "prompt"=>"South Indian Onion Bajji fried fritters"],
        ["name"=>"Medhu Vada", "file"=>"medhu_vada.jpg", "prompt"=>"South Indian Medhu Vada crispy donut"],
        ["name"=>"Masala Tea", "file"=>"tea.jpg", "prompt"=>"Hot Indian Masala Chai tea glass"]
    ],
    "International Buffet" => [
        ["name"=>"White Sauce Pasta", "file"=>"pasta.jpg", "prompt"=>"Creamy White Sauce Penne Pasta with broccoli"],
        ["name"=>"Veg Hakka Noodles", "file"=>"noodles.jpg", "prompt"=>"Vegetable Hakka Noodles Indo-Chinese style"],
        ["name"=>"Paneer Momos", "file"=>"momos.jpg", "prompt"=>"Steamed Paneer Momos with red chutney"],
        ["name"=>"Spring Rolls", "file"=>"spring_rolls.jpg", "prompt"=>"Crispy fried Spring Rolls vegetable filling"],
        ["name"=>"Cream of Mushroom Soup", "file"=>"soup.jpg", "prompt"=>"Cream of Mushroom Soup bowl"],
        ["name"=>"Gobi Manchurian Dry", "file"=>"manchurian.jpg", "prompt"=>"Cauliflower Gobi Manchurian Dry Indo-Chinese"]
    ]
];

echo "Generating images... This may take a moment.\n";

foreach ($menu as $category => $items) {
    echo "\nProcessing Category: $category\n";
    foreach ($items as $item) {
        $path = __DIR__ . "/assets/menu/" . $item['file'];
        if (file_exists($path)) {
            echo "  - Exists: " . $item['name'] . "\n";
            continue;
        }

        $prompt = urlencode($item['prompt'] . " professional food photography hd");
        $url = "https://image.pollinations.ai/prompt/$prompt?width=300&height=220&nologo=true&seed=" . rand(1, 9999);
        
        $imgData = file_get_contents($url);
        if ($imgData) {
            file_put_contents($path, $imgData);
            echo "  + Created: " . $item['name'] . "\n";
        } else {
            echo "  ! Failed: " . $item['name'] . "\n";
        }
    }
}
echo "\nDone! All images saved to assets/menu/.\n";
?>
