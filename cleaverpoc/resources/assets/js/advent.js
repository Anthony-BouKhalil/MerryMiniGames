const gameModules = {
    catch: () => import('./games/catch.js'),
    pop: () => import('./games/pop.js'),
    memory: () => import('./games/memory.js'),
    sequence: () => import('./games/sequence.js'),
    timing: () => import('./games/timing.js'),
    count: () => import('./games/count.js'),
};

const descriptions = {
    catch: (game) => `Slide the sleigh to catch ${game.good}. Dodge ${game.bad}!`,
    pop: (game) => `Tap ${game.good} when it appears. Avoid ${game.bad}!`,
    memory: () => 'Flip the cards and match every festive pair before time runs out.',
    sequence: () => 'Watch Santa’s pattern, then repeat it without making a mistake.',
    timing: (game) => `Tap stop when ${game.good} is inside the green zone.`,
    count: (game) => `Count the ${game.good} before they disappear, then choose the right number.`,
};

const year = document.querySelector('[data-calendar]')?.dataset.year
    ?? window.ADVENT_GAME?.year
    ?? new Date().getFullYear();
const clearedKey = `advent-cleared-${year}`;

function readCleared() {
    try {
        const cleared = JSON.parse(localStorage.getItem(clearedKey) || '{}');
        return cleared && typeof cleared === 'object' && !Array.isArray(cleared) ? cleared : {};
    } catch {
        return {};
    }
}

function createContext(stage, hud, onFinish) {
    let active = true;
    const timeouts = new Set();
    const intervals = new Set();
    const frames = new Set();

    const stop = () => {
        active = false;
        timeouts.forEach(clearTimeout);
        intervals.forEach(clearInterval);
        frames.forEach(cancelAnimationFrame);
        timeouts.clear();
        intervals.clear();
        frames.clear();
    };

    return {
        stage,
        hud,
        isActive: () => active,
        timeout(callback, delay) {
            const id = setTimeout(() => {
                timeouts.delete(id);
                if (active) callback();
            }, delay);
            timeouts.add(id);
            return id;
        },
        interval(callback, delay) {
            const id = setInterval(() => {
                if (active) callback();
            }, delay);
            intervals.add(id);
            return id;
        },
        frame(callback) {
            const id = requestAnimationFrame((time) => {
                frames.delete(id);
                if (active) callback(time);
            });
            frames.add(id);
            return id;
        },
        button(className, label) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = className;
            button.textContent = label;
            return button;
        },
        finish(won, score) {
            if (!active) return;
            stop();
            onFinish(won, score);
        },
        stop,
    };
}

function setupCalendar() {
    const calendar = document.querySelector('[data-calendar]');
    if (!calendar) return;

    const year = Number(calendar.dataset.year);
    const preview = calendar.dataset.preview === 'true';
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const christmas = new Date(year, 11, 25);
    const sleeps = Math.round((christmas - today) / 86400000);
    const countdown = calendar.querySelector('[data-countdown]');

    if (countdown) {
        countdown.textContent = now.getFullYear() === year && now.getMonth() === 11 && now.getDate() === 25
            ? 'It’s Christmas Day! 🎅'
            : sleeps > 0
                ? `${sleeps} ${sleeps === 1 ? 'sleep' : 'sleeps'} until Christmas`
                : 'Merry Christmas! 🎅';
    }

    const cleared = readCleared();
    const doors = [...calendar.querySelectorAll('[data-door]')];
    doors.forEach((door) => {
        const day = Number(door.dataset.door);
        const unlocked = preview || today >= new Date(year, 11, day);

        if (unlocked && door.tagName !== 'A') {
            const link = document.createElement('a');
            link.className = 'door';
            link.dataset.door = String(day);
            link.href = door.dataset.gameHref;
            link.setAttribute('aria-label', `Play day ${day}`);
            link.append(...door.childNodes);
            door.replaceWith(link);
        }

        const visibleDoor = unlocked ? calendar.querySelector(`a[data-door="${day}"]`) : door;
        const icon = visibleDoor.querySelector('.door-icon');

        if (unlocked) {
            icon.textContent = cleared[day] ? '⭐' : '🎁';
            if (cleared[day]) visibleDoor.classList.add('is-done');
        }
    });

    const progress = calendar.querySelector('[data-progress]');
    if (progress) {
        progress.textContent = `⭐ ${Object.keys(cleared).length} / 31`;
    }
}

