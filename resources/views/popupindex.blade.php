<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popup Form</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- CSRF token -->
    <style>
        .error-message {
            color: red;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .success-message {
            color: green;
            margin-bottom: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>
<section class="main">
    <div class="main-wrapper"
         style="background-image: url('{{ asset(($popup->background_image ?? 'default.png')) }}');">

        <div class="close-btn">
            <!-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                <path d="M183.1 137.4C170.6 124.9 150.3 124.9 137.8 137.4C125.3 149.9 125.3 170.2 137.8 182.7L275.2 320L137.9 457.4C125.4 469.9 125.4 490.2 137.9 502.7C150.4 515.2 170.7 515.2 183.2 502.7L320.5 365.3L457.9 502.6C470.4 515.1 490.7 515.1 503.2 502.6C515.7 490.1 515.7 469.8 503.2 457.3L365.8 320L503.1 182.6C515.6 170.1 515.6 149.8 503.1 137.3C490.6 124.8 470.3 124.8 457.8 137.3L320.5 274.7L183.1 137.4z"/>
            </svg> -->
        </div>

        <div class="main-text">
            <h2>{!! $popup->title ?? 'WAIT! You’re Leaving Extra Savings Behind!' !!}</h2>
            <p>{!! $popup->subtext ?? 'New customers like you get an extra <span>10% OFF</span>' !!}</p>

            <!-- Messages -->
            <div id="form-messages"></div>

            <form id="popupForm" action="{{ route('popup.submit') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
 <input type="text" 
           name="phone" 
           placeholder="Phone Number" 
           value="{{ old('phone') }}" 
           required
           pattern="\d{10,15}" 
           title="Phone number must be between 10 and 15 digits">                <button type="submit" style="background: {{ $popup->button_color ?? '#ff9800' }};">
                    YES! I WANT A COUPON
                </button>
            </form>
        </div>

        <div class="main-text thank-you">
            <h2>{!! $popup->title2 ?? 'Thank you!' !!}</h2>
            <p>{!! $popup->subtext2 ?? 'Use code <span>NEW10EXTRA</span> now — this bonus disappears in 5 minutes!' !!}</p>
        </div>

    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const f = document.querySelector(".main-text:not(.thank-you)");
    const t = document.querySelector(".main-text.thank-you");
    const form = document.getElementById("popupForm");
    const messages = document.getElementById("form-messages");

    t.style.display = "none";

    form.addEventListener("submit", function(e) {
        e.preventDefault();
        messages.innerHTML = '';

        const formData = new FormData(form);

        fetch(form.action, {
            method: "POST",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'error'){
                let html = '<div class="error-message"><ul>';
                data.errors.forEach(error => {
                    html += `<li>${error}</li>`;
                });
                html += '</ul></div>';
                messages.innerHTML = html;
            } else if(data.status === 'success'){
                messages.innerHTML = `<div class="success-message">${data.message}</div>`;
                setTimeout(() => {
                    f.style.display = "none";
                    t.style.display = "block";
                }, 1000);
                form.reset();
            }
        })
        .catch(err => {
            console.error(err);
            messages.innerHTML = '<div class="error-message">Something went wrong. Please try again.</div>';
        });
    });
});
</script>
</body>
</html>
