<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Sneaker Haven</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom CSS for additional styles -->
    <link href="{{ asset('css/contact.css') }}" rel="stylesheet">
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff; /* Pure white background for minimalism */
            color: #333333; /* Soft dark grey for text */
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation Bar (consistent with other pages) -->
    <nav class="bg-white p-4 sticky top-0 z-50 rounded-b-lg border-b border-gray-100">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-gray-800 hover:text-gray-600 transition duration-200">Sneaker</a>
            <div class="space-x-8 hidden md:flex"> <!-- Hide on small screens, show on medium+ -->
                <a href="/" class="text-gray-700 hover:text-gray-900 transition duration-200 font-medium">Home</a>
                <a href="/shop" class="text-gray-700 hover:text-gray-900 transition duration-200 font-medium">Shop</a>
                <a href="/men" class="text-gray-700 hover:text-gray-900 transition duration-200 font-medium">Men</a>
                <a href="/women" class="text-gray-700 hover:text-gray-900 transition duration-200 font-medium">Women</a>
                <a href="/contact" class="text-gray-700 hover:text-gray-900 transition duration-200 font-medium">Contact</a>
            </div>
            <div class="flex items-center space-x-6">
                <button class="text-gray-700 hover:text-gray-900 transition duration-200">
                    <i class="fas fa-search text-xl"></i>
                </button>
                <button class="text-gray-700 hover:text-gray-900 transition duration-200">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </button>
                <!-- Hamburger menu for mobile -->
                <button class="md:hidden text-gray-700 hover:text-gray-900 transition duration-200">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-16">
        <h1 class="text-5xl font-extrabold text-gray-800 text-center mb-16">Get in Touch</h1>

        <section class="max-w-3xl mx-auto bg-white rounded-xl border border-gray-100 p-8 shadow-lg">
            <p class="text-lg text-gray-700 text-center mb-8">
                Have a question, comment, or just want to say hello? Fill out the form below and we'll get back to you as soon as possible.
            </p>

            <form action="#" method="POST" class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" id="name" name="name" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 transition duration-200">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 transition duration-200">
                </div>
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                    <input type="text" id="subject" name="subject"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 transition duration-200">
                </div>
                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                    <textarea id="message" name="message" rows="5" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 transition duration-200"></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="bg-gray-800 text-white px-8 py-3 rounded-full font-semibold hover:bg-gray-700 transition duration-300 shadow-md">Send Message</button>
                </div>
            </form>
        </section>

        <section class="max-w-3xl mx-auto mt-16 text-center text-gray-700">
            <h2 class="text-3xl font-bold mb-4">Find Us</h2>
            <p class="mb-2">P-Burgos Street Tacloban City, Philippines</p>
            <p class="mb-2">Email: <a href="mailto:info@sneaker.com" class="text-gray-700 hover:underline">info@sneakerhaven.com</a></p>
            <p>Phone: <a href="tel:+639123456789" class="text-gray-700 hover:underline">+63 912 345 6789</a></p>
        </section>
    </main>

    <!-- Footer (consistent with other pages) -->
    <footer class="bg-gray-900 text-white py-10 rounded-t-xl">
        <div class="container mx-auto px-4 text-center">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-xl font-bold mb-2">Sneaker</h3>
                    <p class="text-gray-400">Your one-stop shop for the freshest kicks.</p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">About Us</a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">Terms of Service</a>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-6 mt-6 text-gray-500">
                &copy; 2025 Sneaker. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
