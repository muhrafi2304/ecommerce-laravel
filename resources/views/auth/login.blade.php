@extends("layouts.guest")

@section("title", " | Login")

@section("content")
<div class="w-full max-w-sm mx-auto">
    {{-- Header --}}
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#211f26] mb-4">
            <span class="material-symbols-outlined text-[#b7c4ff] text-2xl">person</span>
        </div>
        <h1 class="font-bold text-2xl text-[#e5e2e1] mb-2">Welcome Back</h1>
        <p class="text-sm text-[#cac5d5]">Sign in to continue to SneakerID</p>
    </div>

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-[#93000a] border border-[#ffb4ab]/30 rounded-lg">
            <ul class="list-disc list-inside text-sm text-[#ffb4ab]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route("login") }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Email Address</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">mail</span>
                <input id="email" name="email" type="email" value="{{ old("email") }}" required autofocus autocomplete="username" class="w-full pl-10 pr-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="you@example.com"/>
            </div>
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Password</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">lock</span>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full pl-10 pr-12 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Enter your password"/>
                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#cac5d5] hover:text-[#e5e2e1] transition-colors">
                    <span id="eye-icon" class="material-symbols-outlined text-lg">visibility</span>
                </button>
            </div>
        </div>

        {{-- Remember & Forgot --}}
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" name="remember" type="checkbox" class="w-4 h-4 rounded border-[#44464f] bg-[#211f26] text-[#b7c4ff] focus:ring-0 focus:ring-offset-0"/>
                <span class="text-sm text-[#cac5d5]">Remember me</span>
            </label>
            @if (Route::has("password.request"))
                <a href="{{ route("password.request") }}" class="text-sm text-[#b7c4ff] hover:text-[#dde1ff] font-medium">Forgot password?</a>
            @endif
        </div>

        {{-- Submit --}}
        <button type="submit" class="w-full py-3 bg-[#b7c4ff] text-[#003ec7] font-medium text-sm rounded-lg hover:bg-[#dde1ff] active:scale-[0.98] transition-all shadow-md">
            Sign In
        </button>
    </form>

    {{-- Divider --}}
    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-[#44464f]"></div>
        </div>
        <div class="relative flex justify-center text-xs">
            <span class="px-3 bg-[#121217] text-[#cac5d5]">or continue with</span>
        </div>
    </div>

    {{-- Social Login (Disabled) --}}
    <button type="button" class="w-full flex items-center justify-center gap-2 py-3 bg-[#211f26] border border-[#44464f] rounded-lg cursor-not-allowed opacity-50" title="Coming soon">
        <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
        <span class="text-sm font-medium text-[#cac5d5]">Google</span>
    </button>

    {{-- Register Link --}}
    <p class="text-center mt-6 text-sm text-[#cac5d5]">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-[#b7c4ff] hover:text-[#dde1ff] font-medium">Create account</a>
    </p>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}
</script>
@endsection