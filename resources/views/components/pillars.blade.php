@php
$pillars = [
    [
        'title' => "Peacebuilding and Ethical Leadership",
        'icon' => "users",
        'description' => "Promote peace education and reconciliation through community dialogues, training programs, inter-ethnic youth forums, and institutional networks. Support government and civil society efforts for peace and social development. Foster ethical leadership among women and youth across all sectors.",
        'color' => "bg-blue-50 text-blue-600"
    ],
    [
        'title' => "Peace Education and Creation of a Knowledge Society",
        'icon' => "book-open",
        'description' => "Collaborate with government educational missions to enhance learning outcomes, digital literacy, and inclusive access. Establish Peace and Ethics Clubs in academic institutions. Provide scholarships and fellowships in peace, ethics, and social justice.",
        'color' => "bg-green-50 text-green-600"
    ],
    [
        'title' => "Advancing Wellbeing and Socio-Economic Empowerment",
        'icon' => "trending-up",
        'description' => "Advance wellbeing, social and economic empowerment, and inclusive development of all sections of society, with a special focus on tribals and economically weaker sections through advocacy, research, need-based interventions, and livelihood generation support.",
        'color' => "bg-yellow-50 text-yellow-600"
    ],
    [
        'title' => "Health Systems Support and Ethical Community Wellbeing",
        'icon' => "heart",
        'description' => "Undertake activities for the promotion of ethical, peaceful, and inclusive community health. Collaborate with health institutions, mobilise resources, establish community health centres, and conduct research on public health and social wellbeing.",
        'color' => "bg-red-50 text-red-600"
    ]
];
@endphp

<section id="pillars" class="py-20 bg-neutral">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 mb-4">Key Objectives</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Our work is driven by four main pillars designed to foster sustainable development and harmony.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($pillars as $index => $pillar)
                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow p-8 border border-gray-100 animate-on-scroll opacity-0 translate-y-4 transition-all duration-700 ease-out" style="transition-delay: {{ $index * 100 }}ms">
                    <div class="inline-flex items-center justify-center p-3 rounded-lg {{ $pillar['color'] }} mb-6">
                        <i data-lucide="{{ $pillar['icon'] }}" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $pillar['title'] }}</h3>
                    <p class="text-gray-600 leading-relaxed text-sm md:text-base">
                        {{ $pillar['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
