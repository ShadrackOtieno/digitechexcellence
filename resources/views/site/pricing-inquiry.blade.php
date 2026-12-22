@extends('layouts.site')
@section('title', 'Pricing inquiry')

@section('content')
@include('partials.page-header', ['title' => 'Ask us about pricing', 'text' => 'Share a few details and we will get back to you about the option you selected.'])
<div class="mx-auto grid max-w-6xl gap-8 px-4 pb-20 pt-12 lg:grid-cols-5">
    <aside class="h-fit border-t-8 border-brand bg-white p-6 shadow-sm lg:sticky lg:top-24 lg:col-span-2">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">{{ $category }}</p>
        <h2 class="font-display mt-3 text-2xl font-extrabold">{{ $title }}</h2>
        <div class="mt-5 border-t border-ink/10 pt-5">
            <p class="text-sm text-ink/60">{{ $kind === 'plan' ? 'Monthly plan price' : 'Listed price' }}</p>
            <p class="font-display mt-1 text-3xl font-extrabold text-brand">{{ $price }}</p>
        </div>
        @if ($kind === 'service' && $items->isNotEmpty())
            <div class="mt-6 border-t border-ink/10 pt-5">
                <h3 class="font-display text-base font-bold">All items in this category</h3>
                <ul class="mt-3 divide-y divide-ink/10">
                    @foreach ($items as $item)
                        <li class="flex items-start justify-between gap-3 py-3 text-sm {{ $item->id === $id ? 'font-bold text-brand' : '' }}">
                            <span class="leading-snug">{{ $item->title }}@if ($item->id === $id)<span class="ml-2 inline-block rounded-full bg-accent/50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-ink">Selected</span>@endif</span>
                            <span class="shrink-0 text-right">{{ $item->price }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        <p class="mt-5 text-sm leading-relaxed text-ink/65">This is the option you selected from our pricing page. Add your details and a message, and we will follow up about this selection.</p>
    </aside>

    <div class="lg:col-span-3">
    @if (session('inquiry_ref'))
        <div class="border-t-8 border-accent bg-white p-8 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-md bg-accent"><x-icon name="check" :size="28" /></span>
            <h2 class="font-display mt-4 text-2xl font-extrabold">Thanks, your inquiry is in.</h2>
            <p class="mt-2 text-ink/70">We have your request about <strong>{{ $title }}</strong>. Reference: <strong>{{ session('inquiry_ref') }}</strong>.</p>
            <p class="mt-2 text-sm text-ink/60">We will reply by email within one working day.</p>
            <a href="{{ route('pricing') }}" class="mt-6 inline-block font-bold text-brand hover:underline">Back to pricing</a>
        </div>
    @else
        <form method="POST" action="{{ $kind === 'plan' ? route('pricing.inquire.plan.store', $id) : route('pricing.inquire.service.store', $id) }}" class="space-y-5 border-t-8 border-accent bg-white p-6 md:p-8">
            @csrf
            <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            @php $field = 'mt-1 w-full rounded-md border border-ink/30 bg-white px-3 py-2.5 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30'; @endphp
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="name" class="text-sm font-semibold">Your name</label><input id="name" name="name" value="{{ old('name') }}" required class="{{ $field }}">@error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="email" class="text-sm font-semibold">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required class="{{ $field }}">@error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="phone" class="text-sm font-semibold">Phone (optional)</label><input id="phone" name="phone" value="{{ old('phone') }}" class="{{ $field }}">@error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="company" class="text-sm font-semibold">Company (optional)</label><input id="company" name="company" value="{{ old('company') }}" class="{{ $field }}">@error('company')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            </div>
            <div><label for="message" class="text-sm font-semibold">What would you like us to know?</label><textarea id="message" name="message" rows="6" required class="{{ $field }}" placeholder="Tell us what you need, any requirements, or questions about this price.">{{ old('message') }}</textarea>@error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <button class="inline-flex items-center gap-2 rounded-md bg-ink px-8 py-3.5 font-bold text-white hover:bg-brand"><x-icon name="send" :size="18" /> Send inquiry</button>
        </form>
    @endif
    </div>
</div>
@endsection
