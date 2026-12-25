<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Water Billing System</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { 
    font-family: 'Poppins', sans-serif; 
    background: #f8f9fa; 
    scroll-behavior: smooth;
}
a { text-decoration: none; }

/* Navbar */
.navbar .btn { transition: all 0.3s ease; }
.navbar .btn:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

/* Hero Section */
.hero {
    background: 
        linear-gradient(rgba(0, 120, 255, 0.25), rgba(0, 0, 50, 0.35)),
        url('{{ asset('images/hero-bg.jpg') }}') no-repeat center center/cover;
    height: 70vh;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 30px;
}
.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    background: rgba(255, 255, 255, 0.10);
    backdrop-filter: blur(3px);
    padding: 50px 60px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    animation: fadeInUp 1.2s ease-in-out;
    color: #fff;
    max-width: 850px;
}
.hero-content h1 { font-size: 3.2rem; font-weight: 700; letter-spacing: 1px; margin-bottom: 10px; text-shadow: 0 3px 10px rgba(0,0,0,0.4); }
.hero-content p { font-size: 1.2rem; margin-top: 8px; opacity: 0.95; text-shadow: 0 2px 8px rgba(0,0,0,0.4); }
@keyframes fadeInUp { 0% { opacity: 0; transform: translateY(25px); } 100% { opacity: 1; transform: translateY(0); } }

/* Features Section */
.features .col-md-4 { opacity: 0; transform: translateY(50px); transition: all 0.6s ease-in-out; }
.features .col-md-4.visible { opacity: 1; transform: translateY(0); }
.features .feature-card > div {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: center;
    min-height: 320px;
    text-align: center;
    padding: 30px;
    transition: all 0.3s ease;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.features .feature-card > div:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    background: #f0f8ff;
}
.features i {
    color: #0d6efd;
    transition: transform 0.4s ease, color 0.4s ease;
}
.features .feature-card > div:hover i {
    transform: rotate(15deg) scale(1.3);
    color: #198754;
}

/* Neighborhoods Section */
.neighborhoods .card img {
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.neighborhoods .card img:hover { transform: scale(1.05); }

/* Contact Section */
.contact-section { background: #fff; padding: 70px 0; }
.contact-section h3 { font-weight: 700; color: #0d6efd; }
.contact-section .form-container, .contact-section .map-container { opacity: 0; transform: translateY(50px); transition: all 0.6s ease-in-out; }
.contact-section .form-container.visible, .contact-section .map-container.visible { opacity: 1; transform: translateY(0); }
.contact-section .form-container { background: #ffffff; padding: 30px 35px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); transition: transform 0.3s ease, box-shadow 0.3s ease; }
.contact-section .form-container:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0,0,0,0.2); }
.contact-section .form-control { border-radius: 10px; box-shadow: none; border: 1px solid #ddd; }
.contact-section .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 5px rgba(13, 110, 253, 0.3); }
.contact-section button { border-radius: 10px; padding: 10px 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.15); transition: 0.3s ease; }
.contact-section button:hover { transform: translateY(-3px); }
.contact-section .map-container { border-radius: 15px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.15); transition: transform 0.3s ease, box-shadow 0.3s ease; }
.contact-section .map-container:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0,0,0,0.2); }

/* Footer */
footer { background: linear-gradient(45deg, #0d6efd, #198754); color: white; font-weight: 500; }
footer .social-icons a { color: white; font-size: 1.5rem; margin: 0 10px; transition: transform 0.3s ease, color 0.3s ease; }
footer .social-icons a:hover { transform: scale(1.2) rotate(10deg); color: #ffc107; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">💧 Water Billing System</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ route('register') }}" class="btn btn-outline-success me-2">Register</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('bills.guest') }}" class="btn btn-success">Check Your Bill</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero mb-5">
    <div class="hero-content">
        <h1>Welcome to Water Billing System</h1>
        <p>Si fudud oo ammaan ah uga maamul biilasha biyahaaga meel kasta.</p>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 features">
    <div class="container text-center">
        <h3 class="mb-5">System Features</h3>
        <div class="row g-4">
            <div class="col-md-4 feature-card">
                <div>
                    <i class="bi bi-calculator display-4 mb-3"></i>
                    <h5>Bixinta Tooska ah</h5>
                    <p>Si toos ah u xisaabi oo u soo saar biilasha bil kasta ee macaamiisha.</p>
                </div>
            </div>
            <div class="col-md-4 feature-card">
                <div>
                    <i class="bi bi-person-circle display-4 mb-3"></i>
                    <h5>Gelitaanka Macaamiisha</h5>
                    <p>Macmiilku si fudud ayaa uga daawan karaa oo uga bixin karaa biilashooda khadka tooska ah wakhti kasta.</p>
                </div>
            </div>
            <div class="col-md-4 feature-card">
                <div>
                    <i class="bi bi-gear display-4 mb-3"></i>
                    <h5>Admin Dashboard</h5>
                    <p>Maamulayaasha waxay maamuli karaan bixinta, isticmaale-yaasha, isla markaana soo saari karaan warbixinno waxqabad.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Neighborhoods Section -->
<section class="py-5 neighborhoods">
    <div class="container text-center">
        <h3 class="mb-5 text-primary fw-bold">🏘️ Neighborhoods Using Water</h3>
        <div class="row g-4">
            <div class="col-md-4 col-sm-6">
                <div class="card shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ asset('images/neighborhood1.jpg') }}" class="card-img-top" alt="Neighborhood 1">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-semibold">Neighborhood 1</h5>
                        <p class="card-text text-muted">Active water distribution area.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ asset('images/neighborhood2.jpg') }}" class="card-img-top" alt="Neighborhood 2">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-semibold">Neighborhood 2</h5>
                        <p class="card-text text-muted">Served by our water system.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ asset('images/neighborhood3.jpg') }}" class="card-img-top" alt="Neighborhood 3">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-semibold">Neighborhood 3</h5>
                        <p class="card-text text-muted">Reliable water supply coverage.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section" id="contact">
    <div class="container text-center">
        <h3 class="mb-4">Contact Us</h3>
        <p class="lead mb-5">Ma qabtaa su'aal ama ma u baahan tahay caawimaad? Nala soo dir fariin hoose.</p>
        <div class="row justify-content-center mb-5">
            <div class="col-md-6">
                <div class="form-container">
                    <form>
                        <input type="text" class="form-control mb-3" placeholder="Your Name" required>
                        <input type="email" class="form-control mb-3" placeholder="Your Email" required>
                        <textarea class="form-control mb-3" rows="4" placeholder="Your Message" required></textarea>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-1"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.123456789!2d44.03282831528869!3d9.56094179371214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x123456789abcdef!2sHargeisa%2C%20Somaliland!5e0!3m2!1sen!2sus!4v1694599999999!5m2!1sen!2sus"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="text-center p-4 mt-5">
    <div>&copy; 2025 Water Billing System. All rights reserved.</div>
    <div class="social-icons mt-2">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-twitter"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-linkedin"></i></a>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const features = document.querySelectorAll('.feature-card');
const contactItems = document.querySelectorAll('.contact-section .form-container, .contact-section .map-container');

function revealOnScroll(elements){
    const triggerBottom = window.innerHeight * 0.85;
    elements.forEach(el => {
        const top = el.getBoundingClientRect().top;
        if(top < triggerBottom){
            el.classList.add('visible');
        }
    });
}

window.addEventListener('scroll', () => {
    revealOnScroll(features);
    revealOnScroll(contactItems);
});

window.addEventListener('load', () => {
    revealOnScroll(features);
    revealOnScroll(contactItems);
});
</script>
</body>
</html>
