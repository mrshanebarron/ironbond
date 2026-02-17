@extends('layouts.app')
@section('title', 'Programs')
@section('content')

<section class="relative pt-28 pb-16 lg:pt-36 px-6 lg:px-8 bg-navy-950 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=1600&q=80" alt="Programs" class="w-full h-full object-cover opacity-15">
    </div>
    <div class="relative max-w-7xl mx-auto">
        <span class="text-xs font-semibold uppercase tracking-widest text-bond-400">Our Programs</span>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-white mt-2 mb-4">Paths to stronger fatherhood</h1>
        <p class="text-navy-200 text-lg max-w-xl">Structured programs designed by therapists, led by mentors, and proven by results. Find the path that fits your season of fatherhood.</p>
    </div>
</section>

{{-- Dad Academy --}}
<section class="py-24 px-6 lg:px-8" id="dad-academy">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 px-3 py-1 bg-bond-100 rounded-full text-bond-700 text-xs font-semibold mb-4">Flagship Program</span>
                <h2 class="font-serif text-3xl font-bold text-navy-900 mb-4">Dad Academy</h2>
                <p class="text-navy-500 leading-relaxed mb-6">A 12-week transformational program that gives fathers practical tools for emotional intelligence, communication, discipline, and family leadership. Not theory — practice.</p>

                <div class="space-y-4 mb-8">
                    <h4 class="font-semibold text-navy-800 text-sm uppercase tracking-wider">What you'll learn</h4>
                    @foreach([
                        'Emotional regulation — for you and your children',
                        'Active listening and non-reactive communication',
                        'Age-appropriate discipline strategies',
                        'Building family rituals and traditions',
                        'Co-parenting with grace (married or separated)',
                        'Financial stewardship for your household',
                        'Processing your own childhood to break cycles',
                        'Creating a personal fatherhood mission statement',
                    ] as $item)
                        <div class="flex items-start gap-3 text-sm text-navy-600">
                            <svg class="w-5 h-5 text-bond-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                            {{ $item }}
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-6 text-sm text-navy-500 mb-8">
                    <div><span class="font-semibold text-navy-800">Duration:</span> 12 weeks</div>
                    <div><span class="font-semibold text-navy-800">Format:</span> In-person or virtual</div>
                    <div><span class="font-semibold text-navy-800">Cost:</span> Free (scholarship-funded)</div>
                </div>

                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm">Enroll in Dad Academy</a>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <img src="https://images.unsplash.com/photo-1476703993599-0035a21b17a9?w=800&q=80" alt="Dad Academy session" class="rounded-xl w-full aspect-[4/3] object-cover shadow-lg">
                <div class="grid grid-cols-3 gap-4 mt-4">
                    <div class="bg-iron-50 rounded-lg p-4 text-center">
                        <div class="font-serif font-bold text-2xl text-bond-600">94%</div>
                        <div class="text-navy-500 text-xs mt-1">completion rate</div>
                    </div>
                    <div class="bg-iron-50 rounded-lg p-4 text-center">
                        <div class="font-serif font-bold text-2xl text-bond-600">48</div>
                        <div class="text-navy-500 text-xs mt-1">cohorts graduated</div>
                    </div>
                    <div class="bg-iron-50 rounded-lg p-4 text-center">
                        <div class="font-serif font-bold text-2xl text-bond-600">4.9</div>
                        <div class="text-navy-500 text-xs mt-1">avg rating</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 lg:px-8"><hr class="border-iron-200"></div>

{{-- Father-Child Retreats --}}
<section class="py-24 px-6 lg:px-8" id="retreats">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 reveal">
                <img src="https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?w=800&q=80" alt="Father-child retreat" class="rounded-xl w-full aspect-[4/3] object-cover shadow-lg">
            </div>
            <div class="order-1 lg:order-2 reveal" style="transition-delay: 150ms">
                <h2 class="font-serif text-3xl font-bold text-navy-900 mb-4">Father-Child Retreats</h2>
                <p class="text-navy-500 leading-relaxed mb-6">Weekend adventures designed to strip away distractions and build memories that last a lifetime. Three days in nature with your child — hiking, campfires, workshops, and real conversation.</p>

                <div class="space-y-4 mb-8">
                    @foreach([
                        ['Friday Evening', 'Arrival, welcome dinner, icebreaker activities, and group bonfire.'],
                        ['Saturday', 'Morning hike, team challenges, parent-child workshops, creative projects, evening talent show.'],
                        ['Sunday', 'Reflection circle, commitment ceremony, farewell brunch, and departure.'],
                    ] as [$day, $desc])
                        <div class="flex gap-4">
                            <div class="shrink-0 w-28">
                                <span class="text-xs font-semibold text-bond-600 uppercase tracking-wider">{{ $day }}</span>
                            </div>
                            <p class="text-navy-500 text-sm leading-relaxed">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-6 text-sm text-navy-500 mb-8">
                    <div><span class="font-semibold text-navy-800">Frequency:</span> Quarterly</div>
                    <div><span class="font-semibold text-navy-800">Ages:</span> Children 5–17</div>
                    <div><span class="font-semibold text-navy-800">Cost:</span> Sliding scale ($50–$200)</div>
                </div>

                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm">Register for Next Retreat</a>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 lg:px-8"><hr class="border-iron-200"></div>

