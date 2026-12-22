@extends('layouts.site')
@section('title', $site['tagline'] ?? 'DevAdvantage')

@section('content')
<section class="overflow-hidden bg-ink text-white">
    <div class="mx-auto grid max-w-6xl items-center gap-14 px-4 py-16 md:grid-cols-12 md:py-24">
        <div class="md:col-span-6">
            <h1 class="font-display text-4xl font-extrabold leading-[1.04] sm:text-5xl lg:text-6xl">{{ $site['hero_title'] ?? 'We build software that gives your business the advantage.' }}</h1>
            <p class="mt-6 max-w-xl text-lg text-white/75">{{ $site['hero_text'] ?? '' }}</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('start') }}" class="inline-flex items-center gap-2 rounded-md bg-accent px-7 py-3.5 font-bold text-ink hover:brightness-95">Start a project <x-icon name="arrow-right" :size="18" /></a>
                <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 rounded-md border border-white/30 px-7 py-3.5 font-bold text-white hover:bg-white/10">Explore our services</a>
            </div>
        </div>
        <div class="md:col-span-6">
            <div class="relative mx-auto max-w-lg border border-white/15 bg-white/5 p-7 shadow-2xl backdrop-blur-sm sm:p-9">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-accent">From idea to launch</p>
                <h2 class="font-display mt-4 text-3xl font-bold">Software that fits the way you work.</h2>
                <p class="mt-4 leading-relaxed text-white/70">We learn your goals, design around your customers and build practical tools your team can rely on every day.</p>
                <ul class="mt-7 space-y-3 text-sm font-semibold">
                    <li class="flex items-center gap-3"><span class="h-2 w-2 rounded-full bg-accent"></span>Plan and shape the right solution</li>
                    <li class="flex items-center gap-3"><span class="h-2 w-2 rounded-full bg-accent"></span>Design and build for web and mobile</li>
                    <li class="flex items-center gap-3"><span class="h-2 w-2 rounded-full bg-accent"></span>Launch, maintain and keep improving</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-16">
    <div class="mx-auto max-w-6xl px-4">
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-brand">End-to-end digital capability</p>
            <h2 class="font-display mt-3 text-3xl font-extrabold md:text-4xl">A capable partner at every stage.</h2>
            <p class="mt-4 text-lg leading-relaxed text-ink/70">We help turn business challenges into useful digital products, then make sure those products stay dependable as your needs grow.</p>
        </div>
        <div class="mt-9 grid gap-4 md:grid-cols-3">
            <article class="border-l-4 border-brand bg-mist p-6">
                <span class="font-display text-sm font-extrabold text-brand">01 / PLAN</span>
                <h3 class="font-display mt-3 text-xl font-bold">Find the right solution</h3>
                <p class="mt-2 leading-relaxed text-ink/70">Clarify goals, map user needs and workflows, and shape a practical scope before development begins.</p>
            </article>
            <article class="border-l-4 border-brand bg-mist p-6">
                <span class="font-display text-sm font-extrabold text-brand">02 / BUILD</span>
                <h3 class="font-display mt-3 text-xl font-bold">Design and develop</h3>
                <p class="mt-2 leading-relaxed text-ink/70">Create clear, accessible experiences and reliable web, mobile, commerce and integration solutions.</p>
            </article>
            <article class="border-l-4 border-brand bg-mist p-6">
                <span class="font-display text-sm font-extrabold text-brand">03 / SUPPORT</span>
                <h3 class="font-display mt-3 text-xl font-bold">Launch and improve</h3>
                <p class="mt-2 leading-relaxed text-ink/70">Handle deployment, hosting, backups and maintenance, then keep improving the product with you.</p>
            </article>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="font-display max-w-2xl text-3xl font-extrabold md:text-5xl">What we build</h2>
        <p class="mt-5 max-w-3xl text-lg leading-relaxed text-ink/70">Whether you are streamlining daily operations, reaching customers online or launching a new digital product, we can help plan, build and support the right solution.</p>
        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $s)
                <a href="{{ route('services.show', $s->slug) }}" class="group bg-ink p-7 text-white transition hover:bg-brand">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-md bg-accent text-ink"><x-icon :name="$s->icon ?: 'code'" :size="24" /></span>
                    <h3 class="font-display mt-5 text-xl font-bold">{{ $s->title }}</h3>
                    <p class="mt-2 text-sm text-white/75">{{ $s->summary }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
