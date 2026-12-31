const devices = [
    { id: 'device-1', name: 'Smart thermostat', type: 'Climate', room: 'Living room', serial: 'YI-2041', status: 'Online' },
    { id: 'device-2', name: 'Entry motion sensor', type: 'Security', room: 'Hallway', serial: 'YI-1038', status: 'Online' },
    { id: 'device-3', name: 'Ambient smart bulb', type: 'Lighting', room: 'Bedroom', serial: 'YI-3012', status: 'Offline' },
    { id: 'device-4', name: 'Air quality monitor', type: 'Environment', room: 'Kitchen', serial: 'YI-4086', status: 'Maintenance' },
    { id: 'device-5', name: 'Smart plug', type: 'Power', room: 'Office', serial: 'YI-5024', status: 'Online' },
];

const rows = document.querySelector('#device-rows');
const searchInput = document.querySelector('#device-search');
const statusFilter = document.querySelector('#status-filter');
const typeFilter = document.querySelector('#type-filter');
const roomFilter = document.querySelector('#room-filter');
const dialog = document.querySelector('#device-dialog');
const form = document.querySelector('#device-form');
const formError = document.querySelector('#form-error');
const toast = document.querySelector('#dashboard-toast');
const emptyState = document.querySelector('#empty-devices');
let nextDeviceId = devices.length + 1;

const escapeForSearch = (value) => value.trim().toLocaleLowerCase();

function createCell(label, content, className = '') {
    const cell = document.createElement('td');
    cell.dataset.label = label;
    if (className) {
        cell.className = className;
    }
    if (content instanceof Node) {
        cell.append(content);
    } else {
        cell.textContent = content;
    }
    return cell;
}

function createActionButton(action, label, iconId) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = `row-action row-action--${action}`;
    button.dataset.action = action;
    button.setAttribute('aria-label', label);
    button.innerHTML = `<svg aria-hidden="true"><use href="#d-${iconId}"></use></svg>`;
    return button;
}

function renderRoomOptions() {
    const selectedRoom = roomFilter.value;
    const rooms = [...new Set(devices.map((device) => device.room))].sort((a, b) => a.localeCompare(b));
    roomFilter.replaceChildren(new Option('All rooms', 'all'));

    rooms.forEach((room) => {
        roomFilter.add(new Option(room, room));
    });

    roomFilter.value = rooms.includes(selectedRoom) ? selectedRoom : 'all';
}

function getVisibleDevices() {
    const query = escapeForSearch(searchInput.value);
    return devices.filter((device) => {
        const matchesQuery = [device.name, device.room, device.serial, device.type]
            .some((value) => escapeForSearch(value).includes(query));
        const matchesStatus = statusFilter.value === 'all' || device.status === statusFilter.value;
        const matchesType = typeFilter.value === 'all' || device.type === typeFilter.value;
        const matchesRoom = roomFilter.value === 'all' || device.room === roomFilter.value;
        return matchesQuery && matchesStatus && matchesType && matchesRoom;
    });
}

function renderDeviceRow(device) {
    const row = document.createElement('tr');
    row.dataset.deviceId = device.id;

    const deviceDetails = document.createElement('div');
    deviceDetails.className = 'device-cell-copy';
    const name = document.createElement('strong');
    name.textContent = device.name;
    const meta = document.createElement('span');
    meta.textContent = 'YouIOT connected device';
    deviceDetails.append(name, meta);

    const deviceIcon = document.createElement('span');
    deviceIcon.className = 'table-device-icon';
    deviceIcon.innerHTML = '<svg aria-hidden="true"><use href="#d-device"></use></svg>';

    const deviceCellContent = document.createElement('div');
    deviceCellContent.className = 'device-cell';
    deviceCellContent.append(deviceIcon, deviceDetails);

    const typeBadge = document.createElement('span');
    typeBadge.className = 'type-badge';
    typeBadge.textContent = device.type;

    const statusBadge = document.createElement('span');
    statusBadge.className = `status-badge status-badge--${device.status.toLowerCase()}`;
    const statusDot = document.createElement('i');
    statusBadge.append(statusDot, document.createTextNode(device.status));

    const actions = document.createElement('div');
    actions.className = 'row-actions';
    actions.append(
        createActionButton('edit', `Edit ${device.name}`, 'edit'),
        createActionButton('delete', `Delete ${device.name}`, 'delete'),
    );

    row.append(
        createCell('Device', deviceCellContent, 'device-name-cell'),
        createCell('Type', typeBadge),
        createCell('Room', device.room),
        createCell('Serial number', device.serial, 'serial-cell'),
        createCell('Status', statusBadge),
        createCell('Actions', actions, 'actions-cell'),
    );

    return row;
}