{{-- Mentorship Circles --}}
<section class="py-24 px-6 lg:px-8" id="mentorship">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <h2 class="font-serif text-3xl font-bold text-navy-900 mb-4">Mentorship Circles</h2>
                <p class="text-navy-500 leading-relaxed mb-6">Small groups of 6–8 fathers meeting weekly with a trained mentor. This is the engine of IronBond — a space where men can be honest about struggles, celebrate wins, and hold each other accountable.</p>

                <div class="bg-iron-50 rounded-xl p-6 mb-8">
                    <h4 class="font-semibold text-navy-800 mb-4">How circles work</h4>
                    <div class="space-y-3">
                        @foreach([
                            'Groups of 6–8 dads matched by age of children and life stage',
                            'Led by an IronBond-trained mentor (a Dad Academy graduate)',
                            'Weekly 90-minute sessions — in person or virtual',
                            'Structured topics: one week\'s homework feeds the next discussion',
                            'Confidentiality agreement — what\'s shared stays in the circle',
                            'Ongoing — no end date. The brotherhood continues as long as the group wants.',
                        ] as $item)
                            <div class="flex items-start gap-3 text-sm text-navy-600">
                                <span class="w-5 h-5 bg-bond-500 rounded-full flex items-center justify-center shrink-0 mt-0.5 text-white text-xs font-bold">{{ $loop->iteration }}</span>
                                {{ $item }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm">Join a Circle</a>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800&q=80" alt="Mentorship circle" class="rounded-xl w-full aspect-[4/3] object-cover shadow-lg">
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 lg:px-8"><hr class="border-iron-200"></div>

{{-- Community Events --}}
<section class="py-24 px-6 lg:px-8" id="events">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <h2 class="font-serif text-3xl font-bold text-navy-900">Community Events</h2>
            <p class="text-navy-500 mt-3 max-w-2xl mx-auto">Monthly gatherings that bring the whole IronBond family together. Low-pressure, high-connection.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['Father-Daughter Dance', 'An evening of music, photos, and memories. Our most popular annual event, held every February.', 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=600&q=80'],
                ['Sports Clinics', 'Saturday morning clinics where dads coach their kids in basketball, soccer, and flag football. No experience needed — just show up.', 'https://images.unsplash.com/photo-1461896836934-bd45ba6343b4?w=600&q=80'],
                ['Family Cookouts', 'Quarterly cookouts at local parks. Grills, games, and good company. Bring a dish, leave with a community.', 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=600&q=80'],
                ['Back-to-School Drive', 'Annual school supply drive and father-led mentoring day at partner schools.', 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&q=80'],
                ['Holiday Gift Workshop', 'December workshop where dads make handmade gifts for their children. Woodworking, crafts, and a lot of laughs.', 'https://images.unsplash.com/photo-1513542789411-b6a5d4f31634?w=600&q=80'],
                ['Fathers\' Prayer Breakfast', 'Monthly Saturday morning gathering — fellowship, food, and a space for spiritual reflection. All faiths welcome.', 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=600&q=80'],
            ] as [$title, $desc, $img])
                <div class="bg-white border border-iron-100 rounded-xl overflow-hidden shadow-sm reveal">
                    <img src="{{ $img }}" alt="{{ $title }}" class="w-full h-44 object-cover">
                    <div class="p-5">
                        <h3 class="font-serif font-bold text-navy-900 mb-2">{{ $title }}</h3>
                        <p class="text-navy-500 text-sm leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6 lg:px-8 bg-bond-500">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-serif text-3xl font-bold text-white mb-4">Ready to take the first step?</h2>
        <p class="text-bond-100 mb-8">Every program is free or sliding-scale. Cost should never keep a father from growing.</p>
        <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-white text-bond-700 font-semibold rounded-lg hover:bg-bond-50 transition-colors">Enroll Today</a>
    </div>
</section>

@endsection
