@extends('layouts.app')
@section('title', 'Contact Festoon')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (305) 555-0615, WhatsApp, or send a note — Miami, FL crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (305) 555-0615</p>
                <p><strong>Email:</strong> hello@festoonlane.example</p>
                <p><strong>Address:</strong> 1450 Southwest 8th Street, Miami, FL 33135</p>
                <p><strong>Hours:</strong> Mon–Sat 9am–7pm · Sun 10am–4pm · event pull lists by appointment</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
