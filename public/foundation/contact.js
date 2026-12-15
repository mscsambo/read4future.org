const form = document.querySelector('form[data-compose-email]');

if (form) {
    const submit = form.querySelector('button[type="submit"]');
    const status = document.querySelector('#email-draft-status');

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        const fields = new FormData(form);
        const subject = encodeURIComponent(fields.get('subject'));
        const body = encodeURIComponent(
            fields.get('message') + '\r\n\r\n' + fields.get('name') + ' <' + fields.get('email') + '>',
        );

        status.textContent = 'If your email app opens, send the draft there. You can also copy your message and email us directly.';
        window.location.href = 'mailto:' + form.dataset.composeEmail + '?subject=' + subject + '&body=' + body;
    });

    submit.disabled = false;
}
