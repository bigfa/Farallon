class farallonComment extends farallonBase {
    loading: boolean = false;

    constructor() {
        super();
        this.init();
    }

    private init(): void {
        const form = document.querySelector('.comment-form') as HTMLFormElement | null;
        if (!form) {
            return;
        }

        form.addEventListener('submit', (e: Event) => {
            e.preventDefault();
            if (this.loading) {
                return;
            }
            const formData = new FormData(form);
            const formDataObj: { [key: string]: FormDataEntryValue } = {};
            formData.forEach((value, key) => {
                formDataObj[key] = value;
            });
            this.loading = true;

            fetch(this.obvInit.restfulBase + 'farallon/v1/comment', {
                method: 'POST',
                body: JSON.stringify(formDataObj),
                headers: {
                    'X-WP-Nonce': this.obvInit.nonce,
                    'Content-Type': 'application/json',
                },
            })
                .then((response) => response.json())
                .then((data) => {
                    this.loading = false;
                    if (!data || data.code !== 200 || !data.data) {
                        this.showNotice(
                            (data && data.message) || this.obvInit.error_message || 'Comment failed.',
                            'error'
                        );
                        return;
                    }

                    const cancelLink = document.getElementById('cancel-comment-reply-link');
                    const respondEl = document.getElementById('respond');
                    const tempFormDiv = document.getElementById('wp-temp-form-div');
                    const parentInput = document.getElementById('comment_parent') as HTMLInputElement | null;
                    const parentId = parentInput ? parentInput.value : '0';

                    const comment = data.data;
                    const commentId = this.escapeHtml(comment.comment_ID);
                    const authorName = this.escapeHtml(comment.comment_author);
                    const avatarUrl = this.escapeHtml(comment.author_avatar_urls);
                    const nowText = this.escapeHtml(this.obvInit.now_text);

                    const html = `<li class="comment fComment--item" id="comment-${commentId}">
                        <div class="fComment--body fComment--body__fresh">
                            <header class="fComment--header">
                                <div class="fComment--avatar">
                                    <img alt="${authorName}" src="${avatarUrl}" class="avatar" height="42" width="42" />
                                </div>
                                <div class="fComment--meta">
                                    ${authorName}<span class="dot"></span>
                                    <time class="fComment--time">${nowText}</time>
                                </div>
                            </header>
                            <div class="fComment--content">
                                ${comment.comment_content}
                            </div>
                        </div>
                    </li>`;

                    if (cancelLink) {
                        cancelLink.style.display = 'none';
                    }
                    if (parentInput) {
                        parentInput.value = '0';
                    }
                    if (tempFormDiv && respondEl && tempFormDiv.parentNode) {
                        tempFormDiv.parentNode.insertBefore(respondEl, tempFormDiv);
                        tempFormDiv.parentNode.removeChild(tempFormDiv);
                    }

                    document
                        .querySelector('.fComment--body__fresh')
                        ?.classList.remove('fComment--body__fresh');

                    const commentInput = document.getElementById('comment') as HTMLTextAreaElement | null;
                    if (commentInput) {
                        commentInput.value = '';
                    }

                    if (parentId && parentId !== '0') {
                        const parentItem = document.getElementById('comment-' + parentId);
                        if (parentItem) {
                            let existingChildren: Element | null = null;
                            for (let idx = 0; idx < parentItem.children.length; idx++) {
                                const child = parentItem.children[idx];
                                if (child.tagName === 'OL' && child.classList.contains('children')) {
                                    existingChildren = child;
                                    break;
                                }
                            }
                            if (existingChildren) {
                                existingChildren.insertAdjacentHTML('beforeend', html);
                            } else {
                                parentItem.insertAdjacentHTML('beforeend', '<ol class="children">' + html + '</ol>');
                            }
                        }
                    } else {
                        document.querySelector('.fComment--placeholder')?.remove();
                        document.querySelector('.fComment--list')?.insertAdjacentHTML('beforeend', html);
                    }

                    const newComment = document.getElementById('comment-' + comment.comment_ID);
                    if (newComment) {
                        newComment.scrollIntoView({ behavior: 'smooth' });
                    }
                    this.showNotice(this.obvInit.comment_submit_success_text, 'success');
                })
                .catch(() => {
                    this.loading = false;
                    this.showNotice(this.obvInit.error_message || 'Request failed.', 'error');
                });
        });
    }
}

new farallonComment();
