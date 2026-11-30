export default function startCatch(ctx, game) {
    const { stage, hud } = ctx;
    let score = 0;
    let lives = game.lives;
    let remaining = game.duration;
    let playerX = 0.5;
    let lastFrame = performance.now();
    let items = [];

    const player = document.createElement('div');
    player.className = 'catch-player';
    player.textContent = '🛷';
    stage.append(player);

    const updateHud = () => { hud.textContent = `🎁 ${score}/${game.goal}  ${'❤️'.repeat(lives)}  ⏱ ${remaining}`; };
    const movePlayer = (event) => {
        const bounds = stage.getBoundingClientRect();
        playerX = Math.max(0.06, Math.min(0.94, (event.clientX - bounds.left) / bounds.width));
    };
    stage.addEventListener('pointermove', movePlayer);
    stage.addEventListener('pointerdown', movePlayer);

    ctx.interval(() => {
        remaining -= 1;
        updateHud();
        if (remaining <= 0) ctx.finish(false, score);
    }, 1000);

    ctx.interval(() => {
        const item = document.createElement('div');
        const isBad = Math.random() < 0.25;
        item.className = 'falling-item';
        item.textContent = isBad ? game.bad : game.good;
        item.dataset.bad = String(isBad);
        item.style.left = `${8 + Math.random() * 84}%`;
        stage.append(item);
        items.push({ element: item, y: -30, x: Number.parseFloat(item.style.left) / 100 });
    }, Math.max(220, game.spawnRate * 1000));

    const animate = (time) => {
        const delta = Math.min((time - lastFrame) / 1000, 0.05);
        lastFrame = time;
        const height = stage.clientHeight;
        const width = stage.clientWidth;
        player.style.left = `${playerX * 100}%`;
        items = items.filter((item) => {
            item.y += game.speed * delta;
            item.element.style.top = `${item.y}px`;
            if (item.y > height - 90 && item.y < height - 20 && Math.abs(item.x * width - playerX * width) < 48) {
                item.element.remove();
                if (item.element.dataset.bad === 'true') lives -= 1;
                else score += 1;
                updateHud();
                if (lives <= 0) ctx.finish(false, score);
                if (score >= game.goal) ctx.finish(true, score);
                return false;
            }
            if (item.y > height) {
                item.element.remove();
                return false;
            }
            return true;
        });
        if (ctx.isActive()) ctx.frame(animate);
    };

    updateHud();
    ctx.frame(animate);
}