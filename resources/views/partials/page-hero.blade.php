<section class="page-hero">
    <div class="page-hero__stage">
        <div class="container-site">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">{{ $breadcrumbTitle ?? $title }}</span>
            </nav>
            <h1>{{ $title }}</h1>
        </div>
    </div>
</section>
