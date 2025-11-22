<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - Bodoland Foundation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/lucide@latest"></script>
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .animation-delay-200 {
            animation-delay: 0.2s;
        }
    </style>
</head>
<body class="antialiased font-sans text-gray-900 bg-gray-50">
    <x-navbar />

    <main class="relative min-h-screen flex items-center justify-center py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-green-50 via-white to-blue-50 overflow-hidden">
        <!-- Decorative background elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 opacity-40">
            <div class="absolute top-10 left-10 w-72 h-72 bg-green-200 rounded-full blur-3xl mix-blend-multiply animate-blob"></div>
            <div class="absolute top-10 right-10 w-72 h-72 bg-blue-200 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-200"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-indigo-200 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-400"></div>
        </div>

        <div class="max-w-6xl w-full relative z-10 animate-fade-in-up">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row">
                
                <!-- Left Panel: Contact Information (Dark) -->
                <div class="lg:w-2/5 bg-primary relative overflow-hidden p-10 text-white flex flex-col justify-between">
                    <!-- Decorative Circles -->
                    <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
                    
                    <div>
                        <h2 class="text-3xl font-serif font-bold mb-6">Contact Information</h2>
                        <p class="text-green-100 text-lg mb-10 leading-relaxed">
                            Fill up the form and our Team will get back to you within 24 hours.
                        </p>
                        
                        <div class="space-y-8">
                            <div class="flex items-start">
                                <i data-lucide="phone" class="h-6 w-6 text-green-300 mt-1"></i>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-green-200 uppercase tracking-wider">Phone</p>
                                    <p class="text-lg font-semibold">6001730031</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <i data-lucide="mail" class="h-6 w-6 text-green-300 mt-1"></i>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-green-200 uppercase tracking-wider">Email</p>
                                    <p class="text-lg font-semibold">bfsf@gmail.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <i data-lucide="map-pin" class="h-6 w-6 text-green-300 mt-1"></i>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-green-200 uppercase tracking-wider">Location</p>
                                    <p class="text-lg font-semibold">Bodoland Territorial Region, Assam</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex space-x-4">
                        <!-- Social Icons Placeholder -->
                        <a href="#" class="h-10 w-10 rounded-full bg-green-700/50 flex items-center justify-center hover:bg-green-600 transition-colors">
                            <i data-lucide="facebook" class="h-5 w-5"></i>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full bg-green-700/50 flex items-center justify-center hover:bg-green-600 transition-colors">
                            <i data-lucide="twitter" class="h-5 w-5"></i>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full bg-green-700/50 flex items-center justify-center hover:bg-green-600 transition-colors">
                            <i data-lucide="instagram" class="h-5 w-5"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Panel: Contact Form (White) -->
                <div class="lg:w-3/5 p-10 lg:p-16 bg-white">
                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                            <div class="relative">
                                <input type="text" name="first-name" id="first-name" class="peer block w-full border-b-2 border-gray-300 bg-transparent py-2.5 text-gray-900 focus:border-primary focus:outline-none placeholder-transparent" placeholder="First Name">
                                <label for="first-name" class="absolute left-0 -top-3.5 text-sm text-gray-600 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-2 peer-focus:-top-3.5 peer-focus:text-gray-600 peer-focus:text-sm">First Name</label>
                            </div>
                            <div class="relative">
                                <input type="text" name="last-name" id="last-name" class="peer block w-full border-b-2 border-gray-300 bg-transparent py-2.5 text-gray-900 focus:border-primary focus:outline-none placeholder-transparent" placeholder="Last Name">
                                <label for="last-name" class="absolute left-0 -top-3.5 text-sm text-gray-600 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-2 peer-focus:-top-3.5 peer-focus:text-gray-600 peer-focus:text-sm">Last Name</label>
                            </div>
                        </div>

                        <div class="relative">
                            <input type="email" name="email" id="email" class="peer block w-full border-b-2 border-gray-300 bg-transparent py-2.5 text-gray-900 focus:border-primary focus:outline-none placeholder-transparent" placeholder="Email Address">
                            <label for="email" class="absolute left-0 -top-3.5 text-sm text-gray-600 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-2 peer-focus:-top-3.5 peer-focus:text-gray-600 peer-focus:text-sm">Email Address</label>
                        </div>

                        <div class="relative">
                            <input type="text" name="subject" id="subject" class="peer block w-full border-b-2 border-gray-300 bg-transparent py-2.5 text-gray-900 focus:border-primary focus:outline-none placeholder-transparent" placeholder="Subject">
                            <label for="subject" class="absolute left-0 -top-3.5 text-sm text-gray-600 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-2 peer-focus:-top-3.5 peer-focus:text-gray-600 peer-focus:text-sm">Subject</label>
                        </div>

                        <div class="relative">
                            <textarea name="message" id="message" rows="4" class="peer block w-full border-b-2 border-gray-300 bg-transparent py-2.5 text-gray-900 focus:border-primary focus:outline-none placeholder-transparent" placeholder="Message"></textarea>
                            <label for="message" class="absolute left-0 -top-3.5 text-sm text-gray-600 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-2 peer-focus:-top-3.5 peer-focus:text-gray-600 peer-focus:text-sm">Message</label>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="inline-flex justify-center items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                Send Message
                                <i data-lucide="send" class="ml-2 h-4 w-4"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="mt-12 text-center">
                 <a href="/" class="inline-flex items-center text-base font-medium text-gray-600 hover:text-primary transition-colors group">
                    <i data-lucide="arrow-left" class="mr-2 h-5 w-5 transform group-hover:-translate-x-1 transition-transform"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </main>

    <x-footer />
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
