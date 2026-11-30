const shuffle = (items) => {
    const values = [...items];
    for (let index = values.length - 1; index > 0; index -= 1) {
        const other = Math.floor(Math.random() * (index + 1));
        [values[index], values[other]] = [values[other], values[index]];
    }
    return values;
};

export default function startMemory(ctx, game) {
    const { stage, hud } = ctx;
    stage.classList.add('grid-4');
    const emojis = shuffle(['🎁', '🎄', '⭐', '🔔', '🍪', '🧦', '☃️', '🦌', '🎅', '🕯️', '🍬', '❄️']).slice(0, game.pairs);
    const cards = shuffle(emojis.flatMap((emoji) => [emoji, emoji]));
    let open = [];
    let found = 0;
    let remaining = game.duration;
    let locked = false;

    const updateHud = () => { hud.textContent = `🃏 ${found}/${game.pairs} pairs  ⏱ ${remaining}`; };
    cards.forEach((emoji) => {
        const card = ctx.button('game-cell memory-card', '❓');
        card.dataset.found = 'false';
        card.addEventListener('click', () => {
            if (!ctx.isActive() || locked || card.dataset.found === 'true' || open.includes(card)) return;
            card.textContent = emoji;
            open.push(card);
            if (open.length !== 2) return;

            locked = true;
            const [first, second] = open;
            if (first.textContent === second.textContent) {
                first.dataset.found = second.dataset.found = 'true';
                first.classList.add('is-found');
                second.classList.add('is-found');
                found += 1;
                open = [];
                locked = false;
                updateHud();
                if (found === game.pairs) ctx.finish(true, found);
            } else {
                ctx.timeout(() => {
                    first.textContent = second.textContent = '❓';
                    open = [];
                    locked = false;
                }, 650);
            }
        });
        stage.append(card);
    });

    ctx.interval(() => {
        remaining -= 1;
        updateHud();
        if (remaining <= 0) ctx.finish(false, found);
    }, 1000);
    updateHud();
}