<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sneaker - Your Ultimate Sneaker Destination</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom CSS for additional styles -->
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body class="antialiased">
    <!-- Combined Header and Hero Section -->
    <header class="header-hero-background text-white py-4 md:py-8 overflow-hidden rounded-b-xl">
        <!-- Navigation Bar - now inside the header -->
        <nav class="p-4 z-50">
            <div class="container mx-auto flex justify-between items-center header-hero-content">
                <a href="/" class="text-2xl font-bold text-white hover:text-gray-200 transition duration-200">Sneaker</a>
                <div class="space-x-8 hidden md:flex"> <!-- Hide on small screens, show on medium+ -->
                    <a href="/" class="text-white hover:text-gray-200 transition duration-200 font-medium">Home</a>
                    <a href="shop" class="text-white hover:text-gray-200 transition duration-200 font-medium">Shop</a>
                    <a href="men" class="text-white hover:text-gray-200 transition duration-200 font-medium">Men</a>
                    <a href="women" class="text-white hover:text-gray-200 transition duration-200 font-medium">Women</a>
                    <a href="contact" class="text-white hover:text-gray-200 transition duration-200 font-medium">Contact</a>
                </div>
                <div class="flex items-center space-x-6 header-hero-content">
                    <button class="text-white hover:text-gray-200 transition duration-200">
                        <i class="fas fa-search text-xl"></i>
                    </button>
                    <button class="text-white hover:text-gray-200 transition duration-200">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </button>
                    <!-- Hamburger menu for mobile -->
                    <button class="md:hidden text-white hover:text-gray-200 transition duration-200">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Hero Content - adjusted padding to account for nav -->
        <div class="container mx-auto flex flex-col md:flex-row items-center justify-between px-4 pt-16 pb-24 md:pt-24 md:pb-40 header-hero-content">
            <div class="md:w-1/2 text-center md:text-left mb-10 md:mb-0">
                <h1 class="text-5xl md:text-7xl font-extrabold leading-tight mb-6">Elevate Your Stride</h1>
                <p class="text-lg md:text-xl mb-10 opacity-90">Curated collection of premium sneakers for every journey.</p>
                <a href="#" class="bg-white text-gray-800 hover:bg-gray-200 px-10 py-4 rounded-full text-lg font-semibold transition duration-300 inline-block">Explore Collection</a>
            </div>
            <div class="md:w-1/2 flex justify-center md:justify-end">
                <!-- Image removed as it's now the background -->
            </div>
        </div>
    </header>
    <main class="container mx-auto px-4 py-16">
        <!-- Latest Arrivals Section -->
        <section class="mb-20">
            <h2 class="text-4xl font-bold text-gray-800 text-center mb-12">Latest Arrivals</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Product Card 1 -->
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden transform hover:shadow-lg transition duration-300">
                    <img src="https://images.complex.com/complex/image/upload/q_auto,f_auto,c_fill,ar_1.79,w_1400,g_auto/v1723831395/sanity-new/sub-buzz-768-1698850371-3-135819739.jpg" alt="Latest Sneaker 1" class="w-full h-64 object-cover transparent-img p-4">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Nike Air Max 2024</h3>
                        <p class="text-gray-600 mb-4 text-sm">Vibrant colors with ultimate comfort.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-gray-800">₱10,000.00</span>
                            <button class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 transition duration-300">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden transform hover:shadow-lg transition duration-300">
                    <img src="https://www.bimstoreph.com/cdn/shop/files/Screenshot-20230811_082237_Chrome.jpg?v=1691713443" alt="Latest Sneaker 2" class="w-full h-64 object-cover transparent-img p-4">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Jordan Retro Blue</h3>
                        <p class="text-gray-600 mb-4 text-sm">Classic design, modern appeal.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-gray-800">₱12,500.00</span>
                            <button class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 transition duration-300">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden transform hover:shadow-lg transition duration-300">
                    <img src="https://i.etsystatic.com/10775510/r/il/62f31b/3641220983/il_fullxfull.3641220983_8eau.jpg" alt="Latest Sneaker 3" class="w-full h-64 object-cover transparent-img p-4">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Air Force 1 Mint</h3>
                        <p class="text-gray-600 mb-4 text-sm">Fresh look for everyday wear.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-gray-800">₱8,500.00</span>
                            <button class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 transition duration-300">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Men's Collection Section -->
        <section class="mb-20">
            <h2 class="text-4xl font-bold text-gray-800 text-center mb-12">Men's Collection</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Product Card 4 -->
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden transform hover:shadow-lg transition duration-300">
                    <img src="https://sneakernews.com/wp-content/uploads/2024/12/nike-air-max-plus-hyper-blue-3.jpg?w=1200" alt="Men's Sneaker 1" class="w-full h-64 object-cover transparent-img p-4">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Nike Air Max Plus</h3>
                        <p class="text-gray-600 mb-4 text-sm">Dynamic style and supreme comfort.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-gray-800">₱9,500.00</span>
                            <button class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 transition duration-300">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 5 -->
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden transform hover:shadow-lg transition duration-300">
                    <img src="https://cdn.fleetfeet.com/a:2.4-f:cover-w:1440/assets/AdidasUltraboostMens.jpg?s=d7bb22ca" alt="Men's Sneaker 2" class="w-full h-64 object-cover transparent-img p-4">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Adidas Ultra Boost</h3>
                        <p class="text-gray-600 mb-4 text-sm">Unmatched cushioning and energy return.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-gray-800">₱11,000.00</span>
                            <button class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 transition duration-300">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 6 -->
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden transform hover:shadow-lg transition duration-300">
                    <img src="https://sneakernews.com/wp-content/uploads/2024/10/nike-air-max-90-black-grey-hot-lime-1.jpg?w=1200" alt="Men's Sneaker 3" class="w-full h-64 object-cover transparent-img p-4">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Nike Air Max 90 Black</h3>
                        <p class="text-gray-600 mb-4 text-sm">Iconic design, timeless appeal.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-gray-800">₱9,000.00</span>
                            <button class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 transition duration-300">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-10 rounded-t-xl">
        <div class="container mx-auto px-4 text-center">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-xl font-bold mb-2">Sneaker Haven</h3>
                    <p class="text-gray-400">Your one-stop shop for the freshest kicks.</p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">About Us</a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">Terms of Service</a>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-6 mt-6 text-gray-500">
                &copy; 2025 Sneaker All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
