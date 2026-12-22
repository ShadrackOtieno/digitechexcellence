@extends('layouts.site')
@section('title', 'Pricing')
@section('description', 'Explore pricing for websites, custom software, integrations, support and more.')

@section('content')
@include('partials.page-header', ['title' => 'Services & pricing', 'text' => 'Explore our software, web development and IT service rates. Tell us what you need and we can help shape the right scope.'])

<section class="py-14 md:py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mb-9 max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-brand">Service menu</p>
            <h2 class="font-display mt-2 text-3xl font-extrabold md:text-4xl">Choose what you need</h2>
            <p class="mt-3 leading-relaxed text-ink/70">Prices are shown in Kenyan shillings. Items marked “From” start at the listed amount; custom work is quoted to fit its scope.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($offerings as $offering)
                <article class="flex flex-col border-t-4 border-brand bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-accent/35 text-brand"><x-icon :name="$offering->icon" :size="21" /></span>
                        <h3 class="font-display pt-1 text-lg font-bold leading-snug">{{ $offering->title }}</h3>
                    </div>
                    <ul class="mt-5 flex-1 divide-y divide-ink/10">
                        @foreach ($offering->activeItems as $item)
                            <li class="flex items-start justify-between gap-3 py-2.5 text-sm">
                                <span class="leading-snug text-ink/75">{{ $item->title }}</span>
                                <span class="shrink-0 text-right font-bold text-ink">{{ $item->price }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('pricing.inquire.service', $item->id) }}" class="mt-5 inline-flex items-center justify-center gap-2 rounded-md bg-ink px-4 py-2.5 text-sm font-bold text-white hover:bg-brand">Ask about this service <x-icon name="arrow-right" :size="16" /></a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-ink py-14 text-white md:py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mb-9 max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-accent">Ongoing support</p>
            <h2 class="font-display mt-2 text-3xl font-extrabold md:text-4xl">Monthly care plans</h2>
            <p class="mt-3 leading-relaxed text-white/70">Keep your website or application maintained, monitored and ready to grow.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($plans as $plan)
                <article class="flex flex-col rounded-lg border border-white/10 bg-white/[0.04] p-6">
                    <h3 class="font-display text-xl font-bold">{{ $plan->name }}</h3>
                    <p class="mt-3 font-display text-3xl font-extrabold text-accent">{{ $plan->monthly_price }}<span class="ml-1 text-sm font-semibold text-white/60">/ month</span></p>
                    <ul class="mt-5 flex-1 space-y-3 text-sm text-white/80">
                        @foreach ($plan->featureList() as $feature)
                            <li class="flex gap-2"><x-icon name="check" :size="17" class="mt-0.5 shrink-0 text-accent" />{{ $feature }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('pricing.inquire.plan', $plan->id) }}" class="mt-6 inline-flex items-center justify-center gap-2 rounded-md bg-accent px-4 py-3 font-bold text-ink hover:brightness-95">Discuss a care plan <x-icon name="arrow-right" :size="16" /></a>
                </article>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
