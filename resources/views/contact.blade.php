@extends('layouts.app')
@section('constant')

<section class="contact-header">
    <h1>Contact Us</h1>
    <p>We are here to help! Reach out to BTTE for any inquiries.</p>
</section>

<section class="contact-info">
    <div class="contact-card">
        <h3>Office Address</h3>
        <p>Board of Trade & Technical Education Islamabad</p>
        <p>Shaheen Abad, Tarnol, Islamabad</p>
    </div>

    <div class="contact-card">
        <h3>Online Verification</h3>
        <p>For online verification, please visit:</p>
        <a href="https://www.btte.com.pk" target="_blank">www.btte.com.pk</a>
    </div>

    <div class="contact-card">
        <h3>Email</h3>
        <p>info@btte.com.pk</p>
    </div>
</section>

<style>
/* Base Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

.contact-header {
    text-align: center;
    padding: 50px 20px;
    background-color: #007F3F;
    color: #fff;
}

.contact-header h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.contact-header p {
    font-size: 1.1rem;
}

/* Contact Cards Container */
.contact-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    max-width: 1000px;
    margin: 40px auto;
    padding: 0 20px;
}

/* Individual Card */
.contact-card {
    background-color: #fff;
    border-radius: 12px;
    padding: 25px 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
}

.contact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

.contact-card h3 {
    color: #007F3F;
    margin-bottom: 10px;
    font-size: 1.2rem;
}

.contact-card p, .contact-card a {
    color: #555;
    font-size: 1rem;
    margin-bottom: 5px;
    text-decoration: none;
}

.contact-card a:hover {
    color: #007F3F;
    text-decoration: underline;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .contact-info {
        grid-template-columns: 1fr; /* 1 card per row */
        padding: 0 15px;
        gap: 20px;
    }

    .contact-card {
        padding: 20px 15px;
    }
}

@media (max-width: 576px) {
    .contact-header h1 {
        font-size: 1.8rem;
    }

    .contact-header p {
        font-size: 1rem;
    }

    .contact-card h3 {
        font-size: 1.1rem;
    }

    .contact-card p, .contact-card a {
        font-size: 0.95rem;
    }
}
</style>

@endsection
