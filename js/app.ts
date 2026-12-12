interface ObvInit {
    is_single: boolean;
    post_id: number;
    restfulBase: string;
    nonce: string;
    darkmode: boolean;
    version: string;
    is_archive: boolean;
    archive_id: number;
    post_view: boolean;
    hide_home_cover: boolean;
    always_home_cover: boolean;
    home_author: boolean;
    home_cat: boolean;
    home_like: boolean;
    home_readtime: boolean;
    home_image_count: boolean;
    image_zoom: boolean;
    success_message: string;
    comment_submit_success_text: string;
    no_more_posts_message: string;
    copy_success_text: string;
    loading_text: string;
    more_text: string;
    now_text: string;
    like_success_message: string;
    already_liked_message: string;
    error_message: string;
    ajaxurl?: string;
    upload_title?: string;
    upload_button?: string;
}

class farallonBase {
    is_single: boolean = false;
    post_id: number = 0;
    is_archive: boolean = false;
    darkmode: boolean = false;
    VERSION: string = '';
    obvInit: ObvInit;

    constructor() {
        const init = ((window as unknown as { obvInit?: Partial<ObvInit> }).obvInit || {}) as ObvInit;
        this.is_single = Boolean(init.is_single);
        this.post_id = Number(init.post_id || 0);
        this.is_archive = Boolean(init.is_archive);
        this.darkmode = Boolean(init.darkmode);
        this.VERSION = String(init.version || '');
        this.obvInit = init;
    }

    getCookie(name: string): string {
        if (!document.cookie) {
            return '';
        }
        const prefix = encodeURIComponent(name) + '=';
        const parts = document.cookie.split(';');
        for (let i = 0; i < parts.length; i++) {
            const part = parts[i].trim();
            if (part.indexOf(prefix) === 0) {
                return decodeURIComponent(part.substring(prefix.length));
            }
        }
        return '';
    }

    setCookie(name: string, value: string, days: number): void {
        const date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        const expires = 'expires=' + date.toUTCString();
        document.cookie =
            encodeURIComponent(name) +
            '=' +
            encodeURIComponent(value) +
            ';' +
            expires +
            ';path=/;SameSite=Lax';
    }

    escapeHtml(value: unknown): string {
        const str = value === null || value === undefined ? '' : String(value);
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    showNotice(message: string, type: string = 'success'): void {
        const notice = document.createElement('div');
        notice.className = 'notice--wrapper notice--' + type;
        notice.textContent = message;
        document.body.appendChild(notice);
        notice.classList.add('is-active');
        window.setTimeout(() => {
            if (notice.parentNode) {
                notice.parentNode.removeChild(notice);
            }
        }, 3000);
    }
}
