interface FarallonPostItem {
    id: number;
    post_title: string;
    date: string;
    datetime?: string;
    excerpt: string;
    author: string;
    author_avatar_urls: string;
    author_posts_url: string;
    comment_count: number;
    view_count: number;
    like_count: number;
    thumbnail: string;
    permalink: string;
    categories: string;
    has_image: boolean;
    image_count?: number;
    day: string;
    post_format: string | false;
    read_time: string;
}

class farallonPost extends farallonBase {
    loading: boolean = false;
    page: number = 1;
    button: HTMLElement | null = null;

    constructor() {
        super();
        this.init();
    }

    init(): void {
        this.button = document.querySelector('.loadmore') as HTMLElement | null;
        if (this.button) {
            this.button.addEventListener('click', (e: Event) => {
                e.preventDefault();
                if (this.loading) {
                    return;
                }
                this.loading = true;
                this.page++;
                this.fetchPosts();
            });
        }
    }

    renderPosts(data: FarallonPostItem[]): void {
        const html = data
            .map((post) => {
                const title = this.escapeHtml(post.post_title);
                const permalink = this.escapeHtml(post.permalink);
                const thumbnailUrl = this.escapeHtml(post.thumbnail);
                const excerpt = this.escapeHtml(post.excerpt);
                const dateText = this.escapeHtml(post.date);
                const datetime = this.escapeHtml(post.datetime || '');
                const author = this.escapeHtml(post.author);
                const authorUrl = this.escapeHtml(post.author_posts_url);
                const avatarUrl = this.escapeHtml(post.author_avatar_urls);
                const readTime = this.escapeHtml(post.read_time);

                if (post.post_format && post.post_format === 'status') {
                    return `<article class="fStatus--item" itemtype="http://schema.org/Article" itemscope="itemscope">
                        <header class="fStatus--header">
                            <img alt="${author}" src="${avatarUrl}" class="avatar avatar-48 photo" height="48" width="48" decoding="async">
                            <a itemprop="datePublished" datetime="${datetime}" href="${permalink}" aria-label="${title}">${dateText}</a>
                        </header>
                        <div class="fStatus--snippet" itemprop="about"><p>${excerpt}</p></div>
                    </article>`;
                }

                const showCover =
                    (post.has_image && !this.obvInit.hide_home_cover) || this.obvInit.always_home_cover;
                const imageCountHtml =
                    this.obvInit.home_image_count && (post.image_count || 0) > 1
                        ? `<div class="cover--count"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 14 14" aria-hidden="true">
                            <rect width="11.976" height="11.944" x="1.362" y="1.276" fill-opacity="0.96" stroke="#ffffff" rx="1.5"></rect>
                            <path fill="#ffffff" stroke="#ffffff" d="M5.904 10.746 9.67 6.98l2.757 2.758.657 2.382c-.02.178-.135.393-.355.585-.241.21-.536.326-.77.326H2.55c-.206 0-.448-.112-.652-.332a1.17 1.17 0 0 1-.308-.614l.707-1.394 1.421-1.422 1.477 1.478.354.354zM6.192 6.461a.856.856 0 1 1-1.712 0 .856.856 0 0 1 1.712 0Z"></path>
                        </svg>${this.escapeHtml(post.image_count)}</div>`
                        : '';
                const thumbnail = showCover
                    ? `<a href="${permalink}" aria-label="${title}" class="fBlock--coverLink">
                            <img src="${thumbnailUrl}" class="fBlock--cover" alt="${title}">
                            ${imageCountHtml}
                        </a>`
                    : '';

                const authorHtml = this.obvInit.home_author
                    ? `<svg class="icon" viewBox="0 0 1024 1024" width="16" height="16" aria-hidden="true">
                        <path d="M669.013333 596.21181l194.389334 226.791619A77.433905 77.433905 0 0 1 804.59581 950.857143H212.016762a77.433905 77.433905 0 0 1-58.782476-127.853714l194.413714-226.791619c22.918095 13.897143 47.737905 24.941714 74.044952 32.597333l-209.67619 244.614095h592.579048l-209.676191-244.614095a308.102095 308.102095 0 0 0 74.069333-32.597333zM508.294095 73.142857c142.57981 0 258.145524 115.565714 258.145524 258.145524 0 142.57981-115.565714 258.145524-258.145524 258.145524-142.57981 0-258.145524-115.565714-258.145524-258.145524C250.148571 188.732952 365.714286 73.142857 508.318476 73.142857z m0 77.433905a180.711619 180.711619 0 1 0 0 361.423238 180.711619 180.711619 0 0 0 0-361.423238z"></path>
                    </svg><a href="${authorUrl}" title="${author}">${author}</a>`
                    : '';

                const categoryHtml = this.obvInit.home_cat
                    ? `<svg class="icon" viewBox="0 0 1024 1024" width="16" height="16" aria-hidden="true">
                        <path d="M408.551619 97.52381a73.142857 73.142857 0 0 1 51.736381 21.430857L539.306667 197.973333A73.142857 73.142857 0 0 0 591.067429 219.428571H804.571429a73.142857 73.142857 0 0 1 73.142857 73.142858v560.761904a73.142857 73.142857 0 0 1-73.142857 73.142857H219.428571a73.142857 73.142857 0 0 1-73.142857-73.142857V170.666667a73.142857 73.142857 0 0 1 73.142857-73.142857h189.123048z m0 73.142857H219.428571v682.666666h585.142858V292.571429h-213.504a146.285714 146.285714 0 0 1-98.499048-38.13181L487.619048 249.734095 408.551619 170.666667zM365.714286 633.904762v73.142857h-73.142857v-73.142857h73.142857z m365.714285 0v73.142857H414.47619v-73.142857h316.952381z m-365.714285-195.047619v73.142857h-73.142857v-73.142857h73.142857z m365.714285 0v73.142857H414.47619v-73.142857h316.952381z"></path>
                    </svg>${post.categories}`
                    : '';

                const likeHtml =
                    this.obvInit.home_like && post.like_count > 0
                        ? `<svg class="icon" viewBox="0 0 1024 1024" width="16" height="16" aria-hidden="true">
                        <path d="M885.9 533.7c16.8-22.2 26.1-49.4 26.1-77.7 0-44.9-25.1-87.4-65.5-111.1a67.67 67.67 0 0 0-34.3-9.3H572.4l6-122.9c1.4-29.7-9.1-57.9-29.5-79.4-20.5-21.5-48.1-33.4-77.9-33.4-52 0-98 35-111.8 85.1l-85.9 311H144c-17.7 0-32 14.3-32 32v364c0 17.7 14.3 32 32 32h601.3c9.2 0 18.2-1.8 26.5-5.4 47.6-20.3 78.3-66.8 78.3-118.4 0-12.6-1.8-25-5.4-37 16.8-22.2 26.1-49.4 26.1-77.7 0-12.6-1.8-25-5.4-37 16.8-22.2 26.1-49.4 26.1-77.7-0.2-12.6-2-25.1-5.6-37.1zM184 852V568h81v284h-81z m636.4-353l-21.9 19 13.9 25.4c4.6 8.4 6.9 17.6 6.9 27.3 0 16.5-7.2 32.2-19.6 43l-21.9 19 13.9 25.4c4.6 8.4 6.9 17.6 6.9 27.3 0 16.5-7.2 32.2-19.6 43l-21.9 19 13.9 25.4c4.6 8.4 6.9 17.6 6.9 27.3 0 22.4-13.2 42.6-33.6 51.8H329V564.8l99.5-360.5c5.2-18.9 22.5-32.2 42.2-32.3 7.6 0 15.1 2.2 21.1 6.7 9.9 7.4 15.2 18.6 14.6 30.5l-9.6 198.4h314.4C829 418.5 840 436.9 840 456c0 16.5-7.2 32.1-19.6 43z"></path>
                    </svg>${this.escapeHtml(post.like_count)}`
                        : '';

                const readTimeHtml = this.obvInit.home_readtime
                    ? `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="icon" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.0055 2H12.9945C14.3805 1.99999 15.4828 1.99999 16.3716 2.0738C17.2819 2.14939 18.0575 2.30755 18.7658 2.67552C19.8617 3.24477 20.7552 4.13829 21.3245 5.23415C21.6925 5.94253 21.8506 6.71811 21.9262 7.62839C22 8.51722 22 9.6195 22 11.0055V12.9945C22 14.3805 22 15.4828 21.9262 16.3716C21.8506 17.2819 21.6925 18.0575 21.3245 18.7658C20.7552 19.8617 19.8617 20.7552 18.7658 21.3245C18.0575 21.6925 17.2819 21.8506 16.3716 21.9262C15.4828 22 14.3805 22 12.9945 22H11.0055C9.6195 22 8.51722 22 7.62839 21.9262C6.71811 21.8506 5.94253 21.6925 5.23415 21.3245C4.13829 20.7552 3.24477 19.8617 2.67552 18.7658C2.30755 18.0575 2.14939 17.2819 2.0738 16.3716C1.99999 15.4828 1.99999 14.3805 2 12.9945V11.0055C1.99999 9.61949 1.99999 8.51721 2.0738 7.62839C2.14939 6.71811 2.30755 5.94253 2.67552 5.23415C3.24477 4.13829 4.13829 3.24477 5.23415 2.67552C5.94253 2.30755 6.71811 2.14939 7.62839 2.0738C8.51721 1.99999 9.61949 1.99999 11.0055 2ZM7.79391 4.06694C7.00955 4.13207 6.53142 4.25538 6.1561 4.45035C5.42553 4.82985 4.82985 5.42553 4.45035 6.1561C4.25538 6.53142 4.13207 7.00955 4.06694 7.79391C4.0008 8.59025 4 9.60949 4 11.05V12.95C4 14.3905 4.0008 15.4097 4.06694 16.2061C4.13207 16.9905 4.25538 17.4686 4.45035 17.8439C4.82985 18.5745 5.42553 19.1702 6.1561 19.5497C6.53142 19.7446 7.00955 19.8679 7.79391 19.9331C8.59025 19.9992 9.60949 20 11.05 20H12.95C14.3905 20 15.4097 19.9992 16.2061 19.9331C16.9905 19.8679 17.4686 19.7446 17.8439 19.5497C18.5745 19.1702 19.1702 18.5745 19.5497 17.8439C19.7446 17.4686 19.8679 16.9905 19.9331 16.2061C19.9992 15.4097 20 14.3905 20 12.95V11.05C20 9.60949 19.9992 8.59025 19.9331 7.79391C19.8679 7.00955 19.7446 6.53142 19.5497 6.1561C19.1702 5.42553 18.5745 4.82985 17.8439 4.45035C17.4686 4.25538 16.9905 4.13207 16.2061 4.06694C15.4097 4.0008 14.3905 4 12.95 4H11.05C9.60949 4 8.59025 4.0008 7.79391 4.06694ZM11.8284 6.75736C12.3807 6.75736 12.8284 7.20507 12.8284 7.75736V12.7245L16.3553 14.0653C16.8716 14.2615 17.131 14.8391 16.9347 15.3553C16.7385 15.8716 16.1609 16.131 15.6447 15.9347L11.4731 14.349C11.085 14.2014 10.8284 13.8294 10.8284 13.4142V7.75736C10.8284 7.20507 11.2761 6.75736 11.8284 6.75736Z" />
                    </svg>${readTime}`
                    : '';

                return `<article class="fBlock--item" itemtype="http://schema.org/Article" itemscope="itemscope">
                    <div class="fBlock--content">
                        <h2 class="fBlock--title" itemprop="headline">
                            <a href="${permalink}" aria-label="${title}">${title}</a>
                        </h2>
                        <div class="fBlock--snippet" itemprop="about">${excerpt}</div>
                        <div class="fBlock--meta">
                            <svg class="icon" viewBox="0 0 1024 1024" width="16" height="16" aria-hidden="true">
                                <path d="M512 97.52381c228.912762 0 414.47619 185.563429 414.47619 414.47619s-185.563429 414.47619-414.47619 414.47619S97.52381 740.912762 97.52381 512 283.087238 97.52381 512 97.52381z m0 73.142857C323.486476 170.666667 170.666667 323.486476 170.666667 512s152.81981 341.333333 341.333333 341.333333 341.333333-152.81981 341.333333-341.333333S700.513524 170.666667 512 170.666667z m36.571429 89.697523v229.86362h160.865523v73.142857H512a36.571429 36.571429 0 0 1-36.571429-36.571429V260.388571h73.142858z"></path>
                            </svg>
                            <time itemprop="datePublished" datetime="${datetime}" class="humane--time">${dateText}</time>
                            ${authorHtml}
                            ${categoryHtml}
                            ${likeHtml}
                            ${readTimeHtml}
                        </div>
                    </div>${thumbnail}
                </article>`;
            })
            .join('');

        const postsList = document.querySelector('.js-post-list');
        if (postsList) {
            postsList.insertAdjacentHTML('beforeend', html);
        }
    }

