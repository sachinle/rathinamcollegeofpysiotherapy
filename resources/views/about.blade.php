@extends('layouts.app')
@section('title', 'About Us')
@section('content')
@include('partials.page-hero', ['title' => 'About Us'])
<section class="section">
    <div class="container-site">
        <div class="split" data-reveal>
            <div class="prose">
                <p class="eyebrow">Welcome To Rathinam Group of Institutions</p>
                <h2 class="section__title">Rathinam, a premium institution known for its quality of education</h2>
                <p>Rathinam, as a premium Institution is known for its unique quality of Education. Rathinam Group of Institutions is the only institute that brings education, information technology (IT) development, and infrastructure development under one roof. The Group offers various traditional and modern courses to aspiring students who come from across the globe.</p>
                <p>Rathinam Group’s campus is spread over 70 acres and is situated in south Coimbatore on NH 209. Bestowed with state-of-the-art infrastructure, the group takes great care in the selection of its qualified and experienced teaching staff.</p>
            </div>
            <figure class="media-frame" style="margin:0"><img src="{{ asset('images/campus.jpeg') }}" alt="Rathinam campus" loading="lazy"></figure>
        </div>
    </div>
</section>
<section class="section section--tint">
    <div class="container-site prose" data-reveal>
        <p>It is the place where countless leading MNC companies recruit from well-educated, well-informed and well-trained students. Rathinam Group is bringing about a revolution in education.</p>
        <p>Our unique programme is a great way to stay motivated, stand out from the competition, become more valuable to prospective employers, and give an opportunity to realize the full potential of the students.</p>
        <p>Rathinam trains its students to develop with growing demand of aspirants in gaining knowledge of current global management practices and perspectives by providing the inter curriculum and hands–on training. Rathinam believes in creating tomorrow’s leaders and to develop variety of skills to the students which the employers are increasingly looking for.</p>
    </div>
</section>
<section class="section section--panel">
    <div class="panel">
        <div class="container-site">
            <div class="section__head" data-reveal>
                <p class="eyebrow eyebrow--light">Institutions, Technopark, &amp; Housing</p>
                <h2 class="section__title">Learning, Working and Living</h2>
            </div>
            <div class="vmm" data-reveal>
                <div class="vmm__card"><h3>Since 1979</h3><p>The saga started in 1979, with a Matriculation school located in Eachanari, Coimbatore. Right from its inception, giving the best in all forms is the only motive of the Rathinam Group of Institutions. After making a healthy run in the industry for more than 20 years, Rathinam Group of Institutions expanded.</p></div>
                <div class="vmm__card"><h3>Rathinam Techzone</h3><p>Now, it is named to Rathinam Techzone, a campus with various institutions, encompassing the spectrum of Pre-KG to Ph.D education and Technology Parks, including a Special Economic Zone (SEZ).</p></div>
                <div class="vmm__card"><h3>4000 students · 14 companies</h3><p>There are 4000 students enrolled under the institutions and 14 companies located inside the IT Park and SEZ, backing more than 2500 employees.</p></div>
            </div>
            <div class="prose" style="margin-top:2rem" data-reveal>
                <p>Rathinam Group of Institutions also has multiple faces by pioneering education, Information Technology (IT) development and infrastructure development (IT Park / Housing Development) in South Coimbatore. Rathinam Group of Institutions approaches education from a different angle. It offers education in a new way that no other institution can offer. Learning, Working and Living – this is how we define life at Rathinam!</p>
            </div>
        </div>
    </div>
</section>
@include('partials.cta')
@endsection
