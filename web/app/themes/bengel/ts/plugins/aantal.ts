document.addEventListener('click', (event) => {
    const knop = (event.target as HTMLElement).closest<HTMLButtonElement>('.aantal-knop');
    const input = knop?.parentElement?.querySelector<HTMLInputElement>('input[type="number"]');

    if (!knop || !input) {
        return;
    }

    const stap = Number(input.step) || 1;
    const min = input.min !== '' ? Number(input.min) : 1;
    const max = input.max !== '' ? Number(input.max) : Infinity;
    const huidig = Number(input.value) || min;
    const nieuw = knop.classList.contains('aantal-plus') ? huidig + stap : huidig - stap;

    input.value = String(Math.min(max, Math.max(min, nieuw)));
    input.dispatchEvent(new Event('change', {bubbles: true}));
});
