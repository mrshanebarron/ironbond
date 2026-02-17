@extends('layouts.app')
@section('title', 'Home')
@section('content')

{{-- Hero --}}
<section class="relative min-h-[90vh] flex items-center bg-navy-950 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1536640712-4d4c36ff0e4e?w=1600&q=80" alt="Father and child" class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-navy-950 via-navy-950/80 to-transparent"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-32">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-bond-500/20 border border-bond-500/30 rounded-full text-bond-300 text-xs font-semibold uppercase tracking-widest mb-6">
                <span class="w-1.5 h-1.5 bg-bond-400 rounded-full"></span>
                Building stronger families since 2018
            </span>
            <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-[1.1] mb-6">
                Every child deserves a <span class="text-bond-400">present</span> father.
            </h1>
            <p class="text-lg text-navy-200 leading-relaxed mb-8 max-w-lg">IronBond empowers fathers with the skills, community, and support they need to show up — fully and consistently — for their families.</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('programs') }}" class="px-7 py-3.5 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors">Explore Our Programs</a>
                <a href="{{ route('about') }}" class="px-7 py-3.5 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-colors">Our Story</a>
            </div>
        </div>
    </div>
</section>

{{-- Impact Stats --}}
<section class="py-6 bg-bond-500">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach([
                ['2,400+', 'Fathers Served'],
                ['35', 'Cities Reached'],
                ['94%', 'Completion Rate'],
                ['12,000+', 'Volunteer Hours'],
            ] as [$stat, $label])
                <div>
                    <div class="text-2xl md:text-3xl font-serif font-bold text-white">{{ $stat }}</div>
                    <div class="text-bond-100 text-xs font-semibold uppercase tracking-wider mt-1">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Mission Statement --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Our Mission</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy-900 mt-2 mb-6">Fatherhood isn't a role you fill. It's a bond you build.</h2>
                <p class="text-navy-500 leading-relaxed mb-4">Too many fathers feel isolated, underprepared, or disconnected from the families they love. IronBond exists to change that. Through structured programs, mentorship, and a brotherhood of accountability, we help dads develop the emotional intelligence, parenting skills, and personal resilience they need to thrive.</p>
                <p class="text-navy-500 leading-relaxed mb-8">We don't believe in perfect fathers. We believe in present ones.</p>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-bond-600 font-semibold hover:text-bond-700 transition-colors">
                    Learn more about us
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                </a>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&q=80" alt="Father mentoring" class="rounded-xl w-full aspect-[4/3] object-cover shadow-lg">
                    <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-lg p-5 max-w-[220px]">
                        <div class="text-3xl font-serif font-bold text-bond-600">94%</div>
                        <p class="text-navy-500 text-sm mt-1">of program graduates report stronger family relationships</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Programs Overview --}}
