export default function startPop(ctx, game) {
    const { stage, hud } = ctx;
    stage.classList.add('grid-3');
    let score = 0;
    let lives = game.lives;
    let remaining = game.duration;
    const cells = Array.from({ length: 12 }, () => {
        const cell = ctx.button('game-cell', '');
        cell.dataset.kind = '';
        stage.append(cell);
        cell.addEventListener('click', () => {
            if (!ctx.isActive() || !cell.dataset.kind) return;
            const bad = cell.dataset.kind === 'bad';
            cell.dataset.kind = '';
            cell.textContent = bad ? '💥' : '✨';
            if (bad) lives -= 1;
            else score += 1;
            updateHud();
            if (lives <= 0) ctx.finish(false, score);
            if (score >= game.goal) ctx.finish(true, score);
            ctx.timeout(() => { cell.textContent = ''; }, 180);
        });
        return cell;
    });

    const updateHud = () => { hud.textContent = `🎯 ${score}/${game.goal}  ${'❤️'.repeat(lives)}  ⏱ ${remaining}`; };
    ctx.interval(() => {
        remaining -= 1;
        updateHud();
        if (remaining <= 0) ctx.finish(false, score);
    }, 1000);
    ctx.interval(() => {
        const available = cells.filter((cell) => !cell.dataset.kind);
        if (!available.length) return;
        const cell = available[Math.floor(Math.random() * available.length)];
        const bad = Math.random() < game.badChance;
        cell.dataset.kind = bad ? 'bad' : 'good';
        cell.textContent = bad ? game.bad : game.good;
        ctx.timeout(() => {
            if (cell.dataset.kind) {
                cell.dataset.kind = '';
                cell.textContent = '';
            }
        }, game.life);
    }, game.interval);
    updateHud();
}