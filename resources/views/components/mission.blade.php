<section id="mission" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <div class="animate-on-scroll opacity-0 translate-y-4 transition-all duration-700 ease-out">
                <h2 class="text-3xl font-serif font-bold text-gray-900 mb-6">Our Core Purpose</h2>
                <div class="w-24 h-1 bg-accent mx-auto mb-8 rounded-full"></div>
                <p class="text-xl text-gray-600 leading-relaxed italic">
                    "The NGO is formed for promoting charitable and not-for-profit objectives, aligned with the development priorities of the Bodoland Territorial Region (BTR) and the universal mission for peace, ethics, and inclusive progress."
                </p>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-4');
                    observer.unobserve(entry.target);
                }
            });
        });

        document.querySelectorAll('.animate-on-scroll').forEach((el) => {
            observer.observe(el);
        });
    });
</script>