    renderCardPosts(data: FarallonPostItem[]): void {
        const html = data
            .map((post) => {
                const title = this.escapeHtml(post.post_title);
                const permalink = this.escapeHtml(post.permalink);
                const thumbnailUrl = this.escapeHtml(post.thumbnail);
                const excerpt = this.escapeHtml(post.excerpt);
                const dateText = this.escapeHtml(post.date);
                const datetime = this.escapeHtml(post.datetime || '');
                const author = this.escapeHtml(post.author);
                const authorUrl = this.escapeHtml(post.author_posts_url);
                const day = this.escapeHtml(post.day);
                const readTime = this.escapeHtml(post.read_time);

                const coverHtml =
                    post.has_image || this.obvInit.always_home_cover
                        ? `<a href="${permalink}" title="${title}" aria-label="${title}" class="fCard--coverLink">
                            <img src="${thumbnailUrl}" class="fCard--cover" alt="${title}">
                        </a>`
                        : '';

                return `<article class="fCard--item" itemtype="http://schema.org/Article" itemscope="itemscope">
                    ${coverHtml}
                    <div class="fCard--content">
                        <div class="date">${day}</div>
                        <h2 class="fCard--title" itemprop="headline">
                            <a href="${permalink}" title="${title}" aria-label="${title}">${title}</a>
                        </h2>
                        <div class="fCard--snippet" itemprop="about">${excerpt}</div>
                        <div class="fCard--meta">
                            <svg class="icon" viewBox="0 0 1024 1024" width="16" height="16" aria-hidden="true">
                                <path d="M512 97.52381c228.912762 0 414.47619 185.563429 414.47619 414.47619s-185.563429 414.47619-414.47619 414.47619S97.52381 740.912762 97.52381 512 283.087238 97.52381 512 97.52381z m0 73.142857C323.486476 170.666667 170.666667 323.486476 170.666667 512s152.81981 341.333333 341.333333 341.333333 341.333333-152.81981 341.333333-341.333333S700.513524 170.666667 512 170.666667z m36.571429 89.697523v229.86362h160.865523v73.142857H512a36.571429 36.571429 0 0 1-36.571429-36.571429V260.388571h73.142858z"></path>
                            </svg>
                            <time itemprop="datePublished" datetime="${datetime}">${dateText}</time>
                            <svg class="icon" viewBox="0 0 1024 1024" width="16" height="16" aria-hidden="true">
                                <path d="M669.013333 596.21181l194.389334 226.791619A77.433905 77.433905 0 0 1 804.59581 950.857143H212.016762a77.433905 77.433905 0 0 1-58.782476-127.853714l194.413714-226.791619c22.918095 13.897143 47.737905 24.941714 74.044952 32.597333l-209.67619 244.614095h592.579048l-209.676191-244.614095a308.102095 308.102095 0 0 0 74.069333-32.597333zM508.294095 73.142857c142.57981 0 258.145524 115.565714 258.145524 258.145524 0 142.57981-115.565714 258.145524-258.145524 258.145524-142.57981 0-258.145524-115.565714-258.145524-258.145524C250.148571 188.732952 365.714286 73.142857 508.318476 73.142857z m0 77.433905a180.711619 180.711619 0 1 0 0 361.423238 180.711619 180.711619 0 0 0 0-361.423238z"></path>
                            </svg>
                            <a href="${authorUrl}" title="${author}">${author}</a>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="icon" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.0055 2H12.9945C14.3805 1.99999 15.4828 1.99999 16.3716 2.0738C17.2819 2.14939 18.0575 2.30755 18.7658 2.67552C19.8617 3.24477 20.7552 4.13829 21.3245 5.23415C21.6925 5.94253 21.8506 6.71811 21.9262 7.62839C22 8.51722 22 9.6195 22 11.0055V12.9945C22 14.3805 22 15.4828 21.9262 16.3716C21.8506 17.2819 21.6925 18.0575 21.3245 18.7658C20.7552 19.8617 19.8617 20.7552 18.7658 21.3245C18.0575 21.6925 17.2819 21.8506 16.3716 21.9262C15.4828 22 14.3805 22 12.9945 22H11.0055C9.6195 22 8.51722 22 7.62839 21.9262C6.71811 21.8506 5.94253 21.6925 5.23415 21.3245C4.13829 20.7552 3.24477 19.8617 2.67552 18.7658C2.30755 18.0575 2.14939 17.2819 2.0738 16.3716C1.99999 15.4828 1.99999 14.3805 2 12.9945V11.0055C1.99999 9.61949 1.99999 8.51721 2.0738 7.62839C2.14939 6.71811 2.30755 5.94253 2.67552 5.23415C3.24477 4.13829 4.13829 3.24477 5.23415 2.67552C5.94253 2.30755 6.71811 2.14939 7.62839 2.0738C8.51721 1.99999 9.61949 1.99999 11.0055 2ZM7.79391 4.06694C7.00955 4.13207 6.53142 4.25538 6.1561 4.45035C5.42553 4.82985 4.82985 5.42553 4.45035 6.1561C4.25538 6.53142 4.13207 7.00955 4.06694 7.79391C4.0008 8.59025 4 9.60949 4 11.05V12.95C4 14.3905 4.0008 15.4097 4.06694 16.2061C4.13207 16.9905 4.25538 17.4686 4.45035 17.8439C4.82985 18.5745 5.42553 19.1702 6.1561 19.5497C6.53142 19.7446 7.00955 19.8679 7.79391 19.9331C8.59025 19.9992 9.60949 20 11.05 20H12.95C14.3905 20 15.4097 19.9992 16.2061 19.9331C16.9905 19.8679 17.4686 19.7446 17.8439 19.5497C18.5745 19.1702 19.1702 18.5745 19.5497 17.8439C19.7446 17.4686 19.8679 16.9905 19.9331 16.2061C19.9992 15.4097 20 14.3905 20 12.95V11.05C20 9.60949 19.9992 8.59025 19.9331 7.79391C19.8679 7.00955 19.7446 6.53142 19.5497 6.1561C19.1702 5.42553 18.5745 4.82985 17.8439 4.45035C17.4686 4.25538 16.9905 4.13207 16.2061 4.06694C15.4097 4.0008 14.3905 4 12.95 4H11.05C9.60949 4 8.59025 4.0008 7.79391 4.06694ZM11.8284 6.75736C12.3807 6.75736 12.8284 7.20507 12.8284 7.75736V12.7245L16.3553 14.0653C16.8716 14.2615 17.131 14.8391 16.9347 15.3553C16.7385 15.8716 16.1609 16.131 15.6447 15.9347L11.4731 14.349C11.085 14.2014 10.8284 13.8294 10.8284 13.4142V7.75736C10.8284 7.20507 11.2761 6.75736 11.8284 6.75736Z" />
                            </svg>
                            ${readTime}
                        </div>
                    </div>
                </article>`;
            })
            .join('');

        const cardList = document.querySelector('.js-post-list');
        if (cardList) {
            cardList.insertAdjacentHTML('beforeend', html);
        }
    }

