export default function startTiming(ctx, game) {
    const { stage, hud } = ctx;
    let score = 0;
    let lives = game.lives;
    let marker = 0;
    let direction = 1;
    let lastFrame = performance.now();
    let zoneStart = 10 + Math.random() * (80 - game.zone);

    const bar = document.createElement('div');
    bar.className = 'timing-bar';
    const zone = document.createElement('div');
    zone.className = 'timing-zone';
    const target = document.createElement('div');
    target.className = 'timing-marker';
    target.textContent = game.good;
    bar.append(zone, target);

    const stop = ctx.button('stop-button', 'Stop!');
    stage.append(bar, stop);

    const updateHud = () => { hud.textContent = `🎯 ${score}/${game.goal}  ${'❤️'.repeat(lives)}`; };
    const updateZone = () => {
        zone.style.left = `${zoneStart}%`;
        zone.style.width = `${game.zone}%`;
    };
    stop.addEventListener('click', () => {
        if (!ctx.isActive()) return;
        if (marker >= zoneStart && marker <= zoneStart + game.zone) {
            score += 1;
            zoneStart = 8 + Math.random() * (84 - game.zone);
            if (score >= game.goal) ctx.finish(true, score);
        } else {
            lives -= 1;
            if (lives <= 0) ctx.finish(false, score);
        }
        updateZone();
        updateHud();
    });

    const animate = (time) => {
        const delta = Math.min((time - lastFrame) / 1000, 0.05);
        lastFrame = time;
        marker += direction * game.speed * delta;
        if (marker >= 100) {
            marker = 100;
            direction = -1;
        } else if (marker <= 0) {
            marker = 0;
            direction = 1;
        }
        target.style.left = `${marker}%`;
        if (ctx.isActive()) ctx.frame(animate);
    };

    updateZone();
    updateHud();
    ctx.frame(animate);
}