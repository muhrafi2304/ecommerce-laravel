{{-- Toast Notification Component --}}
@if(session('success') || session('error') || session('warning'))
    <div id="toast-container" class="fixed top-20 right-4 z-[100] flex flex-col gap-3 max-w-sm">
        @if(session('success'))
            <div class="toast-notification flex items-center gap-3 bg-surface-container-lowest border border-primary/30 rounded-xl p-4 shadow-lg animate-slide-in">
                <span class="material-symbols-outlined text-primary">check_circle</span>
                <p class="text-on-surface font-body-md">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="toast-notification flex items-center gap-3 bg-error-container border border-error/30 rounded-xl p-4 shadow-lg animate-slide-in">
                <span class="material-symbols-outlined text-error">error</span>
                <p class="text-on-error-container font-body-md">{{ session('error') }}</p>
            </div>
        @endif

        @if(session('warning'))
            <div class="toast-notification flex items-center gap-3 bg-tertiary-fixed border border-tertiary/30 rounded-xl p-4 shadow-lg animate-slide-in">
                <span class="material-symbols-outlined text-tertiary">warning</span>
                <p class="text-on-tertiary-fixed font-body-md">{{ session('warning') }}</p>
            </div>
        @endif
    </div>

    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .animate-slide-in {
            animation: slideIn 0.3s ease-out;
        }
    </style>

    <script>
        // Auto-dismiss after 3 seconds
        setTimeout(function() {
            const container = document.getElementById('toast-container');
            if (container) {
                container.style.opacity = '0';
                container.style.transition = 'opacity 0.3s ease';
                setTimeout(() => container.remove(), 300);
            }
        }, 3000);
    </script>
@endif
