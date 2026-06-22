/*
 * Material ripple effect.
 * Adds a circular "wave" on press to any element with the .md-ripple class.
 */
export function initRipples() {
    document.addEventListener('pointerdown', (event) => {
        const target = event.target.closest('.md-ripple');
        if (!target) return;

        const rect = target.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);

        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        ripple.style.width = ripple.style.height = `${size}px`;
        ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
        ripple.style.top = `${event.clientY - rect.top - size / 2}px`;

        target.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove());
    });
}
