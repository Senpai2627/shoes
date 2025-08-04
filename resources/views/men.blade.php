<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Collection - Sneaker Haven</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="antialiased">

    {{-- Data for men's products. In a real application, this would come from your Controller. --}}
    @php
        $mensProducts = [
            ['name' => 'Nike Air Max Plus', 'description' => 'Dynamic style and supreme comfort.', 'price' => '₱9,500.00', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTAfzmM4RBnENaBKMUKQeGJeyKjuET3xAu-7Q&s'],
            ['name' => 'Adidas Ultra Boost', 'description' => 'Unmatched cushioning & energy return.', 'price' => '₱11,000.00', 'image' => 'https://cdn.fleetfeet.com/a:1.3333333333333-f:cover-w:1200/assets/AdidasUltraboostMens.jpg?s=74d2f302'],
            ['name' => 'Puma RS-X Bold', 'description' => 'Chunky retro-futuristic design.', 'price' => '₱7,800.00', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNso0_-8XsGE2XKGeuqOq10sUgIRt5uRue0w&s'],
            ['name' => 'Nike Air Max 90 Black', 'description' => 'Iconic design, timeless appeal.', 'price' => '₱9,000.00', 'image' => 'https://sneakernews.com/wp-content/uploads/2024/10/nike-air-max-90-black-grey-hot-lime-1.jpg?w=1200'],
            ['name' => 'Jordan 1 Mid Blue', 'description' => 'Iconic silhouette, fresh colorway.', 'price' => '₱13,000.00', 'image' => 'https://sneakernews.com/wp-content/uploads/2024/09/air-jordan-1-mid-white-legend-blue-fz2142-114-1.jpg?w=780&h=550&crop=1'],
            ['name' => 'Vans Old Skool', 'description' => 'Classic skate shoe, timeless style.', 'price' => '₱4,200.00', 'image' => 'https://imgix.bustle.com/fatherly/2022/05/vansoldskool.jpg?w=768&h=384&fit=crop&crop=focalpoint&fp-x=0.5933&fp-y=0.5467'],
            ['name' => 'Nike Air Zoom', 'description' => 'Responsive cushioning for performance.', 'price' => '₱10,500.00', 'image' => 'https://believeintherun.com/wp-content/uploads/2020/10/Nike-Air-Zoom-Tempo-Next-feature-left.jpg'],
            ['name' => 'Lifestyle Sneaker', 'description' => 'Comfort and style for everyday wear.', 'price' => '₱8,000.00', 'image' => 'https://imgix.bustle.com/uploads/image/2024/5/20/2b9f8836/shoes.jpg?w=1200&h=1000&fit=crop&crop=faces'],
        ];
    @endphp

    <nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md p-4 sticky top-0 z-50 border-b border-gray-200">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-gray-800 hover:text-gray-600 transition-colors">Sneaker</a>
            
            <div class="space-x-8 hidden md:flex">
                <a href="/" class="text-gray-600 hover:text-gray-900 font-medium">Home</a>
                <a href="/shop" class="text-gray-600 hover:text-gray-900 font-medium">Shop</a>
                <a href="/men" class="text-gray-900 font-bold">Men</a>
                <a href="/women" class="text-gray-600 hover:text-gray-900 font-medium">Women</a>
                <a href="/contact" class="text-gray-600 hover:text-gray-900 font-medium">Contact</a>
            </div>

            <div class="flex items-center space-x-5">
                <button class="text-gray-600 hover:text-gray-900">
                    <i class="fas fa-search text-lg"></i>
                </button>
                <button class="text-gray-600 hover:text-gray-900">
                    <i class="fas fa-shopping-cart text-lg"></i>
                </button>
                <button @click="open = !open" class="md:hidden text-gray-600 hover:text-gray-900">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <div x-show="open" x-transition class="md:hidden mt-4">
            <a href="/" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Home</a>
            <a href="/shop" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Shop</a>
            <a href="/men" class="block py-2 px-4 text-gray-900 font-semibold bg-gray-50 rounded">Men</a>
            <a href="/women" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Women</a>
            <a href="/contact" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Contact</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 text-center mb-12">Men's Collection</h1>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            
            @foreach ($mensProducts as $product)
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden group">
                    <div class="overflow-hidden">
                        <a href="#"> <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300 ease-in-out">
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
                    <h3 class="text-xl font-bold mb-2">Sneaker</h3>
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