    fetchPosts(): void {
        if (!this.button) {
            return;
        }
        this.button.textContent = this.obvInit.loading_text;

        const params = new URLSearchParams();
        params.set('page', String(this.page));

        if (this.button.dataset.category) {
            params.set('category', this.button.dataset.category);
        }
        if (this.button.dataset.tag) {
            params.set('tag', this.button.dataset.tag);
        }
        if (this.button.dataset.author) {
            params.set('author', this.button.dataset.author);
        }
        if (this.button.dataset.search) {
            params.set('search', this.button.dataset.search);
        }

        const fetchParams = params.toString();

        fetch(this.obvInit.restfulBase + 'farallon/v1/posts?' + fetchParams, {
            method: 'GET',
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        })
            .then((response) => response.json())
            .then((data) => {
                this.loading = false;
                if (!data || data.code !== 200) {
                    this.page--;
                    if (this.button) {
                        this.button.textContent = this.obvInit.more_text;
                    }
                    this.showNotice(
                        (data && data.message) || this.obvInit.error_message || 'Load failed.',
                        'error'
                    );
                    return;
                }

                const items: FarallonPostItem[] = Array.isArray(data.data) ? data.data : [];
                if (items.length === 0) {
                    this.button?.remove();
                    this.showNotice(this.obvInit.no_more_posts_message, 'error');
                    return;
                }

                if (document.querySelector('.fBlock--list')) {
                    this.renderPosts(items);
                } else {
                    this.renderCardPosts(items);
                }

                if (data.has_more === false) {
                    this.button?.remove();
                } else if (this.button) {
                    this.button.textContent = this.obvInit.more_text;
                }

                this.showNotice(this.obvInit.success_message, 'success');
            })
            .catch(() => {
                this.loading = false;
                this.page--;
                if (this.button) {
                    this.button.textContent = this.obvInit.more_text;
                }
                this.showNotice(this.obvInit.error_message || 'Request failed.', 'error');
            });
    }
}

new farallonPost();
