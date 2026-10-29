@if (session('kyc_approved_confetti'))
    <div id="kycConfetti" class="pointer-events-none fixed inset-0 z-[100] overflow-hidden" aria-hidden="true">
        <canvas id="kycConfettiCanvas" class="h-full w-full"></canvas>
        <div class="absolute left-1/2 top-24 -translate-x-1/2 rounded-2xl border border-[#256A46]/20 bg-white px-6 py-4 text-center shadow-2xl">
            <p class="text-lg font-bold text-[#256A46]">KYC approved</p>
            <p class="mt-1 text-sm text-gray-500">Trading, investing, and withdrawals are now unlocked.</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const layer = document.getElementById('kycConfetti');
            const canvas = document.getElementById('kycConfettiCanvas');

            if (!layer || !canvas) return;

            const context = canvas.getContext('2d');
            const colors = ['#256A46', '#34d399', '#fbbf24', '#60a5fa', '#f472b6', '#ffffff'];
            const particles = [];
            const duration = 5200;
            const startedAt = performance.now();

            function resize() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }

            function createParticles() {
                const total = Math.min(180, Math.max(80, Math.floor(window.innerWidth / 8)));

                for (let index = 0; index < total; index++) {
                    particles.push({
                        x: Math.random() * canvas.width,
                        y: -20 - Math.random() * canvas.height * 0.4,
                        size: 5 + Math.random() * 7,
                        speed: 2 + Math.random() * 3.5,
                        drift: -1.5 + Math.random() * 3,
                        rotation: Math.random() * Math.PI,
                        spin: -0.12 + Math.random() * 0.24,
                        color: colors[Math.floor(Math.random() * colors.length)],
                    });
                }
            }

            function draw() {
                const elapsed = performance.now() - startedAt;

                context.clearRect(0, 0, canvas.width, canvas.height);

                particles.forEach(function (particle) {
                    particle.y += particle.speed;
                    particle.x += particle.drift;
                    particle.rotation += particle.spin;

                    context.save();
                    context.translate(particle.x, particle.y);
                    context.rotate(particle.rotation);
                    context.fillStyle = particle.color;
                    context.fillRect(-particle.size / 2, -particle.size / 4, particle.size, particle.size / 2);
                    context.restore();

                    if (particle.y > canvas.height + 30) {
                        particle.y = -20;
                    }
                });

                if (elapsed < duration) {
                    requestAnimationFrame(draw);
                    return;
                }

                layer.remove();
            }

            resize();
            createParticles();
            draw();
            window.addEventListener('resize', resize);
        });
    </script>
@endif
