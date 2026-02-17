@extends('layouts.app')
@section('title', 'Resources')
@section('content')

<section class="relative pt-28 pb-16 lg:pt-36 px-6 lg:px-8 bg-navy-950 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=1600&q=80" alt="Resources" class="w-full h-full object-cover opacity-15">
    </div>
    <div class="relative max-w-7xl mx-auto">
        <span class="text-xs font-semibold uppercase tracking-widest text-bond-400">Resources</span>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-white mt-2 mb-4">Tools for the journey</h1>
        <p class="text-navy-200 text-lg max-w-xl">Guides, articles, and practical tools to support your growth as a father — whether or not you're enrolled in a program.</p>
    </div>
</section>

{{-- Featured Resource --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-iron-50 rounded-xl overflow-hidden reveal">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <img src="https://images.unsplash.com/photo-1544027993-37dbfe43562a?w=800&q=80" alt="Fatherhood guide" class="w-full h-full object-cover min-h-[300px]">
                <div class="p-8 lg:p-12 flex flex-col justify-center">
                    <span class="text-xs font-semibold uppercase tracking-widest text-bond-600 mb-2">Featured Download</span>
                    <h2 class="font-serif text-2xl font-bold text-navy-900 mb-4">The IronBond Fatherhood Playbook</h2>
                    <p class="text-navy-500 leading-relaxed mb-6">A 40-page guide covering everything from managing your own emotions to having hard conversations with your teenager. Written by our program team and reviewed by licensed therapists. Free for everyone.</p>
                    <div class="flex flex-wrap gap-3 mb-6">
                        <span class="px-3 py-1 bg-white rounded-full text-navy-600 text-xs font-medium">40 pages</span>
                        <span class="px-3 py-1 bg-white rounded-full text-navy-600 text-xs font-medium">PDF download</span>
                        <span class="px-3 py-1 bg-white rounded-full text-navy-600 text-xs font-medium">Free</span>
                    </div>
                    <a href="#" class="inline-flex items-center gap-2 px-6 py-3 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm self-start">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        Download the Playbook
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Articles / Guides --}}
<section class="py-12 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Articles & Guides</span>
            <h2 class="font-serif text-3xl font-bold text-navy-900 mt-2">Read, reflect, grow</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['5 Conversations Every Father Should Have Before His Kid Turns 10', 'Parenting', '8 min read', 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?w=600&q=80', 'The talks that shape how your child sees the world — and you. A practical guide for intentional communication.'],
                ['Breaking the Cycle: When Your Own Father Wasn\'t There', 'Personal Growth', '12 min read', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80', 'How to process childhood wounds and build a new pattern for your own children. Honest, vulnerable, and actionable.'],
                ['The Co-Parenting Playbook: Putting Kids First After Separation', 'Co-Parenting', '10 min read', 'https://images.unsplash.com/photo-1491438590914-bc09fcaaf77a?w=600&q=80', 'Navigating shared custody with maturity and grace. Written by a family therapist and an IronBond facilitator.'],
                ['Why Discipline Isn\'t What You Think It Is', 'Parenting', '6 min read', 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=600&q=80', 'Moving from punishment to teaching. Research-backed strategies that build respect instead of fear.'],
                ['The Father\'s Guide to Emotional Intelligence', 'Personal Growth', '9 min read', 'https://images.unsplash.com/photo-1536640712-4d4c36ff0e4e?w=600&q=80', 'Understanding your own emotions is the foundation of understanding your child\'s. A primer for dads who were told to "man up."'],
                ['Building Family Traditions That Actually Stick', 'Family Life', '7 min read', 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=600&q=80', 'Simple, repeatable rituals that create the connective tissue of family identity. No budget required.'],
            ] as [$title, $category, $readTime, $img, $excerpt])
                <article class="bg-white border border-iron-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow reveal">
                    <img src="{{ $img }}" alt="{{ $title }}" class="w-full h-44 object-cover">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="px-2.5 py-0.5 bg-bond-100 text-bond-700 text-xs font-semibold rounded-full">{{ $category }}</span>
                            <span class="text-navy-400 text-xs">{{ $readTime }}</span>
                        </div>
                        <h3 class="font-serif font-bold text-navy-900 mb-2 leading-snug">{{ $title }}</h3>
                        <p class="text-navy-500 text-sm leading-relaxed">{{ $excerpt }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Video Resources --}}
<section class="py-24 px-6 lg:px-8 bg-iron-50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12 reveal">
            <span class="text-xs font-semibold uppercase tracking-widest text-bond-600">Video Series</span>
            <h2 class="font-serif text-3xl font-bold text-navy-900 mt-2">Watch & learn</h2>
            <p class="text-navy-500 mt-3">Short, practical videos from our program leaders and guest experts.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['The 3 Things Every Kid Needs to Hear', 'Marcus Williams', '4:32'],
                ['Managing Anger Without Losing Your Kids\' Trust', 'Dr. Angela Torres', '8:15'],
                ['Showing Up: A Dad\'s Guide to Being Present', 'DeShawn Carter', '6:47'],
            ] as [$title, $speaker, $duration])
                <div class="bg-navy-900 rounded-xl overflow-hidden reveal">
                    <div class="aspect-video bg-navy-800 flex items-center justify-center relative">
                        <div class="w-16 h-16 bg-bond-500 rounded-full flex items-center justify-center cursor-pointer hover:bg-bond-600 transition-colors">
                            <svg class="w-7 h-7 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                        <span class="absolute bottom-3 right-3 bg-black/60 text-white text-xs px-2 py-0.5 rounded">{{ $duration }}</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-white mb-1">{{ $title }}</h3>
                        <p class="text-navy-400 text-sm">{{ $speaker }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6 lg:px-8 bg-navy-950">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-serif text-3xl font-bold text-white mb-4">Resources are good. Community is better.</h2>
        <p class="text-navy-300 mb-8">Reading is a great first step. But real transformation happens in relationship. Join a program and find your people.</p>
        <a href="{{ route('programs') }}" class="px-8 py-3.5 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors">Explore Programs</a>
    </div>
</section>

@endsection
