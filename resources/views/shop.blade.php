<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Sneaker Haven</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="{{ asset('css/shop.css') }}" rel="stylesheet">
</head>

<body class="antialiased">

    {{-- Data for products. In a real application, this would come from your Controller --}}
    @php
        $products = [
            ['name' => 'Nike Air Max 2024', 'description' => 'Vibrant colors with ultimate comfort.', 'price' => '₱10,000.00', 'image' => 'https://cdn.sanity.io/images/pu5wtzfc/production/812c6329cd8a38564511f62f445ee2110bba43c2-2000x1250.jpg'],
            ['name' => 'Jordan Retro Blue', 'description' => 'Classic design, modern appeal.', 'price' => '₱12,500.00', 'image' => 'https://sneakernews.com/wp-content/uploads/2022/12/air-jordan-1-retro-high-og-gs-true-blue-FD1437-410-8.jpg?w=1140'],
            ['name' => 'Air Force 1 Mint', 'description' => 'Fresh look for everyday wear.', 'price' => '₱8,500.00', 'image' => 'https://i.etsystatic.com/10775510/r/il/62f31b/3641220983/il_fullxfull.3641220983_8eau.jpg'],
            ['name' => 'Nike Air Max Plus', 'description' => 'Dynamic style and supreme comfort.', 'price' => '₱9,500.00', 'image' => 'https://images.complex.com/complex/image/upload/v1723839405/sanity-new/nike-air-max-plus-hyper-blue-lateral-134192110.jpg'],
            ['name' => 'Adidas Ultra Boost', 'description' => 'Unmatched cushioning and energy return.', 'price' => '₱11,000.00', 'image' => 'https://www.ubuy.com.ph/productimg/?image=aHR0cHM6Ly9tLm1lZGlhLWFtYXpvbi5jb20vaW1hZ2VzL0kvNzF1RndyU1VJeUwuX0FDX1NMMTUwMF8uanBn.jpg'],
            ['name' => 'Nike Air Max 90 Black', 'description' => 'Iconic design, timeless appeal.', 'price' => '₱9,000.00', 'image' => 'https://sneakernews.com/wp-content/uploads/2024/10/nike-air-max-90-black-grey-hot-lime-1.jpg'],
            ['name' => 'Puma RS-X Bold', 'description' => 'Chunky retro-futuristic design.', 'price' => '₱7,800.00', 'image' => 'https://www.puma-catchup.com/wp-content/uploads/2019/09/RS-X-Bold_H.jpg'],
            ['name' => 'New Balance 550', 'description' => 'Vintage basketball appeal.', 'price' => '₱9,500.00', 'image' => 'https://sneakernews.com/wp-content/uploads/2023/07/New-Balance-550-BB550PWG-3.jpg?w=1200'],
            ['name' => 'Converse Chuck 70', 'description' => 'Classic canvas, elevated comfort.', 'price' => '₱4,500.00', 'image' => 'https://m.media-amazon.com/images/I/61z0vurZ-yL._AC_SL1350_.jpg'],
            ['name' => 'Vans Old Skool Black', 'description' => 'Skate classic, iconic side stripe.', 'price' => '₱4,200.00', 'image' => 'https://images-cdn.ubuy.com.ph/636f3aa18f29bb69b67fbf95-vans-old-skool-blackwhite-low-suede.jpg'],
            ['name' => 'Reebok Classic', 'description' => 'Timeless style, everyday comfort.', 'price' => '₱5,800.00', 'image' => 'https://sneakernews.com/wp-content/uploads/2015/06/reebok-classic-leather-tiger-camo-black-gum-1.jpg?w=620&h=430&crop=1'],
            ['name' => 'Nike Dunk Low Panda', 'description' => 'Iconic black and white, versatile.', 'price' => '₱11,200.00', 'image' => 'https://sneakernews.com/wp-content/uploads/2024/10/nike-dunk-low-panda-2025.jpg?w=1200'],
        ];
    @endphp

    <nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md p-4 sticky top-0 z-50 border-b border-gray-200">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-gray-800 hover:text-gray-600 transition-colors">Sneaker</a>
            
            <div class="space-x-8 hidden md:flex">
                <a href="/" class="text-gray-600 hover:text-gray-900 font-medium">Home</a>
                <a href="/shop" class="text-gray-900 font-bold">Shop</a>
                <a href="/men" class="text-gray-600 hover:text-gray-900 font-medium">Men</a>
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
            <a href="/shop" class="block py-2 px-4 text-gray-900 font-semibold bg-gray-50 rounded">Shop</a>
            <a href="/men" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Men</a>
            <a href="/women" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Women</a>
            <a href="/contact" class="block py-2 px-4 text-gray-600 hover:bg-gray-100 rounded">Contact</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 text-center mb-12">Our Collection</h1>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            
            @foreach ($products as $product)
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
                &copy; {{ date('Y') }} Sneaker. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>