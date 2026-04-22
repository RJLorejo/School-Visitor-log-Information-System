<style>
.img {
    position: relative;
    width: 400px;
    height: 500px;
    margin: 0 auto 15px;
    overflow: hidden;
    border-radius: 10px;
}

.img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.img::before {
    content: "";
    position: absolute;
    inset: 0;

    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    mask-image: radial-gradient(
        ellipse at center,
        transparent 70%,   
        rgba(0,0,0,0.3) 55%,
        black 75%       
    );

    -webkit-mask-image: radial-gradient(
        ellipse at center,
        transparent 30%,
        rgba(0,0,0,0.3) 55%,
        black 75%
    );
}
</style>
@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row align-items-center">
            <div class="col-md-6 ">
                <div class="card p-4 shadow-sm">
                    <h3>Edit Profile</h3>
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Password (optional)</label>
                            <div class="input-group mb-2">
                                <input type="password" id="password" name="password" class="form-control">
                                <div class="input-group-append" onclick="togglePassword()" style="cursor:pointer;">
                                    <div class="input-group-text">
                                        <span id="eye-icon" class="fas fa-eye text-muted"></span>
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted">Leave blank if you don't want to change password</small>
                        </div>

                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back</a>
                        <button class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
            <div class="col-md-6 img">
                <img src="{{ asset('img/logo.jpg') }}">
            </div>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordField = document.getElementById("password");
            const eyeIcon = document.getElementById("eye-icon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
@endsection
