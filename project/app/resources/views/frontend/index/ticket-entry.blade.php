@extends('frontend.layout')

@section('content')
<style>
    .ticket-entry { min-height: 70vh; display: grid; place-items: center; padding: 64px 24px; background: #111113; color: #f7f4ef; text-align: center; }
    .ticket-entry h1 { margin: 0 0 28px; font-size: clamp(30px, 5vw, 44px); }
    .ticket-entry img { display: block; width: min(300px, 75vw); height: auto; background: #fff; }
</style>
<main class="ticket-entry">
    <div>
        <h1>入口</h1>
        <img src="{{ asset('image/ticket-entry-qr.svg') }}" alt="內容為 hahaha 的 QR Code" width="290" height="290">
        <p>A_Ay</p>
    </div>
</main>
@endsection
