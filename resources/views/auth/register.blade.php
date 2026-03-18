@extends('layouts.app')

@section('content')

<style>

/* Center */
.register-wrapper {
    min-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Glass card */
.register-card {
    width: 100%;
    max-width: 420px;
    padding: 35px;
    border-radius: 20px;
    backdrop-filter: blur(20px);
    background: rgba(255,255,255,0.15);
    box-shadow: 0 15px 50px rgba(0,0,0,0.2);
    position: relative;
    overflow: hidden;
}

.dark-mode .register-card {
    background: rgba(30,30,30,0.7);
}

/* Title */
.register-title {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 25px;
}

/* Input */
.input-group {
    position: relative;
    margin-bottom: 20px;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ccc;
    outline: none;
    background: transparent;
    color: inherit;
    transition: 0.3s;
}

/* Glow */
.input-group input:focus {
    border-color: #667eea;
    box-shadow: 0 0 12px rgba(102,126,234,0.6);
}

/* Label */
.input-group label {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: gray;
    transition: 0.3s;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: -8px;
    font-size: 12px;
    background: white;
    padding: 0 6px;
    border-radius: 6px;
}

.dark-mode .input-group input:focus + label,
.dark-mode .input-group input:not(:placeholder-shown) + label {
    background: #121212;
}

/* Button */
.register-btn {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    background: linear-gradient(135deg,#667eea,#764ba2);
    border: none;
    color: white;
    font-weight: bold;
    transition: 0.3s;
}

.register-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* Eye icon */
.toggle-eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}

/* Shine effect */
.register-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: shine 4s linear infinite;
}

@keyframes shine {
    from { transform: translateX(-100%); }
    to { transform: translateX(100%); }
}

.error-msg {
    color: red;
    font-size: 13px;
    margin-top: -10px;
    margin-bottom: 10px;
}

</style>


<div class="register-wrapper">

    <div class="register-card">

        <div class="register-title">✨ Create Account</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="input-group">
                <input type="text" name="name" required placeholder=" ">
                <label>Full Name</label>
            </div>
            @error('name')
                <div class="error-msg">{{ $message }}</div>
            @enderror

            <!-- Email -->
            <div class="input-group">
                <input type="email" name="email" required placeholder=" ">
                {{-- <label>Email</label> --}}
            </div>
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror

            <!-- Password -->
            <div class="input-group">
                <input type="password" id="password" name="password" required placeholder=" ">
                {{-- <label>Password</label> --}}
                <span class="toggle-eye" onclick="togglePassword('password')">👁</span>
            </div>
            @error('password')
                <div class="error-msg">{{ $message }}</div>
            @enderror

            <!-- Confirm Password -->
            <div class="input-group">
                <input type="password" id="confirmPassword" name="password_confirmation" required placeholder=" ">
                {{-- <label>Confirm Password</label> --}}
                <span class="toggle-eye" onclick="togglePassword('confirmPassword')">👁</span>
            </div>

            <button class="register-btn">🚀 Register</button>

        </form>

        <div class="text-center mt-3">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </div>

    </div>

</div>


<script>

/* Toggle password */
function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}

</script>

@endsection