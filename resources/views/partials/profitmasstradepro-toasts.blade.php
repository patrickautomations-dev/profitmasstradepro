<div id="profitmasstradeproToastStack" class="profitmasstradepro-toast-stack" aria-live="polite" aria-atomic="false"></div>

<style>
    .profitmasstradepro-toast-stack {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 200;
        display: flex;
        width: min(calc(100vw - 32px), 390px);
        flex-direction: column;
        gap: 12px;
        pointer-events: none;
    }

    .profitmasstradepro-toast {
        --toast-accent: #4ade80;
        --toast-duration: 5200ms;
        position: relative;
        display: grid;
        grid-template-columns: 38px minmax(0, 1fr) 24px;
        gap: 12px;
        align-items: start;
        overflow: hidden;
        padding: 16px 16px 18px;
        border: 1px solid rgba(212, 175, 55, 0.16);
        border-radius: 16px;
        background:
            radial-gradient(circle at 100% 0%, rgba(212, 175, 55, 0.12), transparent 42%),
            linear-gradient(145deg, #08130e 0%, #0e2116 52%, #08150f 100%);
        box-shadow:
            0 24px 70px rgba(1, 10, 6, 0.48),
            inset 0 1px 0 rgba(255, 255, 255, 0.07);
        color: #f7f4ea;
        pointer-events: auto;
        opacity: 0;
        transform: translateY(-12px) scale(0.98);
        transition: opacity 240ms ease, transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .profitmasstradepro-toast::before {
        content: "";
        position: absolute;
        inset: 12px auto 12px 0;
        width: 2px;
        border-radius: 999px;
        background: linear-gradient(180deg, transparent, var(--toast-accent), transparent);
        opacity: 0.9;
    }

    .profitmasstradepro-toast.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .profitmasstradepro-toast.is-leaving {
        opacity: 0;
        transform: translateY(-8px) scale(0.98);
    }

    .profitmasstradepro-toast-icon {
        display: flex;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        border: 1px solid color-mix(in srgb, var(--toast-accent) 34%, transparent);
        border-radius: 999px;
        background: color-mix(in srgb, var(--toast-accent) 12%, transparent);
        color: var(--toast-accent);
        box-shadow: inset 0 0 18px color-mix(in srgb, var(--toast-accent) 6%, transparent);
    }

    .profitmasstradepro-toast-icon svg {
        width: 17px;
        height: 17px;
    }

    .profitmasstradepro-toast-copy {
        min-width: 0;
        padding-top: 1px;
    }

    .profitmasstradepro-toast-title {
        margin: 0 0 4px;
        color: #efe3b9;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.18em;
        line-height: 1.3;
        text-transform: uppercase;
    }

    .profitmasstradepro-toast-message {
        margin: 0;
        color: rgba(248, 246, 238, 0.72);
        font-size: 13px;
        line-height: 1.55;
    }

    .profitmasstradepro-toast-close {
        display: flex;
        width: 24px;
        height: 24px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: rgba(248, 246, 238, 0.4);
        cursor: pointer;
        transition: color 160ms ease, background 160ms ease;
    }

    .profitmasstradepro-toast-close:hover {
        background: rgba(255, 255, 255, 0.06);
        color: rgba(248, 246, 238, 0.85);
    }

    .profitmasstradepro-toast-close svg {
        width: 14px;
        height: 14px;
    }

    .profitmasstradepro-toast-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        transform-origin: left;
        background: linear-gradient(90deg, transparent, var(--toast-accent));
        animation: profitmasstradepro-toast-progress var(--toast-duration) linear forwards;
        opacity: 0.8;
    }

    .profitmasstradepro-toast:hover .profitmasstradepro-toast-progress {
        animation-play-state: paused;
    }

    @keyframes profitmasstradepro-toast-progress {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    @media (max-width: 640px) {
        .profitmasstradepro-toast-stack {
            top: 14px;
            right: 14px;
            width: calc(100vw - 28px);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .profitmasstradepro-toast,
        .profitmasstradepro-toast-progress {
            animation: none;
            transition: none;
        }
    }
</style>

<script>
    (function () {
        const tones = {
            success: {
                accent: '#4ade80',
                label: 'Completed',
                icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',
            },
            error: {
                accent: '#f87171',
                label: 'Action needed',
                icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>',
            },
            info: {
                accent: '#d4af37',
                label: 'Notice',
                icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>',
            },
        };

        function dismiss(element) {
            if (!element || element.classList.contains('is-leaving')) {
                return;
            }

            element.classList.remove('is-visible');
            element.classList.add('is-leaving');
            window.setTimeout(function () {
                element.remove();
            }, 300);
        }

        function toast(options) {
            const settings = options || {};
            const tone = tones[settings.tone] || tones.info;
            const stack = document.getElementById('profitmasstradeproToastStack');

            if (!stack || !settings.message) {
                return;
            }

            while (stack.children.length >= 4) {
                stack.firstElementChild.remove();
            }

            const element = document.createElement('div');
            element.className = 'profitmasstradepro-toast';
            element.setAttribute('role', settings.tone === 'error' ? 'alert' : 'status');
            element.style.setProperty('--toast-accent', tone.accent);
            element.style.setProperty('--toast-duration', (settings.duration || 5200) + 'ms');
            element.innerHTML =
                '<div class="profitmasstradepro-toast-icon">' + tone.icon + '</div>' +
                '<div class="profitmasstradepro-toast-copy">' +
                    '<p class="profitmasstradepro-toast-title"></p>' +
                    '<p class="profitmasstradepro-toast-message"></p>' +
                '</div>' +
                '<button type="button" class="profitmasstradepro-toast-close" aria-label="Dismiss notification">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>' +
                '</button>' +
                '<div class="profitmasstradepro-toast-progress"></div>';

            element.querySelector('.profitmasstradepro-toast-title').textContent = settings.title || tone.label;
            element.querySelector('.profitmasstradepro-toast-message').textContent = settings.message;

            stack.appendChild(element);

            let timer = window.setTimeout(function () {
                dismiss(element);
            }, settings.duration || 5200);

            element.addEventListener('mouseenter', function () {
                window.clearTimeout(timer);
            });

            element.addEventListener('mouseleave', function () {
                timer = window.setTimeout(function () {
                    dismiss(element);
                }, 2200);
            });

            element.querySelector('.profitmasstradepro-toast-close').addEventListener('click', function () {
                window.clearTimeout(timer);
                dismiss(element);
            });

            window.requestAnimationFrame(function () {
                element.classList.add('is-visible');
            });

            return element;
        }

        window.profitmasstradeproToast = toast;

        document.addEventListener('DOMContentLoaded', function () {
            @if (session('status'))
                toast({ tone: 'success', title: 'Completed', message: @json(session('status')) });
            @endif

            @if (session('error'))
                toast({ tone: 'error', title: 'Action needed', message: @json(session('error')) });
            @endif

            @if ($errors->any())
                toast({ tone: 'error', title: 'Please review', message: @json($errors->first()) });
            @endif
        });
    })();
</script>
