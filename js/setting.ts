interface SettingObvInit {
    ajaxurl: string;
    nonce: string;
    success_message: string;
    error_message?: string;
    upload_title: string;
    upload_button?: string;
}

(function () {
    const obvInit = ((window as unknown as { obvInit?: SettingObvInit }).obvInit || {}) as SettingObvInit;

    const menuItems = document.querySelectorAll('.fSetting--menu li');
    const tabPanels = document.querySelectorAll('.div-tab');

    menuItems.forEach((element, index) => {
        element.addEventListener('click', () => {
            menuItems.forEach((el) => el.classList.remove('active'));
            element.classList.add('active');
            tabPanels.forEach((panel) => panel.classList.add('hidden'));
            if (tabPanels[index]) {
                tabPanels[index].classList.remove('hidden');
            }
        });
    });

    const showSettingNotice = (message: string, isError: boolean = false) => {
        const existing = document.getElementById('farallon-settings_updated');
        if (existing && existing.parentNode) {
            existing.parentNode.removeChild(existing);
        }

        const notice = document.createElement('div');
        notice.id = 'farallon-settings_updated';
        notice.className = isError
            ? 'notice notice-error settings-error is-dismissible'
            : 'notice notice-success settings-error is-dismissible';

        const p = document.createElement('p');
        const strong = document.createElement('strong');
        strong.textContent = message;
        p.appendChild(strong);

        const dismissBtn = document.createElement('button');
        dismissBtn.type = 'button';
        dismissBtn.className = 'notice-dismiss';
        dismissBtn.addEventListener('click', () => {
            if (notice.parentNode) {
                notice.parentNode.removeChild(notice);
            }
        });

        notice.appendChild(p);
        notice.appendChild(dismissBtn);

        const wrap = document.querySelector('.fSetting--wrap');
        if (wrap && wrap.parentNode) {
            wrap.parentNode.insertBefore(notice, wrap);
        }
        window.scrollTo(0, 0);
    };

    const uploadBtn = document.getElementById('upload-categoryCover');
    if (uploadBtn) {
        uploadBtn.addEventListener('click', (event: Event) => {
            event.preventDefault();
            const wpGlobal = (window as unknown as { wp?: { media?: (opts: Record<string, unknown>) => any } }).wp;
            if (!wpGlobal || !wpGlobal.media) {
                return;
            }
            const frame = wpGlobal
                .media({
                    title: obvInit.upload_title || 'Upload Image',
                    multiple: false,
                    button: {
                        text: obvInit.upload_button || 'Set Image',
                    },
                })
                .open()
                .on('select', () => {
                    const uploadedImage = frame.state().get('selection').first();
                    const imageUrl = uploadedImage ? uploadedImage.toJSON().url : '';
                    const coverInput = document.getElementById('_category_cover') as HTMLInputElement | null;
                    if (coverInput && imageUrl) {
                        coverInput.value = imageUrl;
                        coverInput.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
        });
    }

    const saveBtn = document.getElementById('pure-save') as HTMLButtonElement | null;
    if (saveBtn) {
        saveBtn.addEventListener('click', (event: Event) => {
            event.preventDefault();
            const form = document.getElementById('pure-form') as HTMLFormElement | null;
            if (!form || !obvInit.ajaxurl) {
                return;
            }

            const formData = new FormData(form);
            const params = new URLSearchParams();
            formData.forEach((value, key) => {
                if (typeof value === 'string') {
                    params.append(key, value);
                }
            });
            params.append('action', 'farallon_setting');

            saveBtn.disabled = true;
            fetch(obvInit.ajaxurl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                },
                body: params.toString(),
            })
                .then((response) => response.json())
                .then((res) => {
                    saveBtn.disabled = false;
                    if (res && res.code === 200) {
                        showSettingNotice(obvInit.success_message || 'Setting saved success!', false);
                    } else {
                        showSettingNotice(
                            (res && res.message) || obvInit.error_message || 'Failed to save settings.',
                            true
                        );
                    }
                })
                .catch(() => {
                    saveBtn.disabled = false;
                    showSettingNotice(obvInit.error_message || 'Failed to save settings.', true);
                });
        });
    }

    document.querySelectorAll('.pure-setting-switch').forEach((switchEl) => {
        switchEl.addEventListener('click', (event: Event) => {
            event.preventDefault();
            const targetId = switchEl.getAttribute('data-id');
            if (!targetId) {
                return;
            }
            const input = document.getElementById(targetId) as HTMLInputElement | null;
            const isActive = switchEl.classList.toggle('active');
            switchEl.setAttribute('aria-checked', isActive ? 'true' : 'false');
            if (input) {
                input.value = isActive ? '1' : '0';
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
})();