function setupGame() {
    const page = document.querySelector('[data-game-page]');
    if (!page || !window.ADVENT_GAME) return;

    const game = window.ADVENT_GAME;
    const stage = page.querySelector('[data-stage]');
    const hud = page.querySelector('[data-hud]');
    const instructions = page.querySelector('[data-instructions]');
    const overlay = page.querySelector('[data-overlay]');
    const overlayContent = page.querySelector('[data-overlay-content]');
    let activeContext;

    instructions.textContent = descriptions[game.type](game);

    const showOverlay = (emoji, title, message, buttons) => {
        overlayContent.replaceChildren();
        const icon = document.createElement('div');
        icon.className = 'overlay-emoji';
        icon.textContent = emoji;
        const heading = document.createElement('h2');
        heading.textContent = title;
        const text = document.createElement('p');
        text.textContent = message;
        const actions = document.createElement('div');
        actions.className = 'overlay-actions';
        buttons.forEach(({ label, className, action }) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = className;
            button.textContent = label;
            button.addEventListener('click', action);
            actions.append(button);
        });
        overlayContent.append(icon, heading, text, actions);
        overlay.hidden = false;
    };

    const startGame = async () => {
        activeContext?.stop();
        stage.replaceChildren();
        stage.className = 'game-stage';
        hud.textContent = '';
        overlay.hidden = true;

        const finish = (won, score) => {
            const cleared = readCleared();
            if (won) {
                cleared[game.day] = true;
                try {
                    localStorage.setItem(clearedKey, JSON.stringify(cleared));
                } catch {
                    // The game remains playable if browser storage is unavailable.
                }
            }

            const buttons = [
                { label: won ? 'Play again' : 'Try again', className: 'primary-button', action: startGame },
            ];
            if (won) {
                buttons.push({ label: 'Share result', className: 'secondary-button', action: shareResult });
            }
            buttons.push({ label: 'Calendar', className: 'secondary-button', action: () => { window.location.href = './'; } });
            showOverlay(won ? '🏆' : '😬', won ? 'Door cleared!' : 'So close!', `Score: ${score}`, buttons);
        };

        activeContext = createContext(stage, hud, finish);
        try {
            const module = await gameModules[game.type]();
            if (activeContext.isActive()) module.default(activeContext, game);
        } catch {
            activeContext.stop();
            showOverlay('🎄', 'Game unavailable', 'Please reload this page and try again.', [
                { label: 'Try again', className: 'primary-button', action: startGame },
            ]);
        }
    };

    const shareResult = async () => {
        const cleared = readCleared();
        const result = `🎄 31 Days of Christmas Games\nDay ${game.day}: ${game.title} ✅\n⭐ ${Object.keys(cleared).length}/31 doors cleared`;
        try {
            await navigator.clipboard.writeText(result);
            showOverlay('🎉', 'Copied!', 'Paste your result to a friend and spread the cheer.', [
                { label: 'Play again', className: 'primary-button', action: startGame },
                { label: 'Calendar', className: 'secondary-button', action: () => { window.location.href = './'; } },
            ]);
        } catch {
            showOverlay('🎄', 'Your result', result, [
                { label: 'Play again', className: 'primary-button', action: startGame },
                { label: 'Calendar', className: 'secondary-button', action: () => { window.location.href = './'; } },
            ]);
        }
    };

    showOverlay('🎁', `Day ${game.day}: ${game.title}`, instructions.textContent, [
        { label: 'Play', className: 'primary-button', action: startGame },
    ]);
}

setupCalendar();
setupGame();