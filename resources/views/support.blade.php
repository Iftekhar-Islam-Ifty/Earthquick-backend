@extends('layouts.app')

@section('title', 'Contact & Support | Rthquick')
@section('meta_description', 'Contact Rthquick about products, orders, delivery and returns, or find quick answers to common questions.')
@section('canonical_url', route('support'))
@section('body_class', 'eq-about-page eq-support-page')
@section('scroll_motion', '1')

@push('styles')
@include('partials.about-support-styles')
@endpush

@section('content')
<main id="main-content">
  <div class="eq-container">
    <nav class="eq-breadcrumbs" aria-label="Breadcrumb">
      <ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Contact &amp; Support</li></ol>
    </nav>
  </div>
  <header class="eq-about-hero">
    <div class="eq-container eq-about-hero__inner">
      <h1>Contact &amp; Support</h1>
      <p class="eq-about-hero__lead">Questions about a product or order? Send us a message or find a quick answer below.</p>
      <nav class="eq-about-quick" aria-label="On this page">
        <a href="#contact-support">Send an inquiry</a>
        <a href="#help-faq">Help &amp; FAQ</a>
        <a href="{{ route('policies.delivery-returns') }}">Delivery &amp; returns</a>
      </nav>
    </div>
  </header>
  <section class="eq-about-section" id="contact-support" aria-labelledby="about-contact-title">
    <div class="eq-container">
      <div class="eq-about-head eq-reveal"><div><span>Get in touch</span><h2 id="about-contact-title">Reach our team</h2></div></div>
      <div class="eq-about-contact">
        <div class="eq-about-contact-card" id="contact-info-card">
          <h3>Choose how to reach us</h3>
          <p>For a question about a product or order, use the form for a tracked inquiry. Calls, email and WhatsApp are handled by our team, not an automated live chat.</p>
          <div class="eq-about-contact-options">
            @if(config('communications.support_phone'))
              <div class="eq-about-contact-option"><strong>Call</strong><a href="tel:{{ preg_replace('/[^+0-9]/', '', config('communications.support_phone')) }}">{{ config('communications.support_phone') }}</a><span>For an urgent conversation.</span></div>
            @endif
            @if(config('communications.support_email'))
              <div class="eq-about-contact-option"><strong>Email</strong><a href="mailto:{{ config('communications.support_email') }}">{{ config('communications.support_email') }}</a><span>For detailed, non-urgent questions.</span></div>
            @endif
            @if(config('communications.support_whatsapp'))
              <div class="eq-about-contact-option"><strong>WhatsApp</strong><a href="https://wa.me/{{ preg_replace('/\D/', '', config('communications.support_whatsapp')) }}" target="_blank" rel="noopener noreferrer">Open WhatsApp chat</a><span>Starts a manual conversation in WhatsApp.</span></div>
            @endif
            @unless(config('communications.support_phone') || config('communications.support_email') || config('communications.support_whatsapp'))
              <div class="eq-about-contact-option"><strong>Support form</strong><span>Send a message using the form on this page.</span></div>
            @endunless
          </div>
        </div>

        <div class="eq-about-form-card" id="contact-form-card">
          <h3>Send an inquiry</h3>
          <p>Your message is saved for our support team. Include an order number if your question is about an existing order.</p>
          @if(session('success'))<p role="status" style="color:#176a3a;">{{ session('success') }}</p>@endif
          @if($errors->any())<p role="alert" style="color:#a32727;">{{ $errors->first() }}</p>@endif
          <form id="contact-form" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <div style="position:absolute;left:-9999px;" aria-hidden="true"><label for="contact-website">Leave this blank</label><input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off"></div>
            <div class="eq-about-form-row">
              <div class="eq-about-field"><label for="contact-name">Name *</label><input type="text" id="contact-name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="150" autocomplete="name" /></div>
              <div class="eq-about-field"><label for="contact-phone">Phone *</label><input type="tel" id="contact-phone" name="phone" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel" placeholder="017XXXXXXXX" /></div>
            </div>
            <div class="eq-about-field"><label for="contact-email">Email (optional)</label><input type="email" id="contact-email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" /></div>
            <div class="eq-about-field"><label for="contact-subject">What is this about?</label><select id="contact-subject" name="subject">
              <option value="General Inquiry" @selected(old('subject') === 'General Inquiry')>Product or general question</option>
              <option value="Order Status & Delivery" @selected(old('subject') === 'Order Status & Delivery')>Order or delivery</option>
              <option value="Exchange or Return" @selected(old('subject') === 'Exchange or Return')>Return or refund</option>
              <option value="Vendor / Artisan Partnership" @selected(old('subject') === 'Vendor / Artisan Partnership')>Store partnership</option>
              <option value="Custom Tailoring & Sizing" @selected(old('subject') === 'Custom Tailoring & Sizing')>Sizing or other request</option>
            </select></div>
            <div class="eq-about-field"><label for="contact-message">Message *</label><textarea id="contact-message" name="message" required minlength="10" maxlength="5000" placeholder="How can we help?">{{ old('message') }}</textarea></div>
            <button type="submit" class="eq-btn eq-btn--primary eq-about-submit" id="btn-submit-contact">Send inquiry &rarr;</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <section class="eq-about-section eq-about-section--tint" id="help-faq" aria-labelledby="about-faq-title">
    <div class="eq-container">
      <div class="eq-about-head eq-reveal"><div><span>Quick answers</span><h2 id="about-faq-title">Help &amp; FAQ</h2></div><a href="{{ route('policies.delivery-returns') }}">Full delivery &amp; returns policy &rarr;</a></div>
      <div class="eq-about-faq-list eq-reveal">
        <details class="eq-about-faq"><summary>How can I pay for an order?</summary><p>Cash on Delivery is available. bKash online payment, manual mobile banking and card payments are not currently available; use the options shown at checkout.</p></details>
        <details class="eq-about-faq"><summary>What does delivery cost?</summary><p>The charge depends on delivery zone and order subtotal. Checkout shows the amount before you place the order. <a href="{{ route('policies.delivery-returns') }}#delivery">See delivery charges and terms</a>.</p></details>
        <details class="eq-about-faq"><summary>How do returns and refunds work?</summary><p>Eligibility and return windows are item-specific. Submit an eligible request from your order page and wait for Rthquick's decision before sending an item. <a href="{{ route('policies.delivery-returns') }}#returns">Read the returns and refunds policy</a>.</p></details>
        <details class="eq-about-faq"><summary>Can my store join Rthquick?</summary><p>Tell us about your store and its product brands using the <a href="#contact-support" onclick="prefillVendorInquiry()">store partnership inquiry form</a>. Our team will review your message; there is no separate vendor dashboard or automatic approval.</p></details>
      </div>
    </div>
  </section>

</main>
@endsection

@push('scripts')
<script>
  function prefillVendorInquiry() {
    const subject = document.getElementById('contact-subject');
    if (subject) subject.value = 'Vendor / Artisan Partnership';
  }
</script>
@endpush
