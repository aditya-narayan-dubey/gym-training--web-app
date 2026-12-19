const clock = document.querySelector('.clock');
if (clock) {
    const display = clock.querySelector('output');
    const [toggle, reset] = clock.querySelectorAll('button');
    let elapsed = 0;
    let started = 0;
    let interval = null;

    function render() {
        const ms = elapsed + (interval === null ? 0 : Date.now() - started);
        const seconds = Math.floor(ms / 1000);
        display.textContent = [Math.floor(seconds / 60), seconds % 60]
            .map((value) => String(value).padStart(2, '0'))
            .join(':');
    }

    function stop() {
        clearInterval(interval);
        interval = null;
    }

    toggle.addEventListener('click', () => {
        if (interval === null) {
            started = Date.now();
            interval = setInterval(render, 250);
            toggle.textContent = 'Pause';
        } else {
            elapsed += Date.now() - started;
            stop();
            toggle.textContent = 'Resume';
            render();
        }
    });

    reset.addEventListener('click', () => {
        stop();
        elapsed = 0;
        toggle.textContent = 'Start timer';
        render();
    });
    clock.hidden = false;
}
