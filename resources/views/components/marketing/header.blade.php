<header class="edu-header">
    <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
        <div class="container">
            <x-brand.logo :href="route('home')" caption="Platform Pembelajaran Online" class="navbar-brand" />

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#eduPrimaryNav" aria-controls="eduPrimaryNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="eduPrimaryNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4">
                    <li class="nav-item"><a class="nav-link" href="#course">Course</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cara-belajar">Cara belajar</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang EDUVIA</a></li>
                    <li class="nav-item mt-3 mt-lg-0"><a class="nav-link edu-role-link" href="{{ route('teacher.login') }}">Login Pengajar</a></li>
                    <li class="nav-item mt-2 mt-lg-0"><a class="btn edu-button-secondary" href="{{ route('participant.login') }}">Masuk Peserta</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
