<nav x-data="{ isOpen: false }" class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <i data-lucide="heart-handshake" class="h-8 w-8 text-primary"></i>
                <span class="ml-2 font-serif font-bold text-xl text-gray-800 tracking-tight">
                    Bodoland Foundation
                </span>
            </div>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="#home" class="text-gray-600 hover:text-primary transition-colors">Home</a>
                <a href="#mission" class="text-gray-600 hover:text-primary transition-colors">Mission</a>
                <a href="#pillars" class="text-gray-600 hover:text-primary transition-colors">Key Pillars</a>
                <a href="mailto:bodolandfoundation@gmail.com" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors flex items-center gap-2">
                    <span>Get Involved</span>
                </a>
            </div>

            <div class="md:hidden flex items-center">
                <button @click="isOpen = !isOpen" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                    <i x-show="!isOpen" data-lucide="menu" class="h-6 w-6"></i>
                    <i x-show="isOpen" data-lucide="x" class="h-6 w-6" style="display: none;"></i>
                </button>
            </div>
        </div>
    </div>


    <!-- Mobile menu -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white border-t" style="display: none;">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="#home" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Home</a>
            <a href="#mission" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Mission</a>
            <a href="#pillars" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Key Pillars</a>
            {{-- <a href="/contact" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Contact</a> --}}
        </div>
    </div>
</nav>
