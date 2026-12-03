@extends('layouts.app')

@section('title', 'Rthquick — Clothing, Home & Electrical')
@section('meta_description', 'Choose a store on Rthquick: Bengali heritage and handloom from Nous Telos, or electrical products from Bright.')
@section('canonical_url', route('home'))
@section('body_class', 'eq-marketplace-home')

@section('content')
<main id="main-content" class="eq-market-home">
  <div class="eq-market-home__inner">
    <header class="eq-market-home__hero">
      <div class="eq-market-home__hero-copy">
        <h1>A marketplace for<br><em>everyday discoveries.</em></h1>
        <p>Choose a store, or go straight to what you need.</p>
        <div class="eq-market-home__hero-actions">
          <a class="eq-market-home__action eq-market-home__action--primary" href="#market-stores">Explore stores <span aria-hidden="true">&darr;</span></a>
          <a class="eq-market-home__action eq-market-home__action--text" href="#market-categories">Browse categories <span aria-hidden="true">&darr;</span></a>
        </div>
      </div>
    </header>
    <section id="market-stores" class="eq-market-home__stores" aria-labelledby="market-stores-title">
      <div class="eq-market-home__section-heading">
        <h2 id="market-stores-title">Find the store you came for.</h2>
      </div>
      <div class="eq-market-home__cards">
      @if($store = $stores->get('nous-telos'))
        <article class="eq-market-home__card">
          <div>
            <a class="eq-market-home__logo-box" href="{{ route('stores.show', $store->slug) }}" aria-label="Visit {{ $store->name }} store">
              @if($store->logo)
                <img class="eq-market-home__logo" src="{{ asset($store->logo) }}" alt="{{ $store->name }} logo" width="160" height="148" />
              @else
                <span class="eq-market-home__logo-fallback" aria-hidden="true">{{ strtoupper(substr($store->name, 0, 1)) }}</span>
              @endif
            </a>
            <span class="eyebrow">Bengali heritage &amp; handloom</span><h2>{{ $store->name }}</h2><p>{{ $store->tagline ?: 'Handloom, clothing and crafted collections.' }}</p>
          </div>
          <a class="eq-market-home__card-link" href="{{ route('stores.show', $store->slug) }}"><span>Visit store</span><span aria-hidden="true">&rarr;</span></a>
        </article>
      @endif
      @if($store = $stores->get('bright'))
        <article class="eq-market-home__card eq-market-home__card--bright">
          <div>
            <a class="eq-market-home__logo-box eq-market-home__logo-box--empty" href="{{ route('stores.show', $store->slug) }}" aria-label="Visit {{ $store->name }} store">
              @if($store->logo)
                <img class="eq-market-home__logo" src="{{ asset($store->logo) }}" alt="{{ $store->name }} logo" width="160" height="148" />
              @else
                <span class="eq-market-home__logo-fallback" aria-hidden="true">{{ strtoupper(substr($store->name, 0, 1)) }}</span>
              @endif
            </a>
            <span class="eyebrow">Electrical products</span><h2>{{ $store->name }}</h2><p>{{ $store->tagline ?: 'Switches, sockets, lights and electrical accessories.' }}</p>
          </div>
          <a class="eq-market-home__card-link" href="{{ route('stores.show', $store->slug) }}"><span>Visit store</span><span aria-hidden="true">&rarr;</span></a>
        </article>
      @endif
      </div>
    </section>
    <section id="market-categories" class="eq-market-home__categories" aria-labelledby="market-categories-title">
      <div class="eq-market-home__section-heading">
        <h2 id="market-categories-title">Shop by category</h2>
      </div>
      <div class="eq-market-home__category-links">
        <a class="eq-market-home__category-link" href="{{ route('category.group', 'fashion-accessories') }}">
          <span class="eq-market-home__category-name">Fashion &amp; Accessories</span>
          <span class="eq-market-home__category-art" aria-hidden="true"><img src="{{ asset('images/marketplace/category-fashion.svg') }}" alt="" width="72" height="72" loading="lazy" decoding="async" /></span>
          <span class="eq-market-home__category-detail">Clothing, bags and more</span>
          <span class="eq-market-home__category-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a class="eq-market-home__category-link" href="{{ route('category.show', 'home-decor') }}">
          <span class="eq-market-home__category-name">Home &amp; Living</span>
          <span class="eq-market-home__category-art" aria-hidden="true"><img src="{{ asset('images/marketplace/category-home.svg') }}" alt="" width="72" height="72" loading="lazy" decoding="async" /></span>
          <span class="eq-market-home__category-detail">Useful pieces for your home</span>
          <span class="eq-market-home__category-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a class="eq-market-home__category-link" href="{{ route('category.show', 'electronics') }}">
          <span class="eq-market-home__category-name">Electronics</span>
          <span class="eq-market-home__category-art" aria-hidden="true"><img src="{{ asset('images/marketplace/category-electrical.svg') }}" alt="" width="72" height="72" loading="lazy" decoding="async" /></span>
          <span class="eq-market-home__category-detail">Everyday electrical essentials</span>
          <span class="eq-market-home__category-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </div>
    </section>
  </div>
</main>
@endsection
