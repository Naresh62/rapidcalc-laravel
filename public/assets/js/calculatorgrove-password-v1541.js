(() => {
    'use strict';
    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%&*+-=?_';
    // Rejection sampling avoids modulo bias. Reject the whole candidate until it meets every server rule.
    function generatePassword(cryptoSource = globalThis.crypto) {
        if (!cryptoSource || typeof cryptoSource.getRandomValues !== 'function') throw new Error('Secure randomness is unavailable.');
        const cutoff = Math.floor(256 / alphabet.length) * alphabet.length;
        const bytes = new Uint8Array(32);
        for (;;) {
            let candidate = '';
            while (candidate.length < 20) {
                cryptoSource.getRandomValues(bytes);
                for (const byte of bytes) {
                    if (byte < cutoff) candidate += alphabet[byte % alphabet.length];
                    if (candidate.length === 20) break;
                }
            }
            if (/[A-Z]/.test(candidate) && /[a-z]/.test(candidate) && /[0-9]/.test(candidate) && /[!@#$%&*+\-=?_]/.test(candidate)) return candidate;
        }
    }
    if (typeof module !== 'undefined' && module.exports) {
        module.exports = { generatePassword };
        return;
    }
    document.querySelectorAll('[data-cg-password-tools]').forEach((tools) => {
        const form = tools.closest('form');
        const password = form?.querySelector('input[name="password"]');
        const confirmation = form?.querySelector('input[name="password_confirmation"]');
        const generate = tools.querySelector('[data-cg-password-generate]');
        const show = tools.querySelector('[data-cg-password-show]');
        const copy = tools.querySelector('[data-cg-password-copy]');
        const status = tools.querySelector('[data-cg-password-status]');
        if (!password || !confirmation || !generate || !show || !copy || !status) return;
        const report = (message) => { status.textContent = message; };
        const setVisibility = (visible) => {
            password.type = confirmation.type = visible ? 'text' : 'password';
            show.setAttribute('aria-pressed', String(visible));
            show.textContent = visible ? 'Hide password' : 'Show password';
        };
        for (const field of [password, confirmation]) {
            field.addEventListener('input', () => report(''));
        }
        generate.addEventListener('click', () => {
            try {
                const value = generatePassword();
                setVisibility(false);
                password.value = confirmation.value = value;
                for (const field of [password, confirmation]) {
                    field.dispatchEvent(new Event('input', { bubbles: true }));
                    field.dispatchEvent(new Event('change', { bubbles: true }));
                }
                report('Strong password generated and confirmed. Save it in your password manager before submitting.');
            } catch {
                report('Secure password generation is unavailable. Enter a strong password manually instead.');
            }
        });
        show.addEventListener('click', () => setVisibility(password.type === 'password'));
        copy.addEventListener('click', async () => {
            if (!password.value) { report('Generate or enter a new password first.'); return; }
            try {
                if (!navigator.clipboard?.writeText) throw new Error('Unavailable');
                await navigator.clipboard.writeText(password.value);
                report('Password copied. Keep your clipboard private.');
            } catch {
                report('Clipboard unavailable. Use Show password to copy it manually.');
            }
        });
        tools.hidden = false;
    });
})();
