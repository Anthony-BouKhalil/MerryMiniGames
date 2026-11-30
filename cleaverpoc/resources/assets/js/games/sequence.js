export default function startSequence(ctx, game) {
    const { stage, hud } = ctx;
    stage.classList.add('grid-2');
    const emojis = ['🎅', '🎄', '⭐', '🔔'];
    const sequence = [];
    let position = 0;
    let acceptingInput = false;

    const cells = emojis.map((emoji, index) => {
        const cell = ctx.button('game-cell', emoji);
        cell.addEventListener('click', () => {
            if (!ctx.isActive() || !acceptingInput) return;
            cell.classList.add('is-lit');
            ctx.timeout(() => cell.classList.remove('is-lit'), 140);
            if (index !== sequence[position]) {
                ctx.finish(false, sequence.length - 1);
                return;
            }
            position += 1;
            if (position === sequence.length) {
                acceptingInput = false;
                if (sequence.length >= game.goal) {
                    ctx.finish(true, sequence.length);
                    return;
                }
                ctx.timeout(playNextRound, 650);
            }
        });
        stage.append(cell);
        return cell;
    });

    const flash = (index) => {
        cells[index].classList.add('is-lit');
        ctx.timeout(() => cells[index].classList.remove('is-lit'), Math.max(120, game.interval * 0.6));
    };

    const playNextRound = () => {
        sequence.push(Math.floor(Math.random() * emojis.length));
        position = 0;
        acceptingInput = false;
        hud.textContent = `👀 Watch the pattern… ${sequence.length}/${game.goal}`;
        sequence.forEach((index, step) => {
            ctx.timeout(() => flash(index), 450 + step * game.interval);
        });
        ctx.timeout(() => {
            acceptingInput = true;
            hud.textContent = `👆 Your turn! ${sequence.length}/${game.goal}`;
        }, 450 + sequence.length * game.interval);
    };

    playNextRound();
}