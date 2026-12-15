@extends('layouts.app')
@section('title', 'Academic Details')
@section('content')
@include('partials.page-hero', ['title' => 'Academic Details'])
<section class="section">
    <div class="container-site">
        <div class="tabs" role="navigation" aria-label="Academic sections">
            <a href="#about-rcp">About RCP</a>
            <a href="#chairman">Chairman's Message</a>
            <a href="#principal">Principal's Message</a>
        </div>

        <div class="split" id="about-rcp" data-reveal>
            <div class="prose">
                <p class="eyebrow">About RCP</p>
                <h2 class="section__title">One among the pioneers in physiotherapy education</h2>
                <p>Rathinam College of Physiotherapy (RCP) is one among the pioneers in the field of Physiotherapy education. It was started as a new blossom of Rathinam Group of Institutions with the focus to produce skilled and dedicated Physiotherapy Professionals.</p>
                <p>Rathinam College of Physiotherapy was established in the year 2021 and it offers an intense and high-quality Bachelor of Physiotherapy (BPT) course that combines creative and experimental learning. The College of Physiotherapy is committed to strive to be one of the best Physiotherapy colleges in Coimbatore with educational excellence.</p>
            </div>
            <figure class="media-frame" style="margin:0"><img src="{{ asset('images/imgpsh_fullsize_anim.png') }}" alt="About Rathinam College of Physiotherapy" loading="lazy"></figure>
        </div>
    </div>
</section>

<section class="section section--tint" id="chairman">
    <div class="container-site">
        <div class="section__head" data-reveal><p class="eyebrow">Message</p><h2 class="section__title">Chairman's Message</h2></div>
        <div class="message" data-reveal>
            <figure class="message__photo" style="margin:0"><img src="{{ asset('images/chairman.jpeg') }}" alt="Dr. Madan A Sendhil, Chairman" loading="lazy"></figure>
            <div class="prose">
                <p class="quote">“A good leader leads the people from above them. A great leader leads the people from within them.”</p>
                <p>A visionary &amp; philanthropist, who presaged to create an abode of learning, following the trails of his parents’ dream by transforming it into reality by sculpting a magnificent consortium to serve society in terms of education, employment and community living.</p>
                <p>Dr. Madan A Sendhil, Chairman of Rathinam Global deemed to be University is the mastermind behind the growth and progress of Rathinam Global deemed to be University in the field of education, innovation, entrepreneurship and various enterprises. He is the leading light of Rathinam Global deemed to be University, Rathinam IT Parks, Rathinam Shelters, SEZ and CEO of Atal Incubation Centre – Raise, India’s first Incubation Centre focusing on United Nations Sustainable Development Goals. Rathinam Global deemed to be University has risen to greater heights with his vision to bring a reformation in all these fields with his hardworking, selfless and prudent management.</p>
                <p>He is a veteran with strong educational background, having completed his bachelor’s degree in Electronics &amp; Communication Engineering from Coimbatore Institute of Technology in 1994. He went on to graduate Masters in Computer Engineering from the University of Central Florida in 1996 and relentlessly pursued Ph.D in Information &amp; Communication Engineering from Anna University, Chennai in 2019. From being an educationist, he accelerated his skill in entrepreneurship and IT field with such expertise that he was awarded the title “Indian Power Entrepreneur” by Coimbatore Football Association, “Thannambikkai Star” by Thannambikkai Magazine and has been called the Technopreneur for his contribution in establishing SEZ in Rathinam Global deemed to be University.</p>
                <p>From a humble beginning, he has grown by perseverance to work for various noble causes and envisions building a strong student community, endowed with innovative, creative, critical and forward-thinking professionals. He aspires to prepare a powerful student community who will be self-reliant, ethically and morally strong citizens for an ingenious, prosperous and peaceful world.</p>
                <p>Under his leadership, Rathinam Global deemed to be University has earned superior accreditations such as NAAC and Autonomous status that has elevated Rathinam Global deemed to be University as one of the illustrious institutions in India.</p>
                <p>As an educationist and an entrepreneur, Dr. Madan has been lauded for his contribution; the UK Parliament has honoured him with the prestigious award- “The Leading Edupreneur of India”, in recognition of his service amongst the top-notch Indian businessmen.</p>
                <p>As the Chairman of Rathinam Global deemed to be University, he spurs the same dynamism and exhilarates his characteristics to the Rathinam Global deemed to be University family with an absolute attitude to contribute to society through service in education &amp; business.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="principal">
    <div class="container-site">
        <div class="section__head" data-reveal><p class="eyebrow">Message</p><h2 class="section__title">Principal's Message</h2></div>
        <div class="message" data-reveal>
            <figure class="message__photo" style="margin:0"><img src="{{ asset('images/principal.jpeg') }}" alt="Principal, Rathinam College of Physiotherapy" loading="lazy"></figure>
            <div class="prose">
                <p>Welcome to Rathinam College of Physiotherapy (RCP), an institution that rests on a strong academic foundation, merged with modern approaches that mould youth into successful professionals. RCP is well known for its commitment towards excellence in every aspect. It is a blend of competent academicians, state of the art infrastructure, experienced and efficient management, safe and convenient environment to provide perfect balance in academics, sports and social opportunities for the students.</p>
                <p>Our aim is to make students learning an enriching, pleasant and fulfilling experience, combining theory and practical’s in pedagogy. Focus is made not only on ‘what is taught’ but also ‘the way it is taught’. We strive to make our students good human beings and also prestigious professionals through multiple teaching strategies during their journey with us.</p>
                <p>I am extremely proud of the professionalism, commitment, dedication and teamwork of our well experienced staffs to deliver excellent education for students in a caring and supportive environment. I believe in upholding high education standards with an absolute commitment to improve the student education process, contributing to their holistic development. Students have to keep in mind that their success is our achievement.</p>
                <p>Choosing the right institution to enrol your son/daughter is the best investment in your life and is a significant decision for the long term. As put forward by Nelson Mandela, “Education is the most powerful weapon which you can use to change the world.” With good education, we can alter the society for the better, contributing to our Nation’s progress too.</p>
                <p>I wish all the students a grand success in their career. We are here to support you to achieve your dreams and come out with flying colours!!!!!</p>
            </div>
        </div>
    </div>
</section>
@include('partials.cta')
@endsection
