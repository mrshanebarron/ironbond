@extends('layouts.app')
@section('title', 'Get Involved')
@section('content')

<section class="relative pt-28 pb-16 lg:pt-36 px-6 lg:px-8 bg-navy-950 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1491438590914-bc09fcaaf77a?w=1600&q=80" alt="Get involved" class="w-full h-full object-cover opacity-15">
    </div>
    <div class="relative max-w-7xl mx-auto">
        <span class="text-xs font-semibold uppercase tracking-widest text-bond-400">Get Involved</span>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-white mt-2 mb-4">Every role matters</h1>
        <p class="text-navy-200 text-lg max-w-xl">Whether you're a father looking to grow, a mentor ready to lead, or a donor who believes in this work — there's a seat at the table for you.</p>
    </div>
</section>

{{-- Ways to Help --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['Join as a Father', 'Take the first step. Enroll in Dad Academy, join a Mentorship Circle, or sign up for a retreat. All programs are free or sliding-scale.', 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z', route('programs'), 'Explore Programs'],
                ['Become a Mentor', 'Dad Academy graduates can train to lead Mentorship Circles. It\'s the most impactful thing you can do — guiding the next generation of fathers.', 'M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5', route('contact'), 'Apply to Mentor'],
                ['Donate', 'Your gift directly funds program scholarships, retreat subsidies, and mentor training. Every dollar builds a stronger family.', 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z', '#donate', 'Make a Gift'],
            ] as [$title, $desc, $iconPath, $link, $cta])
                <div class="bg-iron-50 rounded-xl p-8 text-center reveal">
                    <div class="w-16 h-16 bg-bond-100 rounded-full flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-bond-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                    </div>
                    <h3 class="font-serif font-bold text-xl text-navy-900 mb-3">{{ $title }}</h3>
                    <p class="text-navy-500 text-sm leading-relaxed mb-6">{{ $desc }}</p>
                    <a href="{{ $link }}" class="inline-flex items-center gap-2 px-6 py-3 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm">{{ $cta }}</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Volunteer --}}
<section class="py-24 px-6 lg:px-8 bg-iron-50">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Volunteer</span>
                <h2 class="font-serif text-3xl font-bold text-navy-900 mt-2 mb-6">12,000+ hours and counting</h2>
                <p class="text-navy-500 leading-relaxed mb-6">IronBond runs on the generosity of volunteers who believe that stronger fathers build stronger communities. We need people for events, mentoring, administration, and outreach.</p>

                <div class="space-y-4 mb-8">
                    <h4 class="font-semibold text-navy-800 text-sm uppercase tracking-wider">Current volunteer needs</h4>
                    @foreach([
                        'Event coordinators for monthly community gatherings',
                        'Mentors for new Dad Academy cohorts (training provided)',
                        'Photographers / videographers for retreats and events',
                        'Administrative support (2–4 hours/week, remote)',
                        'Spanish-language facilitators for bilingual circles',
                        'Corporate partners for workplace fatherhood programs',
                    ] as $need)
                        <div class="flex items-start gap-3 text-sm text-navy-600">
                            <svg class="w-5 h-5 text-bond-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            {{ $need }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-navy-900 text-white font-semibold rounded-lg hover:bg-navy-800 transition-colors text-sm">Volunteer With Us</a>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=800&q=80" alt="Volunteers" class="rounded-xl w-full aspect-[4/3] object-cover shadow-lg">
            </div>
        </div>
    </div>
</section>

{{-- Donate --}}
<section class="py-24 px-6 lg:px-8" id="donate">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Support Our Mission</span>
            <h2 class="font-serif text-3xl font-bold text-navy-900 mt-2">Where your gift goes</h2>
            <p class="text-navy-500 mt-3">100% of donations go directly to programs. Our overhead is covered by grants and corporate partnerships.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            @foreach([
                ['$25', 'Provides workbooks and materials for one Dad Academy participant.'],
                ['$100', 'Sponsors one father-child pair for a weekend retreat.'],
                ['$500', 'Trains one mentor to lead a year-long Mentorship Circle.'],
            ] as [$amount, $impact])
                <div class="border-2 border-iron-200 rounded-xl p-6 text-center hover:border-bond-400 transition-colors reveal">
                    <div class="font-serif text-4xl font-bold text-bond-600 mb-3">{{ $amount }}</div>
                    <p class="text-navy-500 text-sm leading-relaxed">{{ $impact }}</p>
                </div>
            @endforeach
        </div>
        <div class="text-center reveal">
            <a href="#" class="inline-flex items-center gap-2 px-8 py-4 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                Donate Now
            </a>
            <p class="text-navy-400 text-xs mt-3">IronBond Fatherhood Initiative is a 501(c)(3) nonprofit. All donations are tax-deductible.</p>
        </div>
    </div>
</section>

{{-- Corporate Partnerships --}}
<section class="py-24 px-6 lg:px-8 bg-navy-950">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <span class="text-xs font-semibold uppercase tracking-widest text-bond-400">Partnerships</span>
                <h2 class="font-serif text-3xl font-bold text-white mt-2 mb-6">Corporate fatherhood programs</h2>
                <p class="text-navy-300 leading-relaxed mb-6">Bring IronBond to your workplace. We partner with companies to deliver fatherhood workshops, lunch-and-learns, and ongoing mentorship circles for employees.</p>
                <div class="space-y-3 mb-8">
                    @foreach([
                        'Customized workshop series for your team',
                        'On-site or virtual Mentorship Circles',
                        'Employee resource group (ERG) support',
                        'Co-branded community events',
                        'Impact reporting and ROI metrics',
                    ] as $benefit)
                        <div class="flex items-center gap-3 text-sm text-navy-200">
                            <svg class="w-5 h-5 text-bond-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                            {{ $benefit }}
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm">Partner With Us</a>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        'Atlanta Public Schools',
                        'Delta Air Lines',
                        'Emory Healthcare',
                        'Home Depot Foundation',
                    ] as $partner)
                        <div class="bg-navy-900 border border-navy-700 rounded-lg p-5 text-center">
                            <span class="text-navy-300 font-serif font-semibold text-sm">{{ $partner }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