function render() {
    renderRoomOptions();
    const visibleDevices = getVisibleDevices();
    rows.replaceChildren(...visibleDevices.map(renderDeviceRow));

    const onlineCount = devices.filter((device) => device.status === 'Online').length;
    document.querySelector('#total-count').textContent = String(devices.length);
    document.querySelector('#online-count').textContent = String(onlineCount);
    document.querySelector('#attention-count').textContent = String(devices.length - onlineCount);
    document.querySelector('#filtered-count').textContent = String(visibleDevices.length);
    document.querySelector('#results-label').textContent =
        `Showing ${visibleDevices.length} of ${devices.length} device${devices.length === 1 ? '' : 's'}`;

    const isEmpty = visibleDevices.length === 0;
    emptyState.hidden = !isEmpty;
    document.querySelector('#empty-title').textContent = devices.length === 0 ? 'No devices yet' : 'No devices found';
    document.querySelector('#empty-message').textContent =
        devices.length === 0
            ? 'Add your first device to start organizing your connected home.'
            : 'Try another search or clear your filters.';
    document.querySelector('#empty-add-device').hidden = devices.length > 0;
}

function setToast(message) {
    toast.textContent = message;
    toast.classList.add('is-visible');
    window.clearTimeout(setToast.timeout);
    setToast.timeout = window.setTimeout(() => toast.classList.remove('is-visible'), 2600);
}

function openEditor(device = null) {
    form.reset();
    formError.hidden = true;
    document.querySelector('#device-id').value = device?.id ?? '';
    document.querySelector('#device-name').value = device?.name ?? '';
    document.querySelector('#device-type').value = device?.type ?? 'Climate';
    document.querySelector('#device-status').value = device?.status ?? 'Online';
    document.querySelector('#device-room').value = device?.room ?? '';
    document.querySelector('#device-serial').value = device?.serial ?? '';
    document.querySelector('#dialog-title').textContent = device ? 'Edit device' : 'Add a device';
    document.querySelector('#save-device').textContent = device ? 'Save changes' : 'Save device';
    dialog.showModal();
    document.querySelector('#device-name').focus();
}

function closeEditor() {
    if (dialog.open) {
        dialog.close();
    }
}

document.querySelector('#add-device').addEventListener('click', () => openEditor());
document.querySelector('#empty-add-device').addEventListener('click', () => openEditor());
document.querySelector('#close-dialog').addEventListener('click', closeEditor);
document.querySelector('#cancel-dialog').addEventListener('click', closeEditor);

form.addEventListener('submit', (event) => {
    event.preventDefault();
    const id = document.querySelector('#device-id').value;
    const name = document.querySelector('#device-name').value.trim();
    const room = document.querySelector('#device-room').value.trim();
    const serial = document.querySelector('#device-serial').value.trim();
    const missingField = [
        ['#device-name', name],
        ['#device-room', room],
        ['#device-serial', serial],
    ].find(([, value]) => value === '');

    if (missingField) {
        formError.textContent = 'Complete all device fields before saving.';
        formError.hidden = false;
        document.querySelector(missingField[0]).focus();
        return;
    }

    const duplicateSerial = devices.some((device) =>
        device.serial.toLocaleLowerCase() === serial.toLocaleLowerCase() && device.id !== id);

    if (duplicateSerial) {
        formError.textContent = 'That serial number is already in use.';
        formError.hidden = false;
        document.querySelector('#device-serial').focus();
        return;
    }

    const nextDevice = {
        id: id || `device-${nextDeviceId++}`,
        name,
        type: document.querySelector('#device-type').value,
        room,
        serial,
        status: document.querySelector('#device-status').value,
    };

    if (id) {
        const deviceIndex = devices.findIndex((device) => device.id === id);
        if (deviceIndex === -1) {
            formError.textContent = 'This device is no longer available. Close the form and try again.';
            formError.hidden = false;
            return;
        }
        devices[deviceIndex] = nextDevice;
        setToast('Device updated.');
    } else {
        devices.unshift(nextDevice);
        setToast('Device added.');
    }

    closeEditor();
    render();
});

rows.addEventListener('click', (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) {
        return;
    }

    const row = button.closest('tr');
    const device = devices.find((item) => item.id === row?.dataset.deviceId);
    if (!device) {
        return;
    }

    if (button.dataset.action === 'edit') {
        openEditor(device);
        return;
    }

    if (button.dataset.action === 'delete' && window.confirm(`Remove "${device.name}" from this prototype?`)) {
        const deviceIndex = devices.findIndex((item) => item.id === device.id);
        devices.splice(deviceIndex, 1);
        render();
        setToast('Device removed.');
    }
});

[searchInput, statusFilter, typeFilter, roomFilter].forEach((control) => {
    control.addEventListener('input', render);
    control.addEventListener('change', render);
});

document.querySelector('#clear-filters').addEventListener('click', () => {
    searchInput.value = '';
    statusFilter.value = 'all';
    typeFilter.value = 'all';
    roomFilter.value = 'all';
    render();
    searchInput.focus();
});

render();
