@extends("layouts.guest")

@section("title", " | Forgot Password")

@section("content")
<div class="w-full max-w-sm mx-auto">
    {{-- Header --}}
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#211f26] mb-4">
            <span class="material-symbols-outlined text-[#b7c4ff] text-2xl">lock_reset</span>
        </div>
        <h1 class="font-bold text-2xl text-[#e5e2e1] mb-2">Forgot Password</h1>
        <p class="text-sm text-[#cac5d5]">No problem. Just let us know your email address and we will email you a password reset link.</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-4 p-3 bg-[#003ec7]/20 border border-[#b7c4ff]/30 rounded-lg">
            <p class="text-sm text-[#b7c4ff]">{{ session('status') }}</p>
        </div>
    @endif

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

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Email Address</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">mail</span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full pl-10 pr-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="you@example.com"/>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="w-full py-3 bg-[#b7c4ff] text-[#003ec7] font-medium text-sm rounded-lg hover:bg-[#dde1ff] active:scale-[0.98] transition-all shadow-md mt-6">
            Email Password Reset Link
        </button>
    </form>

    {{-- Login Link --}}
    <p class="text-center mt-6 text-sm text-[#cac5d5]">
        Remember your password?
        <a href="{{ route('login') }}" class="text-[#b7c4ff] hover:text-[#dde1ff] font-medium">Sign in</a>
    </p>
</div>
@endsection