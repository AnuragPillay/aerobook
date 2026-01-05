<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to AeroBook</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {{-- Optional: Bootstrap for styling --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
       html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      background: #000;
      font-family: 'Segoe UI', sans-serif;
    }

    video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      object-fit: cover;
      z-index: 1;
    }
    .overlay-container {
  position: absolute;
  top: 1%;
  width: 100%;
  z-index: 2;
}

.logo-top {
  height: 200px;
  max-width: 200px;
  animation: fadeInDown 1.2s ease-out;
}

.tagline {
  margin-top: 3px;
  font-family: 'Times New Roman', serif;
  font-size: 1.8rem;
  font-weight: 600;
  color: white;
  text-shadow: 1px 1px 5px rgba(0,0,0,0.7);
  animation: fadeInUp 1.4s ease-out;
}

.brand-name {
  color: #00bfff;
  font-size: 3.2rem;
  font-weight: 700;
  font-family: 'EB Garamond', serif;
  letter-spacing: 1px;
}

@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
} 
    </style>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        const redirectUrl = "{{ url('/user/home') }}";

        localStorage.setItem('logoTransition', 'true');
        
        document.getElementById('splashVideo').addEventListener('ended', function () {
            window.location.href = redirectUrl;
        });

        // Fallback in case 'ended' doesn't trigger
        setTimeout(() => {
            window.location.href = redirectUrl;
        }, 4100);
    });
</script>

</head>
<body>
    <video id="splashVideo" autoplay muted playsinline>
      <source src="{{ asset('images/animations/intro.mp4') }}" type="video/mp4">
      Your browser does not support the video tag.
  </video>

  <div class="overlay-container text-center">
    <img src="{{ asset('images/animations/logo-removebg.png') }}" alt="AeroBook Logo" class="logo-top">
    <div class="tagline">
      Fly with <span class="brand-name">AeroBook</span>
    </div>
  </div>

</body>
</html>
