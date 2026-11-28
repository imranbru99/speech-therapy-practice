@extends('layouts.app')

@section('title', 'Clearpath Speech Collective')
@section('meta_description', 'Clear goals, measurable sessions, and home-practice plans for Portland families — evaluations through discharge stay on one ERP chart.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearpath<br>Speech Collective</h1>
        <p>Clear goals, measurable sessions, and home-practice plans for Portland families — evaluations through discharge stay on one ERP chart.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a speech eval</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View therapy services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearpath provides pediatric speech, adult voice and fluency, articulation, language, AAC coaching, and school-collaboration consults across Portland metro.</p>
        <div class="grid-3">
            @foreach([
                ['pediatric-speech','Pediatric Speech','Play-based goals with caregiver coaching.','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['articulation-therapy','Articulation Therapy','Home drill menus that fit real evenings.','https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1600&q=80'],
                ['aac-coaching','AAC Coaching','Device modeling and school handoffs.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families choose Clearpath</h2>
        <p class="lede">Therapists who write plans caregivers can actually run — not binders that stay in the backpack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Goal-first plans</h3>
                <p>Every plan names targets, home cues, and how we measure progress in plain language.</p>
            </div>
            <div class="panel">
                <h3>Caregiver coaching</h3>
                <p>Sessions include coaching minutes so practice sticks between visits.</p>
            </div>
            <div class="panel">
                <h3>ERP-tracked care</h3>
                <p>Auths, attendance, and invoices sync so front desk stops juggling spreadsheets.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>62</strong> Active clients</div>
                    <div class="metric"><strong>$148k</strong> Pipeline</div>
                    <div class="metric"><strong>28</strong> Therapy kits</div>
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
