<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women's Collection - Sneaker Haven</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="antialiased">

    {{-- Data for women's products. This would come from your Controller in a real app. --}}
    @php
        $womensProducts = [
            ['name' => 'Nike Air Force 1 Shadow', 'description' => 'A playful twist on a classic design.', 'price' => '₱8,800.00', 'image' => 'https://pimpkicks.com.ph/cdn/shop/products/NikeAirForce1LowShadowSailFossilLightBoneWomen_s_1024x1024.jpg?v=1677657399'],
            ['name' => 'Adidas Gazelle Bold Pink', 'description' => 'Suede classic with a vibrant, bold look.', 'price' => '₱7,900.00', 'image' => 'https://assets.adidas.com/images/w_600,f_auto,q_auto/9fdfb502661e4b0697dbf3eb281c8249_9366/Gazelle_Bold_Shoes_Pink_ID3739_01_standard.jpg'],
            ['name' => 'Nike Dunk Low "Photon Dust"', 'description' => 'Sleek, minimalist, and versatile style.', 'price' => '₱9,200.00', 'image' => 'https://shoenami.com.ph/cdn/shop/files/DD1503-103-2.1.jpg?v=1687169808&width=800'],
            ['name' => 'New Balance 550 "Sea Salt"', 'description' => 'Vintage basketball style reborn for her.', 'price' => '₱9,500.00', 'image' => 'https://nb.scene7.com/is/image/NB/bbw550bb_nb_02_i?$pdpflexf2$&qlt=80&fmt=webp&wid=440&hei=440'],
            ['name' => 'Nike Cortez "Forrest Gump"', 'description' => 'Retro runner, perfect for a casual look.', 'price' => '₱6,500.00', 'image' => 'https://cdn-images.farfetch-contents.com/26/90/02/15/26900215_56911759_1000.jpg'],
            ['name' => 'Puma Cali Dream', 'description' => 'West Coast vibes with an elevated platform.', 'price' => '₱7,200.00', 'image' => 'https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_750,h_750/global/385597/01/sv01/fnd/PNA/fmt/png/Cali-Dream-Lth-Women\'s-Sneakers'],
            ['name' => 'On Cloud 5 "Rose"', 'description' => 'Lightweight comfort for all-day wear.', 'price' => '₱9,800.00', 'image' => 'https://images.ctfassets.net/hnk2vsx53n6l/4k4HN8A2hWjsfvcuhXTazU/297a8fc9be01178fd74940d2bfe99591/oss5gfkhu6srh9dzigfy.png?fm=webp'],
            ['name' => 'Veja Campo Chromefree', 'description' => 'Sustainable style with a clean aesthetic.', 'price' => '₱8,500.00', 'image' => 'https://pimpkicks.com.ph/cdn/shop/files/VejaCampoChromefreeLeatherWhiteAlmondWomen_s_240682f8-32ee-46da-b659-a88c6c0d1f33_grande.png?v=1712472125'],
        ];
    @endphp

    <nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md p-4 sticky top-0 z-50 border-b border-gray-200">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-gray-800 hover:text-gray-600 transition-colors">Sneaker Haven</a>
            
            <div class="space-x-8 hidden md:flex">
                <a href="/" class="text-gray-600 hover:text-gray-900 font-medium">Home</a>
                <a href="/shop" class="text-gray-600 hover:text-gray-900 font-medium">Shop</a>
                <a href="/men" class="text-gray-600 hover:text-gray-900 font-medium">Men</a>
                <a href="/women" class="text-gray-900 font-bold">Women</a>
                <a href="/contact" class="text-gray-600 hover:text-gray-900 font-medium">Contact</a>
            </div>

            <div class="flex items-center space-x-5">
                <button class="text-gray-600 hover:text-gray-900"><i class="fas fa-search text-lg"></i></button>
                <button class="text-gray-600 hover:text-gray-900"><i class="fas fa-shopping-cart text-lg"></i></button>
                <button @click="open = !open" class="md:hidden text-gray-600 hover:text-gray-900"><i class="fas fa-bars text-xl"></i></button>
            </div>
        </div>

        <div x-show="open" x-transition class="md:hidden mt-4">
            <a href="/" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Home</a>
            <a href="/shop" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Shop</a>
            <a href="/men" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Men</a>
            <a href="/women" class="block py-2 px-4 text-gray-900 font-semibold bg-gray-50 rounded">Women</a>
            <a href="/contact" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Contact</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 text-center mb-12">Women's Collection</h1>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            
            @foreach ($womensProducts as $product)
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden group">
                    <div class="overflow-hidden">
                        <a href="#">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300 ease-in-out">
                        </a>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 truncate">{{ $product['name'] }}</h3>
                        <p class="text-gray-500 mb-4 text-sm">{{ $product['description'] }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-gray-900">{{ $product['price'] }}</span>
                            <button class="bg-gray-800 text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-700 focus:ring-4 focus:ring-gray-300 transition-colors duration-300">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

        </section>
    </main>

    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4 text-center">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8">
                <div class="mb-6 md:mb-0">
                    <h3 class="text-xl font-bold mb-2">Sneaker Haven</h3>
                    <p class="text-gray-400">Your one-stop shop for the freshest kicks.</p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">About Us</a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 text-gray-500">
                &copy; {{ date('Y') }} Sneaker Haven. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>