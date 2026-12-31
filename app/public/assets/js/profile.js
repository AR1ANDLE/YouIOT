const profileForm = document.querySelector('#profile-form');
const profileName = document.querySelector('#profile-name');
const profileEmail = document.querySelector('#profile-email');
const editProfileButton = document.querySelector('#edit-profile');
const profileActions = document.querySelector('#profile-form-actions');
const profileNote = document.querySelector('#profile-form-note');
const profileDisplayName = document.querySelector('#profile-display-name');
const profileLargeAvatar = document.querySelector('#profile-large-avatar');
const profileTopAvatar = document.querySelector('#profile-top-avatar');
const initialProfile = {
    name: profileName.value,
    email: profileEmail.value,
};

function setProfileEditing(isEditing) {
    profileName.disabled = !isEditing;
    profileEmail.disabled = !isEditing;
    profileActions.hidden = !isEditing;
    editProfileButton.hidden = isEditing;
    profileNote.hidden = true;

    if (isEditing) {
        profileName.focus();
    }
}

editProfileButton.addEventListener('click', () => setProfileEditing(true));

document.querySelector('#cancel-profile-edit').addEventListener('click', () => {
    profileName.value = initialProfile.name;
    profileEmail.value = initialProfile.email;
    setProfileEditing(false);
});

profileForm.addEventListener('submit', (event) => {
    event.preventDefault();
    const nextName = profileName.value.trim();
    const nextEmail = profileEmail.value.trim();

    if (!nextName || !nextEmail) {
        profileNote.textContent = 'Enter your name and email address to save the preview.';
        profileNote.hidden = false;
        (nextName ? profileEmail : profileName).focus();
        return;
    }

    profileName.value = nextName;
    profileEmail.value = nextEmail;
    initialProfile.name = profileName.value;
    initialProfile.email = profileEmail.value;
    profileDisplayName.textContent = initialProfile.name;
    const initials = initialProfile.name
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part.charAt(0))
        .join('')
        .toUpperCase() || 'Y';
    profileLargeAvatar.textContent = initials;
    profileTopAvatar.textContent = initials;
    setProfileEditing(false);
    profileNote.textContent = 'Preview updated. Changes are not saved to an account yet.';
    profileNote.hidden = false;
});

const emailAlerts = document.querySelector('#email-alerts');
const preferenceFeedback = document.querySelector('#preference-feedback');

emailAlerts.addEventListener('click', () => {
    const enabled = emailAlerts.getAttribute('aria-checked') !== 'true';
    emailAlerts.setAttribute('aria-checked', String(enabled));
    emailAlerts.setAttribute('aria-label', `Turn email notifications ${enabled ? 'off' : 'on'}`);
    emailAlerts.classList.toggle('is-enabled', enabled);
    preferenceFeedback.textContent = `Notifications are ${enabled ? 'on' : 'off'}.`;
});
