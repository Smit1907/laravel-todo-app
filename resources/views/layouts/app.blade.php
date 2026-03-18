<!DOCTYPE html>
<html>
<head>
    <title>Todo System</title>

    <!-- 🔥 Prevent Dark Mode Flicker -->
    <script>
    (function() {
        const savedTheme = localStorage.getItem("theme");
        if (savedTheme === "dark") {
            document.documentElement.classList.add("dark-mode");
        }
    })();
    </script>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    /* ===== BASE ===== */
    body {
        transition: background 0.3s ease, color 0.3s ease;
        background: #f4f6f9;
    }

    /* ===== NAVBAR ===== */
    .navbar {
        backdrop-filter: blur(10px);
    }

    .navbar-brand {
        font-weight: bold;
        cursor: pointer;
    }

    /* ===== GLASS CARD ===== */
    .glass {
        backdrop-filter: blur(15px);
        background: rgba(255,255,255,0.2);
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.2);
        transition: 0.3s ease;
    }

    .glass:hover {
        transform: translateY(-3px);
    }

    /* ===== BUTTON ===== */
    .btn-premium {
        background: linear-gradient(135deg,#667eea,#764ba2);
        border: none;
        color: white;
        transition: 0.2s ease;
    }

    .btn-premium:hover {
        transform: scale(1.05);
        color: white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .btn-smooth {
        transition: 0.2s ease;
    }

    .btn-smooth:hover {
        transform: scale(1.05);
    }

    /* ===== DARK MODE ===== */
    html.dark-mode body {
        background: #121212;
        color: #eee;
    }

    .dark-mode .glass {
        background: rgba(30,30,30,0.6);
        border: 1px solid rgba(255,255,255,0.08);
    }

    .dark-mode .navbar {
        background: #000 !important;
    }

    /* Input fix */
    .dark-mode .form-control {
        background: rgba(255,255,255,0.08);
        color: white;
        border-color: rgba(255,255,255,0.2);
    }

    .dark-mode .form-control::placeholder {
        color: rgba(255,255,255,0.5);
    }

    .dark-mode .form-floating > label {
        color: rgba(255,255,255,0.6);
    }

    /* ===== THEME TOGGLE ===== */
    .mode-toggle {
        cursor: pointer;
        font-size: 20px;
        transition: transform 0.3s ease;
    }

    .mode-toggle:hover {
        transform: rotate(20deg) scale(1.2);
    }
#bg-animation {
    position: fixed;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    overflow: hidden;
}

/* DARK MODE → STARS */
.dark-mode #bg-animation {
    background: black;
}

.dark-mode #bg-animation::before {
    content: "";
    position: absolute;
    width: 300%;
    height: 300%;
    background-image:
        radial-gradient(2px 2px rgba(255,255,255,0.8), transparent),
        radial-gradient(1px 1px rgba(255,255,255,0.5), transparent);
    background-size: 120px 120px;
    animation: starsMove 80s linear infinite;
    opacity: 0.6;
}

/* LIGHT MODE → CLOUDS */
#bg-animation::after {
    content: "";
    position: absolute;
    width: 300%;
    height: 100%;
    background: linear-gradient(
        to right,
        #ffffff 0%,
        #f0f4ff 50%,
        #ffffff 100%
    );
    animation: cloudsMove 60s linear infinite;
    opacity: 0.4;
}

.dark-mode #bg-animation::after {
    display: none;
}

@keyframes starsMove {
    from { transform: translateY(0); }
    to { transform: translateY(-600px); }
}

@keyframes cloudsMove {
    from { transform: translateX(0); }
    to { transform: translateX(-600px); }
}

.mode-toggle {
    font-size: 22px;
    cursor: pointer;
    display: inline-block;
    transition: transform 0.4s ease, filter 0.4s ease;
}

.mode-toggle.animate {
    transform: rotate(360deg) scale(1.3);
    filter: drop-shadow(0 0 10px gold);
}
    </style>
</head>

<body>


<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <span onclick="window.location.href='/'" class="navbar-brand">
            TodoApp
        </span>

        <div class="ms-auto d-flex align-items-center text-white">

            
            <!-- 🌙 Dark Mode Toggle -->
            <span id="themeIcon"
            class="mode-toggle text-warning me-3"
            onclick="toggleMode()">
        </span>
        
        @auth
                <!-- 👑 Admin -->
                @if(auth()->user()->role === 'admin')
                    <a href="/admin/users" class="btn btn-sm btn-info me-3">
                        Admin
                    </a>
                @endif

                <!-- 👤 Name -->
                <span class="me-3">
                    {{ auth()->user()->name }}
                </span>

                <!-- 🚪 Logout -->
                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>

            @endauth

        </div>

    </div>
</nav>

<div id="bg-animation"></div>
<!-- 🔥 CONTENT -->
<div class="container mt-4">

    @yield('content')
    
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- 🔥 THEME SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const root = document.documentElement;
    const icon = document.getElementById("themeIcon");

    function applyTheme(theme) {
        if (theme === "dark") {
            root.classList.add("dark-mode");
            if(icon) icon.textContent = "☀️";
        } else {
            root.classList.remove("dark-mode");
            if(icon) icon.textContent = "🌙";
        }
    }

    const savedTheme = localStorage.getItem("theme") || "light";
    applyTheme(savedTheme);

    window.toggleMode = function () {

        const icon = document.getElementById("themeIcon");

        // 🔥 animation start
        icon.classList.add("animate");

        setTimeout(() => {

            const isDark = root.classList.contains("dark-mode");

            if (isDark) {
                root.classList.remove("dark-mode");
                localStorage.setItem("theme", "light");
                icon.textContent = "🌙";
            } else {
                root.classList.add("dark-mode");
                localStorage.setItem("theme", "dark");
                icon.textContent = "☀️";
            }

            // 🔥 animation end
            icon.classList.remove("animate");

        }, 300);
    };

});
</script>

</body>
</html>