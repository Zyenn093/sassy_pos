@extends('master')

@section('title', 'Login - Sassy Latte')

@section('cs')
<style>
    .auth-redirect {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .auth-redirect__card {
        background: white;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
        max-width: 460px;
        text-align: center;
    }

    .auth-redirect__card i {
        font-size: 2.2rem;
        color: #1f6fff;
        margin-bottom: 12px;
    }

    .auth-redirect__card h2 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .auth-redirect__card p {
        color: #64748b;
        margin-bottom: 18px;
    }
</style>
@endsection

@section('content')
<div class="auth-redirect">
    <div class="auth-redirect__card">
        <i class="bi bi-box-arrow-in-right"></i>
        <h2>Login</h2>
        <p>The login form opens in a popup. If it didn't appear, click the button below.</p>
        <button class="btn btn-auth btn-auth--solid" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-open="login">
            Open Login Form
        </button>
    </div>
</div>

<script>
    window.__openAuthModal = true;
    window.__authTab = 'login';
</script>
@endsection

