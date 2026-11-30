const shuffle = (items) => {
    const values = [...items];
    for (let index = values.length - 1; index > 0; index -= 1) {
        const other = Math.floor(Math.random() * (index + 1));
        [values[index], values[other]] = [values[other], values[index]];
    }
    return values;
};

export default function startCount(ctx, game) {
    const { stage, hud } = ctx;
    stage.classList.add('column');
    const distractors = ['🎄', '⭐', '🔔', '❄️', '🍪', '🧦', '🎅'].filter((emoji) => emoji !== game.good);
    let score = 0;
    let lives = game.lives;

    const updateHud = () => { hud.textContent = `✅ ${score}/${game.goal}  ${'❤️'.repeat(lives)}`; };
    const nextRound = () => {
        if (!ctx.isActive()) return;
        const count = 3 + Math.floor(Math.random() * (game.maxCount - 2));
        const items = shuffle([
            ...Array(count).fill(game.good),
            ...Array.from({ length: 4 + Math.floor(Math.random() * 5) }, () => distractors[Math.floor(Math.random() * distractors.length)]),
        ]);
        hud.textContent = `👀 Count ${game.good}  ·  ${score}/${game.goal}  ${'❤️'.repeat(lives)}`;

        const display = document.createElement('div');
        display.className = 'count-items';
        display.textContent = items.join(' ');
        stage.replaceChildren(display);

        ctx.timeout(() => {
            stage.replaceChildren();
            const question = document.createElement('p');
            question.className = 'game-instructions';
            question.textContent = `How many ${game.good}?`;
            const answers = new Set([count]);
            while (answers.size < 4) {
                answers.add(Math.max(1, count + Math.floor(Math.random() * 5) - 2));
            }
            const options = document.createElement('div');
            options.className = 'answer-grid';
            shuffle([...answers]).forEach((answer) => {
                const button = ctx.button('game-cell', String(answer));
                button.addEventListener('click', () => {
                    if (!ctx.isActive()) return;
                    if (answer === count) score += 1;
                    else lives -= 1;
                    updateHud();
                    if (score >= game.goal) ctx.finish(true, score);
                    else if (lives <= 0) ctx.finish(false, score);
                    else nextRound();
                });
                options.append(button);
            });
            stage.append(question, options);
        }, Math.max(700, game.showTime));
        updateHud();
    };

    updateHud();
    nextRound();
}