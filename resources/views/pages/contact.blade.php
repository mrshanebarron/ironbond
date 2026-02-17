@extends('layouts.app')
@section('title', 'Contact')
@section('content')

<section class="relative pt-28 pb-16 lg:pt-36 px-6 lg:px-8 bg-navy-950 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=1600&q=80" alt="Contact" class="w-full h-full object-cover opacity-15">
    </div>
    <div class="relative max-w-7xl mx-auto">
        <span class="text-xs font-semibold uppercase tracking-widest text-bond-400">Contact Us</span>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-white mt-2 mb-4">We'd love to hear from you</h1>
        <p class="text-navy-200 text-lg max-w-xl">Whether you're a father, a potential partner, or someone who believes in this work — reach out. We respond within 24 hours.</p>
    </div>
</section>

<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">

            {{-- Form --}}
            <div class="lg:col-span-2 reveal">
                @if(session('success'))
                    <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <h2 class="font-serif text-2xl font-bold text-navy-900 mb-6">Send us a message</h2>
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-navy-700 mb-1.5">Full Name *</label>
                            <input type="text" name="name" id="name" required value="{{ old('name') }}"
                                   class="w-full px-4 py-3 border border-iron-200 rounded-lg text-sm focus:ring-2 focus:ring-bond-500 focus:border-bond-500 outline-none transition-colors"
                                   placeholder="Your name">
                            @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-navy-700 mb-1.5">Email *</label>
                            <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                   class="w-full px-4 py-3 border border-iron-200 rounded-lg text-sm focus:ring-2 focus:ring-bond-500 focus:border-bond-500 outline-none transition-colors"
                                   placeholder="you@email.com">
                            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-navy-700 mb-1.5">Phone</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                   class="w-full px-4 py-3 border border-iron-200 rounded-lg text-sm focus:ring-2 focus:ring-bond-500 focus:border-bond-500 outline-none transition-colors"
                                   placeholder="(555) 123-4567">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-navy-700 mb-1.5">I'm interested in...</label>
                            <select name="subject" id="subject"
                                    class="w-full px-4 py-3 border border-iron-200 rounded-lg text-sm focus:ring-2 focus:ring-bond-500 focus:border-bond-500 outline-none transition-colors bg-white">
                                <option value="">Select one...</option>
                                <option value="dad_academy" {{ old('subject') == 'dad_academy' ? 'selected' : '' }}>Enrolling in Dad Academy</option>
                                <option value="mentorship" {{ old('subject') == 'mentorship' ? 'selected' : '' }}>Joining a Mentorship Circle</option>
                                <option value="retreat" {{ old('subject') == 'retreat' ? 'selected' : '' }}>Father-Child Retreat</option>
                                <option value="volunteer" {{ old('subject') == 'volunteer' ? 'selected' : '' }}>Volunteering</option>
                                <option value="mentor" {{ old('subject') == 'mentor' ? 'selected' : '' }}>Becoming a Mentor</option>
                                <option value="donate" {{ old('subject') == 'donate' ? 'selected' : '' }}>Donating / Sponsorship</option>
                                <option value="corporate" {{ old('subject') == 'corporate' ? 'selected' : '' }}>Corporate Partnership</option>
                                <option value="media" {{ old('subject') == 'media' ? 'selected' : '' }}>Media / Press Inquiry</option>
                                <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-semibold text-navy-700 mb-1.5">Message *</label>
                        <textarea name="message" id="message" rows="5" required
                                  class="w-full px-4 py-3 border border-iron-200 rounded-lg text-sm focus:ring-2 focus:ring-bond-500 focus:border-bond-500 outline-none transition-colors resize-none"
                                  placeholder="Tell us about yourself and how we can help...">{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="px-8 py-3.5 bg-bond-500 text-white font-semibold rounded-lg hover:bg-bond-600 transition-colors text-sm">
                        Send Message
                    </button>
                </form>
            </div>

            {{-- Sidebar --}}
            <div class="reveal" style="transition-delay: 150ms">
                <div class="space-y-8">
                    <div>
                        <h3 class="font-serif font-bold text-lg text-navy-900 mb-3">Reach us directly</h3>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-bond-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                <div>
                                    <a href="mailto:hello@ironbond.org" class="text-bond-600 font-semibold hover:text-bond-700 transition-colors">hello@ironbond.org</a>
                                    <p class="text-navy-500 text-xs mt-0.5">General inquiries</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-bond-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                <div>
                                    <a href="tel:+18005551234" class="text-bond-600 font-semibold hover:text-bond-700 transition-colors">(800) 555-1234</a>
                                    <p class="text-navy-500 text-xs mt-0.5">Mon–Fri, 9 AM – 5 PM ET</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-bond-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                <div>
                                    <p class="text-navy-600 text-sm">IronBond Fatherhood Initiative<br>245 Peachtree Center Ave NE<br>Suite 1200<br>Atlanta, GA 30303</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-bond-50 border border-bond-100 rounded-xl p-6">
                        <h3 class="font-serif font-bold text-navy-900 mb-2">Start a chapter in your city</h3>
                        <p class="text-navy-500 text-sm mb-4">IronBond is expanding. If there's no chapter near you, you might be the one to start it. We provide training, curriculum, and ongoing support.</p>
                        <a href="mailto:chapters@ironbond.org" class="text-bond-600 text-sm font-semibold hover:text-bond-700 transition-colors">chapters@ironbond.org</a>
                    </div>

                    <div class="border border-iron-200 rounded-xl p-6">
                        <h3 class="font-serif font-bold text-navy-900 mb-3">Quick links</h3>
                        <ul class="space-y-2">
                            @foreach([
                                ['Enroll in Dad Academy', route('programs') . '#dad-academy'],
                                ['Join a Mentorship Circle', route('programs') . '#mentorship'],
                                ['Register for a Retreat', route('programs') . '#retreats'],
                                ['Make a Donation', route('get-involved') . '#donate'],
                            ] as [$label, $link])
                                <li>
                                    <a href="{{ $link }}" class="flex items-center gap-2 text-sm text-navy-600 hover:text-bond-600 transition-colors">
                                        <svg class="w-4 h-4 text-bond-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                        {{ $label }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
