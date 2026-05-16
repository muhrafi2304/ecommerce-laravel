@extends("layouts.guest")

@section("title", " | Confirm Password")

@section("content")
<div class="w-full max-w-sm mx-auto">
    {{-- Header --}}
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#211f26] mb-4">
            <span class="material-symbols-outlined text-[#b7c4ff] text-2xl">shield</span>
        </div>
        <h1 class="font-bold text-2xl text-[#e5e2e1] mb-2">Confirm Password</h1>
        <p class="text-sm text-[#cac5d5]">This is a secure area of the application. Please confirm your password before continuing.</p>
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

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        {{-- Password --}}
        <div>
            <label for="password" class="block font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Password</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-lg">lock</span>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full pl-10 pr-12 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Enter your password"/>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="w-full py-3 bg-[#b7c4ff] text-[#003ec7] font-medium text-sm rounded-lg hover:bg-[#dde1ff] active:scale-[0.98] transition-all shadow-md mt-6">
            Confirm
        </button>
    </form>
</div>
@endsection