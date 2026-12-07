document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll<HTMLElement>('.BoxSamenstellen').forEach((box) => {
        const aantal = Number(box.dataset.aantal) || 0;
        const velden = Array.from(box.querySelectorAll<HTMLInputElement>('.box-smaak input'));
        const teller = box.querySelector<HTMLElement>('.box-teller');
        const {teller: tellerTekst = '', over: overTekst = '', vol: volTekst = ''} = box.dataset;
        const hint = box.querySelector<HTMLElement>('.box-hint');
        const balk = box.querySelector<HTMLElement>('.box-voortgang span');
        const knop = box.closest('form')?.querySelector<HTMLButtonElement>('.single_add_to_cart_button');

        const waarde = (veld: HTMLInputElement) => Math.max(0, Math.floor(Number(veld.value) || 0));
        const totaal = () => velden.reduce((som, veld) => som + waarde(veld), 0);

        const werkBij = () => {
            const gekozen = totaal();
            const over = aantal - gekozen;
            const vol = over === 0;

            box.classList.toggle('is-vol', vol);
            if (teller) teller.textContent = tellerTekst.replace('{gekozen}', String(gekozen));
            if (balk) balk.style.width = `${Math.min(100, (gekozen / aantal) * 100)}%`;
            if (hint) hint.textContent = vol ? volTekst : overTekst.replace('{over}', String(over));

            velden.forEach((veld) => {
                const smaak = veld.closest('.box-smaak');
                smaak?.classList.toggle('is-gekozen', waarde(veld) > 0);
                smaak?.querySelector<HTMLButtonElement>('.aantal-min')?.toggleAttribute('disabled', waarde(veld) === 0);
                smaak?.querySelector<HTMLButtonElement>('.aantal-plus')?.toggleAttribute('disabled', vol);
            });

            if (knop) {
                knop.disabled = !vol;
                knop.classList.toggle('disabled', !vol);
            }
        };

        velden.forEach((veld) => {
            veld.addEventListener('change', () => {
                const rest = totaal() - waarde(veld);
                veld.value = String(Math.min(waarde(veld), aantal - rest));
                werkBij();
            });
            veld.addEventListener('input', werkBij);
        });

        werkBij();
    });
});
