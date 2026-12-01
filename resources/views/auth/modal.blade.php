<div class="modal fade auth-modal" id="authModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content auth-modal__content">
            <button type="button" class="btn-close auth-modal__close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="auth-modal__grid">
                <div class="auth-modal__aside">
                    <div class="auth-modal__brand">
                        <i class="bi bi-cup-hot-fill"></i>
                        <span>Sassy Latte</span>
                    </div>
                    <h3>Good coffee, better days.</h3>
                    <p>Sign in to track orders, save favorites, and get member-only deals.</p>
                    <div class="auth-modal__features">
                        <div class="auth-modal__feature">
                            <i class="bi bi-lightning-charge"></i>
                            <span>Fast checkout</span>
                        </div>
                        <div class="auth-modal__feature">
                            <i class="bi bi-bag-check"></i>
                            <span>Order history</span>
                        </div>
                        <div class="auth-modal__feature">
                            <i class="bi bi-gift"></i>
                            <span>Member rewards</span>
                        </div>
                    </div>
                    <div class="auth-modal__pattern"></div>
                </div>
                <div class="auth-modal__main">
                    <div class="auth-tabs">
                        <button type="button" class="auth-tab active" data-auth-tab="login">Login</button>
                        <button type="button" class="auth-tab" data-auth-tab="register">Sign Up</button>
                    </div>

                    @if(session('success'))
                        <div class="auth-alert auth-alert--success">
                            <i class="bi bi-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="auth-alert auth-alert--error">
                            <i class="bi bi-exclamation-circle"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="auth-panel active" data-auth-panel="login">
                        <h4>Welcome back</h4>
                        <p class="auth-subtitle">Sign in to continue your coffee journey.</p>
                        <form method="POST" action="{{ route('user.login') }}" class="auth-form">
                            @csrf
                            <div class="auth-field">
                                <label for="login_email">Email Address</label>
                                <input type="email"
                                       id="login_email"
                                       name="email"
                                       class="auth-input @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email"
                                       required>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="auth-field">
                                <label for="login_password">Password</label>
                                <input type="password"
                                       id="login_password"
                                       name="password"
                                       class="auth-input @error('password') is-invalid @enderror"
                                       placeholder="Enter your password"
                                       required>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="auth-row">
                                <label class="auth-check">
                                    <input type="checkbox" name="remember">
                                    <span>Remember me</span>
                                </label>
                                <a href="#" class="auth-link">Forgot password?</a>
                            </div>

                            <button type="submit" class="auth-submit auth-submit--login">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Sign In
                            </button>
                        </form>

                        <div class="auth-divider">
                            <span>or continue with</span>
                        </div>

                        <div class="auth-social">
                            <a href="{{ route('auth.google') }}" class="auth-social__btn" title="Login with Google">
                                <i class="bi bi-google"></i>
                            </a>
                            <button type="button" class="auth-social__btn" title="Login with Facebook" disabled style="opacity: 0.5;">
                                <i class="bi bi-facebook"></i>
                            </button>
                            <button type="button" class="auth-social__btn" title="Login with Twitter" disabled style="opacity: 0.5;">
                                <i class="bi bi-twitter-x"></i>
                            </button>
                        </div>

                        <div class="auth-switch">
                            Don't have an account?
                            <button type="button" class="auth-switch__link" data-auth-tab="register">Create one</button>
                        </div>
                    </div>

                    <div class="auth-panel" data-auth-panel="register">
                        <h4>Create account</h4>
                        <p class="auth-subtitle">Join the club for perks and faster checkout.</p>
                        <form method="POST" action="{{ route('user.register') }}" class="auth-form">
                            @csrf
                            <div class="auth-field">
                                <label for="register_name">Full Name</label>
                                <input type="text"
                                       id="register_name"
                                       name="name"
                                       class="auth-input @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}"
                                       placeholder="Enter your full name"
                                       required>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="auth-field">
                                <label for="register_email">Email Address</label>
                                <input type="email"
                                       id="register_email"
                                       name="email"
                                       class="auth-input @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email"
                                       required>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="auth-grid">
                                <div class="auth-field">
                                    <label for="register_password">Password</label>
                                    <input type="password"
                                           id="register_password"
                                           name="password"
                                           class="auth-input @error('password') is-invalid @enderror"
                                           placeholder="Create password"
                                           required>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                    <div class="password-strength">
                                        <div class="strength-bar">
                                            <div class="strength-fill" id="strengthFill"></div>
                                        </div>
                                        <div class="strength-text" id="strengthText"></div>
                                    </div>
                                </div>

                                <div class="auth-field">
                                    <label for="register_password_confirmation">Confirm Password</label>
                                    <input type="password"
                                           id="register_password_confirmation"
                                           name="password_confirmation"
                                           class="auth-input"
                                           placeholder="Confirm password"
                                           required>
                                </div>
                            </div>

                            <label class="auth-check auth-check--terms">
                                <input type="checkbox" name="terms" required>
                                <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
                            </label>

                            <button type="submit" class="auth-submit auth-submit--register">
                                <i class="bi bi-person-plus"></i>
                                Sign Up
                            </button>
                        </form>

                        <div class="auth-divider">
                            <span>or continue with</span>
                        </div>

                        <div class="auth-social">
                            <a href="{{ route('auth.google') }}" class="auth-social__btn" title="Sign up with Google">
                                <i class="bi bi-google"></i>
                            </a>
                            <button type="button" class="auth-social__btn" title="Sign up with Facebook" disabled style="opacity: 0.5;">
                                <i class="bi bi-facebook"></i>
                            </button>
                            <button type="button" class="auth-social__btn" title="Sign up with Twitter" disabled style="opacity: 0.5;">
                                <i class="bi bi-twitter-x"></i>
                            </button>
                        </div>

                        <div class="auth-switch">
                            Already have an account?
                            <button type="button" class="auth-switch__link" data-auth-tab="login">Sign in</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
