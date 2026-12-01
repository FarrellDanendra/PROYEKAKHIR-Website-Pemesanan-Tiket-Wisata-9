@props(['isAdmin' => false])

<div id="global-toast-container"
     class="fixed {{ $isAdmin ? 'top-20' : 'top-24' }} right-5 z-50 flex flex-col gap-3 w-80 sm:w-96 pointer-events-none">
</div>

<style>
    .mlaku-toast {
        opacity: 1;
        transform: translateY(0);
        transition: opacity 0.4s ease, transform 0.4s ease;
    }
    .mlaku-toast.mlaku-toast-hide {
        opacity: 0;
        transform: translateY(-8px);
    }
    @keyframes mlakuToastProgress {
        from { width: 0%; }
        to { width: 100%; }
    }
    .mlaku-toast-bar {
        width: 0%;
        animation: mlakuToastProgress 3s linear forwards;
    }
</style>

<script>
(function () {
    const typeStyles = {
        success: {
            wrapper: 'bg-emerald-600 text-white border-emerald-700',
            icon: 'fa-check-circle text-emerald-100',
            barBg: 'bg-emerald-800/40',
            barFill: 'bg-white',
            closeBtn: 'text-emerald-100 hover:text-white hover:bg-emerald-700/60',
        },
        error: {
            wrapper: 'bg-rose-600 text-white border-rose-700',
            icon: 'fa-exclamation-circle text-rose-100',
            barBg: 'bg-rose-800/40',
            barFill: 'bg-white',
            closeBtn: 'text-rose-100 hover:text-white hover:bg-rose-700/60',
        },
        info: {
            wrapper: 'bg-[#13357B] text-white border-blue-900',
            icon: 'fa-info-circle text-blue-100',
            barBg: 'bg-blue-950/40',
            barFill: 'bg-white',
            closeBtn: 'text-blue-100 hover:text-white hover:bg-blue-800/60',
        },
    };

    window.showToast = function (message, type = 'success') {
        const container = document.getElementById('global-toast-container');
        if (!container || !message) return;

        const style = typeStyles[type] || typeStyles.info;
        const toast = document.createElement('div');
        toast.className = `mlaku-toast pointer-events-auto relative overflow-hidden rounded-xl border shadow-2xl ${style.wrapper}`;
        toast.setAttribute('role', 'alert');

        const inner = document.createElement('div');
        inner.className = 'flex items-start justify-between gap-3 px-4 py-3.5';

        const left = document.createElement('div');
        left.className = 'flex items-start gap-2.5 min-w-0 flex-1';

        const icon = document.createElement('i');
        icon.className = `fas ${style.icon} text-base mt-0.5 shrink-0`;

        const text = document.createElement('p');
        text.className = 'text-xs sm:text-sm font-semibold leading-snug break-words';
        text.textContent = message;

        left.appendChild(icon);
        left.appendChild(text);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = `w-6 h-6 rounded-lg flex items-center justify-center shrink-0 transition ${style.closeBtn}`;
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.innerHTML = '<i class="fas fa-times text-xs"></i>';

        inner.appendChild(left);
        inner.appendChild(closeBtn);

        const progressTrack = document.createElement('div');
        progressTrack.className = `w-full h-1 ${style.barBg}`;

        const progressFill = document.createElement('div');
        progressFill.className = `h-full mlaku-toast-bar ${style.barFill}`;
        progressTrack.appendChild(progressFill);

        toast.appendChild(inner);
        toast.appendChild(progressTrack);
        container.appendChild(toast);

        let removed = false;
        const dismiss = () => {
            if (removed) return;
            removed = true;
            toast.classList.add('mlaku-toast-hide');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 400);
        };

        closeBtn.addEventListener('click', dismiss);
        setTimeout(dismiss, 3000);
    };

    document.addEventListener('DOMContentLoaded', function () {
        @if (session('success'))
            window.showToast(@json(session('success')), 'success');
        @endif
        @if (session('error'))
            window.showToast(@json(session('error')), 'error');
        @endif
        @if (session('info'))
            window.showToast(@json(session('info')), 'info');
        @endif
        @if (session('status') === 'verification-link-sent')
            window.showToast('Tautan verifikasi baru telah dikirim ke alamat email Anda.', 'success');
        @endif
    });
})();
</script>
