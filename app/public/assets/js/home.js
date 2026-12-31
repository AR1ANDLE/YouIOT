const deviceSearch = document.querySelector('#device-search');
const deviceCards = [...document.querySelectorAll('.device-card')];
const emptySearch = document.querySelector('.empty-search');

deviceSearch?.addEventListener('input', () => {
    const query = deviceSearch.value.trim().toLowerCase();
    let visibleCount = 0;

    deviceCards.forEach((card) => {
        const matches = card.dataset.deviceName.includes(query);
        card.hidden = !matches;
        visibleCount += Number(matches);
    });

    if (emptySearch) {
        emptySearch.hidden = visibleCount > 0;
    }
});

document.querySelectorAll('.toggle').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const isOn = toggle.getAttribute('aria-checked') === 'true';
        const nextState = !isOn;
        const deviceName = toggle.closest('.device-card')?.querySelector('h3')?.textContent;

        toggle.setAttribute('aria-checked', String(nextState));
        toggle.setAttribute('aria-label', `${nextState ? 'Turn off' : 'Turn on'} ${deviceName ?? 'device'}`);
        toggle.classList.toggle('is-on', nextState);
    });
});