<section class="py-24 px-6 lg:px-8 bg-iron-50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">What We Do</span>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy-900 mt-2">Programs that meet dads where they are</h2>
            <p class="text-navy-500 mt-3 max-w-2xl mx-auto">Whether you're a new dad figuring it out or a seasoned father looking to reconnect, IronBond has a path for you.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Dad Academy', 'A 12-week curriculum covering emotional intelligence, communication, discipline strategies, and family leadership.', 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?w=600&q=80', 'M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5'],
                ['Father-Child Retreats', 'Weekend getaways designed to deepen the bond between fathers and their children through shared adventure and reflection.', 'https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?w=600&q=80', 'M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z'],
                ['Mentorship Circles', 'Small groups of 6–8 fathers meeting weekly, led by trained mentors. Honest conversations. Real accountability.', 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=600&q=80', 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z'],
                ['Community Events', 'Monthly gatherings, father-daughter dances, sports clinics, family cookouts, and holiday celebrations.', 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=600&q=80', 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
            ] as [$title, $desc, $img, $iconPath])
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow reveal">
                    <img src="{{ $img }}" alt="{{ $title }}" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="w-10 h-10 bg-bond-100 rounded-lg flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-bond-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                        </div>
                        <h3 class="font-serif font-bold text-lg text-navy-900 mb-2">{{ $title }}</h3>
                        <p class="text-navy-500 text-sm leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('programs') }}" class="inline-flex items-center gap-2 text-bond-600 font-semibold hover:text-bond-700 transition-colors">
                View all programs
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Stories</span>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy-900 mt-2">Hear from our dads</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['Marcus T.', 'Atlanta, GA', 'Dad Academy Graduate', 'IronBond didn\'t just teach me how to be a better dad — it taught me how to be a better man. The mentorship circle gave me brothers who hold me accountable and lift me up.'],
                ['David R.', 'Houston, TX', 'Mentorship Circle Member', 'After my divorce, I felt like I was failing my kids. IronBond showed me that being a good father isn\'t about being perfect — it\'s about being present. My relationship with my daughter has never been stronger.'],
                ['James K.', 'Chicago, IL', 'Retreat Participant', 'The father-son retreat was a turning point. Three days in the woods with my boy, no phones, no distractions. We came home different. Closer. More honest with each other.'],
            ] as [$name, $location, $role, $quote])
                <div class="bg-iron-50 rounded-xl p-8 reveal">
                    <svg class="w-8 h-8 text-bond-300 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151C7.563 6.068 6 8.789 6 11h4v10H0z"/></svg>
                    <p class="text-navy-600 leading-relaxed mb-6 italic">{{ $quote }}</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-bond-500 rounded-full flex items-center justify-center text-white font-bold text-sm">{{ substr($name, 0, 1) }}</div>
                        <div>
                            <p class="font-semibold text-navy-900 text-sm">{{ $name }}</p>
                            <p class="text-navy-400 text-xs">{{ $role }} — {{ $location }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Featured In / Partners --}}
<section class="py-16 px-6 lg:px-8 bg-navy-900">
    <div class="max-w-5xl mx-auto">
        <p class="text-center text-navy-400 text-xs font-semibold uppercase tracking-widest mb-8">Supported by</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center">
            @foreach([
                'United Way',
                'Atlanta Community Foundation',
                'National Fatherhood Initiative',
                'Boys & Girls Clubs',
            ] as $partner)
                <div class="text-center">
                    <span class="text-navy-400 font-serif font-bold text-lg">{{ $partner }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Newsletter --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-3xl mx-auto text-center reveal">
        <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Stay Connected</span>
        <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy-900 mt-2 mb-4">Join the IronBond community</h2>
        <p class="text-navy-500 mb-8">Monthly insights on fatherhood, program updates, and stories from dads who are showing up. No spam — just substance.</p>

        @if(session('newsletter_success'))
            <div class="p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm mb-6">
                {{ session('newsletter_success') }}
            </div>
        @endif

        <form action="{{ route('newsletter.store') }}" method="POST" class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
            @csrf
            <input type="text" name="name" required placeholder="First name"
                   class="flex-1 px-4 py-3 border border-iron-200 rounded-lg text-sm focus:ring-2 focus:ring-bond-500 focus:border-bond-500 outline-none">
            <input type="email" name="email" required placeholder="Email address"
                   class="flex-1 px-4 py-3 border border-iron-200 rounded-lg text-sm focus:ring-2 focus:ring-bond-500 focus:border-bond-500 outline-none">
            <button type="submit" class="px-6 py-3 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm whitespace-nowrap">Subscribe</button>
        </form>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6 lg:px-8 bg-navy-950">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mb-4">The best time to start was yesterday. The next best time is now.</h2>
        <p class="text-navy-300 mb-8 max-w-xl mx-auto">Whether you want to join a program, volunteer as a mentor, or support our mission — there's a place for you at IronBond.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('get-involved') }}" class="px-8 py-3.5 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors">Get Involved</a>
            <a href="{{ route('contact') }}" class="px-8 py-3.5 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-colors">Contact Us</a>
        </div>
    </div>
</section>

@endsection
