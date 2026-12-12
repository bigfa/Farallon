class imgZoom {
    selector: string;
    selectorAttr: string;
    currentIndex: number;
    images: string[];
    private resizeTimer: number | null = null;
    private keydownHandler: ((e: KeyboardEvent) => void) | null = null;

    constructor() {
        this.selector = '[data-action="imageZoomIn"]';
        this.selectorAttr = 'href';
        this.currentIndex = 0;
        this.images = [];

        const init = (window as unknown as { obvInit?: { image_zoom?: boolean } }).obvInit;
        if (init && init.image_zoom === false) {
            return;
        }

        this.getZoomImages();
        if (this.images.length === 0) {
            return;
        }

        window.addEventListener('resize', () => {
            if (!document.querySelector('.overlay')) {
                return;
            }
            if (this.resizeTimer !== null) {
                window.clearTimeout(this.resizeTimer);
            }
            this.resizeTimer = window.setTimeout(() => {
                if (document.querySelector('.overlay') && this.images[this.currentIndex]) {
                    this.loadImage(this.images[this.currentIndex]);
                }
            }, 150);
        });
    }

    getZoomImages(): void {
        const elements = Array.prototype.slice.call(document.querySelectorAll(this.selector)) as Element[];
        const validEntries: { el: Element; url: string }[] = [];

        elements.forEach((el) => {
            const url = el.getAttribute(this.selectorAttr);
            if (url) {
                validEntries.push({ el, url });
            }
        });

        this.images = validEntries.map((entry) => entry.url);

        validEntries.forEach((entry, index) => {
            entry.el.addEventListener('click', (e: Event) => {
                e.preventDefault();
                this.showOverlay(index);
            });
        });
    }

    renderNav(): void {
        const nav = `${this.currentIndex + 1}/${this.images.length}`;
        const imageNav = document.querySelector('.image--nav');
        if (imageNav) {
            imageNav.textContent = nav;
        }
        const prevBtn = document.querySelector('.mfp-arrow-left');
        const nextBtn = document.querySelector('.mfp-arrow-right');
        if (prevBtn) {
            prevBtn.classList.toggle('disabled', this.currentIndex <= 0);
        }
        if (nextBtn) {
            nextBtn.classList.toggle('disabled', this.currentIndex >= this.images.length - 1);
        }
    }

    prevImage(): void {
        if (this.currentIndex <= 0) {
            return;
        }
        this.currentIndex -= 1;
        this.loadImage(this.images[this.currentIndex]);
        this.renderNav();
    }

    nextImage(): void {
        if (this.currentIndex >= this.images.length - 1) {
            return;
        }
        this.currentIndex += 1;
        this.loadImage(this.images[this.currentIndex]);
        this.renderNav();
    }

    showOverlay(index: number): void {
        if (index < 0 || index >= this.images.length) {
            return;
        }
        this.overlayRemove();
        this.currentIndex = index;
        const url = this.images[index];

        const nav =
            this.images.length > 1
                ? `<div class="image--nav">${index + 1}/${this.images.length}</div><button title="Prev (Left arrow key)" aria-label="Previous image" type="button" class="mfp-arrow mfp-arrow-left mfp-prevent-close"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M14.4998 7.80903C14.4742 7.74825 14.4372 7.69292 14.3908 7.64603L8.68084 1.93803C8.58696 1.84427 8.45967 1.79165 8.32699 1.79175C8.19431 1.79184 8.0671 1.84464 7.97334 1.93853C7.87959 2.03241 7.82697 2.1597 7.82707 2.29238C7.82716 2.42506 7.87996 2.55227 7.97384 2.64603L12.8278 7.50003H1.96484C1.83224 7.50003 1.70506 7.5527 1.61129 7.64647C1.51752 7.74024 1.46484 7.86742 1.46484 8.00003C1.46484 8.13263 1.51752 8.25981 1.61129 8.35358C1.70506 8.44735 1.83224 8.50003 1.96484 8.50003H12.8278L7.97384 13.354C7.87996 13.4478 7.82716 13.575 7.82707 13.7077C7.82697 13.8404 7.87959 13.9676 7.97334 14.0615C8.0671 14.1554 8.19431 14.2082 8.32699 14.2083C8.45967 14.2084 8.58696 14.1558 8.68084 14.062L14.3878 8.35403C14.4342 8.30713 14.4712 8.2518 14.4968 8.19103C14.5478 8.069 14.5489 7.93184 14.4998 7.80903Z"></path>
        </svg></button><button title="Next (Right arrow key)" aria-label="Next image" type="button" class="mfp-arrow mfp-arrow-right mfp-prevent-close"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M14.4998 7.80903C14.4742 7.74825 14.4372 7.69292 14.3908 7.64603L8.68084 1.93803C8.58696 1.84427 8.45967 1.79165 8.32699 1.79175C8.19431 1.79184 8.0671 1.84464 7.97334 1.93853C7.87959 2.03241 7.82697 2.1597 7.82707 2.29238C7.82716 2.42506 7.87996 2.55227 7.97384 2.64603L12.8278 7.50003H1.96484C1.83224 7.50003 1.70506 7.5527 1.61129 7.64647C1.51752 7.74024 1.46484 7.86742 1.46484 8.00003C1.46484 8.13263 1.51752 8.25981 1.61129 8.35358C1.70506 8.44735 1.83224 8.50003 1.96484 8.50003H12.8278L7.97384 13.354C7.87996 13.4478 7.82716 13.575 7.82707 13.7077C7.82697 13.8404 7.87959 13.9676 7.97334 14.0615C8.0671 14.1554 8.19431 14.2082 8.32699 14.2083C8.45967 14.2084 8.58696 14.1558 8.68084 14.062L14.3878 8.35403C14.4342 8.30713 14.4712 8.2518 14.4968 8.19103C14.5478 8.069 14.5489 7.93184 14.4998 7.80903Z"></path>
        </svg></button>`
                : '';
        const html = `<div class="overlay" role="dialog" aria-modal="true"><button type="button" class="zoomImgClose" aria-label="Close"><svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg" class="q" aria-hidden="true"><path d="M18.13 6.11l-5.61 5.61-5.6-5.61-.81.8 5.61 5.61-5.61 5.61.8.8 5.61-5.6 5.61 5.6.8-.8-5.6-5.6 5.6-5.62"/></svg></button><div class="overlay-img-wrap"><img class="overlay-image" alt=""><div class="lds-ripple"></div></div>${nav}</div>`;

        document.body.insertAdjacentHTML('beforeend', html);
        document.body.classList.add('u-overflowYHidden');

        this.renderNav();
        this.loadImage(url);

        const overlay = document.querySelector('.overlay');
        overlay?.addEventListener('click', (e: Event) => {
            if (e.target === overlay) {
                this.overlayRemove();
            }
        });
        document.querySelector('.zoomImgClose')?.addEventListener('click', () => {
            this.overlayRemove();
        });
        document.querySelector('.mfp-arrow-right')?.addEventListener('click', () => {
            this.nextImage();
        });
        document.querySelector('.mfp-arrow-left')?.addEventListener('click', () => {
            this.prevImage();
        });

        this.keydownHandler = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
                this.overlayRemove();
            } else if (e.key === 'ArrowRight') {
                this.nextImage();
            } else if (e.key === 'ArrowLeft') {
                this.prevImage();
            }
        };
        document.addEventListener('keydown', this.keydownHandler);
    }

    loadImage(url: string): void {
        const loader = new Image();
        const loading = document.querySelector('.lds-ripple') as HTMLElement | null;
        const imgEl = document.querySelector('.overlay-image') as HTMLImageElement | null;
        const nav = document.querySelector('.image--nav');
        if (!imgEl) {
            return;
        }

        if (loading) {
            loading.style.display = 'inline-block';
        }
        nav?.classList.add('u-hide');
        imgEl.style.display = 'none';

        loader.onload = () => {
            let imageWidth = loader.width;
            let imageHeight = loader.height;
            const maxHeight = Math.max(100, window.innerHeight - 140);
            const maxWidth = Math.max(100, window.innerWidth - 80);

            if (imageWidth > maxWidth) {
                imageHeight *= maxWidth / imageWidth;
                imageWidth = maxWidth;
            }
            if (imageHeight > maxHeight) {
                imageWidth *= maxHeight / imageHeight;
                imageHeight = maxHeight;
            }

            imgEl.setAttribute('src', url);
            imgEl.style.width = imageWidth + 'px';
            imgEl.style.height = imageHeight + 'px';
            imgEl.style.display = 'block';
            nav?.classList.remove('u-hide');

            document.querySelector('.overlay-img-wrap')?.classList.add('is-finished');
            if (loading) {
                loading.style.display = 'none';
            }
        };

        loader.onerror = () => {
            if (loading) {
                loading.style.display = 'none';
            }
            this.overlayRemove();
        };

        loader.src = url;
    }

    overlayRemove(): void {
        const overlay = document.querySelector('.overlay') as HTMLElement | null;
        if (overlay) {
            this._remove(overlay);
        }
        document.body.classList.remove('u-overflowYHidden');
        if (this.keydownHandler) {
            document.removeEventListener('keydown', this.keydownHandler);
            this.keydownHandler = null;
        }
    }

    _remove(dom: HTMLElement): void {
        if (dom.parentNode) {
            dom.parentNode.removeChild(dom);
        }
    }
}

new imgZoom();
