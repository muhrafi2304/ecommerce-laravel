@extends("layouts.guest")

@section("title", " | Verify Email")

@section("content")
<div class="w-full max-w-sm mx-auto">
    {{-- Header --}}
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#211f26] mb-4">
            <span class="material-symbols-outlined text-[#b7c4ff] text-2xl">mark_email_unread</span>
        </div>
        <h1 class="font-bold text-2xl text-[#e5e2e1] mb-2">Verify Email</h1>
        <p class="text-sm text-[#cac5d5]">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>
    </div>

    {{-- Success Message --}}
    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 p-3 bg-[#003ec7]/20 border border-[#b7c4ff]/30 rounded-lg">
            <p class="text-sm text-[#b7c4ff]">A new verification link has been sent to the email address you provided during registration.</p>
        </div>
    @endif

    <div class="flex flex-col gap-4">
        {{-- Resend Verification Email --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full py-3 bg-[#b7c4ff] text-[#003ec7] font-medium text-sm rounded-lg hover:bg-[#dde1ff] active:scale-[0.98] transition-all shadow-md">
                Resend Verification Email
            </button>
        </form>

        {{-- Log Out --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-3 bg-[#211f26] border border-[#44464f] text-[#cac5d5] font-medium text-sm rounded-lg hover:bg-[#36343b] hover:text-[#e5e2e1] transition-all">
                Log Out
            </button>
        </form>
    </div>
</div>
@endsection