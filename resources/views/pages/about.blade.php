@extends('layouts.app')
@section('title', 'About')
@section('content')

<section class="relative pt-28 pb-16 lg:pt-36 px-6 lg:px-8 bg-navy-950 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=1600&q=80" alt="Community" class="w-full h-full object-cover opacity-15">
    </div>
    <div class="relative max-w-7xl mx-auto">
        <span class="text-xs font-semibold uppercase tracking-widest text-bond-400">About Us</span>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-white mt-2 mb-4">The story behind IronBond</h1>
        <p class="text-navy-200 text-lg max-w-xl">We started with one question: What happens when fathers have the support they actually need?</p>
    </div>
</section>

{{-- Origin Story --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Our Story</span>
                <h2 class="font-serif text-3xl font-bold text-navy-900 mt-2 mb-6">Born from a conversation that needed to happen</h2>
                <p class="text-navy-500 leading-relaxed mb-4">In 2018, our founder Marcus Williams sat in a church parking lot after a men's breakfast and had a realization: every man in that room was struggling with the same thing — how to be a good father in a world that never taught them how.</p>
                <p class="text-navy-500 leading-relaxed mb-4">There was no playbook. No honest space to admit confusion or fear. No brotherhood to hold each other accountable. So Marcus built one.</p>
                <p class="text-navy-500 leading-relaxed">What started as six dads meeting in a living room has become a national movement. IronBond now operates in 35 cities, has served over 2,400 fathers, and has become one of the fastest-growing fatherhood organizations in the Southeast.</p>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <img src="https://images.unsplash.com/photo-1491438590914-bc09fcaaf77a?w=800&q=80" alt="IronBond community" class="rounded-xl w-full aspect-[4/3] object-cover shadow-lg">
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="py-24 px-6 lg:px-8 bg-iron-50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Our Values</span>
            <h2 class="font-serif text-3xl font-bold text-navy-900 mt-2">What we stand on</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach([
                ['Presence Over Perfection', 'We don\'t expect perfect fathers. We build present ones — men who show up even when it\'s hard.', 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                ['Radical Honesty', 'Real growth requires real conversations. No posturing. No performing. Just truth.', 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                ['Brotherhood', 'Fatherhood isn\'t a solo journey. We do this together — leaning on each other, lifting each other.', 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                ['Legacy Thinking', 'Everything we do today echoes in the next generation. We build with that weight and that privilege.', 'M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18'],
            ] as [$title, $desc, $iconPath])
                <div class="text-center reveal">
                    <div class="w-14 h-14 bg-white border border-iron-200 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                        <svg class="w-6 h-6 text-bond-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                    </div>
                    <h3 class="font-serif font-bold text-lg text-navy-900 mb-2">{{ $title }}</h3>
                    <p class="text-navy-500 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Leadership --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Leadership</span>
            <h2 class="font-serif text-3xl font-bold text-navy-900 mt-2">The people behind the mission</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach([
                ['Marcus Williams', 'Founder & Executive Director', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', 'Former youth pastor and community organizer. Father of three. Started IronBond after realizing that most fatherhood resources treated dads as problems to solve, not partners to empower.'],
                ['Angela Torres', 'Director of Programs', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80', 'Licensed family therapist with 15 years in community mental health. Designs curriculum that bridges research and real life. Mother of two, wife of an IronBond alumnus.'],
                ['DeShawn Carter', 'Director of Outreach', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&q=80', 'Community builder and former collegiate athlete. Leads IronBond\'s expansion into new cities and manages partnerships with schools, churches, and community organizations.'],
            ] as [$name, $role, $img, $bio])
                <div class="text-center reveal">
                    <img src="{{ $img }}" alt="{{ $name }}" class="w-32 h-32 rounded-full mx-auto object-cover mb-4 shadow-md">
                    <h3 class="font-serif font-bold text-lg text-navy-900">{{ $name }}</h3>
                    <p class="text-bond-600 text-sm font-medium mb-3">{{ $role }}</p>
                    <p class="text-navy-500 text-sm leading-relaxed">{{ $bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Timeline --}}
<section class="py-24 px-6 lg:px-8 bg-navy-950">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-400">Our Journey</span>
            <h2 class="font-serif text-3xl font-bold text-white mt-2">Milestones</h2>
        </div>
        <div class="space-y-8">
            @foreach([
                ['2018', 'Founded in Atlanta', 'Six dads start meeting weekly in a living room. The first IronBond Mentorship Circle is born.'],
                ['2019', 'Dad Academy launches', 'First 12-week cohort graduates with 24 fathers. 100% said it changed their approach to parenting.'],
                ['2020', 'Pivot to virtual', 'COVID forces us online — and we discover that virtual circles remove geographic barriers. IronBond goes national.'],
                ['2021', '501(c)(3) status', 'Official non-profit designation. United Way becomes our first institutional partner.'],
                ['2022', 'Father-Child Retreats', 'First weekend retreat in North Georgia. 40 fathers and children. Zero phones. Infinite memories.'],
                ['2023', '1,000 fathers served', 'A milestone none of us expected this soon. Featured in Atlanta Journal-Constitution and NPR affiliate.'],
                ['2024', '35 cities', 'IronBond chapters now operate in 35 cities across 12 states, with a waiting list for new chapter applications.'],
            ] as [$year, $title, $desc])
                <div class="flex gap-6 reveal">
                    <div class="shrink-0 w-16 text-right">
                        <span class="font-serif font-bold text-bond-400">{{ $year }}</span>
                    </div>
                    <div class="relative pl-6 border-l-2 border-navy-700 pb-2">
                        <div class="absolute -left-[7px] top-1.5 w-3 h-3 bg-bond-500 rounded-full"></div>
                        <h3 class="font-bold text-white mb-1">{{ $title }}</h3>
                        <p class="text-navy-300 text-sm leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6 lg:px-8 bg-bond-500">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-serif text-3xl font-bold text-white mb-4">Be part of the story</h2>
        <p class="text-bond-100 mb-8">Every father who joins IronBond adds a new chapter. Yours could be next.</p>
        <a href="{{ route('get-involved') }}" class="px-8 py-3.5 bg-white text-bond-700 font-semibold rounded-lg hover:bg-bond-50 transition-colors">Get Involved</a>
    </div>
</section>

@endsection
