@extends('layouts.app')

@section('title', 'About Rthquick — Independent Bangladeshi Stores')
@section('meta_description', 'Meet Rthquick, a marketplace for independent Bangladeshi stores, including Nous Telos and Bright Electrical Company.')
@section('body_class', 'eq-about-page')
@section('scroll_motion', '1')

@push('styles')
@include('partials.about-support-styles')
@endpush

@section('content')
<main id="main-content">
  <div class="eq-container">
    <nav class="eq-breadcrumbs" aria-label="Breadcrumb">
      <ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">About Us</li></ol>
    </nav>
  </div>

  <header class="eq-about-hero">
    <div class="eq-container eq-about-hero__inner">
      <span class="eq-about-kicker">RTHQUICK MARKETPLACE</span>
      <h1>Independent stores. One place to shop.</h1>
      <p class="eq-about-hero__lead">Explore distinct Bangladeshi stores in one marketplace. Each store keeps its own identity, while product brands are shown separately on their products.</p>
      <nav class="eq-about-quick" aria-label="On this page">
        <a href="#our-story">Why Rthquick</a>
        <a href="#store-ecosystem">Our Stores</a>
        <a href="{{ route('support') }}">Contact &amp; Support</a>
      </nav>
    </div>
  </header>

  <section class="eq-about-section" id="our-story" aria-labelledby="about-story-title">
    <div class="eq-container">
      <div class="eq-about-head eq-reveal"><div><span>How it works</span><h2 id="about-story-title">Different stores. One clear experience.</h2></div></div>
      <p class="eq-about-intro">Rthquick is a shared marketplace for stores such as Nous Telos and Bright Electrical Company. Our central team manages checkout, order updates and after-sales requests across the marketplace.</p>
      <div class="eq-about-values eq-reveal">
        <article class="eq-about-value"><h3>Distinct stores</h3><p>Explore each store's products and story. Product brands, such as Heaven, are identified separately.</p></article>
        <article class="eq-about-value"><h3>One checkout</h3><p>Choose from different stores in one order, with the delivery charge shown before you place it.</p></article>
        <article class="eq-about-value"><h3>Central customer care</h3><p>Our team reviews order, delivery, return and refund questions across all stores.</p></article>
      </div>
    </div>
  </section>

  <section class="eq-about-section eq-about-section--tint" id="store-ecosystem" aria-labelledby="about-stores-title">
    <div class="eq-container">
      <div class="eq-about-head eq-reveal"><div><span>Our stores</span><h2 id="about-stores-title">Meet the stores</h2></div><a href="{{ route('stores.index') }}">Explore all stores &rarr;</a></div>
      <div class="eq-about-brands eq-reveal">
        <article class="eq-about-brand" id="vendor-card-nous-telos">
          <span class="eq-about-brand__status">Flagship store</span>
          <h3>Nous Telos</h3>
          <p>Heritage-led clothing and accessories, from sarees and sets to bags and home textiles.</p>
          <a class="eq-about-link" href="{{ route('stores.show', 'nous-telos') }}">Explore Nous Telos &rarr;</a>
        </article>
        <article class="eq-about-brand" id="vendor-card-bright">
          <span class="eq-about-brand__status">Electrical store</span>
          <h3>Bright Electrical Company</h3>
          <p>A Chattogram electrical supplier. Heaven is a product brand sold by Bright, and Bright provides its warranty under each product's listed terms. Page-listed office: Police Plaza, Nandankanan, Chattogram.</p>
          <a class="eq-about-link" href="{{ route('stores.show', 'bright') }}">Visit Bright &rarr;</a>
        </article>
      </div>
    </div>
  </section>

</main>
@endsection
