@extends('layouts.app')

@section('title', ($site['terms_title'] ?? 'Terms & Conditions') . ' — ' . ($site['site_name'] ?? 'Hills Home Travels'))

@section('content')

    <section class="relative pt-32 pb-16 overflow-hidden bg-primary/10">
        <div class="container-px mx-auto max-w-4xl text-center">
            <h1 class="text-4xl font-bold text-foreground">{{ $site['terms_title'] ?? 'Terms & Conditions' }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">Last updated: {{ $site['terms_updated'] ?? date('F Y') }}</p>
        </div>
    </section>

    <section class="section-py container-px mx-auto max-w-4xl">
        <div class="rounded-3xl bg-white p-8 sm:p-12 shadow-soft border border-border space-y-6 text-sm text-foreground/80 leading-relaxed">
            @foreach($sections as $sec)
                @if(!empty($sec['heading']))
                    <h2 class="text-xl font-bold text-foreground">{{ $sec['heading'] }}</h2>
                @endif
                <p class="whitespace-pre-line">{{ $sec['body'] }}</p>
            @endforeach

            <div class="pt-4 border-t border-border text-xs text-muted-foreground">
                Questions? Contact us at <a href="mailto:{{ $site['email'] }}" class="text-primary font-semibold">{{ $site['email'] }}</a> or Call/WhatsApp <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site['phone']) }}" class="text-primary font-semibold">{{ $site['phone'] }}</a>.
            </div>
        </div>
    </section>

@endsection
