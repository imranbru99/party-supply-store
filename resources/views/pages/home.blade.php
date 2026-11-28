@extends('layouts.app')

@section('title', 'Festoon Lane Party')
@section('meta_description', 'Miami party supplies with balloons, tableware, and décor rentals — pull lists, helium fills, and invoices on one shop ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Festoon<br>Lane Party</h1>
        <p>Miami party supplies with balloons, tableware, and décor rentals — pull lists, helium fills, and invoices on one shop ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a party order</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse party services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Festoon Lane offers balloon styling, tableware sets, décor rentals, helium fills, custom pull lists, and same-week pickup for Miami celebrations.</p>
        <div class="grid-3">
            @foreach([
                ['balloon-styling','Balloon Styling','Garlands and arches by color board.','https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80'],
                ['tableware-package','Tableware Package','Place settings matched to theme.','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
                ['decor-rental','Décor Rental','Backdrops and linens with return dates.','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Miami shops Festoon Lane</h2>
        <p class="lede">A party store that treats color palettes, helium inventory, and rental returns as one pull list — not a last-minute scramble.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pull lists that match the theme</h3>
                <p>SKU counts follow the color board you approved.</p>
            </div>
            <div class="panel">
                <h3>Helium without surprise empty tanks</h3>
                <p>Fill tickets track tank levels before Saturday rush.</p>
            </div>
            <div class="panel">
                <h3>ERP rental returns</h3>
                <p>Linens and stands check in with damage notes.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Festoon ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1.2k</strong> SKUs stocked</div>
                    <div class="metric"><strong>$54k</strong> Month sales</div>
                    <div class="metric"><strong>27</strong> Events week</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
