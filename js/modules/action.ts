class farallonAction extends farallonBase {
    like_btn: HTMLElement | null = null;
    selector: string = '.like-btn';

    constructor() {
        super();
        this.like_btn = document.querySelector(this.selector) as HTMLElement | null;

        if (this.like_btn) {
            this.like_btn.addEventListener('click', () => {
                this.handleLike();
            });

            if (this.getCookie('like_' + this.post_id)) {
                this.like_btn.classList.add('is-active');
            }
        }

        if (this.darkmode) {
            const theme = localStorage.getItem('theme') || 'auto';
            const html = `<div class="fThemeSwitcher">
        <button type="button" class="${theme === 'dark' ? 'is-active' : ''}" data-action-value="dark" aria-label="Dark theme">
            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                style="color: currentcolor; width: 16px; height: 16px;">
                <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
            </svg>
        </button>
        <button type="button" class="${theme === 'light' ? 'is-active' : ''}" data-action-value="light" aria-label="Light theme">
            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                style="color: currentcolor; width: 16px; height: 16px;">
                <circle cx="12" cy="12" r="5"></circle>
                <path d="M12 1v2"></path>
                <path d="M12 21v2"></path>
                <path d="M4.22 4.22l1.42 1.42"></path>
                <path d="M18.36 18.36l1.42 1.42"></path>
                <path d="M1 12h2"></path>
                <path d="M21 12h2"></path>
                <path d="M4.22 19.78l1.42-1.42"></path>
                <path d="M18.36 5.64l1.42-1.42"></path>
            </svg>
        </button>
        <button type="button" class="${theme === 'auto' ? 'is-active' : ''}" data-action-value="auto" aria-label="System theme">
            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                style="color: currentcolor; width: 16px; height: 16px;">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M8 21h8"></path>
                <path d="M12 17v4"></path>
            </svg>
        </button>
    </div>`;

            document.body.insertAdjacentHTML('beforeend', html);

            const switcherItems = document.querySelectorAll('.fThemeSwitcher button, .fThemeSwitcher span');
            switcherItems.forEach((item) => {
                item.addEventListener('click', () => {
                    if (item.classList.contains('is-active')) {
                        return;
                    }

                    switcherItems.forEach((el) => {
                        el.classList.remove('is-active');
                    });

                    const value = (item as HTMLElement).dataset.actionValue;
                    if (value === 'dark') {
                        localStorage.setItem('theme', 'dark');
                        document.body.classList.remove('auto');
                        document.body.classList.add('dark');
                        item.classList.add('is-active');
                    } else if (value === 'light') {
                        localStorage.setItem('theme', 'light');
                        document.body.classList.remove('auto');
                        document.body.classList.remove('dark');
                        item.classList.add('is-active');
                    } else if (value === 'auto') {
                        localStorage.setItem('theme', 'auto');
                        document.body.classList.remove('dark');
                        document.body.classList.add('auto');
                        item.classList.add('is-active');
                    }
                });
            });
        }

        const shareEl = document.querySelector('.fArticle--share');
        if (shareEl) {
            shareEl.addEventListener('click', () => {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard
                        .writeText(document.location.href)
                        .then(() => {
                            this.showNotice(this.obvInit.copy_success_text);
                        })
                        .catch(() => {
                            this.fallbackCopyText(document.location.href);
                        });
                } else {
                    this.fallbackCopyText(document.location.href);
                }
            });
        }

        const searchToggle = document.querySelector('[data-action="show-search"]');
        const headerInner = document.querySelector('.fHeader--content .inner');
        if (searchToggle && headerInner) {
            searchToggle.addEventListener('click', () => {
                headerInner.classList.toggle('search--active');
            });
        }

        if (this.is_single && this.obvInit.post_view && this.post_id > 0) {
            this.trackPostView();
        }

        if (this.is_archive && this.obvInit.archive_id > 0) {
            this.trackArchiveView();
        }

        const footerContent = document.querySelector('.fFooter--content');
        if (footerContent) {
            const copyright = `<div class="fFooter--info">
        Theme <a href="https://fatesinger.com/101971" target="_blank" rel="noopener noreferrer">farallon</a> by bigfa / version ${this.escapeHtml(this.VERSION)}
    </div>`;
            footerContent.insertAdjacentHTML('afterend', copyright);
        }

        const copyrightIcon = document.querySelector('.icon--copyrights, .icon--copryrights');
        const footerInfo = document.querySelector('.fFooter--info');
        if (copyrightIcon && footerInfo) {
            copyrightIcon.addEventListener('click', () => {
                footerInfo.classList.toggle('active');
            });
        }
    }

    private fallbackCopyText(text: string): void {
        const input = document.createElement('textarea');
        input.value = text;
        input.setAttribute('readonly', '');
        input.style.position = 'fixed';
        input.style.opacity = '0';
        document.body.appendChild(input);
        input.select();
        try {
            document.execCommand('copy');
            this.showNotice(this.obvInit.copy_success_text);
        } catch (_err) {
            this.showNotice(this.obvInit.error_message || 'Copy failed.', 'error');
        }
        document.body.removeChild(input);
    }

    trackPostView(): void {
        const url = this.obvInit.restfulBase + 'farallon/v1/view';
        fetch(url, {
            method: 'POST',
            body: JSON.stringify({
                id: this.post_id,
            }),
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        }).catch(() => {});
    }

    trackArchiveView(): void {
        if (document.querySelector('.fTerm--header, .archive-header')) {
            const id = this.obvInit.archive_id;
            fetch(`${this.obvInit.restfulBase}farallon/v1/archive/${id}`, {
                method: 'POST',
                headers: {
                    'X-WP-Nonce': this.obvInit.nonce,
                    'Content-Type': 'application/json',
                },
            }).catch(() => {});
        }
    }

    handleLike(): void {
        if (this.getCookie('like_' + this.post_id)) {
            this.showNotice(this.obvInit.already_liked_message || 'You have already liked this post');
            return;
        }
        const url = this.obvInit.restfulBase + 'farallon/v1/like';
        fetch(url, {
            method: 'POST',
            body: JSON.stringify({
                id: this.post_id,
            }),
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        })
            .then((response) => response.json())
            .then((data) => {
                if (data && data.code === 200) {
                    this.showNotice(this.obvInit.like_success_message, 'success');
                    this.setCookie('like_' + this.post_id, '1', 1);
                    this.like_btn?.classList.add('is-active');
                } else if (data && data.code === 429) {
                    this.showNotice(data.message || this.obvInit.already_liked_message, 'error');
                    this.setCookie('like_' + this.post_id, '1', 1);
                    this.like_btn?.classList.add('is-active');
                } else {
                    this.showNotice((data && data.message) || this.obvInit.error_message, 'error');
                }
            })
            .catch(() => {
                this.showNotice(this.obvInit.error_message || 'Request failed.', 'error');
            });
    }

    refresh(): void {}
}

new farallonAction();
