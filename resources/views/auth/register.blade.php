@extends("layouts.guest")

@section("title", " | Register")

@section("content")
<div class="w-full max-w-sm mx-auto">
    {{-- Header --}}
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#211f26] mb-4">
            <span class="material-symbols-outlined text-[#b7c4ff] text-2xl">person_add</span>
        </div>
        <h1 class="font-bold text-2xl text-[#e5e2e1] mb-2">Create Account</h1>
        <p class="text-sm text-[#cac5d5]">Join SneakerID for exclusive drops</p>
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

    <form method="POST" action="{{ route("register") }}" class="space-y-4">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Full Name</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">badge</span>
                <input id="name" name="name" type="text" value="{{ old("name") }}" required autofocus autocomplete="name" class="w-full pl-10 pr-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Enter your name"/>
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Email Address</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">mail</span>
                <input id="email" name="email" type="email" value="{{ old("email") }}" required autocomplete="username" class="w-full pl-10 pr-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="you@example.com"/>
            </div>
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Password</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">lock</span>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full pl-10 pr-12 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Create a password"/>
                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#cac5d5] hover:text-[#e5e2e1] transition-colors">
                    <span id="eye-icon" class="material-symbols-outlined text-lg">visibility</span>
                </button>
            </div>
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Confirm Password</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">lock_reset</span>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full pl-10 pr-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Confirm your password"/>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="w-full py-3 bg-[#b7c4ff] text-[#003ec7] font-medium text-sm rounded-lg hover:bg-[#dde1ff] active:scale-[0.98] transition-all shadow-md mt-6">
            Create Account
        </button>
    </form>

    {{-- Login Link --}}
    <p class="text-center mt-6 text-sm text-[#cac5d5]">
        Already have an account?
        <a href="{{ route('login') }}" class="text-[#b7c4ff] hover:text-[#dde1ff] font-medium">Sign in</a>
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