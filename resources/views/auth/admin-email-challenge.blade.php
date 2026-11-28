@extends('layouts.app')
@section('title', 'Admin email code — Rthquick')
@section('content')
<main class="eq-container" style="max-width:560px;padding:3rem 0 5rem"><section class="eq-auth-card">
  <h1>Check your email</h1>
  <p>Enter the six-digit code sent to {{ auth()->user()->email }}. This is required once for this admin account. The code expires in 10 minutes.</p>
  @if($deliveryError)<p role="alert">{{ $deliveryError }}</p>@endif
  @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
  @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
  <form method="post" action="{{ route('admin.security.email-challenge.verify') }}">@csrf
    <label for="code">Email code</label><input id="code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
    <button class="eq-auth-submit-btn" type="submit">Continue to admin panel</button>
  </form>
  <form method="post" action="{{ route('admin.security.email-challenge.resend') }}" style="margin-top:1rem">@csrf
    <button type="submit">Send a new code</button>
  </form>
</section></main>
@endsection
