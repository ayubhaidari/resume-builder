<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>ResumeBuilder — Create & Share Your Resume</title>
<meta name="description" content="Create a professional resume in minutes. Edit, preview, and share a public resume link.">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
  --brand:#4F46E5;
  --brand-dark:#4338CA;
  --muted:#6B7280;
}

body{
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
  color:#111827;
  background:
    radial-gradient(circle at top left, rgba(79,70,229,.12), transparent 40%),
    radial-gradient(circle at bottom right, rgba(99,102,241,.12), transparent 40%),
    #fff;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

a{text-decoration:none}
.muted{color:var(--muted)}

.navbar{
  box-shadow:0 4px 20px rgba(0,0,0,.04);
}

.navbar .nav-link{
  font-weight:500;
  color:#374151;
}
.navbar .nav-link:hover{ color: var(--brand); }

.hero {
  padding: 6rem 0;
  background: linear-gradient(180deg, #f9fafb, #ffffff);
  position: relative;
  overflow: hidden;
}

.hero-glow {
  position: absolute;
  width: 700px;
  height: 700px;
  background: radial-gradient(circle, rgba(79,70,229,0.18), transparent 70%);
  top: -300px;
  left: -200px;
  pointer-events: none;
}

.resume-mockup {
  max-width: 420px;
  background: #ffffff;
  border-radius: 16px;
  padding: 24px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
  text-align: left;
}

.resume-header .avatar {
  width: 64px;
  height: 64px;
  border-radius: 12px;
  background: linear-gradient(135deg, #e0e7ff, #eef2ff);
}

.resume-section .section-title {
  font-size: 0.85rem;
  font-weight: 600;
  margin-bottom: 6px;
}

.section-line {
  height: 10px;
  background: #f1f5f9;
  border-radius: 6px;
  margin-bottom: 6px;
}

.section-line.short {
  width: 60%;
}

.skill-pill {
  background: #eef2ff;
  color: #4338ca;
  font-size: 0.75rem;
  padding: 4px 10px;
  border-radius: 999px;
}

.btn-brand{
  background:var(--brand);
  color:#fff;
  font-weight:600;
}
.btn-brand:hover{
  background:var(--brand-dark);
  color:#fff;
}
.btn:focus {
  box-shadow: 0 0 0 0.2rem rgba(79,70,229,.25);
}

.template-card{
  background:#fff;
  border:1px solid #E5E7EB;
  border-radius:14px;
  transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}
.template-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 40px rgba(0,0,0,.08);
  border-color: #c7d2fe;
}

.feature-icon {
  width: 56px;
  height: 56px;
  border-radius: 14px;
  background: linear-gradient(135deg, #4F46E5, #6366F1);
  color: #fff;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 10px 25px rgba(79,70,229,0.25);
}

footer {
  background: #0b1220;
  color: #e5e7eb;
}
footer .muted { color: #9ca3af; }
footer a { color: #9ca3af; }
footer a:hover { color: #ffffff; }

.resume-preview {
  background:#fff;
  border:1px solid #E5E7EB;
  border-radius:10px;
  padding:12px;
  font-size:11px;
}
.resume-line {
  height:8px;
  background:#E5E7EB;
  border-radius:4px;
  margin-bottom:6px;
}
.resume-line.short { width:60%; }
.resume-line.tiny { width:40%; }

.resume-section { margin-top:10px; }

.preview-header {
  height:18px;
  background:#CBD5E1;
  border-radius:6px;
  margin-bottom:10px;
}

section { scroll-margin-top: 90px; }

.cta-section { background: linear-gradient(180deg, #f9fafb, #ffffff); position:relative; overflow:hidden; }
.cta-glow {
  position: absolute;
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(79,70,229,0.15), transparent 70%);
  bottom: -300px;
  right: -200px;
  pointer-events: none;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">ResumeBuilder</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="#templates">Templates</a></li>
        <li class="nav-item"><a class="nav-link" href="#how">How it works</a></li>
        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>

        @guest
          <li class="nav-item ms-lg-2">
            <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-brand btn-sm" href="{{ route('register') }}">Get Started</a>
          </li>
        @else
          <li class="nav-item ms-lg-2">
            <a class="btn btn-brand btn-sm" href="{{ route('dashboard') }}">Dashboard</a>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero position-relative">
  <div class="container position-relative">
    <div class="row align-items-center g-5">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">
        <span class="badge rounded-pill bg-white text-primary mb-3 px-3 py-2 shadow-sm">🚀 Free Resume Builder</span>
        <h1 class="display-5 fw-bold mb-3">
          Build a professional resume <br class="d-none d-md-block">
          <span class="text-primary">in minutes</span>
        </h1>
        <p class="lead muted mb-4">
          Create, edit, and share a modern resume effortlessly.
          Export as PDF or send a public link to employers — no design skills needed.
        </p>

        <div class="d-flex gap-3 flex-wrap mb-4">
          @guest
            <a href="{{ route('register') }}" class="btn btn-brand btn-lg px-4">Create Resume — Free</a>
          @else
            <a href="{{ route('resumes.create') }}" class="btn btn-brand btn-lg px-4">Create Resume — Free</a>
          @endguest
          <a href="#templates" class="btn btn-outline-secondary btn-lg px-4">View Templates</a>
        </div>

        <div class="d-flex gap-4 small muted">
          <span>✔ No credit card</span>
          <span>✔ PDF export</span>
          <span>✔ Shareable link</span>
        </div>
      </div>

      <!-- RIGHT PREVIEW -->
      <div class="col-lg-6 text-center position-relative">
        <div class="resume-mockup mx-auto">
          <div class="resume-header d-flex align-items-center gap-3 mb-3">
            <div class="avatar"></div>
            <div class="text-start">
              <div class="fw-semibold">Jane Doe</div>
              <div class="small muted">Software Engineer</div>
            </div>
          </div>

          <div class="resume-section">
            <div class="section-title">Experience</div>
            <div class="section-line"></div>
            <div class="section-line short"></div>
          </div>

          <div class="resume-section mt-3">
            <div class="section-title">Skills</div>
            <div class="d-flex gap-2 flex-wrap">
              <span class="skill-pill">Laravel</span>
              <span class="skill-pill">React</span>
              <span class="skill-pill">MySQL</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
  <span class="hero-glow"></span>
</section>

<!-- HOW IT WORKS -->
<section id="how" class="py-5 bg-light">
  <div class="container text-center">
    <span class="text-primary fw-semibold small d-block mb-2">Simple Process</span>
    <h3 class="fw-bold mb-4">How it works</h3>
    <p class="muted mb-5">From sign-up to a ready-to-share resume in just a few steps</p>

    <div class="row g-4">
      <div class="col-md-3 d-flex">
        <div class="text-center px-2">
          <div class="feature-icon mx-auto mb-3">1</div>
          <h5>Create an account</h5>
          <p class="muted small">Sign up or log in to access your personal dashboard.</p>
        </div>
      </div>

      <div class="col-md-3 d-flex">
        <div class="text-center px-2">
          <div class="feature-icon mx-auto mb-3">2</div>
          <h5>Create your resume</h5>
          <p class="muted small">Add your experience, education, skills, and projects.</p>
        </div>
      </div>

      <div class="col-md-3 d-flex">
        <div class="text-center px-2">
          <div class="feature-icon mx-auto mb-3">3</div>
          <h5>Choose a template</h5>
          <p class="muted small">Pick a professional template that fits your career.</p>
        </div>
      </div>

      <div class="col-md-3 d-flex">
        <div class="text-center px-2">
          <div class="feature-icon mx-auto mb-3">4</div>
          <h5>Share or export</h5>
          <p class="muted small">Share a public link or download a PDF instantly.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TEMPLATES -->
<section id="templates" class="py-5 bg-light">
  <div class="container">
    <h3 class="fw-bold mb-4 text-center">Resume Templates</h3>

    <div class="row g-4">
      @foreach([
        ['Classic','Clean & timeless','classic'],
        ['Modern','Bold & trendy','modern'],
        ['Professional','Corporate & ATS-friendly','professional'],
        ['Creative','Unique & expressive','creative']
      ] as $t)
      <div class="col-lg-3 col-md-6">
        <div class="template-card p-3 h-100">
          <div class="resume-preview mb-3">
            <div class="preview-header"></div>
            <div class="resume-line"></div>
            <div class="resume-line short"></div>
            <div class="resume-section">
              <div class="resume-line"></div>
              <div class="resume-line short"></div>
              <div class="resume-line tiny"></div>
            </div>
            <div class="resume-section">
              <div class="resume-line"></div>
              <div class="resume-line short"></div>
            </div>
          </div>
          <h6 class="fw-semibold">{{ $t[0] }}</h6>
          <p class="small muted">{{ $t[1] }}</p>

          @guest
            <a href="{{ route('register') }}" class="btn btn-brand btn-sm w-100 py-2">Use Template</a>
          @else
            <a href="{{ route('resumes.create',['template'=>$t[2]]) }}" class="btn btn-brand btn-sm w-100 py-2">Use Template</a>
          @endguest
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- FEATURES -->
<section id="features" class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h3 class="fw-bold">Built for real people</h3>
      <p class="muted">Everything you need to create, edit, and share your resume confidently</p>
    </div>

    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="template-card p-3 h-100">
              <div class="feature-icon mb-3">🔗</div>
              <h6 class="fw-semibold">Shareable link</h6>
              <p class="small muted mb-0">Send a live resume link to recruiters — no attachments needed.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="template-card p-3 h-100">
              <div class="feature-icon mb-3">📄</div>
              <h6 class="fw-semibold">PDF export</h6>
              <p class="small muted mb-0">Download a print-ready PDF anytime with one click.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="template-card p-3 h-100">
              <div class="feature-icon mb-3">✏️</div>
              <h6 class="fw-semibold">Editable sections</h6>
              <p class="small muted mb-0">Add, remove, and reorder sections as your career grows.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="template-card p-3 h-100">
              <div class="feature-icon mb-3">📱</div>
              <h6 class="fw-semibold">Mobile friendly</h6>
              <p class="small muted mb-0">Works perfectly on phone, tablet, and desktop.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="template-card p-4 shadow-sm">
          <h6 class="fw-semibold mb-2">Live resume preview</h6>
          <p class="small muted mb-3">See your resume update instantly as you edit.</p>
          <div class="resume-preview">
            <div class="preview-header"></div>
            <div class="resume-line"></div>
            <div class="resume-line short"></div>
            <div class="resume-section">
              <div class="resume-line"></div>
              <div class="resume-line short"></div>
              <div class="resume-line tiny"></div>
            </div>
            <div class="resume-section">
              <div class="resume-line"></div>
              <div class="resume-line short"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section py-5 text-center">
  <div class="container position-relative">
    <h3 class="fw-bold mb-2">Ready to build your resume?</h3>
    <p class="muted mb-4 fs-5">Create a clean, professional resume in minutes — completely free.</p>

    @guest
      <a href="{{ route('register') }}" class="btn btn-brand btn-lg px-5">Get Started — It's Free</a>
    @else
      <a href="{{ route('resumes.create') }}" class="btn btn-brand btn-lg px-5">Create Your Resume</a>
    @endguest

    <div class="small muted mt-3">No credit card • Shareable link • PDF export</div>
  </div>
  <span class="cta-glow"></span>
</section>

<!-- FOOTER -->
<footer class="pt-5 pb-4">
  <div class="container">
    <div class="row gy-4 align-items-start">
      <div class="col-md-4">
        <div class="fw-bold fs-5 mb-1">ResumeBuilder</div>
        <p class="small muted mb-2">Build, edit, and share professional resumes in minutes.</p>
        <p class="small muted mb-0">Final Year Project — 2025</p>
      </div>
      <div class="col-md-4">
        <h6 class="fw-semibold mb-2">Product</h6>
        <ul class="list-unstyled small">
          <li class="mb-1"><a href="#how" class="muted">How it works</a></li>
          <li class="mb-1"><a href="#templates" class="muted">Templates</a></li>
          <li class="mb-1"><a href="#features" class="muted">Features</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="fw-semibold mb-2">Get started</h6>
        @guest
          <a href="{{ route('register') }}" class="btn btn-brand btn-sm mb-2">Create free account</a>
          <div class="small muted">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none">Log in</a></div>
        @else
          <a href="{{ route('dashboard') }}" class="btn btn-brand btn-sm mb-2">Go to dashboard</a>
        @endguest
      </div>
    </div>

    <hr class="my-4 border-secondary opacity-25">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small muted">
      <div>© {{ date('Y') }} ResumeBuilder. All rights reserved.</div>
      <div class="mt-2 mt-md-0">Developed by Ayub Haidari</div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
