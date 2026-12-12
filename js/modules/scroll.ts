class farallonScroll extends farallonBase {
    private headerEl: HTMLElement | null = null;
    private postNavEl: HTMLElement | null = null;
    private backToTopEl: HTMLElement | null = null;
    private ticking: boolean = false;

    constructor() {
        super();
        this.headerEl = document.querySelector('.fHeader') as HTMLElement | null;
        this.postNavEl = document.querySelector('.post-navigation') as HTMLElement | null;
        this.backToTopEl = document.querySelector('.fBackTop') as HTMLElement | null;

        if (this.backToTopEl) {
            this.backToTopEl.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        this.init();
    }

    init(): void {
        this.scroll();
    }

    private updateOnScroll(): void {
        const scrollY = window.scrollY || window.pageYOffset || 0;

        if (this.backToTopEl) {
            this.backToTopEl.classList.toggle('is-active', scrollY > 200);
        }

        if (this.headerEl) {
            this.headerEl.classList.toggle('is-active', scrollY > 10);
        }

        if (this.is_single && this.postNavEl) {
            const endScrollTop = this.postNavEl.offsetTop;
            const windowHeight = window.innerHeight;
            this.postNavEl.classList.toggle('is-active', scrollY > endScrollTop - windowHeight);
        }

        this.ticking = false;
    }

    scroll(): void {
        window.addEventListener(
            'scroll',
            () => {
                if (!this.ticking) {
                    this.ticking = true;
                    window.requestAnimationFrame(() => this.updateOnScroll());
                }
            },
            { passive: true }
        );
    }
}

new farallonScroll();
